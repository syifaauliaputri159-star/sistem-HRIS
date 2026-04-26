@extends('adminlte::page')

@section('title', 'Riwayat Penggajian')

@section('content_header')
    <h1>Riwayat Payroll</h1>
@stop

@section('content')
    <div class="card card-outline card-danger">
        <div class="card-header">
            <h3 class="card-title">Data Gaji Karyawan</h3>
            <div class="card-tools">
                <a href="{{ route('payrolls.create') }}" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-invoice-dollar"></i> Buat Payroll Baru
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
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <i class="icon fas fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif
            <table id="table-payroll" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Bulan/Tahun</th>
                        <th>Karyawan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih (Net)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payrolls as $p)
                    <tr>
                        <td>{{ $p->month }} {{ $p->year }}</td>
                        <td>{{ $p->employee->full_name }}</td>
                        <td>Rp {{ number_format($p->basic_salary_snapshot) }}</td>
                        <td>Rp {{ number_format($p->allowance_snapshot) }}</td>
                        <td class="text-danger">- Rp {{ number_format($p->deductions) }}</td>
                        <td class="text-bold text-success">Rp {{ number_format($p->net_salary) }}</td>
                        <td class="text-center">
                        <a href="{{ route('payrolls.edit', $p->id) }}" class="btn btn-warning btn-xs">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <form action="{{ route('payrolls.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus riwayat gaji ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        
                        <button class="btn btn-default btn-xs" title="Cetak"><i class="fas fa-print"></i></button>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop