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
        if (!Schema::hasTable('tahun_ajaran')) {
            Schema::create('tahun_ajaran', function (Blueprint $table) {
                $table->id();
                $table->string('tahun');
                $table->string('semester');
                $table->string('status')->default('nonaktif');
                $table->timestamps();
            });
        } else {
            Schema::table('tahun_ajaran', function (Blueprint $table) {
                if (!Schema::hasColumn('tahun_ajaran', 'tahun')) {
                    $table->string('tahun');
                }
                if (!Schema::hasColumn('tahun_ajaran', 'semester')) {
                    $table->string('semester');
                }
                if (!Schema::hasColumn('tahun_ajaran', 'status')) {
                    $table->string('status')->default('nonaktif');
                }
                if (!Schema::hasColumn('tahun_ajaran', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('tahun_ajaran', 'updated_at')) {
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
        Schema::dropIfExists('tahun_ajaran');
    }
};
