<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HidranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Hidran Alun-Alun Sumedang', 'status' => 'Aktif', 'debit' => 500, 'lat' => -6.8404, 'lng' => 107.9227],
            ['nama' => 'Hidran Jl. Prabu Geusan Ulun', 'status' => 'Aktif', 'debit' => 450, 'lat' => -6.8390, 'lng' => 107.9245],
            ['nama' => 'Hidran Terminal Ojolali Sumedang', 'status' => 'Aktif', 'debit' => 480, 'lat' => -6.8430, 'lng' => 107.9210],
            ['nama' => 'Hidran Jl. Mayor Abdurrahman', 'status' => 'Rusak', 'debit' => 300, 'lat' => -6.8355, 'lng' => 107.9265],
            ['nama' => 'Hidran RSUD Sumedang', 'status' => 'Aktif', 'debit' => 520, 'lat' => -6.8460, 'lng' => 107.9195],
            ['nama' => 'Hidran Pasar Sumedang', 'status' => 'Perbaikan', 'debit' => 350, 'lat' => -6.8415, 'lng' => 107.9250],
            ['nama' => 'Hidran Kompleks Perkantoran Kabupaten', 'status' => 'Aktif', 'debit' => 470, 'lat' => -6.8380, 'lng' => 107.9180],
            ['nama' => 'Hidran Jl. Panyingkiran', 'status' => 'Aktif', 'debit' => 400, 'lat' => -6.8445, 'lng' => 107.9270],
        ];

        foreach ($data as $h) {
            DB::table('hidran')->insert([
                'nama_hidran' => $h['nama'],
                'status' => $h['status'],
                'debit_air' => $h['debit'],
                'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$h['lng']}, {$h['lat']}), 4326)"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}