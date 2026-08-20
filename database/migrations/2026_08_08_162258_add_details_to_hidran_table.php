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
        Schema::table('hidran', function (Blueprint $table) {
            $table->string('alamat')->nullable()->after('nama_hidran');
            $table->string('jenis_hidran', 50)->nullable()->after('alamat');
            $table->text('keterangan')->nullable()->after('debit_air');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hidran', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'jenis_hidran', 'keterangan']);
        });
    }
};
