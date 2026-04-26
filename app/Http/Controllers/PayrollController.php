<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee.position')->orderBy('created_at', 'desc')->get();
        return view('admin.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::with('position')->where('status', 'active')->get();
        return view('admin.payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month'       => 'required',
            'year'        => 'required',
            'deductions'  => 'required|numeric|min:0',
        ]);

        $employee = Employee::with('position')->find($request->employee_id);
        
        // Mengambil snapshot gaji saat ini agar jika di masa depan gaji naik, data lama tidak berubah
        $basicSalary = $employee->position->base_salary;
        $allowance   = $employee->position->allowance;
        $netSalary   = ($basicSalary + $allowance) - $request->deductions;

        Payroll::create([
            'employee_id'           => $employee->id,
            'month'                 => $request->month,
            'year'                  => $request->year,
            'basic_salary_snapshot' => $basicSalary,
            'allowance_snapshot'    => $allowance,
            'deductions'            => $request->deductions,
            'net_salary'            => $netSalary,
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Slip gaji berhasil diterbitkan!');
    }

    // Menampilkan form edit payroll
    public function edit(Payroll $payroll)
    {
        $employees = Employee::all();
        return view('admin.payrolls.edit', compact('payroll', 'employees'));
    }

    // Memproses pembaruan data payroll
    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'employee_id' => 'required',
            'month'       => 'required',
            'year'        => 'required',
            'deductions'  => 'required|numeric|min:0',
        ]);

        $employee = Employee::with('position')->find($request->employee_id);
        
        // Hitung ulang net_salary berdasarkan snapshot yang mungkin berubah atau tetap
        $basicSalary = $payroll->basic_salary_snapshot;
        $allowance   = $payroll->allowance_snapshot;
        $netSalary   = ($basicSalary + $allowance) - $request->deductions;

        $payroll->update([
            'employee_id' => $request->employee_id,
            'month'       => $request->month,
            'year'        => $request->year,
            'deductions'  => $request->deductions,
            'net_salary'  => $netSalary,
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Data payroll berhasil diperbarui!');
    }

    // Menghapus data payroll
    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('payrolls.index')->with('success', 'Data payroll berhasil dihapus!');
    }
}