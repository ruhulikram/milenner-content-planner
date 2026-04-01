<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Plan extends Model
{
    protected $fillable = [
        'user_id',
        'plan_type',
        'title',
        'description',
        'start_date',
        'end_date',
        'goals',
    ];

    protected $casts = [
        'goals' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Plan type options
     */
    public const PLAN_TYPES = [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
        'yearly' => 'Yearly',
    ];

    /**
     * Get the owner of the plan
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get contents in this plan
     */
    public function contents(): BelongsToMany
    {
        return $this->belongsToMany(Content::class, 'content_plan');
    }

    /**
     * Scope by plan type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('plan_type', $type);
    }

    /**
     * Scope by user
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
