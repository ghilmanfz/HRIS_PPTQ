<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PayrollEntry;
use App\Models\PayrollPeriod;
use App\Models\PayrollSetting;
use App\Services\PayrollEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    // ── Index: list periods ────────────────────────────────────────────────────
    public function index()
    {
        $periods  = PayrollPeriod::orderByDesc('year')->orderByDesc('month')->get();
        $settings = PayrollSetting::orderBy('key')->get();

        return view('admin.payroll.index', compact('periods', 'settings'));
    }

    // ── Store: create a new period ────────────────────────────────────────────
    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'month'        => 'required|integer|min:1|max:12',
            'year'         => 'required|integer|min:2020|max:2099',
            'period_start' => 'required|date',
            'period_end'   => 'required|date|after_or_equal:period_start',
            'payment_date' => 'required|date',
        ]);

        $exists = PayrollPeriod::where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Periode ' . $validated['month'] . '/' . $validated['year'] . ' sudah ada.');
        }

        PayrollPeriod::create(array_merge($validated, ['status' => 'draft']));

        return back()->with('success', 'Periode payroll berhasil dibuat.');
    }

    // ── Show: detail entries for one period ───────────────────────────────────
    public function showPeriod(PayrollPeriod $period)
    {
        $entries = $period->entries()->with('employee')->get();

        return view('admin.payroll.detail', compact('period', 'entries'));
    }

    // ── Process: calculate all entries for a period ───────────────────────────
    public function process(PayrollPeriod $period)
    {
        if ($period->isSelesai()) {
            return back()->with('error', 'Periode ini sudah selesai dan tidak bisa diproses ulang.');
        }

        $engine = new PayrollEngine();
        $count  = $engine->processAll($period);

        $period->update(['status' => 'proses']);

        return back()->with('success', "Berhasil memproses {$count} slip gaji.");
    }

    // ── Finalize: mark period as selesai ──────────────────────────────────────
    public function finalize(PayrollPeriod $period)
    {
        if (!$period->isProses()) {
            return back()->with('error', 'Periode harus berstatus "proses" sebelum diselesaikan.');
        }

        $period->entries()->where('status', 'draft')->update(['status' => 'final']);
        $period->update(['status' => 'selesai']);

        return back()->with('success', 'Periode payroll telah diselesaikan. Semua slip gaji berstatus final.');
    }

    // ── Update a single entry (manual adjustment) ────────────────────────────
    public function updateEntry(Request $request, PayrollEntry $entry)
    {
        if ($entry->isPaid()) {
            return back()->with('error', 'Slip gaji yang sudah dibayar tidak dapat diedit.');
        }

        $validated = $request->validate([
            'tahfidz_bonus'        => 'nullable|numeric|min:0',
            'other_income'         => 'nullable|numeric|min:0',
            'other_income_note'    => 'nullable|string|max:255',
            'other_deduction'      => 'nullable|numeric|min:0',
            'other_deduction_note' => 'nullable|string|max:255',
            'infaq'                => 'nullable|numeric|min:0',
            'bpjs_health'          => 'nullable|numeric|min:0',
            'bpjs_employment'      => 'nullable|numeric|min:0',
            'koperasi'             => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string|max:500',
        ]);

        $entry->fill($validated);

        // Recalculate totals
        $grossIncome    = $entry->base_salary + $entry->teaching_pay + $entry->daily_pay
                        + $entry->transport_allowance + $entry->meal_allowance
                        + ($entry->tahfidz_bonus ?? 0) + ($entry->other_income ?? 0);
        $totalDeduction = $entry->infaq + $entry->bpjs_health + $entry->bpjs_employment
                        + $entry->koperasi + ($entry->other_deduction ?? 0);

        $entry->gross_income    = $grossIncome;
        $entry->total_deduction = $totalDeduction;
        $entry->net_income      = max(0, $grossIncome - $totalDeduction);
        $entry->save();

        return back()->with('success', 'Slip gaji berhasil diperbarui.');
    }

    // ── Update payroll settings ───────────────────────────────────────────────
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'settings'       => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'required|string',
        ]);

        foreach ($validated['settings'] as $item) {
            PayrollSetting::set($item['key'], $item['value']);
        }

        return back()->with('success', 'Pengaturan payroll berhasil disimpan.');
    }
}
