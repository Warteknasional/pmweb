<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom role_id di tabel users bawaan Laravel
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'role_id')) {
                    $table->integer('role_id')->default(3)->comment('1: Admin, 2: Guru, 3: Siswa')->after('password');
                }
            });
        }

        // 2. Tabel Mata Pelajaran
        Schema::create('mata_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // 3. Tabel Teachers
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->decimal('base_salary', 10, 2)->default(1000000.00);
            $table->timestamps();
        });

        // 4. Tabel Wali Murid
        Schema::create('wali_murids', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->timestamps();
        });

        // 5. Tabel Students
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('wali_murid_id')->constrained('wali_murids')->onDelete('cascade');
            $table->string('name');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 6. Tabel Schedules
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->onDelete('cascade');
            $table->string('day', 20);
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });

        // 7. Tabel Attendances
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpha'])->default('hadir');
            $table->date('attendance_date');
            $table->timestamps();
        });

        // 8. Tabel Pengumuman
        Schema::create('pengungumans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengungumans');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('students');
        Schema::dropIfExists('wali_murids');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('mata_pelajarans');
        
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'role_id')) {
                    $table->dropColumn('role_id');
                }
            });
        }
    }
};