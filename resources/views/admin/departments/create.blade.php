@extends('adminlte::page')

@section('title', 'Tambah Departemen')

@section('content_header')
    <h1>Tambah Departemen</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-success">
            <form action="{{ route('departments.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama Departemen</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               id="name" placeholder="Misal: Human Resource Development" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-default">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop