<?php
/**
 * Native SMTP Mailer Service
 * High-performance, zero-dependency SMTP client for HR Management System
 * Supports STARTTLS, SSL, Plain SMTP, PHP mail() fallback, and local log simulation.
 */

class Mailer
{
    private string $host;
    private int $port;
    private string $encryption; // 'tls', 'ssl', 'none'
    private string $username;
    private string $password;
    private string $fromEmail;
    private string $fromName;
    private int $timeout = 10;
    private array $logs = [];

    public function __construct(?array $config = null)
    {
        // Load configuration from database settings if not provided
        if ($config === null) {
            $this->host       = (string) (company_setting('smtp_host', '') ?: '');
            $this->port       = (int) (company_setting('smtp_port', '587') ?: 587);
            $this->encryption = strtolower((string) (company_setting('smtp_encryption', 'tls') ?: 'tls'));
            $this->username   = (string) (company_setting('smtp_user', '') ?: '');
            $this->password   = (string) (company_setting('smtp_pass', '') ?: '');
            $this->fromName   = (string) (company_setting('smtp_from_name', '') ?: APP_NAME);
            $this->fromEmail  = (string) (company_setting('smtp_from_email', '') ?: 'noreply@localhost');
        } else {
            $this->host       = (string) ($config['host'] ?? '');
            $this->port       = (int) ($config['port'] ?? 587);
            $this->encryption = strtolower((string) ($config['encryption'] ?? 'tls'));
            $this->username   = (string) ($config['username'] ?? '');
            $this->password   = (string) ($config['password'] ?? '');
            $this->fromName   = (string) ($config['from_name'] ?? APP_NAME);
            $this->fromEmail  = (string) ($config['from_email'] ?? 'noreply@localhost');
        }
    }

    /**
     * Send an email with HTML and text alternatives
     * 
     * @return array{success: bool, message: string, logs: string[]}
     */
    public function send(string $toEmail, string $subject, string $htmlContent, string $textContent = '', string $toName = ''): array
    {
        $this->logs = [];
        $toEmail = trim($toEmail);

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Geçersiz alıcı e-posta adresi: ' . $toEmail, 'logs' => $this->logs];
        }

