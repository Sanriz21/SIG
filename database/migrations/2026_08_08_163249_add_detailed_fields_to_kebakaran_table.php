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
        Schema::table('kebakaran', function (Blueprint $table) {
            $table->string('no_laporan', 100)->nullable()->unique()->after('id');
            $table->dateTime('waktu_kejadian')->nullable()->after('is_locked');
            $table->string('kecamatan_desa')->nullable()->after('waktu_kejadian');
            $table->string('jenis_objek')->nullable()->after('kecamatan_desa');
            $table->enum('skala_keparahan', ['Kecil', 'Menengah', 'Besar'])->nullable()->after('jenis_objek');
            $table->integer('waktu_respon')->nullable()->after('skala_keparahan'); // in minutes
            $table->string('hidran_terdekat_digunakan')->nullable()->after('waktu_respon');
            $table->float('jarak_hidran')->nullable()->after('hidran_terdekat_digunakan');
            $table->enum('ketersediaan_air', ['Cukup', 'Kurang', 'Kering'])->nullable()->after('jarak_hidran');
            $table->integer('jumlah_unit')->nullable()->after('ketersediaan_air');
            $table->string('regu_petugas')->nullable()->after('jumlah_unit');
            $table->string('sumber_laporan')->nullable()->after('regu_petugas');
            $table->string('foto_dokumentasi')->nullable()->after('catatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kebakaran', function (Blueprint $table) {
            $table->dropColumn([
                'no_laporan', 'waktu_kejadian', 'kecamatan_desa', 'jenis_objek', 'skala_keparahan',
                'waktu_respon', 'hidran_terdekat_digunakan', 'jarak_hidran', 'ketersediaan_air',
                'jumlah_unit', 'regu_petugas', 'sumber_laporan', 'foto_dokumentasi'
            ]);
        });
    }
};
