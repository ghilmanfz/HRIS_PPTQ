<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Employee;
use App\Models\ScheduleSession;
use App\Models\Subject;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = ScheduleSession::with(['employee', 'subject', 'classRoom'])
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $employees = Employee::whereIn('role_type', ['ustadz', 'ustadzah'])->where('status', 'aktif')->get();
        $subjects = Subject::all();
        $classRooms = ClassRoom::all();

        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'ahad'];

        // Build grid: grid[dayIndex][timeSlot] = [sessions]
        $grid = [];
        foreach ($schedules as $session) {
            $dayIdx = array_search($session->day_of_week, $days);
            if ($dayIdx === false) continue;
            $slot = \Carbon\Carbon::parse($session->start_time)->format('H:00');
            $grid[$dayIdx][$slot][] = $session;
        }

        // Workload per employee
        $workloads = $employees->map(function ($emp) {
            return [
                'name' => $emp->full_name,
                'hours' => $emp->weekly_teaching_hours,
            ];
        })->sortByDesc('hours')->values();

        $semester = $request->get('semester', 'Ganjil');
        $academic_year = $request->get('academic_year', '2024/2025');

        return view('admin.schedules.index', compact('schedules', 'grid', 'employees', 'subjects', 'classRooms', 'workloads', 'days', 'semester', 'academic_year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:class_rooms,id',
            'day_of_week' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,ahad',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'semester' => 'nullable|string',
            'academic_year' => 'nullable|string',
        ]);

        $validated['is_active'] = true;

        ScheduleSession::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Sesi jadwal berhasil ditambahkan.');
    }

    public function destroy(ScheduleSession $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Sesi jadwal berhasil dihapus.');
    }
}
