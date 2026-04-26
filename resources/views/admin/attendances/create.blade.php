@extends('adminlte::page')

@section('title', 'Input Absensi')

@section('content_header')
    <h1>Input Absensi Manual</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <form action="{{ route('attendances.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Karyawan</label>
                        <select name="employee_id" class="form-control select2" required>
                            @foreach($employees as $e)
                                <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Jam Masuk</label>
                                <input type="time" name="clock_in" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Jam Pulang</label>
                                <input type="time" name="clock_out" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Keterangan Tambahan</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Sakit dengan surat dokter / Izin acara keluarga"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Simpan Presensi</button>
                    <a href="{{ route('attendances.index') }}" class="btn btn-default">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop