<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hidran', function (Blueprint $table) {
            $table->id();
            $table->string('nama_hidran', 100);
            $table->string('status', 20)->default('Aktif'); // Aktif, Rusak, Perbaikan
            $table->float('debit_air')->nullable();
            $table->timestamps();
        });

        // Tambahkan kolom geometri secara manual (PostGIS)
        DB::statement('ALTER TABLE hidran ADD COLUMN geom geometry(Point, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('hidran');
    }
};