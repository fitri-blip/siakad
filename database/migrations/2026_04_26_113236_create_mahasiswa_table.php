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
        if (!Schema::hasTable('mahasiswa')) {
            Schema::create('mahasiswa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nim')->unique();
                $table->string('nama_lengkap');
                $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                $table->string('angkatan')->nullable();
                $table->string('jenis_kelamin')->nullable();
                $table->text('alamat')->nullable();
                $table->string('no_hp')->nullable();
                $table->string('email')->nullable();
                $table->string('foto')->nullable();
                $table->decimal('ipk', 4, 2)->default(0);
                $table->integer('total_sks')->default(0);
                $table->string('status')->default('aktif');
                $table->timestamps();
            });
        } else {
            Schema::table('mahasiswa', function (Blueprint $table) {
                if (!Schema::hasColumn('mahasiswa', 'user_id')) {
                    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('mahasiswa', 'nim')) {
                    $table->string('nim')->unique();
                }
                if (!Schema::hasColumn('mahasiswa', 'nama_lengkap')) {
                    $table->string('nama_lengkap');
                }
                if (!Schema::hasColumn('mahasiswa', 'prodi_id')) {
                    $table->foreignId('prodi_id')->constrained('prodi')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('mahasiswa', 'angkatan')) {
                    $table->string('angkatan')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'jenis_kelamin')) {
                    $table->string('jenis_kelamin')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'alamat')) {
                    $table->text('alamat')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'no_hp')) {
                    $table->string('no_hp')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'email')) {
                    $table->string('email')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'foto')) {
                    $table->string('foto')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'ipk')) {
                    $table->decimal('ipk', 4, 2)->default(0);
                }
                if (!Schema::hasColumn('mahasiswa', 'total_sks')) {
                    $table->integer('total_sks')->default(0);
                }
                if (!Schema::hasColumn('mahasiswa', 'status')) {
                    $table->string('status')->default('aktif');
                }
                if (!Schema::hasColumn('mahasiswa', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('mahasiswa', 'updated_at')) {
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
        Schema::dropIfExists('mahasiswa');
    }
};
