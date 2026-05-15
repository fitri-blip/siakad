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
        if (!Schema::hasTable('krs')) {
            Schema::create('krs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                $table->foreignId('periode_krs_id')->constrained('periode_krs')->cascadeOnDelete();
                $table->string('status')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('krs', function (Blueprint $table) {
                if (!Schema::hasColumn('krs', 'mahasiswa_id')) {
                    $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('krs', 'jadwal_id')) {
                    $table->foreignId('jadwal_id')->constrained('jadwal_kuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('krs', 'periode_krs_id')) {
                    $table->foreignId('periode_krs_id')->constrained('periode_krs')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('krs', 'status')) {
                    $table->string('status')->nullable();
                }
                if (!Schema::hasColumn('krs', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('krs', 'updated_at')) {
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
        Schema::dropIfExists('krs');
    }
};
