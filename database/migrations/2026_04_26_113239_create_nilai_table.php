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
        if (!Schema::hasTable('nilai')) {
            Schema::create('nilai', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                $table->decimal('nilai_angka', 5, 2)->nullable();
                $table->string('nilai_huruf')->nullable();
                $table->decimal('bobot', 5, 2)->nullable();
                $table->string('status')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('nilai', function (Blueprint $table) {
                if (!Schema::hasColumn('nilai', 'mahasiswa_id')) {
                    $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('nilai', 'mk_id')) {
                    $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('nilai', 'tahun_ajaran_id')) {
                    $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('nilai', 'nilai_angka')) {
                    $table->decimal('nilai_angka', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('nilai', 'nilai_huruf')) {
                    $table->string('nilai_huruf')->nullable();
                }
                if (!Schema::hasColumn('nilai', 'bobot')) {
                    $table->decimal('bobot', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('nilai', 'status')) {
                    $table->string('status')->nullable();
                }
                if (!Schema::hasColumn('nilai', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('nilai', 'updated_at')) {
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
        Schema::dropIfExists('nilai');
    }
};
