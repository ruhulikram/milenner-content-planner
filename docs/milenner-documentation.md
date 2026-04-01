# Milenner Content Management Platform
## Complete Documentation for Design & Development Prompts

---

## 1. Overview

**Milenner** adalah platform manajemen konten komprehensif untuk tim media sosial, dengan fitur perencanaan konten, Kanban board, inline editing, dan tools kolaborasi tim.

### 1.1 Informasi Teknis

| Aspek | Detail |
|-------|--------|
| **Framework** | Laravel 11.x |
| **Frontend** | Blade Templates + Tailwind CSS |
| **Database** | MySQL/PostgreSQL |
| **Build Tool** | Vite |
| **Authentication** | Laravel Breeze |

---

## 2. Database Schema

### 2.1 Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ CONTENTS : creates
    USERS ||--o{ PLANS : owns
    USERS ||--o{ ACTIVITY_LOGS : performs
    USERS ||--o{ NOTIFICATIONS : receives
    USERS }o--|| ROLES : has
    CONTENTS ||--o{ CONTENT_PLAN : belongs
    PLANS ||--o{ CONTENT_PLAN : contains
    USERS ||--o{ CONTENTS : executes
```

### 2.2 Tabel Users

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->foreignId('role_id')->constrained('roles');
    $table->date('birth_date')->nullable();
    $table->string('campus')->nullable();
    $table->string('employment_status')->nullable();
    $table->string('phone')->nullable();
    $table->text('bio')->nullable();
    $table->string('avatar')->nullable();
    $table->string('department')->nullable();
    $table->rememberToken();
    $table->timestamps();
});
```

**Fillable Fields:**
- `name`, `email`, `password`, `role_id`
- `birth_date`, `campus`, `employment_status`
- `phone`, `bio`, `avatar`, `department`

### 2.3 Tabel Roles

```php
Schema::create('roles', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->json('permissions')->nullable();
    $table->timestamps();
});
```

**Role Types:**
| Slug | Name | Permissions |
|------|------|-------------|
| `admin` | Administrator | Full access |
| `user` | User | Limited access |

### 2.4 Tabel Contents

```php
Schema::create('contents', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->text('description')->nullable();
    $table->longText('content_body')->nullable();
    $table->json('platform');
    $table->string('format')->nullable();
    $table->string('status')->default('draft');
    $table->string('priority')->default('medium');
    $table->dateTime('scheduled_at')->nullable();
    $table->dateTime('published_at')->nullable();
    $table->json('tags')->nullable();
    $table->json('metadata')->nullable();
    $table->integer('order')->default(0);
    $table->string('source_image_url')->nullable();
    $table->string('source_image_file')->nullable();
    $table->text('caption')->nullable();
    $table->foreignId('executor_id')->nullable()->constrained('users');
    $table->text('note')->nullable();
    $table->softDeletes();
    $table->timestamps();
});
```

**Content Constants:**

#### Formats
| Key | Display |
|-----|---------|
| `feed` | FEED |
| `feed_slide` | Feed Slide |
| `carousel` | Carousel |
| `repost_title` | Repost Title |
| `medpart` | Medpart |
| `instastory` | Instastory |
| `specific_design` | Specific Design |

#### Statuses
| Key | Display | Color |
|-----|---------|-------|
| `draft` | Draft | Yellow |
| `on_progress` | On Progress | Blue |
| `review` | Review | Purple |
| `published` | Published | Green |
| `delayed` | Delayed | Red |
| `cancelled` | Cancelled | Gray |

#### Platforms
| Key | Display |
|-----|---------|
| `instagram` | Instagram |
| `X` | X (Twitter) |
| `linkedin` | LinkedIn |
| `facebook` | Facebook |
| `tiktok` | TikTok |
| `youtube` | YouTube |

#### Priorities
| Key | Display | Color |
|-----|---------|-------|
| `low` | Low | Gray |
| `medium` | Medium | Blue |
| `high` | High | Orange |
| `urgent` | Urgent | Red |

### 2.5 Tabel Plans

```php
Schema::create('plans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('plan_type');
    $table->string('title');
    $table->text('description')->nullable();
    $table->date('start_date');
    $table->date('end_date');
    $table->json('goals')->nullable();
    $table->timestamps();
});
```

**Plan Types:**
| Key | Display |
|-----|---------|
| `daily` | Daily |
| `weekly` | Weekly |
| `monthly` | Monthly |
| `yearly` | Yearly |

### 2.6 Tabel Content_Plan (Pivot)

```php
Schema::create('content_plan', function (Blueprint $table) {
    $table->id();
    $table->foreignId('content_id')->constrained()->onDelete('cascade');
    $table->foreignId('plan_id')->constrained()->onDelete('cascade');
    $table->timestamps();
});
```

### 2.7 Tabel Notifications

```php
Schema::create('notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('type');
    $table->string('notifiable_type');
    $table->unsignedBigInteger('notifiable_id');
    $table->foreignId('actor_id')->nullable()->constrained('users');
    $table->text('message');
    $table->json('data')->nullable();
    $table->boolean('is_read')->default(false);
    $table->timestamp('read_at')->nullable();
    $table->timestamps();
});
```

**Notification Types:**
| Constant | Value |
|----------|-------|
| `TYPE_MENTION` | mention |
| `TYPE_ASSIGNMENT` | assignment |
| `TYPE_STATUS_CHANGE` | status_change |
| `TYPE_COMMENT` | comment |

### 2.8 Tabel Activity_Logs

```php
Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('action');
    $table->string('loggable_type');
    $table->unsignedBigInteger('loggable_id');
    $table->json('old_values')->nullable();
    $table->json('new_values')->nullable();
    $table->timestamps();
});
```

---

## 3. Model Relationships

### 3.1 User Model

```php
class User extends Authenticatable
{
    // Relationships
    public function role(): BelongsTo;        // User belongs to one Role
    public function contents(): HasMany;       // User has many Contents
    public function plans(): HasMany;          // User has many Plans
    public function activityLogs(): HasMany;   // User has many ActivityLogs
    
    // Methods
    public function isAdmin(): bool;           // Check if user is admin
    public function isUser(): bool;            // Check if user is regular user
}
```

### 3.2 Content Model

```php
class Content extends Model
{
    use SoftDeletes;
    
    // Relationships
    public function user(): BelongsTo;         // Content owner
    public function executor(): BelongsTo;     // Content executor/assignee
    public function plans(): BelongsToMany;    // Content belongs to many Plans
    
    // Scopes
    public function scopeByStatus($query, string $status);
    public function scopeByPlatform($query, string $platform);
    public function scopeByUser($query, int $userId);
    
    // Attributes
    public function getStatusColorAttribute(): string;
    public function getPriorityColorAttribute(): string;
}
```

### 3.3 Plan Model

```php
class Plan extends Model
{
    // Relationships
    public function user(): BelongsTo;         // Plan owner
    public function contents(): BelongsToMany; // Plan has many Contents
    
    // Scopes
    public function scopeByType($query, string $type);
    public function scopeByUser($query, int $userId);
}
```

### 3.4 Notification Model

```php
class Notification extends Model
{
    // Relationships
    public function user(): BelongsTo;         // Notification recipient
    public function actor(): BelongsTo;        // User who triggered notification
    public function notifiable(): MorphTo;     // Polymorphic entity
    
    // Scopes
    public function scopeUnread($query);
    public function scopeMentions($query);
    public function scopeAssignments($query);
    
    // Methods
    public function markAsRead(): void;
    public static function notifyAssignment(Content $content, User $actor): void;
    public static function notifyStatusChange(Content $content, User $actor, 
                                               string $oldStatus, string $newStatus): void;
}
```

---

## 4. API Routes

### 4.1 Authentication Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/` | Redirect to login | - |
| GET | `/login` | Auth\LoginController | login |
| POST | `/login` | Auth\LoginController | - |
| POST | `/logout` | Auth\LoginController | logout |
| GET | `/register` | Auth\RegisterController | register |
| POST | `/register` | Auth\RegisterController | - |

### 4.2 Dashboard Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/dashboard` | DashboardController@index | dashboard |

### 4.3 Profile Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/profile` | ProfileController@edit | profile.edit |
| PATCH | `/profile` | ProfileController@update | profile.update |
| DELETE | `/profile` | ProfileController@destroy | profile.destroy |

### 4.4 Content Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/contents` | ContentController@index | contents.index |
| GET | `/contents/create` | ContentController@create | contents.create |
| POST | `/contents` | ContentController@store | contents.store |
| GET | `/contents/{content}` | ContentController@show | contents.show |
| GET | `/contents/{content}/edit` | ContentController@edit | contents.edit |
| PUT/PATCH | `/contents/{content}` | ContentController@update | contents.update |
| DELETE | `/contents/{content}` | ContentController@destroy | contents.destroy |
| GET | `/contents/{content}/json` | ContentController@showJson | contents.json |
| PUT | `/contents/{content}/status` | ContentController@updateStatus | contents.updateStatus |
| POST | `/contents/order` | ContentController@updateOrder | contents.updateOrder |

### 4.5 Plan Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/plans` | PlanController@index | plans.index |
| GET | `/plans/create` | PlanController@create | plans.create |
| POST | `/plans` | PlanController@store | plans.store |
| GET | `/plans/{plan}` | PlanController@show | plans.show |
| GET | `/plans/{plan}/edit` | PlanController@edit | plans.edit |
| PUT/PATCH | `/plans/{plan}` | PlanController@update | plans.update |
| DELETE | `/plans/{plan}` | PlanController@destroy | plans.destroy |

### 4.6 Report Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/reports` | ReportController@index | reports.index |
| GET | `/reports/export` | ReportController@export | reports.export |

### 4.7 Notification Routes

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/notifications` | NotificationController@index | notifications.index |
| GET | `/notifications/unread-count` | NotificationController@unreadCount | notifications.unread-count |
| POST | `/notifications/{notification}/read` | NotificationController@markAsRead | notifications.read |
| POST | `/notifications/mark-all-read` | NotificationController@markAllAsRead | notifications.mark-all-read |

### 4.8 Admin Routes (Prefix: `/admin`)

| Method | URI | Controller | Name |
|--------|-----|------------|------|
| GET | `/admin/users` | Admin\UserController@index | admin.users.index |
| GET | `/admin/users/create` | Admin\UserController@create | admin.users.create |
| POST | `/admin/users` | Admin\UserController@store | admin.users.store |
| GET | `/admin/users/{user}/edit` | Admin\UserController@edit | admin.users.edit |
| PUT | `/admin/users/{user}` | Admin\UserController@update | admin.users.update |
| DELETE | `/admin/users/{user}` | Admin\UserController@destroy | admin.users.destroy |

---

## 5. Feature Specifications

### 5.1 Authentication System

- **Login Page**: Split-screen premium design dengan branding
  - Gradient backgrounds dan decorative shapes
  - Input icons dan styled form elements
  - "Gen Z" aesthetic dengan floating bubbles

- **Role-Based Access Control**:
  - Admin: Full access ke semua fitur termasuk user management
  - User: Access ke content management, plans, reports

### 5.2 Content Management

#### Views Available:
1. **Kanban Board View**
   - Drag & drop cards antar kolom status
   - Enhanced cards dengan:
     - Image thumbnails
     - Format/Platform/Priority badges
     - Caption previews
     - Tags display
     - Executor avatars
     - Note indicators
     - Quick action buttons on hover

2. **Table View**
   - Spreadsheet-like inline editing
   - Colored status/priority pills
   - Improved dropdown styling (py-2.5 px-4 padding)

3. **Calendar View**
   - Content scheduling visualization
   - Date-based content organization

#### Create/Edit Content:
- Slide-over panel dengan fields:
  - Title, Description, Content Body
  - Platform selection (multi-select)
  - Format dropdown
  - Status & Priority selection
  - Scheduled date/time
  - Source image upload
  - Caption
  - Executor assignment
  - Notes
  - Tags

### 5.3 Planning Features

- **Plan Types**: Daily, Weekly, Monthly, Yearly
- **Plan Details**:
  - Title, Description
  - Start/End dates
  - Goals (JSON array)
  - Associated contents

### 5.4 Dashboard

- Statistics overview
- Content status distribution
- Recent activity
- Upcoming scheduled content

### 5.5 Notifications

- Real-time notification system
- Types: Mention, Assignment, Status Change, Comment
- Mark as read/unread
- Notification center

### 5.6 Reports

- Content analytics
- Export functionality
- Date range filtering

### 5.7 Admin User Management

- Create/Edit users dengan full profile fields:
  - Avatar upload dengan live preview
  - Phone, birth date, bio
  - Department dan employment status dropdowns
  - Campus/location field
- Delete users
- Role assignment

---

## 6. UI/UX Design Guidelines

### 6.1 Color Palette

#### Status Colors:
| Status | Color | Tailwind Class |
|--------|-------|----------------|
| Draft | Yellow | `bg-yellow-100 text-yellow-800` |
| On Progress | Blue | `bg-blue-100 text-blue-800` |
| Review | Purple | `bg-purple-100 text-purple-800` |
| Published | Green | `bg-green-100 text-green-800` |
| Delayed | Red | `bg-red-100 text-red-800` |
| Cancelled | Gray | `bg-gray-100 text-gray-800` |

#### Priority Colors:
| Priority | Color | Tailwind Class |
|----------|-------|----------------|
| Low | Gray | `bg-gray-100 text-gray-600` |
| Medium | Blue | `bg-blue-100 text-blue-600` |
| High | Orange | `bg-orange-100 text-orange-600` |
| Urgent | Red | `bg-red-100 text-red-600` |

### 6.2 Navigation

- Branded logo dengan gradient text
- User avatar initials display
- Sticky header
- Responsive mobile menu

### 6.3 Design Aesthetic

- **Style**: Modern "Gen Z" aesthetic
- **Elements**:
  - Gradient backgrounds
  - Glassmorphism effects
  - Floating decorative shapes
  - Smooth transitions
  - Hover effects
  - Micro-animations

---

## 7. View Structure

```
resources/views/
├── admin/
│   └── users/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── ...
├── components/
│   └── (13 reusable components)
├── contents/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   ├── show.blade.php
│   └── partials/
│       ├── board.blade.php     (Kanban view)
│       ├── table.blade.php     (Table view)
│       └── calendar.blade.php  (Calendar view)
├── dashboard/
│   ├── admin.blade.php
│   └── user.blade.php
├── layouts/
│   ├── app.blade.php
│   ├── guest.blade.php
│   └── navigation.blade.php
├── notifications/
│   └── index.blade.php
├── plans/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── profile/
│   └── (profile management views)
└── reports/
    └── index.blade.php
```

---

## 8. Technical Implementation Details

### 8.1 Inline Editing API

```php
// ContentController@update
if ($request->has('_inline')) {
    // Only validate and update the specific field
    return response()->json(['success' => true]);
}
```

### 8.2 Middleware

| Middleware | Description |
|------------|-------------|
| `auth` | Requires authentication |
| `verified` | Requires email verification |
| `role:admin` | Requires admin role |

### 8.3 Asset Compilation

```bash
# Development
npm run dev

# Production build
npm run build
```

---

## 9. Deployment Commands

```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate --seed

# Storage symlink
php artisan storage:link

# Asset compilation
npm run build

# Start server
php artisan serve
```

---

## 10. Future Development Roadmap

1. **Dark Mode Toggle** - Theme switching capability
2. **Real-time Notifications** - WebSocket/Pusher integration
3. **Content Approval Workflow** - Multi-step approval process
4. **Social Media API Integration** - Direct posting to platforms
5. **Analytics Dashboard** - Charts and insights

---

## 11. Design Prompt Templates

### 11.1 Untuk Halaman Login

```
Buat halaman login untuk aplikasi "Milenner" dengan:
- Split-screen design: kiri untuk branding, kanan untuk form
- Aesthetic "Gen Z" dengan floating bubbles animasi
- Gradient background (purple to pink)
- Glassmorphism effect pada form container
- Input fields dengan icons (email, password)
- "Remember me" checkbox
- Social login buttons
- Link ke register dan forgot password
```

### 11.2 Untuk Dashboard

```
Buat dashboard untuk content management platform dengan:
- Welcome message dengan nama user
- 4 stat cards: Total Contents, Published, On Progress, Scheduled
- Chart distribusi status content
- Recent activity list
- Upcoming scheduled contents
- Quick action buttons
- Responsive grid layout
```

### 11.3 Untuk Kanban Board

```
Buat Kanban board untuk content management dengan:
- 6 kolom: Draft, On Progress, Review, Published, Delayed, Cancelled
- Cards dengan: thumbnail, title, caption preview, badges (format, platform, priority)
- Executor avatar dan note indicator
- Hover effects dengan quick action buttons
- Drag & drop functionality
- Color-coded headers per status
```

### 11.4 Untuk Content Create/Edit Panel

```
Buat slide-over panel untuk create/edit content dengan:
- Form fields: title, description, content body
- Multi-select untuk platforms (Instagram, TikTok, etc.)
- Dropdown untuk format dan status
- Priority selection dengan colored badges
- Date picker untuk scheduling
- Image upload dengan preview
- Caption textarea
- Executor assignment dropdown
- Notes section
- Tags input
```

---

*Dokumentasi ini dapat digunakan sebagai referensi lengkap untuk prompt perancangan UI/UX dan development fitur aplikasi Milenner.*
