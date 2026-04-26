@extends('adminlte::page')

@section('title', 'Buat Payroll')

@section('content_header')
    <h1>Generate Payroll</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-danger">
            <form action="{{ route('payrolls.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Karyawan</label>
                        <select name="employee_id" class="form-control select2">
                            @foreach($employees as $e)
                                <option value="{{ $e->id }}">
                                    {{ $e->full_name }} ({{ $e->position->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Bulan</label>
                            <select name="month" class="form-control">
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $m)
                                    <option value="{{ $m }}">{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label>Tahun</label>
                            <input type="number" name="year" class="form-control" value="{{ date('Y') }}">
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label>Potongan (Pajak/BPJS/Sanksi)</label>
                        <input type="number" name="deductions" class="form-control" value="0">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-danger btn-block">Simpan & Terbitkan Slip</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop