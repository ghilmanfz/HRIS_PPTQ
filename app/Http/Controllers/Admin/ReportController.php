<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\ScheduleSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $unitKerja = $request->get('unit');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $query = Employee::with('user')->where('status', 'aktif');
        if ($unitKerja) {
            $query->where('unit_kerja', $unitKerja);
        }
        $employees = $query->get();

        // Build per-employee stats
        $employeeStats = $employees->map(function ($emp) use ($startDate, $endDate) {
            $att = $emp->attendances()->whereBetween('date', [$startDate, $endDate])->get();
            $total = $att->count();
            $hadir = $att->where('status', 'hadir')->count();
            return [
                'name' => $emp->full_name,
                'role_type' => $emp->role_type_label,
                'hadir' => $hadir,
                'izin' => $att->where('status', 'izin')->count(),
                'sakit' => $att->where('status', 'sakit')->count(),
                'alpa' => $att->where('status', 'alpa')->count(),
                'percentage' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
                'workload' => $emp->weekly_teaching_hours,
            ];
        })->toArray();

        // Summary cards
        $allAtt = Attendance::whereBetween('date', [$startDate, $endDate])->get();
        $totalAll = $allAtt->count();
        $totalHadir = $allAtt->where('status', 'hadir')->count();
        $avgWorkload = $employees->count() > 0
            ? round($employees->avg(fn($e) => $e->weekly_teaching_hours), 1)
            : 0;

        $summary = [
            'avg_attendance' => $totalAll > 0 ? round(($totalHadir / $totalAll) * 100, 1) : 0,
            'work_days' => $startDate->diffInWeekdays($endDate) + 1,
            'total_leaves' => $allAtt->whereIn('status', ['izin', 'sakit', 'cuti'])->count(),
            'avg_workload' => $avgWorkload,
        ];

        // Status distribution for doughnut chart
        $statusDist = [
            'hadir' => $allAtt->where('status', 'hadir')->count(),
            'izin' => $allAtt->where('status', 'izin')->count(),
            'sakit' => $allAtt->where('status', 'sakit')->count(),
            'cuti' => $allAtt->where('status', 'cuti')->count(),
            'alpa' => $allAtt->where('status', 'alpa')->count(),
        ];

        // Monthly attendance trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $mAtt = Attendance::whereYear('date', $m->year)->whereMonth('date', $m->month)->get();
            $mTotal = $mAtt->count();
            $mHadir = $mAtt->where('status', 'hadir')->count();
            $monthlyTrend[] = [
                'label' => $m->translatedFormat('M'),
                'value' => $mTotal > 0 ? round(($mHadir / $mTotal) * 100, 1) : 0,
            ];
        }

        return view('admin.reports.index', compact(
            'employees', 'summary', 'employeeStats', 'monthlyTrend', 'statusDist',
            'month', 'year', 'unitKerja'
        ));
    }
}
