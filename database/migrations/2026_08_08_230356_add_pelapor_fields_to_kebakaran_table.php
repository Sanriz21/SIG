<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kebakaran', function (Blueprint $table) {
            $table->string('nama_pelapor', 150)->nullable()->after('catatan');
            $table->string('no_hp_pelapor', 30)->nullable()->after('nama_pelapor');
            $table->boolean('dari_callcenter')->default(false)->after('no_hp_pelapor');
        });
    }

    public function down(): void
    {
        Schema::table('kebakaran', function (Blueprint $table) {
            $table->dropColumn(['nama_pelapor', 'no_hp_pelapor', 'dari_callcenter']);
        });
    }
};
