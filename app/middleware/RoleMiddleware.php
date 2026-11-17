<?php
/**
 * Role Middleware
 * Usage: configure required role in the constructor or subclass.
 * Example in routes: ['AuthMiddleware', 'RoleMiddleware:hr_manager']
 *
 * This is a flexible role guard — extend it per-route via constructor param.
 */
class RoleMiddleware
{
    private string $required;

    public function __construct(string $required = 'company_admin')
    {
        $this->required = $required;
    }

    public function handle(): void
    {
        if (!Auth::hasRole($this->required)) {
            http_response_code(403);
            $file = ROOT . '/views/errors/403.php';
            if (file_exists($file)) require $file;
            else echo '<h1>403 Forbidden</h1><p>You do not have permission to access this page.</p>';
            exit;
        }
    }
}
