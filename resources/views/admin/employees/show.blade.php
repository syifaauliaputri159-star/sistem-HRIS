@extends('adminlte::page')

@section('title', 'Detail Karyawan')

@section('content_header')
    <h1>Profil Karyawan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background=0D6EFD&color=fff"
                         alt="User profile picture">
                </div>

                <h3 class="profile-username text-center">{{ $employee->full_name }}</h3>
                <p class="text-muted text-center">{{ $employee->position->name }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>NIP</b> <a class="float-right text-primary">{{ $employee->nip }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b> 
                        <a class="float-right">
                            <span class="badge {{ $employee->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($employee->status) }}
                            </span>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <b>Gender</b> <a class="float-right">{{ $employee->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</a>
                    </li>
                </ul>

                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-block"><b>Edit Profil</b></a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#details" data-toggle="tab">Informasi Lengkap</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="active tab-pane" id="details">
                        <strong><i class="fas fa-building mr-1"></i> Departemen</strong>
                        <p class="text-muted">{{ $employee->position->department->name }}</p>
                        <hr>

                        <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                        <p class="text-muted">{{ $employee->email ?? '-' }}</p>
                        <hr>

                        <strong><i class="fas fa-calendar-alt mr-1"></i> Tanggal Bergabung</strong>
                        <p class="text-muted">{{ \Carbon\Carbon::parse($employee->join_date)->format('d F Y') }}</p>
                        <hr>

                        <strong><i class="fas fa-money-bill-wave mr-1"></i> Estimasi Gaji Bulanan</strong>
                        <p class="text-success text-bold">
                            Rp {{ number_format($employee->calculateTotalIncome(), 0, ',', '.') }}
                        </p>
                        <small class="text-muted">*Gaji Pokok + Tunjangan Jabatan</small>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('employees.index') }}" class="btn btn-default">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</div>
@stop