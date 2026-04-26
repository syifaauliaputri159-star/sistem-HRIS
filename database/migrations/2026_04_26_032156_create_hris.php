<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. TABEL DEPARTEMEN
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->timestamps();
        });

        // 2. TABEL JABATAN
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->string('name'); 
            $table->integer('base_salary'); 
            $table->integer('allowance'); 
            $table->timestamps();
        });

        // 3. TABEL KARYAWAN (Core Data)
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained();
            $table->string('nip')->unique(); 
            $table->string('full_name');
            $table->string('email')->unique();
            $table->enum('gender', ['L', 'P']);
            $table->date('join_date');
            $table->enum('status', ['active', 'inactive', 'resigned']);
            $table->timestamps();
        });

        // 4. TABEL ABSENSI
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->time('clock_in')->nullable();
            $table->time('clock_out')->nullable();
            $table->string('note')->nullable(); 
            $table->timestamps();
        });

        // 5. TABEL PAYROLL (Penggajian)
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained();
            $table->string('month'); 
            $table->year('year');
            $table->integer('basic_salary_snapshot'); 
            $table->integer('allowance_snapshot');
            $table->integer('deductions'); 
            $table->integer('net_salary'); 
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('departments');
    }
};