<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ScheduleSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $employee = $user->employee;

        // Today's schedule
        $dayOfWeek = strtolower(Carbon::now()->translatedFormat('l'));
        $dayMap = [
            'senin' => 'senin', 'selasa' => 'selasa', 'rabu' => 'rabu',
            'kamis' => 'kamis', 'jumat' => 'jumat', 'sabtu' => 'sabtu', 'ahad' => 'ahad',
            'monday' => 'senin', 'tuesday' => 'selasa', 'wednesday' => 'rabu',
            'thursday' => 'kamis', 'friday' => 'jumat', 'saturday' => 'sabtu', 'sunday' => 'ahad',
        ];
        $today = $dayMap[$dayOfWeek] ?? 'senin';

        $todaySchedules = ScheduleSession::with(['subject', 'classRoom'])
            ->where('employee_id', $employee->id)
            ->where('day_of_week', $today)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        // Today's attendance
        $todayAttendance = $employee->attendances()->where('date', Carbon::today())->first();

        // Weekly workload
        $weeklyHours = $employee->weekly_teaching_hours;

        // Announcements
        $announcements = Announcement::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Leave balance
        $leaveBalance = $employee->leave_balance;

        // Monthly stats
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $monthAttendances = $employee->attendances()
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        $monthlyStats = [
            'hadir' => $monthAttendances->where('status', 'hadir')->count(),
            'izin' => $monthAttendances->where('status', 'izin')->count(),
            'sakit' => $monthAttendances->where('status', 'sakit')->count(),
            'alpa' => $monthAttendances->where('status', 'alpa')->count(),
        ];

        $attendance = $todayAttendance;

        return view('employee.dashboard', compact(
            'employee', 'todaySchedules', 'attendance',
            'weeklyHours', 'announcements', 'leaveBalance', 'monthlyStats'
        ));
    }
}
