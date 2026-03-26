<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $date = Carbon::parse($date);

        $employees = Employee::with(['user', 'attendances' => function ($q) use ($date) {
            $q->where('date', $date);
        }])->where('status', 'aktif')->get();

        $stats = [
            'total' => $employees->count(),
            'hadir' => $employees->filter(fn($e) => $e->attendances->first()?->status === 'hadir')->count(),
            'izin' => $employees->filter(fn($e) => in_array($e->attendances->first()?->status, ['izin', 'sakit']))->count(),
            'alpa' => $employees->filter(fn($e) => $e->attendances->first()?->status === 'alpa')->count(),
            'belum' => $employees->filter(fn($e) => !$e->attendances->first())->count(),
        ];

        // Pending leaves
        $pendingLeaves = Leave::with('employee')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        // Attendance records for this date (for the table view)
        $attendances = Attendance::with('employee')
            ->where('date', $date->format('Y-m-d'))
            ->orderBy('check_in')
            ->get();

        return view('admin.attendance.index', compact('employees', 'date', 'stats', 'pendingLeaves', 'attendances'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.employee_id' => 'required|exists:employees,id',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa,cuti',
            'attendances.*.check_in' => 'nullable|date_format:H:i',
            'attendances.*.check_out' => 'nullable|date_format:H:i',
        ]);

        foreach ($validated['attendances'] as $data) {
            Attendance::updateOrCreate(
                [
                    'employee_id' => $data['employee_id'],
                    'date' => $validated['date'],
                ],
                [
                    'status' => $data['status'],
                    'check_in' => $data['check_in'] ?? null,
                    'check_out' => $data['check_out'] ?? null,
                    'location' => 'Gedung Pusat Nurul Iman',
                ]
            );
        }

        return redirect()->route('attendance.index', ['date' => $validated['date']])
            ->with('success', 'Rekap kehadiran berhasil disimpan.');
    }

    public function approveLeave(Leave $leave)
    {
        $leave->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan izin/cuti berhasil disetujui.');
    }

    public function rejectLeave(Request $request, Leave $leave)
    {
        $leave->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $request->get('reason', ''),
        ]);

        return back()->with('success', 'Pengajuan izin/cuti ditolak.');
    }
}
