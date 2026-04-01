<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollEntry;
use App\Models\PayrollPeriod;
use App\Models\PayrollSetting;
use App\Models\SwapPayrollLog;
use Carbon\Carbon;

class PayrollEngine
{
    protected array $settings;

    public function __construct()
    {
        $this->settings = PayrollSetting::allAsArray();
    }

    /**
     * Calculate (or recalculate) a payroll entry for one employee for one period.
     * Returns the (unsaved) PayrollEntry — caller decides whether to save.
     */
    public function calculate(Employee $employee, PayrollPeriod $period): PayrollEntry
    {
        $s = $this->settings;

        $employmentType = $employee->employment_type ?? 'tetap';

        // ── Base pay ───────────────────────────────────────────────────────────
        $baseSalary       = 0;
        $teachingPay      = 0;
        $dailyPay         = 0;
        $teachingHours    = 0;
        $swapHoursAdded   = 0;
        $swapHoursDeducted = 0;
        $hourlyRateSnap   = 0;
        $dailyRateSnap    = 0;
        $workingDays      = 0;

        if ($employmentType === 'tetap') {
            $baseSalary = (float) ($employee->monthly_salary ?? 0);
        }

        if ($employmentType === 'honorer') {
            // Count teaching hours from schedules within this period
            $teachingHours    = $this->countTeachingHours($employee, $period);
            // Apply swap adjustments
            [$swapHoursAdded, $swapHoursDeducted] = $this->getSwapHours($employee, $period);
            $netHours         = $teachingHours + $swapHoursAdded - $swapHoursDeducted;
            $hourlyRateSnap   = (float) ($s['hourly_rate'] ?? 0);
            $teachingPay      = $netHours * $hourlyRateSnap;
        }

        if ($employmentType === 'harian') {
            $workingDays    = $this->countWorkingDays($employee, $period);
            $dailyRateSnap  = (float) ($employee->daily_rate ?? $s['daily_rate'] ?? 0);
            $dailyPay       = $workingDays * $dailyRateSnap;
        }

        // ── Allowances ─────────────────────────────────────────────────────────
        $transportAllowance = (float) ($s['transport_allowance'] ?? 0);
        $mealAllowance      = (float) ($s['meal_allowance'] ?? 0);

        // ── Gross ──────────────────────────────────────────────────────────────
        $grossIncome = $baseSalary + $teachingPay + $dailyPay + $transportAllowance + $mealAllowance;

        // ── Deductions ─────────────────────────────────────────────────────────
        $infaq          = (float) ($s['infaq_fixed'] ?? 0);
        $bpjsHealth     = (float) ($s['bpjs_health'] ?? 0);
        $bpjsEmployment = (float) ($s['bpjs_employment'] ?? 0);
        $koperasi       = (float) ($s['koperasi'] ?? 0);

        $totalDeduction = $infaq + $bpjsHealth + $bpjsEmployment + $koperasi;

        // ── Net ────────────────────────────────────────────────────────────────
        $netIncome = max(0, $grossIncome - $totalDeduction);

        // ── Build entry (unsaved) ──────────────────────────────────────────────
        $entry = new PayrollEntry([
            'payroll_period_id'       => $period->id,
            'employee_id'             => $employee->id,
            'employment_type_snapshot'=> $employmentType,
            // Income
            'base_salary'             => $baseSalary,
            'teaching_hours'          => $teachingHours,
            'hourly_rate_snapshot'    => $hourlyRateSnap,
            'teaching_pay'            => $teachingPay,
            'swap_hours_added'        => $swapHoursAdded,
            'swap_hours_deducted'     => $swapHoursDeducted,
            'working_days'            => $workingDays,
            'daily_rate_snapshot'     => $dailyRateSnap,
            'daily_pay'               => $dailyPay,
            'transport_allowance'     => $transportAllowance,
            'meal_allowance'          => $mealAllowance,
            'tahfidz_bonus'           => 0,
            'other_income'            => 0,
            // Deductions
            'infaq'                   => $infaq,
            'bpjs_health'             => $bpjsHealth,
            'bpjs_employment'         => $bpjsEmployment,
            'pph21'                   => 0,
            'koperasi'                => $koperasi,
            'other_deduction'         => 0,
            // Totals
            'gross_income'            => $grossIncome,
            'total_deduction'         => $totalDeduction,
            'net_income'              => $netIncome,
            'status'                  => 'draft',
        ]);

        return $entry;
    }

    /**
     * Generate (or refresh) all entries for a period. Skips employees already marked "paid".
     */
    public function processAll(PayrollPeriod $period): int
    {
        $employees = Employee::where('status', 'aktif')->get();
        $count = 0;

        foreach ($employees as $employee) {
            $existing = PayrollEntry::where('payroll_period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->first();

            // Don't overwrite a paid slip
            if ($existing && $existing->isPaid()) {
                continue;
            }

            $entry = $this->calculate($employee, $period);

            if ($existing) {
                $existing->fill($entry->toArray())->save();
            } else {
                $entry->save();
            }

            $count++;
        }

        return $count;
    }

    // ─────────────────────────── Private Helpers ──────────────────────────────

    /**
     * Count actual teaching hours from schedule sessions within the period.
     * Each session's duration is in hours.
     */
    private function countTeachingHours(Employee $employee, PayrollPeriod $period): float
    {
        $sessions = $employee->schedules()
            ->where('is_active', true)
            ->get();

        // We count per-week hours × number of weeks in period
        $weeklyHours = $sessions->sum(function ($session) {
            $start = Carbon::parse($session->start_time);
            $end   = Carbon::parse($session->end_time);
            return $end->diffInMinutes($start) / 60;
        });

        // How many weeks in this period?
        $periodStart = $period->period_start ?? Carbon::create($period->year, $period->month, 1)->startOfMonth();
        $periodEnd   = $period->period_end   ?? Carbon::create($period->year, $period->month, 1)->endOfMonth();
        $weeks = ceil($periodStart->diffInDays($periodEnd) / 7);

        return round($weeklyHours * $weeks, 2);
    }

    /**
     * Count attendance-based working days within the period (for harian employees).
     */
    private function countWorkingDays(Employee $employee, PayrollPeriod $period): int
    {
        $periodStart = $period->period_start ?? Carbon::create($period->year, $period->month, 1)->startOfMonth();
        $periodEnd   = $period->period_end   ?? Carbon::create($period->year, $period->month, 1)->endOfMonth();

        return $employee->attendances()
            ->where('status', 'hadir')
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->count();
    }

    /**
     * Return [hoursAdded, hoursDeducted] from approved swaps in this period.
     */
    private function getSwapHours(Employee $employee, PayrollPeriod $period): array
    {
        $logs = SwapPayrollLog::where('employee_id', $employee->id)
            ->where('payroll_period_id', $period->id)
            ->get();

        $added    = $logs->sum('hours_added');
        $deducted = $logs->sum('hours_deducted');

        return [(float) $added, (float) $deducted];
    }
}
