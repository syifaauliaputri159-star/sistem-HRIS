@extends('adminlte::page')

@section('title', 'Edit Jabatan')

@section('content_header')
    <h1>Edit Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <form action="{{ route('positions.update', $position->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="department_id" class="form-control">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $position->department_id == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Jabatan</label>
                        <input type="text" name="name" class="form-control" value="{{ $position->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Gaji Pokok</label>
                        <input type="number" name="base_salary" class="form-control" value="{{ $position->base_salary }}" required>
                    </div>
                    <div class="form-group">
                        <label>Tunjangan</label>
                        <input type="number" name="allowance" class="form-control" value="{{ $position->allowance }}" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    <a href="{{ route('positions.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop