<?php
/**
 * Base Controller
 * All controllers extend this class.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Controller
{
    /** Which layout file to wrap the view in (override in child controllers) */
    protected string $layout = 'app';

    /**
     * Render a view inside the current layout.
     *
     * @param string $view  Dot-notation path relative to /views/ (e.g. 'employees.index')
     * @param array  $data  Variables extracted into the view scope
     */
    protected function view(string $view, array $data = []): void
    {
        // Make data available as individual variables
        extract($data, EXTR_SKIP);

        // Render the view into a string buffer
        $viewFile = ROOT . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            $this->abort(500, "View not found: {$view}");
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render layout (which echoes $content)
        $layoutFile = ROOT . '/views/layouts/' . $this->layout . '.php';
        if (!file_exists($layoutFile)) {
            echo $content; // Fallback: no layout
            return;
        }

        require $layoutFile;
    }

    /** Send an HTTP redirect */
    protected function redirect(string $path): void
    {
        $base = rtrim(APP_URL, '/');
        // If $path is already a full URL, use it directly
        if (str_starts_with($path, 'http')) {
            header('Location: ' . $path);
        } else {
            header('Location: ' . $base . '/' . ltrim($path, '/'));
        }
        exit;
    }

    /** Send a JSON response and exit */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /** Store a flash message in the session */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type][] = $message;
    }

    /** Get and clear all flash messages of a given type */
    public static function getFlash(string $type): array
    {
        $messages = $_SESSION['flash'][$type] ?? [];
        unset($_SESSION['flash'][$type]);
        return $messages;
    }

    /** Return the first flash message of a type (clears it) */
    public static function firstFlash(string $type): ?string
    {
        $messages = self::getFlash($type);
        return $messages[0] ?? null;
    }

    /** Abort with an error page */
    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $errorFile = ROOT . '/views/errors/' . $code . '.php';
        if (file_exists($errorFile)) {
            require $errorFile;
        } else {
            echo "<h1>Error {$code}</h1><p>" . htmlspecialchars($message) . '</p>';
        }
        exit;
    }

    /** Get sanitised POST value */
    protected function input(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /** Get sanitised GET value */
    protected function query(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /** Get all POST data (trimmed) */
    protected function allInput(): array
    {
        return array_map(fn($v) => is_string($v) ? trim($v) : $v, $_POST);
    }

    /** Check if this is an AJAX/fetch request */
    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }
}
