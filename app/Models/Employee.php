<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['position_id', 'nip', 'full_name', 'email', 'gender', 'join_date', 'status'];

    // Relasi: Karyawan memiliki satu Jabatan
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    // Relasi: Karyawan memiliki banyak catatan Absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Penerapan OOP (Encapsulation): Fungsi untuk menghitung total pendapatan
    public function calculateTotalIncome()
    {
        // Mengakses data dari relasi Position
        $gajiPokok = $this->position->base_salary;
        $tunjangan = $this->position->allowance;

        return $gajiPokok + $tunjangan;
    }
}