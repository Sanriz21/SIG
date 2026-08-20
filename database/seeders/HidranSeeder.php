<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HidranSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan data hidran lama terlebih dahulu
        DB::table('hidran')->truncate();

        // ── 1. DATA HIDRAN AKTIF (22 Lokasi) ──────────────────────────────────
        $hidranAktif = [
            [
                'nama' => 'Hidran Asia Plaza',
                'alamat' => 'Jl. Mayor Abdurahman No.225, Kotakaler, Kec. Sumedang Utara',
                'lat' => -6.835984,
                'lng' => 107.929415,
                'debit' => 600,
                'ket' => 'Kondisi baik, tekanan air stabil'
            ],
            [
                'nama' => 'Hidran Griya Sumedang',
                'alamat' => 'Jl. Mayor Abdurahman No.163, Kotakaler, Kec. Sumedang Utara',
                'lat' => -6.840068,
                'lng' => 107.925965,
                'debit' => 550,
                'ket' => 'Kondisi baik, siap pakai'
            ],
            [
                'nama' => 'Hidran RS Umum Sumedang',
                'alamat' => 'Jl. Prabu Geusan Ulun No.41, Kotakulon, Kec. Sumedang Selatan',
                'lat' => -6.858246,
                'lng' => 107.921358,
                'debit' => 700,
                'ket' => 'Kondisi prima, jalur utama evakuasi RS'
            ],
            [
                'nama' => 'Hidran RS Umum Plambon',
                'alamat' => 'Jl. Prabu Gajah Agung, Jatihurip, Kec. Sumedang Utara',
                'lat' => -6.826823,
                'lng' => 107.922704,
                'debit' => 500,
                'ket' => 'Kondisi aktif, terpelihara'
            ],
            [
                'nama' => 'Hidran KPPN',
                'alamat' => 'Jl. Mayor Abdurahman No.225, Kotakaler, Kec. Sumedang Utara',
                'lat' => -6.835687,
                'lng' => 107.929462,
                'debit' => 500,
                'ket' => 'Kondisi baik'
            ],
            [
                'nama' => 'Hidran RS Cimalaka',
                'alamat' => 'Mandalaherang, Kec. Cimalaka',
                'lat' => -6.815235,
                'lng' => 107.958388,
                'debit' => 650,
                'ket' => 'Kondisi prima'
            ],
            [
                'nama' => 'Hidran Tomo (PT Tomo/KUD)',
                'alamat' => 'Jl. Raya Tomo No.1945, Kec. Tomo',
                'lat' => -6.760426,
                'lng' => 108.138742,
                'debit' => 450,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Darmaraja Pasar Wado',
                'alamat' => 'Pasar Wado, Kec. Wado',
                'lat' => -6.947186,
                'lng' => 108.091960,
                'debit' => 500,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Kewalram Unit 1',
                'alamat' => 'Jl. Raya Rancaekek, Sukadana, Kec. Cimanggung',
                'lat' => -6.965049,
                'lng' => 107.805357,
                'debit' => 800,
                'ket' => 'Kondisi prima industri'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Nabati',
                'alamat' => 'Jl. Raya Bandung-Garut KM.25, Sukadana, Kec. Cimanggung',
                'lat' => -6.965241,
                'lng' => 107.806193,
                'debit' => 750,
                'ket' => 'Kondisi prima industri'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Yakjin Jaya Indonesia',
                'alamat' => 'Jl. Rancaekek KM.27, Sindangpakuon, Kec. Cimanggung',
                'lat' => -6.968645,
                'lng' => 107.829390,
                'debit' => 700,
                'ket' => 'Kondisi prima industri'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Garuda',
                'alamat' => 'Jl. Rancaekek KM.24, Mangunarga, Kec. Cimanggung',
                'lat' => -6.954921,
                'lng' => 107.798733,
                'debit' => 600,
                'ket' => 'Kondisi aktif industri'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Kingsduan',
                'alamat' => 'Sawahdadap, Kec. Cimanggung',
                'lat' => -6.955613,
                'lng' => 107.802804,
                'debit' => 550,
                'ket' => 'Kondisi aktif industri'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Asitik',
                'alamat' => 'Sawahdadap, Kec. Cimanggung',
                'lat' => -6.955779,
                'lng' => 107.804102,
                'debit' => 500,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Gramedia',
                'alamat' => 'Jl. Raya Rancaekek KM.24,5, Sawahdadap, Kec. Cimanggung',
                'lat' => -6.958655,
                'lng' => 107.804120,
                'debit' => 600,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Cimanggung PT Duta Kharisma',
                'alamat' => 'Sawahdadap, Kec. Cimanggung',
                'lat' => -6.955975,
                'lng' => 107.804757,
                'debit' => 500,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Jatinangor Unpad',
                'alamat' => 'Jl. Raya Bandung-Sumedang KM.21, Hegarmanah, Kec. Jatinangor',
                'lat' => -6.926132,
                'lng' => 107.774688,
                'debit' => 750,
                'ket' => 'Kondisi prima kawasan kampus'
            ],
            [
                'nama' => 'Hidran Jatinangor RS Unpad',
                'alamat' => 'Jl. Ir. Soekarno KM.21, Cikeruh, Kec. Jatinangor',
                'lat' => -6.931696,
                'lng' => 107.772232,
                'debit' => 800,
                'ket' => 'Kondisi prima kawasan RS'
            ],
            [
                'nama' => 'Hidran Jatinangor IPDN',
                'alamat' => 'Jl. Ir. Soekarno No.20, Cibeusi, Kec. Jatinangor',
                'lat' => -6.933423,
                'lng' => 107.763836,
                'debit' => 650,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Jatinangor Kampus ITB',
                'alamat' => 'Jl. Let. Jend. Mashudi, Sayang, Kec. Jatinangor',
                'lat' => -6.933777,
                'lng' => 107.768358,
                'debit' => 700,
                'ket' => 'Kondisi prima kawasan ITB'
            ],
            [
                'nama' => 'Hidran Jatinangor Apartemen Louvin',
                'alamat' => 'Jl. Raya Jatinangor No.122, Sayang, Kec. Jatinangor',
                'lat' => -6.935254,
                'lng' => 107.768504,
                'debit' => 600,
                'ket' => 'Kondisi aktif'
            ],
            [
                'nama' => 'Hidran Jatinangor JATOS',
                'alamat' => 'Jl. Raya Jatinangor No.150, Cikeruh, Kec. Jatinangor',
                'lat' => -6.934689,
                'lng' => 107.771881,
                'debit' => 650,
                'ket' => 'Kondisi prima pusat perbelanjaan'
            ]
        ];

        foreach ($hidranAktif as $h) {
            DB::table('hidran')->insert([
                'nama_hidran' => $h['nama'],
                'alamat' => $h['alamat'],
                'jenis_hidran' => 'Pillar',
                'status' => 'Aktif',
                'debit_air' => $h['debit'] ?? 500,
                'keterangan' => $h['ket'] ?? 'Hidran aktif terverifikasi',
                'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$h['lng']}, {$h['lat']}), 4326)"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── 2. DATA DUMMY HIDRAN DALAM PERBAIKAN (8 Lokasi) ────────────────────
        $hidranPerbaikan = [
            [
                'nama' => 'Hidran Alun-Alun Sumedang',
                'alamat' => 'Jl. Prabu Geusan Ulun No.1, Kotakulon, Kec. Sumedang Selatan',
                'lat' => -6.858712,
                'lng' => 107.919854,
                'debit' => 200,
                'ket' => 'Sedang dalam pembersihan endapan pipa dan penggantian valve'
            ],
            [
                'nama' => 'Hidran Pasar Tanjungsari',
                'alamat' => 'Jl. Raya Tanjungsari No.45, Tanjungsari, Kec. Tanjungsari',
                'lat' => -6.903120,
                'lng' => 107.804150,
                'debit' => 150,
                'ket' => 'Perbaikan tekanan suplai dari jaringan PDAM utama'
            ],
            [
                'nama' => 'Hidran Terminal Ciakar',
                'alamat' => 'Jl. Prabu Gajah Agung, Situ, Kec. Sumedang Utara',
                'lat' => -6.832410,
                'lng' => 107.935620,
                'debit' => 180,
                'ket' => 'Kalibrasi debit air dan penggantian seal sambungan selang'
            ],
            [
                'nama' => 'Hidran Kampus Unwim Tanjungsari',
                'alamat' => 'Jl. Raya Tanjungsari No.1, Gudang, Kec. Tanjungsari',
                'lat' => -6.908450,
                'lng' => 107.798120,
                'debit' => 250,
                'ket' => 'Pengecatan ulang bodi pilar dan pengecekan kebocoran flens'
            ],
            [
                'nama' => 'Hidran Pasar Cimalaka',
                'alamat' => 'Jl. Raya Cimalaka No.88, Cimalaka, Kec. Cimalaka',
                'lat' => -6.812340,
                'lng' => 107.954210,
                'debit' => 120,
                'ket' => 'Sedang penggantian mur kopling pilar hidran yang aus'
            ],
            [
                'nama' => 'Hidran Simpang Pamulihan',
                'alamat' => 'Jl. Raya Simpang-Parakan Muncang, Kec. Pamulihan',
                'lat' => -6.915640,
                'lng' => 107.824530,
                'debit' => 200,
                'ket' => 'Peremajaan instalasi pipa bawah tanah (underground valve)'
            ],
            [
                'nama' => 'Hidran Kawasan Industri Dwipapuri',
                'alamat' => 'Jl. Raya Rancaekek KM.24, Mangunarga, Kec. Cimanggung',
                'lat' => -6.961240,
                'lng' => 107.801450,
                'debit' => 300,
                'ket' => 'Maintenance berkala tekanan pompa booster industri'
            ],
            [
                'nama' => 'Hidran Pasar Situraja',
                'alamat' => 'Jl. Raya Situraja No.12, Situraja, Kec. Situraja',
                'lat' => -6.885620,
                'lng' => 108.012450,
                'debit' => 100,
                'ket' => 'Perbaikan keran putar utama yang macet akibat korosi'
            ]
        ];

        foreach ($hidranPerbaikan as $h) {
            DB::table('hidran')->insert([
                'nama_hidran' => $h['nama'],
                'alamat' => $h['alamat'],
                'jenis_hidran' => 'Pillar',
                'status' => 'Perbaikan',
                'debit_air' => $h['debit'],
                'keterangan' => $h['ket'],
                'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$h['lng']}, {$h['lat']}), 4326)"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── 3. DATA DUMMY HIDRAN RUSAK (16 Lokasi) ─────────────────────────────
        $hidranRusak = [
            [
                'nama' => 'Hidran Bundaran Binokasih',
                'alamat' => 'Jl. Mayor Abdurahman, Kotakaler, Kec. Sumedang Utara',
                'lat' => -6.845120,
                'lng' => 107.923410,
                'ket' => 'Pilar patah akibat benturan kendaraan, tidak mengeluarkan air'
            ],
            [
                'nama' => 'Hidran Depan Pasar Inpres',
                'alamat' => 'Jl. Pasanggrahan Baru No.18, Kec. Sumedang Selatan',
                'lat' => -6.862140,
                'lng' => 107.918730,
                'ket' => 'Pipa pasokan utama tersumbat total semen sedimentasi'
            ],
            [
                'nama' => 'Hidran Taman Endog Sumedang',
                'alamat' => 'Jl. Mayor Abdurahman No.70, Talun, Kec. Sumedang Utara',
                'lat' => -6.837890,
                'lng' => 107.926450,
                'ket' => 'Kopling outlet patah dan valve utama macet terkunci'
            ],
            [
                'nama' => 'Hidran Pertigaan Angkrek',
                'alamat' => 'Jl. Angkrek No.15, Situ, Kec. Sumedang Utara',
                'lat' => -6.836450,
                'lng' => 107.913520,
                'ket' => 'Bocor parah pada sambungan bawah tanah, debit nol'
            ],
            [
                'nama' => 'Hidran Kawasan Ciseke Jatinangor',
                'alamat' => 'Jl. Ciseke Besar No.8, Cikeruh, Kec. Jatinangor',
                'lat' => -6.930410,
                'lng' => 107.773820,
                'ket' => 'Tekanan air drop total / saluran air PDAM terputus'
            ],
            [
                'nama' => 'Hidran Sayang Barat Jatinangor',
                'alamat' => 'Jl. Kolonel Ahmad Syam, Sayang, Kec. Jatinangor',
                'lat' => -6.937820,
                'lng' => 107.766140,
                'ket' => 'Tutup drat hilang dan bagian dalam tersumbat sampah keras'
            ],
            [
                'nama' => 'Hidran Cisitu Pajagan',
                'alamat' => 'Jl. Raya Cisitu-Wado, Pajagan, Kec. Cisitu',
                'lat' => -6.897410,
                'lng' => 108.054120,
                'ket' => 'Pilar berkarat parah dan retak pada tabung chamber air'
            ],
            [
                'nama' => 'Hidran Alun-Alun Darmaraja',
                'alamat' => 'Jl. Raya Wado-Darmaraja, Kec. Darmaraja',
                'lat' => -6.912450,
                'lng' => 108.082340,
                'ket' => 'Kran putar patah dan drat selang rusak ulir'
            ],
            [
                'nama' => 'Hidran Pertigaan Legok Paseh',
                'alamat' => 'Jl. Raya Paseh No.34, Legok Kidul, Kec. Paseh',
                'lat' => -6.798120,
                'lng' => 107.989450,
                'ket' => 'Instalasi pipa terputus akibat pengerjaan pelebaran jalan'
            ],
            [
                'nama' => 'Hidran Pasar Conggeang',
                'alamat' => 'Jl. Raya Conggeang No.56, Conggeang, Kec. Conggeang',
                'lat' => -6.764510,
                'lng' => 108.034120,
                'ket' => 'Pilar roboh dan sambungan flens bawah tanah pecah'
            ],
            [
                'nama' => 'Hidran Kawasan Cikahuripan',
                'alamat' => 'Jl. Parakan Muncang, Sindangpakuon, Kec. Cimanggung',
                'lat' => -6.953410,
                'lng' => 107.825610,
                'ket' => 'Debit air nol liter/menit akibat jaringan pipa sekunder mati'
            ],
            [
                'nama' => 'Hidran Rancakalong Simpang',
                'alamat' => 'Jl. Raya Rancakalong No.22, Kec. Rancakalong',
                'lat' => -6.874120,
                'lng' => 107.865410,
                'ket' => 'Outlet pilar tersumbat batu dan karat pekat'
            ],
            [
                'nama' => 'Hidran Ujungjaya Sentral',
                'alamat' => 'Jl. Raya Ujungjaya-Kadipaten No.10, Kec. Ujungjaya',
                'lat' => -6.723410,
                'lng' => 108.156720,
                'ket' => 'Gate valve bawah tanah patah tidak dapat dibuka'
            ],
            [
                'nama' => 'Hidran Simpang Buahdua',
                'alamat' => 'Jl. Raya Buahdua No.40, Kec. Buahdua',
                'lat' => -6.734120,
                'lng' => 107.978540,
                'ket' => 'Fisik pilar tertimbun aspal jalan dan tidak berfungsi'
            ],
            [
                'nama' => 'Hidran Pertigaan Ganeas',
                'alamat' => 'Jl. Raya Ganeas No.18, Kec. Ganeas',
                'lat' => -6.871230,
                'lng' => 107.954310,
                'ket' => 'Saluran pipa induk mengalami kebocoran masif'
            ],
            [
                'nama' => 'Hidran Sukasari Genteng',
                'alamat' => 'Jl. Raya Sukasari No.25, Genteng, Kec. Sukasari',
                'lat' => -6.901450,
                'lng' => 107.765410,
                'ket' => 'Kopling selang tidak kompatibel dan valve terkunci mati'
            ]
        ];

        foreach ($hidranRusak as $h) {
            DB::table('hidran')->insert([
                'nama_hidran' => $h['nama'],
                'alamat' => $h['alamat'],
                'jenis_hidran' => 'Pillar',
                'status' => 'Rusak',
                'debit_air' => 0,
                'keterangan' => $h['ket'],
                'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$h['lng']}, {$h['lat']}), 4326)"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}