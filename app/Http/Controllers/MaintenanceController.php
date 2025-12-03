<?php

namespace App\Http\Controllers;

use App\Models\BreakdownReport;
use App\Models\EventType;
use App\Models\CauseType;
use App\Models\PartType;
use App\Models\BreakdownPart;
use App\Models\BreakdownResponsibility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    /**
     * Display dashboard for maintenance
     */
    public function dashboard()
    {
        $stats = [
            'total_reports' => BreakdownReport::count(),
            'new_reports' => BreakdownReport::new()->count(),
            'in_progress_reports' => BreakdownReport::inProgress()->count(),
            'done_reports' => BreakdownReport::done()->count(),
            'urgent_reports' => BreakdownReport::urgent()->count(),
        ];

        $recentReports = BreakdownReport::with(['machine', 'reporter'])
            ->latest()
            ->limit(10)
            ->get();

        return view('maintenance.dashboard', compact('stats', 'recentReports'));
    }

    /**
     * Show all reports with filtering
     */
    public function reports(Request $request)
    {
        $query = BreakdownReport::with(['machine', 'reporter']);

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

        return view('maintenance.reports', compact('reports'));
    }

    /**
     * Display the specified breakdown report
     */
    public function show(BreakdownReport $breakdownReport)
    {
        $breakdownReport->load([
            'machine',
            'reporter',
            'eventTypes',
            'causeTypes',
            'breakdownParts.partType',
            'breakdownResponsibility',
            'maintenanceLeader'
        ]);

        return view('maintenance.show', compact('breakdownReport'));
    }

    /**
     * Start repair process
     */
    public function startRepair(BreakdownReport $breakdownReport)
    {
        $breakdownReport->update([
            'status' => 'in_progress',
            'repair_start_at' => now(),
            'maintenance_leader_id' => Auth::id(),
        ]);

        return redirect()->route('maintenance.show', $breakdownReport)
            ->with('success', 'Perbaikan telah dimulai.');
    }

    /**
     * Show form to complete repair
     */
    public function showCompleteForm(BreakdownReport $breakdownReport)
    {
        if ($breakdownReport->status !== 'in_progress') {
            return redirect()->route('maintenance.show', $breakdownReport)
                ->with('error', 'Laporan harus dalam status "Sedang Diperbaiki" untuk dapat diselesaikan.');
        }

        $eventTypes = EventType::all();
        $causeTypes = CauseType::all();
        $partTypes = PartType::all();

        return view('maintenance.complete', compact(
            'breakdownReport',
            'eventTypes',
            'causeTypes',
            'partTypes'
        ));
    }

    /**
     * Complete repair process
     */
    public function completeRepair(Request $request, BreakdownReport $breakdownReport)
    {
        if ($breakdownReport->status !== 'in_progress') {
            return redirect()->route('maintenance.show', $breakdownReport)
                ->with('error', 'Laporan harus dalam status "Sedang Diperbaiki" untuk dapat diselesaikan.');
        }

        $validated = $request->validate([
            'event_types' => 'required|array',
            'event_types.*' => 'exists:event_types,id',
            'cause_types' => 'required|array',
            'cause_types.*' => 'exists:cause_types,id',
            'parts' => 'nullable|array',
            'parts.*.part_type_id' => 'required_with:parts|exists:part_types,id',
            'parts.*.quantity' => 'required_with:parts|integer|min:1',
            'parts.*.notes' => 'nullable|string',
            'responsibility' => 'required|in:design_workshop,supplier_part,production_assy,operator_mtc,other',
            'responsibility_notes' => 'nullable|string',
            'machine_operational' => 'required|in:yes,no',
            'technician_notes' => 'nullable|string',
        ]);

        // Update breakdown report
        $breakdownReport->update([
            'status' => 'done',
            'repair_end_at' => now(),
            'machine_operational' => $validated['machine_operational'],
            'technician_notes' => $validated['technician_notes'],
        ]);

        // Sync event types
        $breakdownReport->eventTypes()->sync($validated['event_types']);

        // Sync cause types
        $breakdownReport->causeTypes()->sync($validated['cause_types']);

        // Handle parts
        if (isset($validated['parts'])) {
            // Delete existing parts
            $breakdownReport->breakdownParts()->delete();

            // Create new parts
            foreach ($validated['parts'] as $partData) {
                BreakdownPart::create([
                    'breakdown_report_id' => $breakdownReport->id,
                    'part_type_id' => $partData['part_type_id'],
                    'quantity' => $partData['quantity'],
                    'notes' => $partData['notes'] ?? null,
                ]);
            }
        }

        // Handle responsibility
        BreakdownResponsibility::updateOrCreate(
            ['breakdown_report_id' => $breakdownReport->id],
            [
                'responsibility' => $validated['responsibility'],
                'notes' => $validated['responsibility_notes'] ?? null,
            ]
        );

        return redirect()->route('maintenance.show', $breakdownReport)
            ->with('success', 'Perbaikan telah selesai dan laporan telah ditutup.');
    }

    /**
     * Show analytics dashboard
     */
    public function analytics()
    {
        // Get monthly breakdown statistics
        $monthlyStats = BreakdownReport::selectRaw('
                YEAR(reported_at) as year,
                MONTH(reported_at) as month,
                COUNT(*) as total_reports,
                SUM(CASE WHEN urgency = "urgent" THEN 1 ELSE 0 END) as urgent_reports,
                AVG(TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)) as avg_repair_time
            ')
            ->where('status', 'done')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Get machine breakdown frequency
        $machineBreakdowns = BreakdownReport::selectRaw('
                machine_id,
                COUNT(*) as breakdown_count
            ')
            ->with('machine')
            ->groupBy('machine_id')
            ->orderBy('breakdown_count', 'desc')
            ->limit(10)
            ->get();

        // Get event type frequency
        $eventTypeFrequency = \DB::table('breakdown_events')
            ->selectRaw('
                event_types.name,
                event_types.category,
                COUNT(*) as frequency
            ')
            ->join('event_types', 'breakdown_events.event_type_id', '=', 'event_types.id')
            ->groupBy('event_types.id', 'event_types.name', 'event_types.category')
            ->orderBy('frequency', 'desc')
            ->limit(10)
            ->get();

        return view('maintenance.analytics', compact(
            'monthlyStats',
            'machineBreakdowns',
            'eventTypeFrequency'
        ));
    }

    /**
     * Filter analytics data
     */
    public function filterAnalytics(Request $request)
    {
        $query = BreakdownReport::where('status', 'done');

        // Apply year filter
        if ($request->filled('year')) {
            $query->whereYear('reported_at', $request->year);
        }

        // Apply month filter for comparison
        $month1 = $request->month1;
        $month2 = $request->month2;
        
        if ($month1 && $month2) {
            // Compare two months
            $year = $request->year ?: date('Y');
            
            $month1Stats = clone $query;
            $month2Stats = clone $query;
            
            $month1Stats->whereYear('reported_at', $year)
                       ->whereMonth('reported_at', $month1);
            
            $month2Stats->whereYear('reported_at', $year)
                       ->whereMonth('reported_at', $month2);
            
            $monthlyStats = collect([
                (object) [
                    'year' => $year,
                    'month' => (int)$month1,
                    'total_reports' => $month1Stats->count(),
                    'urgent_reports' => $month1Stats->where('urgency', 'urgent')->count(),
                    'avg_repair_time' => $month1Stats->avg(\DB::raw('TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)'))
                ],
                (object) [
                    'year' => $year,
                    'month' => (int)$month2,
                    'total_reports' => $month2Stats->count(),
                    'urgent_reports' => $month2Stats->where('urgency', 'urgent')->count(),
                    'avg_repair_time' => $month2Stats->avg(\DB::raw('TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)'))
                ]
            ]);
        } elseif ($month1) {
            // Single month filter
            $year = $request->year ?: date('Y');
            $query->whereYear('reported_at', $year)
                  ->whereMonth('reported_at', $month1);
            
            $monthlyStats = $query->selectRaw('
                    YEAR(reported_at) as year,
                    MONTH(reported_at) as month,
                    COUNT(*) as total_reports,
                    SUM(CASE WHEN urgency = "urgent" THEN 1 ELSE 0 END) as urgent_reports,
                    AVG(TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)) as avg_repair_time
                ')
                ->groupBy('year', 'month')
                ->get();
        } else {
            // Default: last 12 months
            $monthlyStats = $query->selectRaw('
                    YEAR(reported_at) as year,
                    MONTH(reported_at) as month,
                    COUNT(*) as total_reports,
                    SUM(CASE WHEN urgency = "urgent" THEN 1 ELSE 0 END) as urgent_reports,
                    AVG(TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)) as avg_repair_time
                ')
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->get();
        }

        // Apply week filter
        if ($request->filled('week')) {
            $week = $request->week;
            $query->whereRaw('WEEK(reported_at, 1) = ?', [$week]);
        }

        // Get machine breakdown frequency with filters
        $machineBreakdowns = $query->selectRaw('
                machine_id,
                COUNT(*) as breakdown_count
            ')
            ->with('machine')
            ->groupBy('machine_id')
            ->orderBy('breakdown_count', 'desc')
            ->limit(10)
            ->get();

        // Get event type frequency with filters
        $eventTypeFrequency = \DB::table('breakdown_events')
            ->selectRaw('
                event_types.name,
                event_types.category,
                COUNT(*) as frequency
            ')
            ->join('event_types', 'breakdown_events.event_type_id', '=', 'event_types.id')
            ->join('breakdown_reports', 'breakdown_events.breakdown_report_id', '=', 'breakdown_reports.id')
            ->where('breakdown_reports.status', 'done');

        if ($request->filled('year')) {
            $eventTypeFrequency->whereYear('breakdown_reports.reported_at', $request->year);
        }

        if ($month1) {
            $eventTypeFrequency->whereMonth('breakdown_reports.reported_at', $month1);
        }

        if ($request->filled('week')) {
            $eventTypeFrequency->whereRaw('WEEK(breakdown_reports.reported_at, 1) = ?', [$request->week]);
        }

        $eventTypeFrequency = $eventTypeFrequency->groupBy('event_types.id', 'event_types.name', 'event_types.category')
            ->orderBy('frequency', 'desc')
            ->limit(10)
            ->get();

        // Calculate urgency data
        $urgencyData = [
            'urgent' => $query->clone()->where('urgency', 'urgent')->count(),
            'non_urgent' => $query->clone()->where('urgency', '!=', 'urgent')->count(),
        ];

        // Calculate statistics
        $stats = [
            'total_reports' => $query->clone()->count(),
            'urgent_reports' => $query->clone()->where('urgency', 'urgent')->count(),
            'avg_repair_time' => $query->clone()->avg(\DB::raw('TIMESTAMPDIFF(MINUTE, repair_start_at, repair_end_at)')),
            'top_machine' => $machineBreakdowns->count() > 0 ? $machineBreakdowns->first()->machine->name : 'N/A',
        ];

        return response()->json([
            'monthlyStats' => $monthlyStats,
            'machineBreakdowns' => $machineBreakdowns,
            'eventTypeFrequency' => $eventTypeFrequency,
            'urgencyData' => $urgencyData,
            'stats' => $stats,
        ]);
    }
}
