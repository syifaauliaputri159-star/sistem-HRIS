@extends('adminlte::page')

@section('title', 'Data Karyawan')

@section('content_header')
    <h1>Daftar Karyawan</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tabel Informasi Pegawai</h3>
            <div class="card-tools">
                <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Karyawan
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-check"></i> Sukses!</h5>
                    {{ session('success') }}
                </div>
            @endif

            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jabatan (Dept)</th>
                        <th>Gaji Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                    <tr>
                        <td>{{ $emp->nip }}</td>
                        <td>{{ $emp->full_name }}</td>
                        <td>{{ $emp->position->name }} ({{ $emp->position->department->name }})</td>
                        <td>Rp {{ number_format($emp->calculateTotalIncome(), 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $emp->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($emp->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-info btn-xs" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-warning btn-xs" title="Edit Data">
                                <i class="fas fa-edit"></i> 
                            </a>

                            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan {{ $emp->full_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" title="Hapus Data">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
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
        $(function () {
            $("#example1").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": false,
            });
        });
    </script>
@stop