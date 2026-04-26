<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        // Mengambil absensi terbaru
        $attendances = Attendance::with('employee')->orderBy('date', 'desc')->get();
        return view('admin.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        return view('admin.attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date'        => 'required|date',
            'clock_in'    => 'nullable',
            'clock_out'   => 'nullable',
            'note'        => 'nullable|string'
        ]);

        Attendance::create($request->all());

        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil dicatat!');
    }
}