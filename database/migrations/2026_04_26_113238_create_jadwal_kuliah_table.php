<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('jadwal_kuliah')) {
            Schema::create('jadwal_kuliah', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
                $table->foreignId('ruangan_id')->constrained('ruangan')->cascadeOnDelete();
                $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                $table->string('kelas')->nullable();
                $table->string('hari')->nullable();
                $table->time('jam_mulai')->nullable();
                $table->time('jam_selesai')->nullable();
                $table->unsignedInteger('kuota')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('jadwal_kuliah', function (Blueprint $table) {
                if (!Schema::hasColumn('jadwal_kuliah', 'mk_id')) {
                    $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'dosen_id')) {
                    $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'ruangan_id')) {
                    $table->foreignId('ruangan_id')->constrained('ruangan')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'tahun_ajaran_id')) {
                    $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'kelas')) {
                    $table->string('kelas')->nullable();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'hari')) {
                    $table->string('hari')->nullable();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'jam_mulai')) {
                    $table->time('jam_mulai')->nullable();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'jam_selesai')) {
                    $table->time('jam_selesai')->nullable();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'kuota')) {
                    $table->unsignedInteger('kuota')->default(0);
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('jadwal_kuliah', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_kuliah');
    }
};
