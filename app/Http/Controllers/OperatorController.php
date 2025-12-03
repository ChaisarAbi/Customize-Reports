<?php

namespace App\Http\Controllers;

use App\Models\BreakdownReport;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorController extends Controller
{
    /**
     * Display dashboard for operator
     */
    public function dashboard()
    {
        $user = Auth::user();
        $reports = BreakdownReport::where('reporter_id', $user->id)
            ->with('machine')
            ->latest()
            ->paginate(10);

        $stats = [
            'total_reports' => BreakdownReport::where('reporter_id', $user->id)->count(),
            'new_reports' => BreakdownReport::where('reporter_id', $user->id)->new()->count(),
            'in_progress_reports' => BreakdownReport::where('reporter_id', $user->id)->inProgress()->count(),
            'done_reports' => BreakdownReport::where('reporter_id', $user->id)->done()->count(),
        ];

        return view('operator.dashboard', compact('reports', 'stats'));
    }

    /**
     * Show the form for creating a new breakdown report
     */
    public function create()
    {
        $machines = Machine::all();
        return view('operator.create', compact('machines'));
    }

    /**
     * Store a newly created breakdown report
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'department' => 'required|string|max:255',
            'line' => 'required|string|max:255',
            'shift' => 'required|in:1,2,3',
            'machine_number' => 'nullable|string|max:255',
            'problem_area' => 'required|string',
            'urgency' => 'required|in:urgent,not_urgent',
        ]);

        $validated['reporter_id'] = Auth::id();

        BreakdownReport::create($validated);

        return redirect()->route('operator.dashboard')
            ->with('success', 'Laporan kerusakan berhasil dibuat dan dikirim ke Leader Teknisi.');
    }

    /**
     * Display the specified breakdown report
     */
    public function show(BreakdownReport $breakdownReport)
    {
        // Authorization check - user can only see their own reports
        if ($breakdownReport->reporter_id !== Auth::id()) {
            abort(403);
        }

        $breakdownReport->load([
            'machine',
            'eventTypes',
            'causeTypes',
            'breakdownParts.partType',
            'breakdownResponsibility',
            'maintenanceLeader'
        ]);

        return view('operator.show', compact('breakdownReport'));
    }

    /**
     * Show reports with filtering
     */
    public function reports(Request $request)
    {
        $user = Auth::user();
        $query = BreakdownReport::where('reporter_id', $user->id)
            ->with('machine');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('reported_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('reported_at', '<=', $request->date_to);
        }

        $reports = $query->latest()->paginate(15);
        $machines = Machine::all();

        return view('operator.reports', compact('reports', 'machines'));
    }
}
