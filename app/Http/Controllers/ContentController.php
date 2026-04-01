<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * Display a listing of the contents.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $view = $request->get('view', 'board'); // board, table, calendar

        // All team members can view all content
        $query = Content::with('user');

        // Apply filters
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        if ($request->filled('platform')) {
            $query->byPlatform($request->platform);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $contents = $query->orderBy('order')->orderBy('created_at', 'desc')->get();

        // Group by status for kanban board
        $contentsByStatus = $contents->groupBy('status');

        return view('contents.index', compact('contents', 'contentsByStatus', 'view'));
    }

    /**
     * Show the form for creating a new content.
     */
    public function create()
    {
        return view('contents.create');
    }

    /**
     * Store a newly created content.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_body' => 'nullable|string',
            'platform' => 'required|array|min:1',
            'platform.*' => 'in:instagram,X,linkedin,facebook,tiktok,youtube',
            'format' => 'required|in:feed,feed_slide,carousel,repost_title,medpart,instastory,specific_design',
            'status' => 'required|in:draft,on_progress,review,published,delayed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'scheduled_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'source_image_url' => 'nullable|url',
            'source_image_file' => 'nullable|file|max:10240',
            'caption' => 'nullable|string',
            'executor_id' => 'nullable|exists:users,id',
            'note' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['tags'] = $validated['tags'] ?? [];

        // Handle file upload
        if ($request->hasFile('source_image_file')) {
            $validated['source_image_file'] = $request->file('source_image_file')->store('content-images', 'public');
        }

        $content = Content::create($validated);

        // Log activity
        ActivityLog::log('created', $content);

        // Notify executor if assigned
        if ($content->executor_id) {
            Notification::notifyAssignment($content, Auth::user());
        }

        return redirect()->route('contents.index')
            ->with('success', 'Content created successfully!');
    }

    /**
     * Display the specified content.
     */
    public function show(Content $content)
    {
        $this->authorize('view', $content);

        return view('contents.show', compact('content'));
    }

    /**
     * Return content as JSON for modal editing.
     */
    public function showJson(Content $content)
    {
        $this->authorize('view', $content);

        return response()->json([
            'id' => $content->id,
            'title' => $content->title,
            'description' => $content->description,
            'content_body' => $content->content_body,
            'platform' => $content->platform,
            'format' => $content->format,
            'status' => $content->status,
            'priority' => $content->priority,
            'scheduled_at' => $content->scheduled_at?->format('Y-m-d\TH:i'),
            'caption' => $content->caption,
            'executor_id' => $content->executor_id,
            'note' => $content->note,
            'source_image_url' => $content->source_image_url,
            'source_image_file' => $content->source_image_file,
            'tags' => $content->tags,
        ]);
    }

    /**
     * Show the form for editing the specified content.
     * Redirects to index with edit_id to open slide panel
     */
    public function edit(Content $content)
    {
        $this->authorize('update', $content);

        return redirect()->route('contents.index', ['edit_id' => $content->id]);
    }

    /**
     * Update the specified content.
     */
    public function update(Request $request, Content $content)
    {
        $this->authorize('update', $content);

        // Check if this is an inline edit (partial update)
        if ($request->has('_inline')) {
            // Inline edit - only validate and update the specific field
            $field = array_keys($request->except(['_inline', '_token', '_method']))[0] ?? null;

            if ($field && in_array($field, ['title', 'format', 'platform', 'status', 'priority', 'executor_id', 'scheduled_at'])) {
                $rules = [
                    'title' => 'sometimes|string|max:255',
                    'format' => 'sometimes|in:feed,feed_slide,carousel,repost_title,medpart,instastory,specific_design',
                    'platform' => 'sometimes|in:instagram,twitter,linkedin,facebook,tiktok,youtube,other',
                    'status' => 'sometimes|in:draft,on_progress,review,published,delayed,cancelled',
                    'priority' => 'sometimes|in:low,medium,high,urgent',
                    'executor_id' => 'sometimes|nullable|exists:users,id',
                    'scheduled_at' => 'sometimes|nullable|date',
                ];

                $validated = $request->validate([$field => $rules[$field] ?? 'nullable']);

                // Handle empty executor_id
                if ($field === 'executor_id' && empty($validated['executor_id'])) {
                    $validated['executor_id'] = null;
                }

                $content->update($validated);

                return response()->json(['success' => true, 'field' => $field, 'value' => $validated[$field] ?? null]);
            }

            return response()->json(['success' => false], 400);
        }

        // Full update (from edit page)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_body' => 'nullable|string',
            'platform' => 'required|array|min:1',
            'platform.*' => 'in:instagram,X,linkedin,facebook,tiktok,youtube',
            'format' => 'required|in:feed,feed_slide,carousel,repost_title,medpart,instastory,specific_design',
            'status' => 'required|in:draft,on_progress,review,published,delayed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'scheduled_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'source_image_url' => 'nullable|url',
            'source_image_file' => 'nullable|file|max:10240',
            'caption' => 'nullable|string',
            'executor_id' => 'nullable|exists:users,id',
            'note' => 'nullable|string',
            'remove_image' => 'nullable|string',
        ]);

        // Handle image removal
        if ($request->input('remove_image') === '1') {
            if ($content->source_image_file) {
                Storage::disk('public')->delete($content->source_image_file);
            }
            $validated['source_image_file'] = null;
        }

        // Handle file upload
        if ($request->hasFile('source_image_file')) {
            // Delete old file if exists
            if ($content->source_image_file) {
                Storage::disk('public')->delete($content->source_image_file);
            }
            $validated['source_image_file'] = $request->file('source_image_file')->store('content-images', 'public');
        }

        $oldData = $content->toArray();
        $oldExecutorId = $content->executor_id;
        $oldStatus = $content->status;

        $content->update($validated);

        // Log activity
        ActivityLog::log('updated', $content, [
            'old' => $oldData,
            'new' => $content->fresh()->toArray(),
        ]);

        // Notify if executor changed
        if ($content->executor_id && $content->executor_id !== $oldExecutorId) {
            Notification::notifyAssignment($content, Auth::user());
        }

        // Notify if status changed
        if ($content->status !== $oldStatus) {
            Notification::notifyStatusChange($content, Auth::user(), $oldStatus, $content->status);
        }

        return redirect()->route('contents.index')
            ->with('success', 'Content updated successfully!');
    }

    /**
     * Remove the specified content.
     */
    public function destroy(Content $content)
    {
        $this->authorize('delete', $content);

        ActivityLog::log('deleted', $content);

        $content->delete();

        return redirect()->route('contents.index')
            ->with('success', 'Content deleted successfully!');
    }

    /**
     * Update content status (for kanban drag & drop).
     */
    public function updateStatus(Request $request, Content $content)
    {
        $this->authorize('update', $content);

        $validated = $request->validate([
            'status' => 'required|in:draft,on_progress,review,published,delayed,cancelled',
            'order' => 'nullable|integer',
        ]);

        $oldStatus = $content->status;
        $content->update($validated);

        ActivityLog::log('status_changed', $content, [
            'old_status' => $oldStatus,
            'new_status' => $validated['status'],
        ]);

        return response()->json(['success' => true, 'content' => $content]);
    }

    /**
     * Update content order (for drag & drop reordering).
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:contents,id',
            'items.*.order' => 'required|integer',
        ]);

        foreach ($validated['items'] as $item) {
            $content = Content::find($item['id']);
            if (Auth::user()->isAdmin() || $content->user_id === Auth::id()) {
                $content->update(['order' => $item['order']]);
            }
        }

        return response()->json(['success' => true]);
    }
}
