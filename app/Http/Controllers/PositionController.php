<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        // Mengambil data jabatan beserta departemennya
        $positions = Position::with('department')->get();
        return view('admin.positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name'          => 'required|string|max:255',
            'base_salary'   => 'required|numeric',
            'allowance'     => 'required|numeric',
        ]);

        Position::create($validated);

        return redirect()->route('positions.index')->with('success', 'Jabatan baru berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Position $position)
    {
        $departments = Department::all();
        return view('admin.positions.edit', compact('position', 'departments'));
    }

    // Memproses update
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name'          => 'required|string|max:255',
            'base_salary'   => 'required|numeric',
            'allowance'     => 'required|numeric',
        ]);

        $position->update($validated);

        return redirect()->route('positions.index')->with('success', 'Data jabatan berhasil diubah!');
    }

    // Menghapus data
    public function destroy(Position $position)
    {
        // Cek apakah ada karyawan yang masih menggunakan jabatan ini
        if ($position->employees()->count() > 0) {
            return redirect()->back()->with('error', 'Jabatan tidak bisa dihapus karena masih memiliki karyawan!');
        }

        $position->delete();
        return redirect()->route('positions.index')->with('success', 'Jabatan berhasil dihapus!');
    }
}