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
        if (!Schema::hasTable('matakuliah')) {
            Schema::create('matakuliah', function (Blueprint $table) {
                $table->id();
                $table->string('kode_mk')->unique();
                $table->string('nama_mk');
                $table->unsignedTinyInteger('sks')->default(0);
                $table->unsignedTinyInteger('semester')->nullable();
                $table->string('jenis')->nullable();
                $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                $table->timestamps();
            });
        } else {
            Schema::table('matakuliah', function (Blueprint $table) {
                if (!Schema::hasColumn('matakuliah', 'kode_mk')) {
                    $table->string('kode_mk')->unique();
                }
                if (!Schema::hasColumn('matakuliah', 'nama_mk')) {
                    $table->string('nama_mk');
                }
                if (!Schema::hasColumn('matakuliah', 'sks')) {
                    $table->unsignedTinyInteger('sks')->default(0);
                }
                if (!Schema::hasColumn('matakuliah', 'semester')) {
                    $table->unsignedTinyInteger('semester')->nullable();
                }
                if (!Schema::hasColumn('matakuliah', 'jenis')) {
                    $table->string('jenis')->nullable();
                }
                if (!Schema::hasColumn('matakuliah', 'prodi_id')) {
                    $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('matakuliah', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('matakuliah', 'updated_at')) {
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
        Schema::dropIfExists('matakuliah');
    }
};
