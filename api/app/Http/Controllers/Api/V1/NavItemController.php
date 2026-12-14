<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreNavItemRequest;
use App\Http\Requests\Api\V1\UpdateNavItemRequest;
use App\Http\Resources\Api\V1\NavItemResource;
use App\Models\NavItem;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class NavItemController extends Controller
{
    /**
     * List menu items (public)
     *
     * Items shown in the header and/or the footer links, ordered by `sort_order`. No authentication.
     */
    public function publicIndex(): AnonymousResourceCollection
    {
        return NavItemResource::collection(NavItem::query()->where(fn ($q) => $q->where('is_visible', true)->orWhere('show_in_footer', true))->orderBy('sort_order')->orderBy('id')->get());
    }

    /**
     * List menu items
     *
     * All menu items ordered by `sort_order`, hidden ones included.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', NavItem::class);

        return NavItemResource::collection(NavItem::query()->orderBy('sort_order')->orderBy('id')->get());
    }

    /** Show a menu item */
    public function show(NavItem $navItem): NavItemResource
    {
        Gate::authorize('view', $navItem);

        return new NavItemResource($navItem);
    }

    /** Create a menu item */
    public function store(StoreNavItemRequest $request): NavItemResource
    {
        // refresh(): load the DB defaults (sort_order, is_visible) omitted from the request.
        return new NavItemResource(NavItem::query()->create($request->validated())->refresh());
    }

    /**
     * Update a menu item
     *
     * Partial update of the label (both languages), target, link, order and where it shows.
     */
    public function update(UpdateNavItemRequest $request, NavItem $navItem): NavItemResource
    {
        $navItem->update($request->validated());

        return new NavItemResource($navItem);
    }

    /** Delete a menu item */
    public function destroy(NavItem $navItem): Response
    {
        Gate::authorize('delete', $navItem);

        $navItem->delete();

        return response()->noContent();
    }
}
