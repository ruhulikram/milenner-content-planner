<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    /**
     * Display a listing of the plans.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type', 'daily'); // daily, weekly, monthly, yearly
        $view = $request->get('view', 'list'); // list, calendar, timeline

        // All team members can view all plans
        $query = Plan::with(['user', 'contents']);

        if ($type !== 'all') {
            $query->byType($type);
        }

        $plans = $query->orderBy('start_date', 'desc')->get();

        // Get today's date info for planning
        $today = now();
        $currentWeekStart = $today->copy()->startOfWeek();
        $currentMonthStart = $today->copy()->startOfMonth();

        return view('plans.index', compact('plans', 'type', 'view', 'today', 'currentWeekStart', 'currentMonthStart'));
    }

    /**
     * Show the form for creating a new plan.
     */
    public function create()
    {
        return view('plans.create');
    }

    /**
     * Store a newly created plan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_type' => 'required|in:daily,weekly,monthly,yearly',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'goals' => 'nullable|array',
        ]);

        $validated['user_id'] = Auth::id();

        $plan = Plan::create($validated);

        ActivityLog::log('created', $plan);

        return redirect()->route('plans.index')
            ->with('success', 'Plan created successfully!');
    }

    /**
     * Display the specified plan.
     */
    public function show(Plan $plan)
    {
        $this->authorize('view', $plan);

        return view('plans.show', compact('plan'));
    }

    /**
     * Show the form for editing the specified plan.
     */
    public function edit(Plan $plan)
    {
        $this->authorize('update', $plan);

        return view('plans.edit', compact('plan'));
    }

    /**
     * Update the specified plan.
     */
    public function update(Request $request, Plan $plan)
    {
        $this->authorize('update', $plan);

        $validated = $request->validate([
            'plan_type' => 'required|in:daily,weekly,monthly,yearly',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'goals' => 'nullable|array',
        ]);

        $plan->update($validated);

        ActivityLog::log('updated', $plan);

        return redirect()->route('plans.index')
            ->with('success', 'Plan updated successfully!');
    }

    /**
     * Remove the specified plan.
     */
    public function destroy(Plan $plan)
    {
        $this->authorize('delete', $plan);

        ActivityLog::log('deleted', $plan);

        $plan->delete();

        return redirect()->route('plans.index')
            ->with('success', 'Plan deleted successfully!');
    }
}
