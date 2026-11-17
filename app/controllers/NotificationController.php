<?php
/**
 * Notification Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Notification.php';

class NotificationController extends Controller
{
    public function index(): void
    {
        $notifModel = new Notification();
        $notifications = $notifModel->getForUser(Auth::id());

        $this->view('notifications.index', [
            'pageTitle'     => __('general.notifications'),
            'notifications' => $notifications,
        ]);
    }

    public function markRead(string $id): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $notifModel = new Notification();
        $notifModel->markAsRead((int) $id, Auth::id());

        back();
    }

    public function markAllRead(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $notifModel = new Notification();
        $notifModel->markAllRead(Auth::id());

        back();
    }
}
