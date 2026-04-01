<?php

namespace App\Policies;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlanPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any plans.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the plan.
     * All team members can view all plans.
     */
    public function view(User $user, Plan $plan): bool
    {
        return true; // Team-based: all members can view all plans
    }

    /**
     * Determine whether the user can create plans.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the plan.
     */
    public function update(User $user, Plan $plan): bool
    {
        return $user->isAdmin() || $plan->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the plan.
     */
    public function delete(User $user, Plan $plan): bool
    {
        return $user->isAdmin() || $plan->user_id === $user->id;
    }
}
