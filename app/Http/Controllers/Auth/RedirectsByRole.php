<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Models\User;

trait RedirectsByRole
{
    protected function homeFor(User $user): string
    {
        return match ($user->peran) {
            Role::Admin  => route('admin.dashboard'),
            Role::Seller => route('seller.products.index'),
            default      => route('catalog.index'),
        };
    }
}