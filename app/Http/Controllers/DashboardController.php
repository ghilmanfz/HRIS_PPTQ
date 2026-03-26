<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\ScheduleSession;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Selalu load data employee untuk semua user yang punya employee record
        $employee = $user->employee;

        // ── DATA UNTUK SEMUA USER (employee-facing) ──
        $dayOfWeek = strtolower(Carbon::now()->translatedFormat('l'));
        $dayMap = [
            'senin' => 'senin', 'selasa' => 'selasa', 'rabu' => 'rabu',
            'kamis' => 'kamis', 'jumat' => 'jumat', 'sabtu' => 'sabtu', 'ahad' => 'ahad',
            'monday' => 'senin', 'tuesday' => 'selasa', 'wednesday' => 'rabu',
            'thursday' => 'kamis', 'friday' => 'jumat', 'saturday' => 'sabtu', 'sunday' => 'ahad',
        ];
        $today = $dayMap[$dayOfWeek] ?? 'senin';

        // Jadwal hari ini (jika punya employee record)
        $todaySchedules = collect();
        $attendance = null;
        $weeklyHours = 0;
        $leaveBalance = 0;
        $monthlyStats = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

        if ($employee) {
            $todaySchedules = ScheduleSession::with(['subject', 'classRoom'])
                ->where('employee_id', $employee->id)
                ->where('day_of_week', $today)
                ->where('is_active', true)
                ->orderBy('start_time')
                ->get();

            $attendance = $employee->attendances()
                ->where('date', Carbon::today())
                ->first();

            $weeklyHours = $employee->weekly_teaching_hours ?? 0;
            $leaveBalance = $employee->leave_balance ?? 0;

            $monthStart = Carbon::now()->startOfMonth();
            $monthEnd   = Carbon::now()->endOfMonth();
            $monthAttendances = $employee->attendances()
                ->whereBetween('date', [$monthStart, $monthEnd])
                ->get();

            $monthlyStats = [
                'hadir' => $monthAttendances->where('status', 'hadir')->count(),
                'izin'  => $monthAttendances->where('status', 'izin')->count(),
                'sakit' => $monthAttendances->where('status', 'sakit')->count(),
                'alpa'  => $monthAttendances->where('status', 'alpa')->count(),
            ];
        }

        // Pengumuman (semua user)
        $announcements = Announcement::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // ── DATA TAMBAHAN UNTUK USER DENGAN AKSES dashboard_admin ──
        $adminStats = null;
        if ($user->canAccessModule('dashboard_admin')) {
            $today_date = Carbon::today();
            $todayAttendanceAll = Attendance::where('date', $today_date)->get();
            $totalEmployees     = Employee::count();
            $todayPresent       = $todayAttendanceAll->where('status', 'hadir')->count();

            $weeklyAttendance = [];
            $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dayAttn = Attendance::where('date', $date)->get();
                $weeklyAttendance[] = [
                    'day'   => $days[($date->dayOfWeek + 6) % 7],
                    'hadir' => $dayAttn->where('status', 'hadir')->count(),
                    'izin'  => $dayAttn->whereIn('status', ['izin', 'sakit'])->count(),
                    'alpa'  => $dayAttn->where('status', 'alpa')->count(),
                ];
            }

            $adminStats = [
                'totalEmployees'      => $totalEmployees,
                'activeEmployees'     => Employee::where('status', 'aktif')->count(),
                'todayPresent'        => $todayPresent,
                'attendanceRate'      => $totalEmployees > 0
                    ? round(($todayPresent / $totalEmployees) * 100, 1) : 0,
                'pendingLeaves'       => Leave::where('status', 'menunggu')->count(),
                'weeklyAttendance'    => $weeklyAttendance,
                'unitDistribution'    => Employee::where('status', 'aktif')
                    ->selectRaw('unit_kerja, COUNT(*) as count')
                    ->groupBy('unit_kerja')
                    ->get(),
                'latestAnnouncements' => Announcement::with('author')
                    ->where('is_published', true)
                    ->orderBy('published_at', 'desc')
                    ->take(4)
                    ->get(),
            ];
        }

        return view('dashboard', compact(
            'user',
            'employee',
            'todaySchedules',
            'attendance',
            'weeklyHours',
            'announcements',
            'leaveBalance',
            'monthlyStats',
            'adminStats'
        ));
    }

    public function adminDashboard()
    {
        $user = auth()->user();

        $today_date = Carbon::today();
        $todayAttendanceAll = Attendance::where('date', $today_date)->get();
        $totalEmployees     = Employee::count();
        $todayPresent       = $todayAttendanceAll->where('status', 'hadir')->count();

        $weeklyAttendance = [];
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayAttn = Attendance::where('date', $date)->get();
            $weeklyAttendance[] = [
                'day'   => $days[($date->dayOfWeek + 6) % 7],
                'hadir' => $dayAttn->where('status', 'hadir')->count(),
                'izin'  => $dayAttn->whereIn('status', ['izin', 'sakit'])->count(),
                'alpa'  => $dayAttn->where('status', 'alpa')->count(),
            ];
        }

        $adminStats = [
            'totalEmployees'      => $totalEmployees,
            'activeEmployees'     => Employee::where('status', 'aktif')->count(),
            'todayPresent'        => $todayPresent,
            'attendanceRate'      => $totalEmployees > 0
                ? round(($todayPresent / $totalEmployees) * 100, 1) : 0,
            'pendingLeaves'       => Leave::where('status', 'menunggu')->count(),
            'weeklyAttendance'    => $weeklyAttendance,
            'unitDistribution'    => Employee::where('status', 'aktif')
                ->selectRaw('unit_kerja, COUNT(*) as count')
                ->groupBy('unit_kerja')
                ->get(),
            'latestAnnouncements' => Announcement::with('author')
                ->where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get(),
        ];

        return view('dashboard-admin', compact('user', 'adminStats'));
    }
}
