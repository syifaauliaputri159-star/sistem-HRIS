<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        // Mengambil semua departemen dan menghitung jumlah karyawan di dalamnya
        $departments = Department::withCount('positions')->get();
        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'Departemen baru berhasil dibuat!');
    }

    // Menampilkan form edit departemen
    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    // Memproses pembaruan nama departemen
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', 'Nama departemen berhasil diperbarui!');
    }

    // Menghapus departemen dengan proteksi relasi
    public function destroy(Department $department)
    {
        // Cek apakah departemen ini masih memiliki jabatan (positions)
        if ($department->positions()->count() > 0) {
            return redirect()->back()->with('error', 'Departemen tidak bisa dihapus karena masih memiliki data jabatan di dalamnya!');
        }

        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Departemen berhasil dihapus!');
    }
}