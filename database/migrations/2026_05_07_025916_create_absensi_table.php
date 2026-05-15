<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensi')) {
            Schema::create('absensi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                $table->date('tanggal');
                $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('absensi', function (Blueprint $table) {
                if (!Schema::hasColumn('absensi', 'mahasiswa_id')) {
                    $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('absensi', 'jadwal_id')) {
                    $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('absensi', 'tanggal')) {
                    $table->date('tanggal');
                }
                if (!Schema::hasColumn('absensi', 'status')) {
                    $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
                }
                if (!Schema::hasColumn('absensi', 'keterangan')) {
                    $table->text('keterangan')->nullable();
                }
                if (!Schema::hasColumn('absensi', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('absensi', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};