<?php
/**
 * Auth Middleware
 * Redirects unauthenticated users to the login page.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::check()) {
            // Save intended URL so we can redirect after login
            $_SESSION['_intended_url'] = $_SERVER['REQUEST_URI'] ?? '';
            redirect('login');
        }

        // Refresh last-activity timestamp
        Auth::refreshActivity();
    }
}
