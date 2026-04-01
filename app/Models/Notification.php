<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    use HasFactory;

    // Notification types
    const TYPE_MENTION = 'mention';
    const TYPE_ASSIGNMENT = 'assignment';
    const TYPE_STATUS_CHANGE = 'status_change';
    const TYPE_COMMENT = 'comment';

    protected $fillable = [
        'user_id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'actor_id',
        'message',
        'data',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * The user who receives this notification
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The user who triggered this notification
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * The notifiable entity (Content, Plan, etc.)
     */
    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope: Unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope: Mentions only
     */
    public function scopeMentions($query)
    {
        return $query->where('type', self::TYPE_MENTION);
    }

    /**
     * Scope: Assignments only
     */
    public function scopeAssignments($query)
    {
        return $query->where('type', self::TYPE_ASSIGNMENT);
    }

    /**
     * Mark as read
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Create a notification for content assignment
     */
    public static function notifyAssignment(Content $content, User $actor): void
    {
        if (!$content->executor_id || $content->executor_id === $actor->id) {
            return;
        }

        self::create([
            'user_id' => $content->executor_id,
            'type' => self::TYPE_ASSIGNMENT,
            'notifiable_type' => Content::class,
            'notifiable_id' => $content->id,
            'actor_id' => $actor->id,
            'message' => "{$actor->name} assigned you to content: {$content->title}",
            'data' => [
                'content_id' => $content->id,
                'content_title' => $content->title,
            ],
        ]);
    }

    /**
     * Create a notification for status change
     */
    public static function notifyStatusChange(Content $content, User $actor, string $oldStatus, string $newStatus): void
    {
        // Notify the content owner if they're not the one who changed it
        if ($content->user_id !== $actor->id) {
            self::create([
                'user_id' => $content->user_id,
                'type' => self::TYPE_STATUS_CHANGE,
                'notifiable_type' => Content::class,
                'notifiable_id' => $content->id,
                'actor_id' => $actor->id,
                'message' => "{$actor->name} changed status of '{$content->title}' from {$oldStatus} to {$newStatus}",
                'data' => [
                    'content_id' => $content->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
            ]);
        }

        // Also notify executor if different from owner and actor
        if ($content->executor_id && $content->executor_id !== $actor->id && $content->executor_id !== $content->user_id) {
            self::create([
                'user_id' => $content->executor_id,
                'type' => self::TYPE_STATUS_CHANGE,
                'notifiable_type' => Content::class,
                'notifiable_id' => $content->id,
                'actor_id' => $actor->id,
                'message' => "{$actor->name} changed status of '{$content->title}' from {$oldStatus} to {$newStatus}",
                'data' => [
                    'content_id' => $content->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
            ]);
        }
    }
}
