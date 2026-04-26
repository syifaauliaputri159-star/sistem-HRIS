@extends('adminlte::page')

@section('title', 'Tambah Jabatan')

@section('content_header')
    <h1>Tambah Jabatan Baru</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-info">
            <form action="{{ route('positions.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="department_id" class="form-control @error('department_id') is-invalid @enderror">
                            <option value="">-- Pilih Departemen --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Nama Jabatan</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Senior Web Developer" required>
                    </div>
                    <div class="form-group">
                        <label>Gaji Pokok</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="base_salary" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tunjangan</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="allowance" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-info">Simpan Jabatan</button>
                    <a href="{{ route('positions.index') }}" class="btn btn-default">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop