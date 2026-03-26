<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ScheduleSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth()->user()->employee;

        // Week navigation: offset in weeks (0 = current week)
        $weekOffset = (int) $request->get('week', 0);

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY)->addWeeks($weekOffset);

        $dayNames  = ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'AHA'];
        $dayValues = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'ahad'];

        // Build $weekDates: array of 7 days info
        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $weekDates[] = [
                'day_short'   => $dayNames[$i],
                'day_value'   => $dayValues[$i],
                'day_num'     => $date->day,
                'is_today'    => $date->isToday(),
                'date_str'    => $date->format('Y-m-d'),
                'date_obj'    => $date,
            ];
        }

        // Fetch all active sessions for this employee
        $schedules = ScheduleSession::with(['subject', 'classRoom'])
            ->where('employee_id', $employee->id)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        // Build $schedulesByDate: [date_str][H:00] = session data array
        $schedulesByDate = [];
        foreach ($schedules as $session) {
            $dayIdx = array_search($session->day_of_week, $dayValues);
            if ($dayIdx === false) continue;
            $dateStr = $weekDates[$dayIdx]['date_str'];
            $slot    = Carbon::parse($session->start_time)->format('H:00');

            $schedulesByDate[$dateStr][$slot] = [
                'subject'   => $session->subject?->name ?? '-',
                'teacher'   => $employee->full_name ?? auth()->user()->name,
                'classroom' => $session->classRoom?->name ?? '-',
                'start'     => Carbon::parse($session->start_time)->format('H:i'),
                'end'       => $session->end_time ? Carbon::parse($session->end_time)->format('H:i') : null,
                'session'   => $session,
            ];
        }

        // Stats
        $totalSessions  = $schedules->count();
        $totalHours     = $employee->weekly_teaching_hours ?? 0;
        $uniqueSubjects = $schedules->pluck('subject_id')->unique()->count();
        $uniqueClasses  = $schedules->pluck('class_room_id')->unique()->count();
        $subjects       = $schedules->pluck('subject')->filter()->unique('id');

        $semester      = 'Ganjil';
        $academic_year = '2024/2025';

        // Label for week header
        $weekLabel = $weekStart->format('d M') . ' – ' . $weekStart->copy()->addDays(6)->format('d M Y');
        $isCurrentWeek = $weekOffset === 0;

        return view('employee.schedule', compact(
            'weekDates', 'schedulesByDate', 'weekOffset', 'weekLabel', 'isCurrentWeek',
            'totalSessions', 'totalHours', 'uniqueSubjects', 'uniqueClasses',
            'subjects', 'semester', 'academic_year'
        ));
    }
}

