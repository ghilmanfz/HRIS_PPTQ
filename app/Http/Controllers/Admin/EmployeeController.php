<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_type') && $request->role_type !== 'semua') {
            $query->where('role_type', $request->role_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->orderBy('full_name')->paginate(10)->withQueryString();

        $totalStats = [
            'total' => Employee::count(),
            'aktif' => Employee::where('status', 'aktif')->count(),
            'cuti' => Employee::where('status', 'cuti')->count(),
            'nonaktif' => Employee::where('status', 'nonaktif')->count(),
        ];

        return view('admin.employees.index', compact('employees', 'totalStats'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.employees.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nik' => 'required|string|unique:employees,nik',
            'gender' => 'required|in:L,P',
            'role_type' => 'required|in:ustadz,ustadzah,staf',
            'position' => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'join_date' => 'nullable|date',
            'leave_balance' => 'nullable|integer|min:0',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'nip' => $validated['nik'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        if (!empty($validated['role_id'])) {
            $user->roles()->attach($validated['role_id']);
        }

        Employee::create([
            'user_id' => $user->id,
            'nik' => $validated['nik'],
            'full_name' => $validated['full_name'],
            'gender' => $validated['gender'],
            'role_type' => $validated['role_type'],
            'position' => $validated['position'] ?? null,
            'unit_kerja' => $validated['unit_kerja'] ?? null,
            'join_date' => $validated['join_date'] ?? null,
            'leave_balance' => $validated['leave_balance'] ?? 12,
            'status' => 'aktif',
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('employees.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        $employee->load('user', 'schedules.subject', 'schedules.classRoom', 'attendances', 'leaves', 'documents');
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('user.roles');
        $roles = Role::all();
        return view('admin.employees.edit', compact('employee', 'roles'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $employee->user_id,
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'password' => 'nullable|string|min:6',
            'nik' => 'required|string|unique:employees,nik,' . $employee->id,
            'gender' => 'required|in:L,P',
            'role_type' => 'required|in:ustadz,ustadzah,staf',
            'position' => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,cuti,nonaktif',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'join_date' => 'nullable|date',
            'leave_balance' => 'nullable|integer|min:0',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        $employee->update([
            'full_name' => $validated['full_name'],
            'nik' => $validated['nik'],
            'gender' => $validated['gender'],
            'role_type' => $validated['role_type'],
            'position' => $validated['position'] ?? null,
            'unit_kerja' => $validated['unit_kerja'] ?? null,
            'status' => $validated['status'],
            'address' => $validated['address'] ?? null,
            'join_date' => $validated['join_date'] ?? null,
            'leave_balance' => $validated['leave_balance'] ?? $employee->leave_balance,
        ]);

        $userData = [
            'name' => $validated['full_name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nip' => $validated['nik'],
            'phone' => $validated['phone'] ?? null,
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }
        $employee->user->update($userData);

        if (!empty($validated['role_id'])) {
            $employee->user->roles()->sync([$validated['role_id']]);
        }

        return redirect()->route('employees.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->user->delete();
        return redirect()->route('employees.index')->with('success', 'Pegawai berhasil dihapus.');
    }
}
