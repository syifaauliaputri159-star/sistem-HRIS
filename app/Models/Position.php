<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = ['department_id', 'name', 'base_salary', 'allowance'];

    // Relasi: Jabatan dimiliki oleh satu Departemen
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Relasi: Satu Jabatan bisa dimiliki banyak Karyawan
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}