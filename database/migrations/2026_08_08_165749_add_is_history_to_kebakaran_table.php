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
            $table->boolean('is_history')->default(false)->after('status');
        });

        // Update default status and existing records
        \Illuminate\Support\Facades\DB::table('kebakaran')->where('status', 'Dalam Penanganan')->update(['status' => 'Dalam Proses']);
        \Illuminate\Support\Facades\DB::table('kebakaran')->where('status', 'Sudah Tercegah')->update(['status' => 'Sudah Dicegah']);
        \Illuminate\Support\Facades\DB::table('kebakaran')->where('status', 'Selesai Dipadamkan')->update(['status' => 'Sudah Dipadamkan']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kebakaran', function (Blueprint $table) {
            $table->dropColumn('is_history');
        });
    }
};
