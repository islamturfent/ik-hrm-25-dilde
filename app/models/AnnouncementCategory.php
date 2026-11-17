<?php
/**
 * AnnouncementCategory Model
 * Developed for HR Management System
 */
class AnnouncementCategory extends Model
{
    protected string $table = 'announcement_categories';

    /**
     * Get all categories for the current company, auto-seeding defaults if empty.
     */
    public function allForCompany(): array
    {
        $companyId = $this->companyId();
        $categories = $this->all(['company_id' => $companyId], 'id ASC');

        if (empty($categories)) {
            $defaults = [
                ['name' => __('announcements.categories.general'),     'slug' => 'general',     'color' => 'blue'],
                ['name' => __('announcements.categories.policy'),      'slug' => 'policy',      'color' => 'purple'],
                ['name' => __('announcements.categories.celebration'), 'slug' => 'celebration', 'color' => 'amber'],
                ['name' => __('emergency.need_help'),                  'slug' => 'urgent',      'color' => 'rose'],
            ];
            foreach ($defaults as $d) {
                $this->create([
                    'company_id' => $companyId,
                    'name'       => $d['name'],
                    'slug'       => $d['slug'],
                    'color'      => $d['color'],
                ]);
            }
            $categories = $this->all(['company_id' => $companyId], 'id ASC');
        }

        return $categories;
    }

    /**
     * Get announcement count for each category of the company.
     */
    public function getCounts(): array
    {
        $rows = $this->query(
            "SELECT category, COUNT(*) as count FROM announcements WHERE company_id = ? GROUP BY category",
            [$this->companyId()]
        );
        $counts = [];
        foreach ($rows as $r) {
            $counts[$r['category']] = (int) $r['count'];
        }
        return $counts;
    }
}
