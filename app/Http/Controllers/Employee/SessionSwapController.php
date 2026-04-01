<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\ScheduleSession;
use App\Models\SessionSwap;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SessionSwapController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $mySwaps = SessionSwap::with(['requester', 'substitute', 'schedule'])
            ->where(function ($q) use ($employee) {
                $q->where('requester_id', $employee->id)
                  ->orWhere('substitute_id', $employee->id);
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        // Jadwal yang bisa ditukar (jadwal aktif milik diri sendiri)
        $mySchedules = $employee->schedules()->where('is_active', true)->with(['subject', 'classRoom'])->get();

        // Pengajar lain yang bisa jadi pengganti (is_teacher role, aktif, bukan diri sendiri)
        $teacherRoleIds = Role::where('is_teacher', true)->pluck('id');
        $otherTeachers  = Employee::where('status', 'aktif')
            ->where('id', '!=', $employee->id)
            ->whereHas('user', function ($q) use ($teacherRoleIds) {
                $q->whereHas('roles', function ($rq) use ($teacherRoleIds) {
                    $rq->whereIn('roles.id', $teacherRoleIds);
                });
            })
            ->get();

        return view('employee.session-swaps.index', compact('employee', 'mySwaps', 'mySchedules', 'otherTeachers'));
    }

    public function store(Request $request)
    {
        $employee = auth()->user()->employee;

        $validated = $request->validate([
            'substitute_id' => 'required|exists:employees,id|different:'.($employee->id ?? 0),
            'schedule_id'   => 'required|exists:schedule_sessions,id',
            'swap_date'     => 'required|date|after_or_equal:today',
            'reason'        => 'required|string|max:500',
        ]);

        // Pastikan jadwal adalah milik pengajar ini
        $schedule = ScheduleSession::where('id', $validated['schedule_id'])
            ->where('employee_id', $employee->id)
            ->firstOrFail();

        $start   = Carbon::parse($schedule->start_time);
        $end     = Carbon::parse($schedule->end_time);
        $hours   = round($end->diffInMinutes($start) / 60, 2);

        $substitute = Employee::findOrFail($validated['substitute_id']);

        SessionSwap::create([
            'requester_id'   => $employee->id,
            'substitute_id'  => $validated['substitute_id'],
            'schedule_id'    => $validated['schedule_id'],
            'swap_date'      => $validated['swap_date'],
            'reason'         => $validated['reason'],
            'status'         => 'menunggu',
            'session_hours'  => $hours,
            'requester_type' => $employee->employment_type,
            'substitute_type'=> $substitute->employment_type,
        ]);

        return back()->with('success', 'Request tukar jam berhasil dikirim. Menunggu persetujuan.');
    }

    public function cancel(SessionSwap $sessionSwap)
    {
        $employee = auth()->user()->employee;

        // Hanya requester yang bisa membatalkan, dan hanya jika masih menunggu
        abort_if($sessionSwap->requester_id !== $employee?->id, 403);

        if (!$sessionSwap->isPending()) {
            return back()->with('error', 'Request yang sudah diproses tidak bisa dibatalkan.');
        }

        $sessionSwap->update(['status' => 'ditolak', 'admin_note' => 'Dibatalkan oleh pemohon.']);

        return back()->with('success', 'Request tukar jam berhasil dibatalkan.');
    }
}
