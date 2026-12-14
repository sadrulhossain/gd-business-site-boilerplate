<?php

namespace App\Models;

use App\Models\Concerns\HasSecondLanguage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** A link of the public site's menu: shown in the header (is_visible) and/or the footer's important links (show_in_footer). */
#[Fillable(['label', 'label_2nd', 'target', 'url', 'sort_order', 'is_visible', 'show_in_footer'])]
class NavItem extends Model
{
    use HasSecondLanguage;

    /** What a menu item can point to: Home, a home-page section or its page, the blog, the contact page or a custom link. */
    public const TARGETS = ['home', 'about', 'services', 'pricing', 'blog', 'testimonials', 'gallery', 'faq', 'team', 'contact', 'custom'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['sort_order' => 'integer', 'is_visible' => 'boolean', 'show_in_footer' => 'boolean'];
    }
}
