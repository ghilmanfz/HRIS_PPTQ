<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\ScheduleSession;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'aktif')->count();

        // Kehadiran hari ini
        $today = Carbon::today();
        $todayAttendance = Attendance::where('date', $today)->get();
        $todayPresent = $todayAttendance->where('status', 'hadir')->count();
        $attendanceRate = $totalEmployees > 0 ? round(($todayPresent / $totalEmployees) * 100, 1) : 0;

        // Pengajuan izin pending
        $pendingLeaves = Leave::where('status', 'menunggu')->count();

        // Rata-rata beban kerja
        $avgWorkload = ScheduleSession::where('is_active', true)
            ->selectRaw('employee_id, SUM(TIMESTAMPDIFF(MINUTE, start_time, end_time)) / 60 as total_hours')
            ->groupBy('employee_id')
            ->get()
            ->avg('total_hours') ?? 0;

        // Weekly attendance data (last 7 days)
        $weeklyAttendance = [];
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayAttendance = Attendance::where('date', $date)->get();
            $weeklyAttendance[] = [
                'day' => $days[$date->dayOfWeekIso - 1] ?? $date->format('D'),
                'hadir' => $dayAttendance->where('status', 'hadir')->count(),
                'izin' => $dayAttendance->whereIn('status', ['izin', 'sakit'])->count(),
                'alpa' => $dayAttendance->where('status', 'alpa')->count(),
            ];
        }

        // Unit distribution for workload
        $unitDistribution = Employee::where('status', 'aktif')
            ->selectRaw('unit_kerja, COUNT(*) as count')
            ->groupBy('unit_kerja')
            ->get();

        // Latest announcements
        $latestAnnouncements = Announcement::with('author')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'attendanceRate',
            'pendingLeaves',
            'avgWorkload',
            'weeklyAttendance',
            'unitDistribution',
            'latestAnnouncements',
            'todayPresent'
        ));
    }
}
