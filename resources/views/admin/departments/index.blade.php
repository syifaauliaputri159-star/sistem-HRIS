@extends('adminlte::page')

@section('title', 'Data Departemen')

@section('content_header')
    <h1>Master Departemen</h1>
@stop

@section('content')
    <div class="card card-outline card-success">
        <div class="card-header">
            <h3 class="card-title">Daftar Departemen Organisasi</h3>
            <div class="card-tools">
                <a href="{{ route('departments.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Tambah Departemen
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <i class="icon fas fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif
            <table id="table-dept" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama Departemen</th>
                        <th>Jumlah Jabatan Terdaftar</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departments as $key => $dept)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $dept->name }}</td>
                        <td><span class="badge badge-info">{{ $dept->positions_count }} Jabatan</span></td>
                        <td class="text-center">
                        <a href="{{ route('departments.edit', $dept->id) }}" class="btn btn-warning btn-xs">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus departemen {{ $dept->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop