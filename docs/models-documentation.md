# 📚 Dokumentasi Laravel Models - Content Management System

## Daftar Isi
1. [Pengenalan Eloquent ORM](#1-pengenalan-eloquent-orm)
2. [Model User](#2-model-user)
3. [Model Role](#3-model-role)
4. [Model Content](#4-model-content)
5. [Model Plan](#5-model-plan)
6. [Model Notification](#6-model-notification)
7. [Model ActivityLog](#7-model-activitylog)
8. [Relationship Diagram](#8-relationship-diagram)
9. [Tips & Best Practices](#9-tips--best-practices)

---

## 1. Pengenalan Eloquent ORM

**Eloquent** adalah ORM (Object-Relational Mapping) bawaan Laravel yang memudahkan interaksi dengan database.

### Konsep Dasar:
```php
// Setiap Model = 1 Tabel di Database
// Model User.php = tabel 'users'
// Model Content.php = tabel 'contents'
```

### Properti Penting dalam Model:

| Properti | Fungsi |
|----------|--------|
| `$fillable` | Kolom yang boleh diisi massal (mass assignment) |
| `$hidden` | Kolom yang disembunyikan saat serialisasi JSON |
| `$casts` | Casting tipe data (array, datetime, boolean, dll) |
| `$table` | Nama tabel kustom (jika berbeda dari konvensi) |

---

## 2. Model User

**File:** `app/Models/User.php`  
**Tabel:** `users`

### Struktur Kolom:
```php
protected $fillable = [
    'name',              // Nama user
    'email',             // Email (unik)
    'password',          // Password (hashed)
    'role_id',           // Foreign key ke tabel roles
    'birth_date',        // Tanggal lahir
    'campus',            // Kampus/instansi
    'employment_status', // Status: full_time, intern, dll
    'phone',             // Nomor telepon
    'bio',               // Bio/deskripsi
    'avatar',            // Path foto profil
    'department',        // Departemen
];
```

### Casting:
```php
protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',  // String → Carbon datetime
        'birth_date' => 'date',             // String → Carbon date
        'password' => 'hashed',             // Auto hash password
    ];
}
```

### Relationships:
```php
// Seorang User punya SATU Role (Many-to-One)
public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}

// Seorang User punya BANYAK Content (One-to-Many)
public function contents(): HasMany
{
    return $this->hasMany(Content::class);
}

// Seorang User punya BANYAK Plan (One-to-Many)
public function plans(): HasMany
{
    return $this->hasMany(Plan::class);
}

// Seorang User punya BANYAK Activity Log (One-to-Many)
public function activityLogs(): HasMany
{
    return $this->hasMany(ActivityLog::class);
}
```

### Helper Methods:
```php
// Cek apakah user adalah admin
public function isAdmin(): bool
{
    return $this->role?->slug === 'admin';
}

// Cek apakah user adalah regular user
public function isUser(): bool
{
    return $this->role?->slug === 'user';
}
```

### Cara Menggunakan:
```php
// Mendapatkan user dengan role-nya
$user = User::with('role')->find(1);
echo $user->role->name; // "Admin"

// Mendapatkan semua contents milik user
$contents = $user->contents;

// Cek apakah admin
if ($user->isAdmin()) {
    // akses admin
}
```

---

## 3. Model Role

**File:** `app/Models/Role.php`  
**Tabel:** `roles`

### Struktur:
```php
protected $fillable = [
    'name',        // Nama role: "Admin", "User"
    'slug',        // Slug: "admin", "user"
    'permissions', // Array permissions (JSON)
];

protected $casts = [
    'permissions' => 'array', // JSON → PHP Array
];
```

### Relationships:
```php
// Satu Role punya BANYAK User (One-to-Many)
public function users(): HasMany
{
    return $this->hasMany(User::class);
}
```

### Helper Methods:
```php
public function isAdmin(): bool
{
    return $this->slug === 'admin';
}
```

### Cara Menggunakan:
```php
// Mendapatkan semua user dengan role tertentu
$admins = Role::where('slug', 'admin')->first()->users;

// Cek permissions
$role = Role::find(1);
if (in_array('create_content', $role->permissions)) {
    // boleh buat content
}
```

---

## 4. Model Content

**File:** `app/Models/Content.php`  
**Tabel:** `contents`

### Fitur Khusus:
```php
use SoftDeletes; // Data tidak benar-benar dihapus, hanya ditandai deleted_at
```

### Struktur Kolom:
```php
protected $fillable = [
    'user_id',          // Pembuat content (FK ke users)
    'title',            // Judul content
    'description',      // Deskripsi
    'content_body',     // Isi content
    'platform',         // Platform target (array: instagram, X, dll)
    'format',           // Format: feed, carousel, story, dll
    'status',           // Status: draft, on_progress, published, dll
    'priority',         // Prioritas: low, medium, high, urgent
    'scheduled_at',     // Waktu dijadwalkan
    'published_at',     // Waktu dipublish
    'tags',             // Tags (array)
    'metadata',         // Data tambahan (JSON)
    'order',            // Urutan
    'source_image_url', // URL gambar sumber
    'source_image_file',// File gambar yang diupload
    'caption',          // Caption untuk posting
    'executor_id',      // Pelaksana (FK ke users)
    'note',             // Catatan
];
```

### Casting:
```php
protected $casts = [
    'tags' => 'array',          // JSON → Array
    'metadata' => 'array',      // JSON → Array
    'platform' => 'array',      // JSON → Array (multi-platform)
    'scheduled_at' => 'datetime',
    'published_at' => 'datetime',
];
```

### Constants (Enum-like):
```php
// Format Options
public const FORMATS = [
    'feed' => 'FEED',
    'feed_slide' => 'Feed Slide',
    'carousel' => 'Carousel',
    'repost_title' => 'Repost Title',
    'medpart' => 'Medpart',
    'instastory' => 'Instastory',
    'specific_design' => 'Specific Design',
];

// Status Options
public const STATUSES = [
    'draft' => 'Draft',
    'on_progress' => 'On Progress',
    'review' => 'Review',
    'published' => 'Published',
    'delayed' => 'Delayed',
    'cancelled' => 'Cancelled',
];

// Platform Options
public const PLATFORMS = [
    'instagram' => 'Instagram',
    'X' => 'X',
    'linkedin' => 'LinkedIn',
    'facebook' => 'Facebook',
    'tiktok' => 'TikTok',
    'youtube' => 'YouTube',
];

// Priority Options
public const PRIORITIES = [
    'low' => 'Low',
    'medium' => 'Medium',
    'high' => 'High',
    'urgent' => 'Urgent',
];
```

### Relationships:
```php
// Content milik SATU User (Many-to-One)
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Content punya SATU Executor/Pelaksana
public function executor(): BelongsTo
{
    return $this->belongsTo(User::class, 'executor_id');
}

// Content bisa masuk BANYAK Plan (Many-to-Many)
public function plans(): BelongsToMany
{
    return $this->belongsToMany(Plan::class, 'content_plan');
}
```

### Query Scopes:
```php
// Scope = Filter query yang reusable

// Filter by status
public function scopeByStatus($query, string $status)
{
    return $query->where('status', $status);
}

// Filter by user
public function scopeByUser($query, int $userId)
{
    return $query->where('user_id', $userId);
}

// Cara pakai:
Content::byStatus('published')->get();
Content::byUser(1)->byStatus('draft')->get();
```

### Accessors (Computed Properties):
```php
// Accessor = Property yang dihitung otomatis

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

// Cara pakai:
$content = Content::find(1);
echo $content->status_color; // "yellow" jika status draft
```

### Cara Menggunakan:
```php
// Buat content baru
$content = Content::create([
    'user_id' => auth()->id(),
    'title' => 'Post Instagram',
    'platform' => ['instagram', 'facebook'],
    'status' => 'draft',
    'priority' => 'high',
]);

// Query dengan scope
$publishedContents = Content::byStatus('published')
    ->with(['user', 'executor'])
    ->orderBy('published_at', 'desc')
    ->get();

// Soft delete
$content->delete(); // Tidak benar-benar hapus
$content->restore(); // Kembalikan data
$content->forceDelete(); // Hapus permanen
```

---

## 5. Model Plan

**File:** `app/Models/Plan.php`  
**Tabel:** `plans`

### Struktur:
```php
protected $fillable = [
    'user_id',      // Pembuat plan
    'plan_type',    // Tipe: daily, weekly, monthly, yearly
    'title',        // Judul plan
    'description',  // Deskripsi
    'start_date',   // Tanggal mulai
    'end_date',     // Tanggal selesai
    'goals',        // Goals/target (array)
];

protected $casts = [
    'goals' => 'array',
    'start_date' => 'date',
    'end_date' => 'date',
];
```

### Constants:
```php
public const PLAN_TYPES = [
    'daily' => 'Daily',
    'weekly' => 'Weekly',
    'monthly' => 'Monthly',
    'yearly' => 'Yearly',
];
```

### Relationships:
```php
// Plan milik SATU User
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Plan punya BANYAK Content (Many-to-Many)
public function contents(): BelongsToMany
{
    return $this->belongsToMany(Content::class, 'content_plan');
    // Tabel pivot: content_plan
}
```

### Cara Menggunakan:
```php
// Buat plan dengan goals
$plan = Plan::create([
    'user_id' => auth()->id(),
    'plan_type' => 'weekly',
    'title' => 'Weekly Content Plan',
    'goals' => ['10 posts Instagram', '5 posts LinkedIn'],
    'start_date' => now(),
    'end_date' => now()->addWeek(),
]);

// Attach contents ke plan
$plan->contents()->attach([1, 2, 3]); // content IDs

// Detach content dari plan
$plan->contents()->detach(1);
```

---

## 6. Model Notification

**File:** `app/Models/Notification.php`  
**Tabel:** `notifications`

### Fitur Khusus: Polymorphic Relationship

Notification bisa terhubung ke berbagai model (Content, Plan, dll)

### Constants (Tipe Notifikasi):
```php
const TYPE_MENTION = 'mention';           // Disebutkan
const TYPE_ASSIGNMENT = 'assignment';     // Ditugaskan
const TYPE_STATUS_CHANGE = 'status_change'; // Status berubah
const TYPE_COMMENT = 'comment';           // Komentar
```

### Struktur:
```php
protected $fillable = [
    'user_id',         // Penerima notifikasi
    'type',            // Tipe notifikasi
    'notifiable_type', // Jenis model: App\Models\Content
    'notifiable_id',   // ID model
    'actor_id',        // Siapa yang trigger notifikasi
    'message',         // Pesan notifikasi
    'data',            // Data tambahan (JSON)
    'is_read',         // Sudah dibaca?
    'read_at',         // Waktu dibaca
];

protected $casts = [
    'data' => 'array',
    'is_read' => 'boolean',
    'read_at' => 'datetime',
];
```

### Relationships:
```php
// Penerima notifikasi
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Yang trigger notifikasi
public function actor(): BelongsTo
{
    return $this->belongsTo(User::class, 'actor_id');
}

// Entity yang dinotifikasi (polymorphic)
public function notifiable(): MorphTo
{
    return $this->morphTo();
}
```

### Query Scopes:
```php
// Notifikasi yang belum dibaca
public function scopeUnread($query)
{
    return $query->where('is_read', false);
}

// Filter hanya mention
public function scopeMentions($query)
{
    return $query->where('type', self::TYPE_MENTION);
}

// Filter hanya assignment
public function scopeAssignments($query)
{
    return $query->where('type', self::TYPE_ASSIGNMENT);
}
```

### Static Helper Methods:
```php
// Buat notifikasi assignment
public static function notifyAssignment(Content $content, User $actor): void
{
    if (!$content->executor_id || $content->executor_id === $actor->id) {
        return; // Jangan notif jika assign ke diri sendiri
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

// Buat notifikasi status change
public static function notifyStatusChange(
    Content $content,
    User $actor,
    string $oldStatus,
    string $newStatus
): void
{
    // Notifikasi ke owner dan executor
}
```

### Cara Menggunakan:
```php
// Dapatkan notifikasi unread user
$unread = Notification::where('user_id', auth()->id())
    ->unread()
    ->latest()
    ->get();

// Mark as read
$notification->markAsRead();

// Trigger notifikasi saat assign content
Notification::notifyAssignment($content, auth()->user());
```

---

## 7. Model ActivityLog

**File:** `app/Models/ActivityLog.php`  
**Tabel:** `activity_logs`

### Tujuan:
Mencatat semua aktivitas user di sistem (audit trail)

### Struktur:
```php
protected $fillable = [
    'user_id',    // Siapa yang melakukan
    'action',     // Apa yang dilakukan: create, update, delete
    'model_type', // Model apa: App\Models\Content
    'model_id',   // ID model
    'changes',    // Perubahan apa (JSON)
    'ip_address', // IP address user
];

protected $casts = [
    'changes' => 'array',
];
```

### Relationships:
```php
// User yang melakukan aksi
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Model yang terkait (polymorphic)
public function subject(): MorphTo
{
    return $this->morphTo('model');
}
```

### Static Helper:
```php
// Cara mudah untuk log aktivitas
public static function log(string $action, $model, array $changes = []): self
{
    return self::create([
        'user_id' => auth()->id(),
        'action' => $action,
        'model_type' => get_class($model),
        'model_id' => $model->id,
        'changes' => $changes,
        'ip_address' => request()->ip(),
    ]);
}
```

### Cara Menggunakan:
```php
// Log saat create content
$content = Content::create([...]);
ActivityLog::log('created', $content);

// Log saat update dengan perubahan
$oldData = $content->toArray();
$content->update(['title' => 'New Title']);
ActivityLog::log('updated', $content, [
    'old' => $oldData,
    'new' => $content->fresh()->toArray(),
]);

// Lihat activity user
$activities = ActivityLog::where('user_id', 1)
    ->latest()
    ->limit(50)
    ->get();
```

---

## 8. Relationship Diagram

```
┌──────────────┐     1:N      ┌──────────────┐
│    Role      │◄─────────────│     User     │
│              │              │              │
│ - name       │              │ - name       │
│ - slug       │              │ - email      │
│ - permissions│              │ - role_id    │
└──────────────┘              └──────┬───────┘
                                     │
                    ┌────────────────┼────────────────┐
                    │ 1:N            │ 1:N            │ 1:N
                    ▼                ▼                ▼
            ┌───────────┐    ┌───────────┐    ┌────────────┐
            │  Content  │    │   Plan    │    │ActivityLog │
            │           │    │           │    │            │
            │ - title   │    │ - title   │    │ - action   │
            │ - status  │    │ - type    │    │ - changes  │
            │ - platform│    │ - goals   │    └────────────┘
            │ - executor│    └─────┬─────┘
            └─────┬─────┘          │
                  │     N:M        │
                  │  (content_plan)│
                  └────────────────┘

            ┌──────────────────┐
            │   Notification   │
            │                  │
            │ - user_id        │ ◄── Penerima
            │ - actor_id       │ ◄── Yang trigger
            │ - notifiable_*   │ ◄── Polymorphic (Content/Plan)
            └──────────────────┘
```

---

## 9. Tips & Best Practices

### 1. Selalu Gunakan Eager Loading
```php
// ❌ Bad: N+1 Query Problem
$contents = Content::all();
foreach ($contents as $content) {
    echo $content->user->name; // Query setiap iterasi!
}

// ✅ Good: Eager Loading
$contents = Content::with('user')->get();
foreach ($contents as $content) {
    echo $content->user->name; // Tidak ada query tambahan
}
```

### 2. Gunakan Constants untuk Enum
```php
// ❌ Bad: String langsung
$content->status = 'published';

// ✅ Good: Gunakan constant
$content->status = array_key_first(
    array_filter(Content::STATUSES, fn($v) => $v === 'Published')
);
```

### 3. Gunakan Scopes untuk Query Berulang
```php
// ❌ Bad: Query berulang
Content::where('status', 'draft')->where('priority', 'urgent')->get();

// ✅ Good: Buat scope
// Di model:
public function scopeUrgentDrafts($query)
{
    return $query->where('status', 'draft')->where('priority', 'urgent');
}

// Cara pakai:
Content::urgentDrafts()->get();
```

### 4. Selalu Validasi di Controller
```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'platform' => 'required|array|min:1',
    'platform.*' => 'in:' . implode(',', array_keys(Content::PLATFORMS)),
]);
```

### 5. Gunakan SoftDeletes untuk Data Penting
```php
use SoftDeletes;

// Delete tidak permanen
$content->delete();

// Restore data
$content->restore();

// Query termasuk yang dihapus
Content::withTrashed()->get();

// Query hanya yang dihapus
Content::onlyTrashed()->get();
```

---

## 📖 Referensi Tambahan

- [Laravel Eloquent Documentation](https://laravel.com/docs/eloquent)
- [Laravel Relationships](https://laravel.com/docs/eloquent-relationships)
- [Laravel Query Scopes](https://laravel.com/docs/eloquent#query-scopes)
- [Laravel Accessors & Mutators](https://laravel.com/docs/eloquent-mutators)

---

*Dokumentasi ini dibuat berdasarkan struktur project Content Management System*
*Last updated: December 2024*
