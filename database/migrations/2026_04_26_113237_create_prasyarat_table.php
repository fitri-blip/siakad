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
        if (!Schema::hasTable('prasyarat')) {
            Schema::create('prasyarat', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                $table->foreignId('mk_prasyarat_id')->constrained('matakuliah')->cascadeOnDelete();
            });
        } else {
            Schema::table('prasyarat', function (Blueprint $table) {
                if (!Schema::hasColumn('prasyarat', 'mk_id')) {
                    $table->foreignId('mk_id')->constrained('matakuliah')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('prasyarat', 'mk_prasyarat_id')) {
                    $table->foreignId('mk_prasyarat_id')->constrained('matakuliah')->cascadeOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prasyarat');
    }
};
