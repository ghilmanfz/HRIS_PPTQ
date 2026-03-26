<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth()->user()->employee;

        // Today's attendance
        $todayAttendance = $employee->attendances()->where('date', Carbon::today())->first();

        // Attendance history (last 30 days)
        $attendanceHistory = $employee->attendances()->orderBy('date', 'desc')->take(30)->get();

        // Leave history
        $leaveHistory = $employee->leaves()->orderBy('created_at', 'desc')->get();

        // Leave balance
        $leaveBalance = $employee->leave_balance;

        // Monthly stats
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $monthAttendances = $employee->attendances()->whereBetween('date', [$monthStart, $monthEnd])->get();
        $monthlyStats = [
            'hadir' => $monthAttendances->where('status', 'hadir')->count(),
            'izin'  => $monthAttendances->where('status', 'izin')->count(),
            'sakit' => $monthAttendances->where('status', 'sakit')->count(),
            'alpa'  => $monthAttendances->where('status', 'alpa')->count(),
        ];

        // Active attendance locations for GPS map display
        $attendanceLocations = AttendanceLocation::active()->get();

        return view('employee.attendance.index', compact(
            'employee', 'todayAttendance', 'attendanceHistory',
            'leaveHistory', 'leaveBalance', 'monthlyStats', 'attendanceLocations'
        ));
    }

    public function checkIn(Request $request)
    {
        $employee = auth()->user()->employee;
        $today    = Carbon::today();

        // GPS validation
        $latitude  = $request->get('latitude');
        $longitude = $request->get('longitude');

        $locationName = 'Lokasi Tidak Diketahui';
        $gpsValid     = false;

        if ($latitude && $longitude) {
            $activeLocations = AttendanceLocation::active()->get();

            if ($activeLocations->isEmpty()) {
                // No locations configured — allow check-in without GPS restriction
                $gpsValid = true;
                $locationName = 'Tidak Ada Lokasi Terdaftar';
            } else {
                foreach ($activeLocations as $loc) {
                    if ($loc->isWithinRadius((float) $latitude, (float) $longitude)) {
                        $gpsValid = true;
                        $locationName = $loc->name;
                        break;
                    }
                }
            }

            if (!$gpsValid) {
                return back()->with('error', 'Anda berada di luar jangkauan lokasi absen yang diizinkan. Pastikan Anda berada di dalam area yang telah ditentukan.');
            }
        } else {
            // No GPS data provided — check if any locations are configured
            $hasLocations = AttendanceLocation::active()->exists();
            if ($hasLocations) {
                return back()->with('error', 'GPS diperlukan untuk melakukan absensi. Mohon izinkan akses lokasi pada browser Anda.');
            }
            $locationName = 'Gedung Pusat Nurul Iman';
        }

        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employee->id, 'date' => $today],
            [
                'status'    => 'hadir',
                'check_in'  => Carbon::now()->format('H:i:s'),
                'location'  => $locationName,
                'latitude'  => $latitude,
                'longitude' => $longitude,
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            return back()->with('success', 'Check-in berhasil pada ' . Carbon::now()->format('H:i') . ' WIB di ' . $locationName . '.');
        }

        return back()->with('error', 'Anda sudah melakukan check-in hari ini.');
    }

    public function checkOut(Request $request)
    {
        $employee   = auth()->user()->employee;
        $attendance = $employee->attendances()->where('date', Carbon::today())->first();

        if ($attendance && !$attendance->check_out) {
            $attendance->update(['check_out' => Carbon::now()->format('H:i:s')]);
            return back()->with('success', 'Check-out berhasil pada ' . Carbon::now()->format('H:i') . ' WIB.');
        }

        return back()->with('error', 'Tidak dapat melakukan check-out.');
    }

    public function storeLeave(Request $request)
    {
        $employee = auth()->user()->employee;

        $validated = $request->validate([
            'type'       => 'required|in:izin,sakit,cuti',
            'reason'     => 'required|string|max:500',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        Leave::create([
            'employee_id' => $employee->id,
            'leave_code'  => Leave::generateCode(),
            'type'        => $validated['type'],
            'reason'      => $validated['reason'],
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'status'      => 'menunggu',
        ]);

        return redirect()->route('my-attendance.index')->with('success', 'Pengajuan izin/cuti berhasil dikirim.');
    }

    public function cancelLeave(Leave $leave)
    {
        if ($leave->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.');
        }

        $leave->delete();
        return redirect()->route('my-attendance.index')->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    public function leaveCreate()
    {
        $employee    = auth()->user()->employee;
        $leaveBalance = $employee->leave_balance;

        return view('employee.attendance.leave-create', compact('leaveBalance'));
    }
}

