<?php

namespace App\Policies;

use App\Models\Content;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any contents.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both roles can view contents (their own or all for admin)
    }

    /**
     * Determine whether the user can view the content.
     * All team members can view all content.
     */
    public function view(User $user, Content $content): bool
    {
        return true; // All team members can view all content
    }

    /**
     * Determine whether the user can create contents.
     */
    public function create(User $user): bool
    {
        return true; // Both roles can create contents
    }

    /**
     * Determine whether the user can update the content.
     */
    public function update(User $user, Content $content): bool
    {
        return $user->isAdmin() || $content->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the content.
     */
    public function delete(User $user, Content $content): bool
    {
        return $user->isAdmin() || $content->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the content.
     */
    public function restore(User $user, Content $content): bool
    {
        return $user->isAdmin() || $content->user_id === $user->id;
    }

    /**
     * Determine whether the user can permanently delete the content.
     */
    public function forceDelete(User $user, Content $content): bool
    {
        return $user->isAdmin();
    }
}
