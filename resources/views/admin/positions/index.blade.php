@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
    <h1>Daftar Jabatan</h1>
@stop

@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <h5><i class="icon fas fa-ban"></i> Error!</h5>
        {{ session('error') }}
    </div>
@endif

@section('content')
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">List Jabatan & Gaji</h3>
            <div class="card-tools">
                <a href="{{ route('positions.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Jabatan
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

            <table id="table-position" class="table table-bordered table-hover">
                <thead class="bg-info">
                    <tr>
                        <th>Nama Jabatan</th>
                        <th>Departemen</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($positions as $pos)
                    <tr>
                        <td>{{ $pos->name }}</td>
                        <td>{{ $pos->department->name }}</td>
                        <td>Rp {{ number_format($pos->base_salary, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($pos->allowance, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('positions.edit', $pos->id) }}" class="btn btn-warning btn-xs">
                                <i class="fas fa-edit"></i> 
                            </a>

                            <form action="{{ route('positions.destroy', $pos->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus jabatan ini?')">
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

@section('js')
    <script>
        $('#table-position').DataTable({
            "responsive": true, "autoWidth": false,
        });
    </script>
@stop