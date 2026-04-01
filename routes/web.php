<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendance;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceLocationController;
use App\Http\Controllers\Admin\PayrollController as AdminPayroll;
use App\Http\Controllers\Admin\SessionSwapController as AdminSwap;
use App\Http\Controllers\Employee\ScheduleController as EmployeeSchedule;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendance;
use App\Http\Controllers\Employee\ProfileController;
use App\Http\Controllers\Employee\PayrollController as EmployeePayroll;
use App\Http\Controllers\Employee\SessionSwapController as EmployeeSwap;

// Portal / Landing
Route::get('/', [LoginController::class, 'showLoginForm'])->name('portal');

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =============================================
// SEMUA ROUTE UNIFIED - tanpa prefix admin/employee
// Akses dikontrol oleh permission per modul
// =============================================
Route::middleware(['auth'])->group(function () {

    // Dashboard (semua user)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard Admin (hanya user dengan module dashboard_admin)
    Route::get('/dashboard-admin', [DashboardController::class, 'adminDashboard'])
        ->middleware('module:dashboard_admin')
        ->name('dashboard.admin');

    // ---- MODUL: Manajemen Pegawai ----
    Route::middleware(['module:manajemen_pegawai'])->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    });

    // ---- MODUL: Jadwal Mengajar (admin: kelola semua, employee: lihat jadwal sendiri) ----
    Route::get('/schedules', [ScheduleController::class, 'index'])
        ->middleware('module:jadwal_tugas,create')
        ->name('schedules.index');
    Route::post('/schedules', [ScheduleController::class, 'store'])
        ->middleware('module:jadwal_tugas,create')
        ->name('schedules.store');
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])
        ->middleware('module:jadwal_tugas,delete')
        ->name('schedules.destroy');

    // Jadwal saya (employee)
    Route::get('/my-schedule', [EmployeeSchedule::class, 'index'])
        ->middleware('module:jadwal_tugas')
        ->name('my-schedule');

    // ---- MODUL: Kehadiran & Izin (admin: kelola rekap semua pegawai) ----
    Route::middleware(['module:presensi_kehadiran,create'])->group(function () {
        Route::get('/attendance', [AdminAttendance::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AdminAttendance::class, 'store'])->name('attendance.store');
        Route::post('/attendance/leaves/{leave}/approve', [AdminAttendance::class, 'approveLeave'])->name('attendance.approve-leave');
        Route::post('/attendance/leaves/{leave}/reject', [AdminAttendance::class, 'rejectLeave'])->name('attendance.reject-leave');
    });

    // ---- MODUL: Presensi mandiri pegawai (check-in/out & izin sendiri) ----
    Route::middleware(['module:presensi_kehadiran'])->group(function () {
        Route::get('/my-attendance', [EmployeeAttendance::class, 'index'])->name('my-attendance.index');
        Route::post('/my-attendance/check-in', [EmployeeAttendance::class, 'checkIn'])->name('my-attendance.check-in');
        Route::post('/my-attendance/check-out', [EmployeeAttendance::class, 'checkOut'])->name('my-attendance.check-out');
        Route::get('/my-attendance/leave/create', [EmployeeAttendance::class, 'leaveCreate'])->name('my-attendance.leave-create');
        Route::post('/my-attendance/leave', [EmployeeAttendance::class, 'storeLeave'])->name('my-attendance.leave-store');
        Route::delete('/my-attendance/leave/{leave}', [EmployeeAttendance::class, 'cancelLeave'])->name('my-attendance.leave-cancel');
    });

    // ---- MODUL: Laporan ----
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('module:laporan_strategis')
        ->name('reports.index');

    // ---- MODUL: Lokasi Absen (admin) ----
    Route::middleware(['module:presensi_kehadiran,create'])->group(function () {
        Route::get('/attendance-locations', [AttendanceLocationController::class, 'index'])->name('attendance-locations.index');
        Route::post('/attendance-locations', [AttendanceLocationController::class, 'store'])->name('attendance-locations.store');
        Route::put('/attendance-locations/{attendanceLocation}', [AttendanceLocationController::class, 'update'])->name('attendance-locations.update');
        Route::delete('/attendance-locations/{attendanceLocation}', [AttendanceLocationController::class, 'destroy'])->name('attendance-locations.destroy');
    });

    // ---- MODUL: Pengumuman ----
    Route::middleware(['module:pengumuman'])->group(function () {
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AnnouncementController::class, 'store'])
            ->middleware('module:pengumuman,create')->name('announcements.store');
        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->middleware('module:pengumuman,update')->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
            ->middleware('module:pengumuman,delete')->name('announcements.destroy');
    });

    // ---- MODUL: Manajemen User ----
    Route::middleware(['module:manajemen_user'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])
            ->middleware('module:manajemen_user,create')->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('module:manajemen_user,update')->name('users.update');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->middleware('module:manajemen_user,update')->name('users.reset-password');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware('module:manajemen_user,delete')->name('users.destroy');
    });

    // ---- MODUL: Manajemen Role ----
    Route::middleware(['module:manajemen_role'])->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])
            ->middleware('module:manajemen_role,create')->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])
            ->middleware('module:manajemen_role,update')->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('module:manajemen_role,delete')->name('roles.destroy');
    });

    // ---- Profil (semua user) ----
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ---- MODUL: Tukar Jam (admin: kelola semua; pengajar: request & lihat sendiri) ----
    Route::middleware(['module:tukar_jam'])->group(function () {
        // Admin / Pengurus Akademik
        Route::get('/session-swaps', [AdminSwap::class, 'index'])
            ->name('session-swaps.index');
        Route::post('/session-swaps', [AdminSwap::class, 'store'])
            ->middleware('module:tukar_jam,create')->name('session-swaps.store');
        Route::post('/session-swaps/{sessionSwap}/approve', [AdminSwap::class, 'approve'])
            ->middleware('module:tukar_jam,update')->name('session-swaps.approve');
        Route::post('/session-swaps/{sessionSwap}/reject', [AdminSwap::class, 'reject'])
            ->middleware('module:tukar_jam,update')->name('session-swaps.reject');

        // Pengajar: lihat & buat request sendiri
        Route::get('/my-swaps', [EmployeeSwap::class, 'index'])->name('my-swaps.index');
        Route::post('/my-swaps', [EmployeeSwap::class, 'store'])
            ->middleware('module:tukar_jam,create')->name('my-swaps.store');
        Route::post('/my-swaps/{sessionSwap}/cancel', [EmployeeSwap::class, 'cancel'])
            ->name('my-swaps.cancel');
    });

    // ---- MODUL: Payroll (HRD: kelola; Pengajar/Staf: lihat slip sendiri) ----
    Route::middleware(['module:payroll'])->group(function () {
        // Admin Payroll
        Route::get('/payroll', [AdminPayroll::class, 'index'])->name('payroll.index');
        Route::post('/payroll/periods', [AdminPayroll::class, 'storePeriod'])
            ->middleware('module:payroll,create')->name('payroll.periods.store');
        Route::get('/payroll/periods/{period}', [AdminPayroll::class, 'showPeriod'])->name('payroll.periods.show');
        Route::post('/payroll/periods/{period}/process', [AdminPayroll::class, 'process'])
            ->middleware('module:payroll,create')->name('payroll.periods.process');
        Route::post('/payroll/periods/{period}/finalize', [AdminPayroll::class, 'finalize'])
            ->middleware('module:payroll,update')->name('payroll.periods.finalize');
        Route::put('/payroll/entries/{entry}', [AdminPayroll::class, 'updateEntry'])
            ->middleware('module:payroll,update')->name('payroll.entries.update');
        Route::put('/payroll/settings', [AdminPayroll::class, 'updateSettings'])
            ->middleware('module:payroll,update')->name('payroll.settings.update');

        // Pegawai: lihat slip gaji sendiri
        Route::get('/my-payroll', [EmployeePayroll::class, 'index'])->name('my-payroll.index');
        Route::get('/my-payroll/{entry}', [EmployeePayroll::class, 'show'])->name('my-payroll.show');
    });

    // ---- Backward compat: old /admin/* & /employee/* redirect ke unified ----
    Route::redirect('/admin/dashboard', '/dashboard', 301);
    Route::redirect('/employee/dashboard', '/dashboard', 301);
    Route::redirect('/admin/employees', '/employees', 301);
    Route::redirect('/admin/schedules', '/schedules', 301);
    Route::redirect('/admin/attendance', '/attendance', 301);
    Route::redirect('/admin/reports', '/reports', 301);
    Route::redirect('/admin/announcements', '/announcements', 301);
    Route::redirect('/admin/users', '/users', 301);
    Route::redirect('/admin/roles', '/roles', 301);
    Route::redirect('/employee/schedule', '/my-schedule', 301);
    Route::redirect('/employee/attendance', '/my-attendance', 301);
    Route::redirect('/employee/profile', '/profile', 301);
});
