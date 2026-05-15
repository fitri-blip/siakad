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
        if (!Schema::hasTable('dosen')) {
            Schema::create('dosen', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nidn')->unique();
                $table->string('nama_lengkap');
                $table->string('gelar_depan')->nullable();
                $table->string('gelar_belakang')->nullable();
                $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                $table->string('no_hp')->nullable();
                $table->string('email')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('dosen', function (Blueprint $table) {
                if (!Schema::hasColumn('dosen', 'user_id')) {
                    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('dosen', 'nidn')) {
                    $table->string('nidn')->unique();
                }
                if (!Schema::hasColumn('dosen', 'nama_lengkap')) {
                    $table->string('nama_lengkap');
                }
                if (!Schema::hasColumn('dosen', 'gelar_depan')) {
                    $table->string('gelar_depan')->nullable();
                }
                if (!Schema::hasColumn('dosen', 'gelar_belakang')) {
                    $table->string('gelar_belakang')->nullable();
                }
                if (!Schema::hasColumn('dosen', 'prodi_id')) {
                    $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('dosen', 'no_hp')) {
                    $table->string('no_hp')->nullable();
                }
                if (!Schema::hasColumn('dosen', 'email')) {
                    $table->string('email')->nullable();
                }
                if (!Schema::hasColumn('dosen', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('dosen', 'updated_at')) {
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
        Schema::dropIfExists('dosen');
    }
};
