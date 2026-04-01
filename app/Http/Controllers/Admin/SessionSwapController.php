<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Role;
use App\Models\ScheduleSession;
use App\Models\SessionSwap;
use App\Models\SwapPayrollLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SessionSwapController extends Controller
{
    // ── Index: semua request tukar jam ────────────────────────────────────────
    public function index(Request $request)
    {
        $swaps = SessionSwap::with(['requester', 'substitute', 'schedule', 'approver'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.session-swaps.index', compact('swaps'));
    }

    // ── Store: admin membuat request tukar jam langsung ───────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_id'  => 'required|exists:employees,id',
            'substitute_id' => 'required|exists:employees,id|different:requester_id',
            'schedule_id'   => 'required|exists:schedule_sessions,id',
            'swap_date'     => 'required|date',
            'reason'        => 'nullable|string|max:500',
        ]);

        $schedule = ScheduleSession::findOrFail($validated['schedule_id']);
        $start    = Carbon::parse($schedule->start_time);
        $end      = Carbon::parse($schedule->end_time);
        $hours    = round($end->diffInMinutes($start) / 60, 2);

        $requester  = Employee::findOrFail($validated['requester_id']);
        $substitute = Employee::findOrFail($validated['substitute_id']);

        $swap = SessionSwap::create([
            'requester_id'    => $validated['requester_id'],
            'substitute_id'   => $validated['substitute_id'],
            'schedule_id'     => $validated['schedule_id'],
            'swap_date'       => $validated['swap_date'],
            'reason'          => $validated['reason'],
            'status'          => 'disetujui', // Admin langsung setujui
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
            'session_hours'   => $hours,
            'requester_type'  => $requester->employment_type,
            'substitute_type' => $substitute->employment_type,
            'admin_note'      => 'Dibuat langsung oleh admin.',
        ]);

        $this->createSwapPayrollLogs($swap);

        return back()->with('success', "Tukar jam {$swap->swap_code} berhasil dicatat.");
    }

    // ── Approve a pending request ─────────────────────────────────────────────
    public function approve(Request $request, SessionSwap $sessionSwap)
    {
        if (!$sessionSwap->isPending()) {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        $sessionSwap->update([
            'status'      => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_note'  => $request->input('admin_note'),
        ]);

        $this->createSwapPayrollLogs($sessionSwap->fresh());

        return back()->with('success', "Request tukar jam {$sessionSwap->swap_code} disetujui.");
    }

    // ── Reject a pending request ──────────────────────────────────────────────
    public function reject(Request $request, SessionSwap $sessionSwap)
    {
        if (!$sessionSwap->isPending()) {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        $sessionSwap->update([
            'status'     => 'ditolak',
            'admin_note' => $request->input('admin_note'),
        ]);

        return back()->with('success', "Request tukar jam {$sessionSwap->swap_code} ditolak.");
    }

    // ── Helper: buat SwapPayrollLog untuk periode aktif (draft/proses) ────────
    private function createSwapPayrollLogs(SessionSwap $swap): void
    {
        $swapDate = Carbon::parse($swap->swap_date);

        // Cari periode payroll yang mencakup tanggal swap (status draft atau proses)
        $period = PayrollPeriod::where('status', '!=', 'selesai')
            ->whereDate('period_start', '<=', $swapDate)
            ->whereDate('period_end',   '>=', $swapDate)
            ->first();

        if (!$period) return; // Tidak ada periode aktif yang mencakup tanggal swap

        $hours = (float) $swap->session_hours;

        // Log untuk requester: jam dikurangi (dia tidak mengajar)
        if ($swap->requester_id) {
            SwapPayrollLog::firstOrCreate(
                ['session_swap_id' => $swap->id, 'employee_id' => $swap->requester_id, 'payroll_period_id' => $period->id],
                ['hours_added' => 0, 'hours_deducted' => $hours, 'pay_effect' => 0,
                 'note' => "Tukar jam {$swap->swap_code}: tidak mengajar, jam dikurangi {$hours}j"]
            );
        }

        // Log untuk substitute: jam ditambah (dia yang mengajar menggantikan)
        if ($swap->substitute_id) {
            SwapPayrollLog::firstOrCreate(
                ['session_swap_id' => $swap->id, 'employee_id' => $swap->substitute_id, 'payroll_period_id' => $period->id],
                ['hours_added' => $hours, 'hours_deducted' => 0, 'pay_effect' => 0,
                 'note' => "Tukar jam {$swap->swap_code}: mengajar pengganti, jam ditambah {$hours}j"]
            );
        }
    }
