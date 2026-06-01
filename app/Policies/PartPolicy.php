<?php

namespace App\Policies;

use App\Models\Part;
use App\Models\User;

class PartPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Part $part): bool
    {
        if ($part->status === 'published') {
            return true;
        }

        return $user->hasRole(['admin', 'reviewer', 'vendor']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'reviewer', 'vendor']);
    }

    public function update(User $user, Part $part): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }
        // Reviewer can update any part (e.g. from feedback); changes go to admin for approval
        if ($user->hasRole('reviewer')) {
            return true;
        }
        return $user->hasRole('vendor') && $part->created_by === $user->id;
    }

    public function delete(User $user, Part $part): bool
    {
        // Only admin can delete parts; reviewer cannot delete existing parts
        return $user->hasRole('admin');
    }

    public function submit(User $user, Part $part): bool
    {
        if ($user->hasRole('admin')) {
            return false;
        }

        return $user->hasAnyRole(['reviewer', 'vendor']) && 
               $part->created_by === $user->id && 
               $part->status === 'draft';
    }
}

