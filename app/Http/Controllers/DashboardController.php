<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    /**
     * User dashboard with personal stats.
     */
    protected function userDashboard()
    {
        $user = Auth::user();

        // Personal stats
        $stats = [
            'total_contents' => $user->contents()->count(),
            'draft' => $user->contents()->byStatus('draft')->count(),
            'on_progress' => $user->contents()->byStatus('on_progress')->count(),
            'review' => $user->contents()->byStatus('review')->count(),
            'published' => $user->contents()->byStatus('published')->count(),
        ];

        // Recent contents
        $recentContents = $user->contents()
            ->latest()
            ->take(5)
            ->get();

        // Today's scheduled contents
        $todayContents = $user->contents()
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')
            ->get();

        // Upcoming deadlines
        $upcomingDeadlines = $user->contents()
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '>=', now())
            ->where('status', '!=', 'published')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        return view('dashboard.user', compact('stats', 'recentContents', 'todayContents', 'upcomingDeadlines'));
    }

    /**
     * Admin dashboard with team overview.
     */
    protected function adminDashboard()
    {
        // Team stats
        $stats = [
            'total_users' => User::count(),
            'total_contents' => Content::count(),
            'draft' => Content::byStatus('draft')->count(),
            'on_progress' => Content::byStatus('on_progress')->count(),
            'review' => Content::byStatus('review')->count(),
            'published' => Content::byStatus('published')->count(),
        ];

        // Content by platform
        $contentByPlatform = Content::selectRaw('platform, count(*) as count')
            ->groupBy('platform')
            ->pluck('count', 'platform')
            ->toArray();

        // Recent contents (all users)
        $recentContents = Content::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Top contributors
        $topContributors = User::withCount('contents')
            ->orderBy('contents_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'contentByPlatform', 'recentContents', 'topContributors'));
    }
}
