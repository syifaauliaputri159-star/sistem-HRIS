@extends('adminlte::page')

@section('title', 'Edit Payroll')

@section('content_header')
    <h1>Edit Slip Gaji</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <form action="{{ route('payrolls.update', $payroll->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Karyawan</label>
                        <select name="employee_id" class="form-control" readonly>
                            @foreach($employees as $e)
                                <option value="{{ $e->id }}" {{ $payroll->employee_id == $e->id ? 'selected' : '' }}>
                                    {{ $e->full_name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted text-red">*Disarankan tidak mengubah karyawan jika slip sudah terbit</small>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Bulan</label>
                            <select name="month" class="form-control">
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $m)
                                    <option value="{{ $m }}" {{ $payroll->month == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label>Tahun</label>
                            <input type="number" name="year" class="form-control" value="{{ $payroll->year }}">
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label>Potongan (Edit jika ada kesalahan)</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="deductions" class="form-control" value="{{ $payroll->deductions }}">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Perbarui Slip Gaji</button>
                    <a href="{{ route('payrolls.index') }}" class="btn btn-default">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop