@extends('adminlte::page')

@section('title', 'Daftar Presensi')

@section('content_header')
    <h1>Presensi Karyawan</h1>
@stop

@section('content')
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">Log Kehadiran Harian</h3>
            <div class="card-tools">
                <a href="{{ route('attendances.create') }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-clock"></i> Catat Absen Manual
                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="table-attendance" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Karyawan</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $atd)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($atd->date)->format('d/m/Y') }}</td>
                        <td>{{ $atd->employee->full_name }}</td>
                        <td>{{ $atd->clock_in ?? '--:--' }}</td>
                        <td>{{ $atd->clock_out ?? '--:--' }}</td>
                        <td>{{ $atd->note ?? 'Hadir' }}</td>
                        <td>
                            @if($atd->clock_in && $atd->clock_out)
                                <span class="badge badge-success">Lengkap</span>
                            @elseif($atd->clock_in)
                                <span class="badge badge-warning">Belum Pulang</span>
                            @else
                                <span class="badge badge-danger">Izin/Sakit</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop