<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\PayrollEntry;
use App\Models\PayrollPeriod;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $entries = PayrollEntry::where('employee_id', $employee->id)
            ->with('period')
            ->orderByDesc('created_at')
            ->get();

        $latestEntry = $entries->first();
        $period      = $latestEntry?->period;

        return view('employee.payroll.index', compact('employee', 'entries', 'latestEntry', 'period'));
    }

    public function show(PayrollEntry $entry)
    {
        $employee = auth()->user()->employee;

        // Pastikan hanya slip milik sendiri yang bisa dilihat
        abort_if($entry->employee_id !== $employee?->id, 403, 'Akses ditolak.');

        $period = $entry->period;

        return view('employee.payroll.slip', compact('employee', 'entry', 'period'));
    }
}
