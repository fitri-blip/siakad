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
        if (!Schema::hasTable('ruangan')) {
            Schema::create('ruangan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_ruangan')->unique();
                $table->string('nama_ruangan');
                $table->unsignedInteger('kapasitas')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('ruangan', function (Blueprint $table) {
                if (!Schema::hasColumn('ruangan', 'kode_ruangan')) {
                    $table->string('kode_ruangan')->unique();
                }
                if (!Schema::hasColumn('ruangan', 'nama_ruangan')) {
                    $table->string('nama_ruangan');
                }
                if (!Schema::hasColumn('ruangan', 'kapasitas')) {
                    $table->unsignedInteger('kapasitas')->default(0);
                }
                if (!Schema::hasColumn('ruangan', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('ruangan', 'updated_at')) {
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
        Schema::dropIfExists('ruangan');
    }
};
