<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'content_body',
        'platform',
        'format',   
        'status',
        'priority',
        'scheduled_at',
        'published_at',
        'tags',
        'metadata',
        'order',
        'source_image_url',
        'source_image_file',
        'caption',
        'executor_id',
        'note',
    ];

    protected $casts = [
        'tags' => 'array',
        'metadata' => 'array',
        'platform' => 'array',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * Format options
     */
    public const FORMATS = [
        'feed' => 'FEED',
        'feed_slide' => 'Feed Slide',
        'carousel' => 'Carousel',
        'repost_title' => 'Repost Title',
        'medpart' => 'Medpart',
        'instastory' => 'Instastory',
        'specific_design' => 'Specific Design',
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'draft' => 'Draft',
        'on_progress' => 'On Progress',
        'review' => 'Review',
        'published' => 'Published',
        'delayed' => 'Delayed',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Platform options
     */
    public const PLATFORMS = [
        'instagram' => 'Instagram',
        'X' => 'X',
        'linkedin' => 'LinkedIn',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
    ];

    /**
     * Priority options
     */
    public const PRIORITIES = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    /**
     * Get the owner of the content
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the executor of the content
     */
    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executor_id');
    }

    /**
     * Get plans this content belongs to
     */
    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'content_plan');
    }

    /**
     * Scope by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope by platform
     */
    public function scopeByPlatform($query, string $platform)
    {
        return $query->where('platform', $platform);
    }

    /**
     * Scope by user
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'yellow',
            'on_progress' => 'blue',
            'review' => 'purple',
            'published' => 'green',
            'delayed' => 'red',
            'cancelled' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get priority badge color
     */
    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'low' => 'gray',
            'medium' => 'blue',
            'high' => 'orange',
            'urgent' => 'red',
            default => 'gray',
        };
    }
}
