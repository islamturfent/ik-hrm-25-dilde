<?php
/**
 * Announcements Controller
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/Announcement.php';
require_once ROOT . '/app/models/AnnouncementCategory.php';

class AnnouncementController extends Controller
{
    /**
     * Map color name to Tailwind CSS badge classes (Light & Dark mode).
     */
    public static function colorClasses(string $color): string
    {
        return match ($color) {
            'purple'          => 'bg-purple-50 text-purple-700 dark:bg-purple-950/50 dark:text-purple-300 border-purple-200 dark:border-purple-800',
            'amber', 'yellow' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border-amber-200 dark:border-amber-800',
            'rose', 'red'     => 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300 border-rose-200 dark:border-rose-800',
            'emerald', 'green'=> 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
            'sky', 'cyan'     => 'bg-sky-50 text-sky-700 dark:bg-sky-950/50 dark:text-sky-300 border-sky-200 dark:border-sky-800',
            'indigo'          => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800',
            'slate', 'gray'   => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700',
            default           => 'bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 border-blue-200 dark:border-blue-800',
        };
    }

    public function index(): void
    {
        $announcementModel = new Announcement();
        $categoryModel = new AnnouncementCategory();

        $categoryList = $categoryModel->allForCompany();
        $counts = $categoryModel->getCounts();

        // Build categories map for easy lookup in views
        $categories = [];
        foreach ($categoryList as $c) {
            $slug = $c['slug'];
            $categories[$slug] = [
                'id'    => (int) $c['id'],
                'slug'  => $slug,
                'name'  => $c['name'],
                'label' => $c['name'],
                'color' => $c['color'] ?? 'blue',
                'badge' => self::colorClasses($c['color'] ?? 'blue'),
                'count' => $counts[$slug] ?? 0,
            ];
        }

        $category = $_GET['category'] ?? null;
        $conditions = [];
        if ($category && isset($categories[$category])) {
            $conditions['category'] = $category;
        }

        $announcements = $announcementModel->allWithAuthor($conditions);

        $this->view('announcements.index', [
            'pageTitle'     => __('announcements.title'),
            'announcements' => $announcements,
            'category'      => $category,
            'categories'    => $categories,
            'categoryList'  => $categoryList,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category = trim($_POST['category'] ?? 'general');
        $isPinned = !empty($_POST['is_pinned']) ? 1 : 0;

        if (empty($title) || empty($content)) {
            $this->flash('error', __('announcements.title_content_required'));
            redirect('announcements');
            return;
        }

        $announcementModel = new Announcement();
        $announcementModel->create([
            'user_id'      => Auth::id(),
            'title'        => $title,
            'content'      => $content,
            'category'     => $category,
            'is_pinned'    => $isPinned,
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        $this->flash('success', __('announcements.published_success'));
        redirect('announcements');
    }

    public function delete(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $announcementModel = new Announcement();
        $announcementModel->delete((int) $id);

        $this->flash('success', __('announcements.deleted_success'));
        redirect('announcements');
    }

    public function storeCategory(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? 'blue');

        if ($name === '') {
            $this->flash('error', __('announcements.category_name_required'));
            redirect('announcements');
            return;
        }

        // Generate clean unique slug
        $slug = function_exists('slugify') ? slugify($name) : strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        if ($slug === '') {
            $slug = 'cat-' . substr(md5($name . time()), 0, 6);
        }

        $categoryModel = new AnnouncementCategory();
        $companyId = Auth::companyId();

        // Check if slug exists in company
        $existing = $categoryModel->first(['company_id' => $companyId, 'slug' => $slug]);
        if ($existing) {
            $slug .= '-' . rand(10, 99);
        }

        $categoryModel->create([
            'company_id' => $companyId,
            'name'       => $name,
            'slug'       => $slug,
            'color'      => $color,
        ]);

        $this->flash('success', __('announcements.category_created'));
        redirect('announcements');
    }

    public function updateCategory(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $categoryModel = new AnnouncementCategory();
        $cat = $categoryModel->find((int)$id);
        if (!$cat) {
            $this->flash('error', __('general.not_found'));
            redirect('announcements');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? 'blue');

        if ($name === '') {
            $this->flash('error', __('announcements.category_name_required'));
            redirect('announcements');
            return;
        }

        $categoryModel->update((int)$id, [
            'name'  => $name,
            'color' => $color,
        ]);

        $this->flash('success', __('announcements.category_updated'));
        redirect('announcements');
    }

    public function deleteCategory(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $categoryModel = new AnnouncementCategory();
        $cat = $categoryModel->find((int)$id);
        if (!$cat) {
            $this->flash('error', __('general.not_found'));
            redirect('announcements');
            return;
        }

        // Check if there are other categories left
        $allCats = $categoryModel->all(['company_id' => Auth::companyId()]);
        if (count($allCats) <= 1) {
            $this->flash('error', __('announcements.cannot_delete_last_category'));
            redirect('announcements');
            return;
        }

        // Find a fallback category slug that is not the one being deleted
        $fallbackSlug = 'general';
        foreach ($allCats as $other) {
            if ($other['id'] != $cat['id']) {
                $fallbackSlug = $other['slug'];
                break;
            }
        }

        // Reassign any announcements with this category to the fallback category
        $categoryModel->query(
            "UPDATE announcements SET category = ? WHERE company_id = ? AND category = ?",
            [$fallbackSlug, Auth::companyId(), $cat['slug']]
        );

        $categoryModel->delete((int)$id);

        $this->flash('success', __('announcements.category_deleted'));
        redirect('announcements');
    }
}
