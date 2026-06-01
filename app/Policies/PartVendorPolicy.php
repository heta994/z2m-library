<?php

namespace App\Policies;

use App\Models\PartVendor;
use App\Models\User;

class PartVendorPolicy
{
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'vendor']);
    }

    public function update(User $user, PartVendor $partVendor): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, PartVendor $partVendor): bool
    {
        return $user->hasRole('admin');
    }
}

