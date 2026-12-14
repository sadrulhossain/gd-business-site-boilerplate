<?php

namespace Database\Seeders;

use App\Models\NavItem;

class NavItemsModuleSeeder extends ModuleSeeder
{
    /** [target, label, label_2nd]: the default menu, in order. Items of hidden sections stay out of the site until the section is shown. */
    private const DEFAULTS = [
        ['home', 'Home', 'হোম'],
        ['about', 'About', 'পরিচিতি'],
        ['services', 'Services', 'সেবা'],
        ['pricing', 'Pricing', 'মূল্য'],
        ['blog', 'Blog', 'ব্লগ'],
        ['testimonials', 'Reviews', 'রিভিউ'],
        ['gallery', 'Gallery', 'গ্যালারি'],
        ['faq', 'FAQ', 'প্রশ্নোত্তর'],
        ['team', 'Team', 'টিম'],
        ['contact', 'Contact', 'যোগাযোগ'],
    ];

    protected function permissions(): array
    {
        return ['nav.view', 'nav.create', 'nav.update', 'nav.delete'];
    }

    protected function menus(): array
    {
        return [
            ['title' => 'Content', 'sort' => 20, 'children' => [
                ['title' => 'Site menu', 'permission' => 'nav.view', 'path' => '/nav', 'icon' => 'menu', 'sort' => 5],
            ]],
        ];
    }

    protected function grants(): array
    {
        return ['admin' => $this->permissions()];
    }

    public function run(): void
    {
        parent::run();

        // firstOrCreate: re-seeding never overwrites what an admin edited.
        foreach (self::DEFAULTS as $i => [$target, $label, $label2]) {
            NavItem::query()->firstOrCreate(['target' => $target], [
                'label' => $label,
                'label_2nd' => $label2,
                'sort_order' => ($i + 1) * 10,
                'is_visible' => true,
                'show_in_footer' => true,
            ]);
        }
    }
}
