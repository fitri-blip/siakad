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
        if (!Schema::hasTable('periode_krs')) {
            Schema::create('periode_krs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                $table->string('nama_periode');
                $table->date('tgl_mulai')->nullable();
                $table->date('tgl_selesai')->nullable();
                $table->string('status')->default('nonaktif');
                $table->timestamps();
            });
        } else {
            Schema::table('periode_krs', function (Blueprint $table) {
                if (!Schema::hasColumn('periode_krs', 'tahun_ajaran_id')) {
                    $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('periode_krs', 'nama_periode')) {
                    $table->string('nama_periode');
                }
                if (!Schema::hasColumn('periode_krs', 'tgl_mulai')) {
                    $table->date('tgl_mulai')->nullable();
                }
                if (!Schema::hasColumn('periode_krs', 'tgl_selesai')) {
                    $table->date('tgl_selesai')->nullable();
                }
                if (!Schema::hasColumn('periode_krs', 'status')) {
                    $table->string('status')->default('nonaktif');
                }
                if (!Schema::hasColumn('periode_krs', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('periode_krs', 'updated_at')) {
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
        Schema::dropIfExists('periode_krs');
    }
};
