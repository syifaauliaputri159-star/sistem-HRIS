<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Menampilkan Daftar Karyawan
    public function index()
    {
        $employees = Employee::with('position.department')->get(); 
        return view('admin.employees.index', compact('employees'));
    }

    // Menampilkan Form Tambah
    public function create()
    {
        $positions = Position::with('department')->get();
        return view('admin.employees.create', compact('positions'));
    }

    // Menyimpan Data ke Database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_id'   => 'required|exists:positions,id',
            'nip'           => 'required|unique:employees,nip',
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email',
            'gender'        => 'required|in:L,P',
            'join_date'     => 'required|date',
            'status'        => 'required|in:active,inactive',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
                         ->with('success', 'Karyawan berhasil ditambahkan!');
    }
    
    // Menampilkan Detail Data Karyawan
    public function show(Employee $employee)
    {
        // Eager load data relasi agar tidak berat saat loading
        $employee->load('position.department');
        
        return view('admin.employees.show', compact('employee'));
    }

    // Menampilkan form edit
    public function edit(Employee $employee)
    {
        $positions = Position::with('department')->get();
        return view('admin.employees.edit', compact('employee', 'positions'));
    }

    // Memproses perubahan data
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'position_id'   => 'required|exists:positions,id',
            'nip'           => 'required|unique:employees,nip,' . $employee->id,
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email,' . $employee->id,
            'gender'        => 'required|in:L,P',
            'join_date'     => 'required|date',
            'status'        => 'required|in:active,inactive',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
                        ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
                        ->with('success', 'Karyawan berhasil dihapus!');
    }
}