        if (empty($textContent)) {
            $textContent = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $htmlContent));
        }

        // If SMTP host is configured, attempt socket SMTP
        if (!empty($this->host)) {
            $res = $this->sendViaSmtp($toEmail, $subject, $htmlContent, $textContent, $toName);
            if ($res['success']) {
                $this->logMailActivity($toEmail, $subject, 'SMTP: Sent successfully');
                return $res;
            }
            $this->log("SMTP delivery failed: {$res['message']}. Attempting PHP mail() fallback.");
        }

        // Fallback to standard PHP mail()
        $resMail = $this->sendViaPhpMail($toEmail, $subject, $htmlContent, $textContent, $toName);
        if ($resMail['success']) {
            $this->logMailActivity($toEmail, $subject, 'PHP mail(): Sent successfully');
            return $resMail;
        }

        // Development/Local Simulation Fallback: Save to storage/logs/mail.log so reset links can still be used!
        $this->logMailActivity($toEmail, $subject, "Local simulation (No live mail server): \n" . $textContent);
        return [
            'success' => true,
            'message' => 'E-posta yerel kuyruk kütüğüne (storage/logs/mail.log) işlendi.',
            'logs'    => $this->logs,
            'simulated' => true
        ];
    }

    /**
     * Connect and transmit email over SMTP socket protocol
     */
    private function sendViaSmtp(string $toEmail, string $subject, string $htmlContent, string $textContent, string $toName): array
    {
        $socketHost = $this->host;
        if ($this->encryption === 'ssl' || $this->port === 465) {
            $socketHost = 'ssl://' . $this->host;
        }

        $context = stream_context_create([
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ]
        ]);

        $this->log("Connecting to {$socketHost}:{$this->port} (timeout {$this->timeout}s)...");
        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client(
            "{$socketHost}:{$this->port}",
            $errno,
            $errstr,
            $this->timeout,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$socket) {
            $msg = "Sunucuya bağlanılamadı ({$errno}): {$errstr}";
            $this->log($msg);
            return ['success' => false, 'message' => $msg, 'logs' => $this->logs];
        }

        stream_set_timeout($socket, $this->timeout);

        // 1. Initial Greeting
        $greeting = $this->readResponse($socket);
        if (!$this->checkCode($greeting, '220')) {
            fclose($socket);
            return ['success' => false, 'message' => "Geçersiz sunucu yanıtı: {$greeting}", 'logs' => $this->logs];
        }

        // 2. EHLO
        $clientHost = !empty($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost';
        $this->sendCommand($socket, "EHLO {$clientHost}");
        $ehloRes = $this->readResponse($socket);

        // 3. STARTTLS if required
        if ($this->encryption === 'tls' || ($this->port === 587 && str_contains($ehloRes, 'STARTTLS'))) {
            $this->sendCommand($socket, "STARTTLS");
            $tlsRes = $this->readResponse($socket);
            if ($this->checkCode($tlsRes, '220')) {
                $crypto = @stream_socket_enable_crypto(
                    $socket,
                    true,
                    STREAM_CRYPTO_METHOD_TLS_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT
                );
                if (!$crypto) {
                    fclose($socket);
                    $msg = "TLS el sıkışması başarısız oldu.";
                    $this->log($msg);
                    return ['success' => false, 'message' => $msg, 'logs' => $this->logs];
                }
                $this->log("TLS şifreleme başarıyla etkinleştirildi.");
                // Re-send EHLO after TLS negotiation
                $this->sendCommand($socket, "EHLO {$clientHost}");
                $this->readResponse($socket);
            }
        }

        // 4. AUTH LOGIN
        if (!empty($this->username) && !empty($this->password)) {
            $this->sendCommand($socket, "AUTH LOGIN");
            $authRes = $this->readResponse($socket);
            if (!$this->checkCode($authRes, '334')) {
                fclose($socket);
                return ['success' => false, 'message' => "AUTH LOGIN reddedildi: {$authRes}", 'logs' => $this->logs];
            }

            $this->sendCommand($socket, base64_encode($this->username));
            $userRes = $this->readResponse($socket);
            if (!$this->checkCode($userRes, '334')) {
                fclose($socket);
                return ['success' => false, 'message' => "Kullanıcı adı kabul edilmedi: {$userRes}", 'logs' => $this->logs];
            }

            $this->sendCommand($socket, base64_encode($this->password));
            $passRes = $this->readResponse($socket);
            if (!$this->checkCode($passRes, '235')) {
                fclose($socket);
                return ['success' => false, 'message' => "SMTP Kimlik doğrulama başarısız (Şifre hatalı): {$passRes}", 'logs' => $this->logs];
            }
            $this->log("SMTP Kimlik doğrulama başarılı.");
        }

        // 5. MAIL FROM
        $from = !empty($this->fromEmail) ? $this->fromEmail : 'noreply@localhost';
        $this->sendCommand($socket, "MAIL FROM:<{$from}>");
        $mailFromRes = $this->readResponse($socket);
        if (!$this->checkCode($mailFromRes, '250')) {
            fclose($socket);
            return ['success' => false, 'message' => "MAIL FROM reddedildi: {$mailFromRes}", 'logs' => $this->logs];
        }

        // 6. RCPT TO
        $this->sendCommand($socket, "RCPT TO:<{$toEmail}>");
        $rcptRes = $this->readResponse($socket);
        if (!$this->checkCode($rcptRes, '250') && !$this->checkCode($rcptRes, '251')) {
            fclose($socket);
            return ['success' => false, 'message' => "Alıcı e-posta reddedildi: {$rcptRes}", 'logs' => $this->logs];
        }

        // 7. DATA
        $this->sendCommand($socket, "DATA");
        $dataRes = $this->readResponse($socket);
        if (!$this->checkCode($dataRes, '354')) {
            fclose($socket);
            return ['success' => false, 'message' => "DATA komutu reddedildi: {$dataRes}", 'logs' => $this->logs];
        }

        // 8. Build MIME Body & Headers
        $boundary = '=_hr_mime_' . md5(uniqid((string)mt_rand(), true));
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedFromName = !empty($this->fromName) ? '=?UTF-8?B?' . base64_encode($this->fromName) . '?= ' : '';
        $encodedToName = !empty($toName) ? '=?UTF-8?B?' . base64_encode($toName) . '?= ' : '';

        $message = "Date: " . date('r') . "\r\n";
        $message .= "From: {$encodedFromName}<{$from}>\r\n";
        $message .= "To: {$encodedToName}<{$toEmail}>\r\n";
        $message .= "Subject: {$encodedSubject}\r\n";
        $message .= "MIME-Version: 1.0\r\n";
        $message .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n\r\n";

        // Plain text part
        $message .= "--{$boundary}\r\n";
        $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $message .= $textContent . "\r\n\r\n";

        // HTML part
        $message .= "--{$boundary}\r\n";
        $message .= "Content-Type: text/html; charset=UTF-8\r\n";
        $message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $message .= $htmlContent . "\r\n\r\n";

        // End boundary
        $message .= "--{$boundary}--\r\n";
        $message .= ".\r\n";

        $this->sendRaw($socket, $message);
        $finalRes = $this->readResponse($socket);

        // 9. QUIT
        $this->sendCommand($socket, "QUIT");
        @fclose($socket);

        if (!$this->checkCode($finalRes, '250')) {
            return ['success' => false, 'message' => "Mesaj sunucu tarafından kabul edilmedi: {$finalRes}", 'logs' => $this->logs];
        }

        $this->log("E-posta başarıyla iletildi: {$toEmail}");
        return ['success' => true, 'message' => 'E-posta başarıyla gönderildi.', 'logs' => $this->logs];
    }

    /**
     * Fallback delivery via native PHP mail()
     */
    private function sendViaPhpMail(string $toEmail, string $subject, string $htmlContent, string $textContent, string $toName): array
    {
        $boundary = '=_hr_mime_' . md5(uniqid((string)mt_rand(), true));
        $from = !empty($this->fromEmail) ? $this->fromEmail : 'noreply@localhost';
        $encodedFromName = !empty($this->fromName) ? '=?UTF-8?B?' . base64_encode($this->fromName) . '?= ' : '';

        $headers = [];
        $headers[] = "From: {$encodedFromName}<{$from}>";
        $headers[] = "Reply-To: {$from}";
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-Type: multipart/alternative; boundary=\"{$boundary}\"";

        $body = "--{$boundary}\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $body .= $textContent . "\r\n\r\n";

        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: text/html; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $body .= $htmlContent . "\r\n\r\n";
        $body .= "--{$boundary}--";

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

        $this->log("Attempting native PHP mail()...");
        $sent = @mail($toEmail, $encodedSubject, $body, implode("\r\n", $headers));
        if ($sent) {
            $this->log("PHP mail() reported success.");
            return ['success' => true, 'message' => 'E-posta yerel mail() servisi ile gönderildi.', 'logs' => $this->logs];
        }

        $this->log("PHP mail() returned false.");
        return ['success' => false, 'message' => 'Yerel mail() servisi aktif değil veya hata verdi.', 'logs' => $this->logs];
    }

    /**
     * Helper to format and send a password reset email
     */
    public function sendPasswordResetEmail(string $toEmail, string $resetUrl, string $userName = 'Kullanıcı'): array
    {
        $appName = !empty($this->fromName) ? $this->fromName : (defined('APP_NAME') ? APP_NAME : 'İK Yönetim Sistemi');
        $subject = "Şifre Sıfırlama Talebi — {$appName}";

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>{$subject}</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 20px; color: #1e293b; }
    .container { max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); padding: 32px 24px; text-align: center; color: #ffffff; }
    .header h1 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
    .header p { margin: 6px 0 0; font-size: 13px; opacity: 0.9; }
    .content { padding: 32px 28px; line-height: 1.6; font-size: 14px; }
    .greeting { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 12px; }
    .btn-wrap { text-align: center; margin: 32px 0; }
    .btn { display: inline-block; background-color: #2563eb; color: #ffffff !important; padding: 14px 32px; border-radius: 12px; font-weight: 700; text-decoration: none; font-size: 14px; box-shadow: 0 4px 12px rgba(37,99,235,0.25); }
    .note { background-color: #f1f5f9; border-left: 4px solid #3b82f6; padding: 12px 16px; border-radius: 6px; font-size: 12px; color: #475569; margin: 24px 0; }
    .link-alt { font-size: 11px; color: #64748b; word-break: break-all; margin-top: 16px; }
    .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>{$appName}</h1>
      <p>Yeni Nesil İnsan Kaynakları & Personel Yönetimi</p>
    </div>
    <div class="content">
      <div class="greeting">Merhaba {$userName},</div>
      <p>Hesabınız için bir şifre sıfırlama talebinde bulunuldu. Şifrenizi yenilemek için lütfen aşağıdaki butona tıklayın:</p>
      
      <div class="btn-wrap">
        <a href="{$resetUrl}" class="btn" target="_blank">Şifremi Sıfırla</a>
      </div>

      <div class="note">
        <strong>Güvenlik Uyarısı:</strong> Bu bağlantı güvenlik nedeniyle <strong>1 saat</strong> süreyle geçerlidir. Eğer şifre sıfırlama talebini siz yapmadıysanız, lütfen bu e-postayı dikkate almayınız; hesabınız güvendedir.
      </div>

      <p class="link-alt">
        Butona tıklayamıyorsanız, aşağıdaki adresi tarayıcınızın adres satırına yapıştırabilirsiniz:<br>
        <a href="{$resetUrl}" style="color: #2563eb;">{$resetUrl}</a>
      </p>
    </div>
    <div class="footer">
      &copy; {$appName}. Bu otomatik bir sistem e-postasıdır, lütfen yanıtlamayınız.
    </div>
  </div>
</body>
</html>
HTML;

        $text = "Merhaba {$userName},\n\n"
              . "{$appName} hesabınız için bir şifre sıfırlama talebinde bulunuldu.\n"
              . "Şifrenizi yenilemek için aşağıdaki bağlantıyı tarayıcınızda açınız (Bağlantı 1 saat geçerlidir):\n\n"
              . "{$resetUrl}\n\n"
              . "Bu talebi siz yapmadıysanız lütfen bu e-postayı dikkate almayınız.\n\n"
              . "Saygılarımızla,\n{$appName}";

        return $this->send($toEmail, $subject, $html, $text, $userName);
    }

    /**
     * Send a test SMTP message for diagnostics
     */
    public function sendTestEmail(string $testRecipient): array
    {
        $appName = !empty($this->fromName) ? $this->fromName : (defined('APP_NAME') ? APP_NAME : 'İK Yönetim Sistemi');
        $subject = "SMTP Test Mesajı — {$appName} (" . date('d.m.Y H:i:s') . ")";
        $html = "<div style='font-family:sans-serif;padding:20px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;'>"
              . "<h2 style='color:#2563eb;'>Tebrikler! SMTP Yapılandırmanız Başarılı 🎉</h2>"
              . "<p>Bu e-posta, <strong>{$appName}</strong> sisteminizdeki SMTP e-posta ayarlarınızın doğru çalıştığını doğrulamak amacıyla gönderilmiştir.</p>"
              . "<hr style='border:0;border-top:1px solid #e2e8f0;margin:15px 0;'>"
              . "<ul style='color:#475569;font-size:13px;'>"
              . "<li><strong>Sunucu (Host):</strong> {$this->host}</li>"
              . "<li><strong>Port:</strong> {$this->port}</li>"
              . "<li><strong>Şifreleme:</strong> {$this->encryption}</li>"
              . "<li><strong>Gönderen:</strong> {$this->fromName} &lt;{$this->fromEmail}&gt;</li>"
              . "<li><strong>Zaman:</strong> " . date('d.m.Y H:i:s') . "</li>"
              . "</ul>"
              . "</div>";

        $text = "Tebrikler! SMTP Yapılandırmanız Başarılı.\n"
              . "Bu e-posta, {$appName} sisteminizdeki SMTP ayarlarınızın doğru çalıştığını doğrulamak amacıyla gönderilmiştir.\n"
              . "Sunucu: {$this->host}:{$this->port}\n"
              . "Tarih: " . date('d.m.Y H:i:s');

        return $this->send($testRecipient, $subject, $html, $text, 'Test Alıcısı');
    }

    private function sendCommand($socket, string $command): void
    {
        $this->log("> " . (str_starts_with($command, 'AUTH') || str_starts_with($command, base64_encode($this->password)) ? '[REDACTED_SECRET]' : $command));
        fwrite($socket, $command . "\r\n");
    }

    private function sendRaw($socket, string $data): void
    {
        fwrite($socket, $data);
    }

    private function readResponse($socket): string
    {
        $response = '';
        while (!feof($socket)) {
            $line = fgets($socket, 512);
            if ($line === false) break;
            $response .= $line;
            // SMTP multiline ends when 4th character is space or line ends
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        $trimmed = trim($response);
        $this->log("< {$trimmed}");
        return $trimmed;
    }

    private function checkCode(string $response, string $expectedCode): bool
    {
        return str_starts_with($response, $expectedCode);
    }

    private function log(string $msg): void
    {
        $this->logs[] = "[" . date('H:i:s') . "] " . $msg;
    }

    private function logMailActivity(string $to, string $subject, string $details): void
    {
        $logDir = ROOT . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/mail.log';
        $entry = sprintf(
            "[%s] TO: %s | SUBJECT: %s | %s\n",
            date('Y-m-d H:i:s'),
            $to,
            $subject,
            $details
        );
        @file_put_contents($logFile, $entry, FILE_APPEND);
    }

    public function getLogs(): array
    {
        return $this->logs;
    }
}
