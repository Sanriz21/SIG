<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebakaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi', 150)->default('Titik Kebakaran');
            $table->string('status', 30)->default('Dalam Penanganan'); // Dalam Penanganan, Sudah Tercegah, Selesai Dipadamkan
            $table->boolean('is_locked')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tambahkan kolom geometri secara manual (PostGIS)
        DB::statement('ALTER TABLE kebakaran ADD COLUMN geom geometry(Point, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('kebakaran');
    }
};
