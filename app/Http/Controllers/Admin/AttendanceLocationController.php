<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLocation;
use Illuminate\Http\Request;

class AttendanceLocationController extends Controller
{
    public function index()
    {
        $locations = AttendanceLocation::orderBy('is_active', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.attendance-locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string|max:500',
            'latitude'      => 'required|numeric|between:-90,90',
            'longitude'     => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:5000',
            'notes'         => 'nullable|string|max:1000',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        AttendanceLocation::create($validated);

        return back()->with('success', 'Lokasi absen "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function update(Request $request, AttendanceLocation $attendanceLocation)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string|max:500',
            'latitude'      => 'required|numeric|between:-90,90',
            'longitude'     => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:5000',
            'notes'         => 'nullable|string|max:1000',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $attendanceLocation->update($validated);

        return back()->with('success', 'Lokasi absen berhasil diperbarui.');
    }

    public function destroy(AttendanceLocation $attendanceLocation)
    {
        $name = $attendanceLocation->name;
        $attendanceLocation->delete();

        return back()->with('success', 'Lokasi absen "' . $name . '" berhasil dihapus.');
    }
}
