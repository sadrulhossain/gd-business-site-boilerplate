<?php

use App\Models\Menu;
use App\Models\NavItem;
use Database\Seeders\NavItemsModuleSeeder;

beforeEach(fn () => $this->seed(NavItemsModuleSeeder::class));

it('requires authentication and nav.view for the admin list', function () {
    $this->getJson('/api/v1/nav-items')->assertUnauthorized();

    actingAsRole('nobody');
    $this->getJson('/api/v1/nav-items')->assertForbidden();
});

it('seeds the default menu once and never overwrites an edit', function () {
    expect(NavItem::count())->toBe(10);
    NavItem::where('target', 'about')->update(['label' => 'Who we are']);

    $this->seed(NavItemsModuleSeeder::class);

    expect(NavItem::count())->toBe(10)
        ->and(NavItem::where('target', 'about')->value('label'))->toBe('Who we are')
        ->and(Menu::where('permission_name', 'nav.view')->count())->toBe(1);
});

it('serves items shown in the header or the footer, in order, to anonymous visitors', function () {
    NavItem::query()->delete();
    NavItem::create(['label' => 'B', 'target' => 'faq', 'sort_order' => 2]);
    NavItem::create(['label' => 'A', 'target' => 'about', 'sort_order' => 1, 'show_in_footer' => false]);
    NavItem::create(['label' => 'Footer only', 'target' => 'team', 'sort_order' => 3, 'is_visible' => false]);
    NavItem::create(['label' => 'Nowhere', 'target' => 'gallery', 'is_visible' => false, 'show_in_footer' => false]);

    $this->getJson('/api/v1/public/nav')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.label', 'A')
        ->assertJsonPath('data.2.show_in_footer', true)
        ->assertJsonPath('data.2.is_visible', false);
});

it('creates a bilingual item and a custom link', function () {
    actingAsRole('editor', ['nav.create']);

    $this->postJson('/api/v1/nav-items', ['label' => 'Privacy', 'label_2nd' => 'গোপনীয়তা', 'target' => 'custom', 'url' => '/privacy', 'show_in_footer' => false])
        ->assertCreated()
        ->assertJsonPath('data.label_2nd', 'গোপনীয়তা')
        ->assertJsonPath('data.is_visible', true)
        ->assertJsonPath('data.show_in_footer', false);
});

it('updates and deletes an item', function () {
    $item = NavItem::where('target', 'faq')->first();
    actingAsRole('editor', ['nav.update', 'nav.delete']);

    $this->patchJson("/api/v1/nav-items/{$item->id}", ['label' => 'Questions', 'is_visible' => false])->assertOk()->assertJsonPath('data.label', 'Questions');
    expect($item->refresh()->is_visible)->toBeFalse();

    $this->deleteJson("/api/v1/nav-items/{$item->id}")->assertNoContent();
    expect(NavItem::where('target', 'faq')->exists())->toBeFalse();
});

it('forbids writes without the matching permission', function () {
    $item = NavItem::first();
    actingAsRole('viewer', ['nav.view']);

    $this->postJson('/api/v1/nav-items', ['label' => 'x', 'target' => 'home'])->assertForbidden();
    $this->patchJson("/api/v1/nav-items/{$item->id}", ['label' => 'x'])->assertForbidden();
    $this->deleteJson("/api/v1/nav-items/{$item->id}")->assertForbidden();
});

it('validates the target and requires a link for a custom item', function () {
    actingAsRole('editor', ['nav.create']);

    $bad = $this->postJson('/api/v1/nav-items', ['label' => 'x', 'target' => 'nowhere'])->assertStatus(422);
    expect(array_keys($bad->json('error.details')))->toEqual(['target']);

    $custom = $this->postJson('/api/v1/nav-items', ['label' => 'x', 'target' => 'custom'])->assertStatus(422);
    expect(array_keys($custom->json('error.details')))->toEqual(['url']);
});
