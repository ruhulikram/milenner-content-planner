<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display reports page.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'month'); // week, month, year
        $type = $request->get('type', 'personal'); // personal, team

        // Get date range based on period
        $startDate = match ($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
        $endDate = now();

        if ($type === 'team' && $user->isAdmin()) {
            $stats = $this->getTeamStats($startDate, $endDate);
        } else {
            $stats = $this->getPersonalStats($user, $startDate, $endDate);
        }

        return view('reports.index', compact('stats', 'period', 'type', 'startDate', 'endDate'));
    }

    /**
     * Get personal stats for user.
     */
    protected function getPersonalStats(User $user, $startDate, $endDate)
    {
        $contents = $user->contents()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        return [
            'total_contents' => $contents->count(),
            'by_status' => $contents->groupBy('status')->map->count(),
            'by_platform' => $contents->groupBy('platform')->map->count(),
            'by_format' => $contents->groupBy('format')->map->count(),
            'published' => $contents->where('status', 'published')->count(),
            'pending' => $contents->whereIn('status', ['draft', 'on_progress', 'review'])->count(),
        ];
    }

    /**
     * Get team stats for admin.
     */
    protected function getTeamStats($startDate, $endDate)
    {
        $contents = Content::whereBetween('created_at', [$startDate, $endDate])->get();

        return [
            'total_contents' => $contents->count(),
            'by_status' => $contents->groupBy('status')->map->count(),
            'by_platform' => $contents->groupBy('platform')->map->count(),
            'by_format' => $contents->groupBy('format')->map->count(),
            'by_user' => $contents->groupBy('user_id')->map->count(),
            'published' => $contents->where('status', 'published')->count(),
            'pending' => $contents->whereIn('status', ['draft', 'on_progress', 'review'])->count(),
            'users' => User::withCount(['contents' => fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])])->get(),
        ];
    }

    /**
     * Export report to CSV.
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type', 'personal');

        if ($type === 'team' && $user->isAdmin()) {
            $contents = Content::with('user')->latest()->get();
        } else {
            $contents = $user->contents()->latest()->get();
        }

        $filename = 'content-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $columns = ['ID', 'Title', 'Format', 'Platform', 'Status', 'Priority', 'Scheduled At', 'Created By', 'Created At'];

        $callback = function () use ($contents, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($contents as $content) {
                fputcsv($file, [
                    $content->id,
                    $content->title,
                    Content::FORMATS[$content->format] ?? $content->format,
                    Content::PLATFORMS[$content->platform] ?? $content->platform,
                    Content::STATUSES[$content->status] ?? $content->status,
                    ucfirst($content->priority),
                    $content->scheduled_at?->format('Y-m-d H:i'),
                    $content->user->name ?? 'Unknown',
                    $content->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
