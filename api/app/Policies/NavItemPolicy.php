<?php

namespace App\Policies;

use App\Models\NavItem;
use App\Models\User;

class NavItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('nav.view');
    }

    public function view(User $user, NavItem $navItem): bool
    {
        return $user->checkPermissionTo('nav.view');
    }

    public function create(User $user): bool
    {
        return $user->checkPermissionTo('nav.create');
    }

    public function update(User $user, NavItem $navItem): bool
    {
        return $user->checkPermissionTo('nav.update');
    }

    public function delete(User $user, NavItem $navItem): bool
    {
        return $user->checkPermissionTo('nav.delete');
    }
}
