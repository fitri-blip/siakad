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
        if (!Schema::hasTable('jadwal_ujian')) {
            Schema::create('jadwal_ujian', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                $table->string('tipe')->nullable();
                $table->date('tanggal')->nullable();
                $table->time('jam_mulai')->nullable();
                $table->time('jam_selesai')->nullable();
                $table->foreignId('ruangan_id')->constrained('ruangan')->cascadeOnDelete();
                $table->string('pengawas')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('jadwal_ujian', function (Blueprint $table) {
                if (!Schema::hasColumn('jadwal_ujian', 'jadwal_id')) {
                    $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'tipe')) {
                    $table->string('tipe')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'tanggal')) {
                    $table->date('tanggal')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'jam_mulai')) {
                    $table->time('jam_mulai')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'jam_selesai')) {
                    $table->time('jam_selesai')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'ruangan_id')) {
                    $table->foreignId('ruangan_id')->constrained('ruangan')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'pengawas')) {
                    $table->string('pengawas')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('jadwal_ujian', 'updated_at')) {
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
        Schema::dropIfExists('jadwal_ujian');
    }
};
