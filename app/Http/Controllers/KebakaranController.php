<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KebakaranController extends Controller
{
    // GET /api/kebakaran — Ambil semua data riwayat & titik kebakaran
    public function index()
    {
        $kebakaran = DB::table('kebakaran')
            ->select(
                'id',
                'nama_lokasi',
                'status',
                'is_locked',
                'is_history',
                'no_laporan',
                'waktu_kejadian',
                'kecamatan_desa',
                'jenis_objek',
                'skala_keparahan',
                'waktu_respon',
                'hidran_terdekat_digunakan',
                'jarak_hidran',
                'ketersediaan_air',
                'jumlah_unit',
                'regu_petugas',
                'sumber_laporan',
                'foto_dokumentasi',
                'catatan',
                'nama_pelapor',
                'no_hp_pelapor',
                'dari_callcenter',
                'created_at',
                'updated_at',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat')
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($kebakaran);
    }

    // POST /api/kebakaran — Lock & Simpan Lokasi Kebakaran Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'nama_lokasi' => 'nullable|string|max:150',
            'catatan' => 'nullable|string',
            'nama_pelapor' => 'nullable|string|max:150',
            'no_hp_pelapor' => 'nullable|string|max:30',
            'dari_callcenter' => 'nullable|boolean',
        ]);

        $namaLokasi = $validated['nama_lokasi'] ?? ('Lokasi Kebakaran (' . number_format($validated['lat'], 4) . ', ' . number_format($validated['lng'], 4) . ')');

        $id = DB::table('kebakaran')->insertGetId([
            'nama_lokasi' => $namaLokasi,
            'status' => 'Dalam Proses',
            'is_locked' => true,
            'is_history' => false,
            'catatan' => $validated['catatan'] ?? null,
            'nama_pelapor' => $validated['nama_pelapor'] ?? null,
            'no_hp_pelapor' => $validated['no_hp_pelapor'] ?? null,
            'dari_callcenter' => $validated['dari_callcenter'] ?? false,
            'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$validated['lng']}, {$validated['lat']}), 4326)"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $data = DB::table('kebakaran')
            ->select(
                'id',
                'nama_lokasi',
                'status',
                'is_locked',
                'is_history',
                'no_laporan',
                'waktu_kejadian',
                'kecamatan_desa',
                'jenis_objek',
                'skala_keparahan',
                'waktu_respon',
                'hidran_terdekat_digunakan',
                'jarak_hidran',
                'ketersediaan_air',
                'jumlah_unit',
                'regu_petugas',
                'sumber_laporan',
                'foto_dokumentasi',
                'catatan',
                'created_at',
                'updated_at',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat')
            )
            ->where('id', $id)
            ->first();

        return response()->json([
            'message' => 'Lokasi kebakaran berhasil dikunci dan disimpan ke History Kebakaran',
            'data' => $data
        ], 201);
    }

    // GET /api/kebakaran/{id} — Lihat detail 1 lokasi kebakaran
    public function show($id)
    {
        $data = DB::table('kebakaran')
            ->select(
                'id',
                'nama_lokasi',
                'status',
                'is_locked',
                'is_history',
                'no_laporan',
                'waktu_kejadian',
                'kecamatan_desa',
                'jenis_objek',
                'skala_keparahan',
                'waktu_respon',
                'hidran_terdekat_digunakan',
                'jarak_hidran',
                'ketersediaan_air',
                'jumlah_unit',
                'regu_petugas',
                'sumber_laporan',
                'foto_dokumentasi',
                'catatan',
                'created_at',
                'updated_at',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat')
            )
            ->where('id', $id)
            ->first();

        if (!$data) {
            return response()->json(['message' => 'Data lokasi kebakaran tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    // PATCH /api/kebakaran/{id}/status — Update status lokasi kebakaran
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Dalam Proses,Sudah Dicegah,Sudah Dipadamkan',
            'catatan' => 'nullable|string',
        ]);

        $exists = DB::table('kebakaran')->where('id', $id)->first();
        if (!$exists) {
            return response()->json(['message' => 'Data lokasi kebakaran tidak ditemukan'], 404);
        }

        $updateData = [
            'status' => $validated['status'],
            'updated_at' => now(),
        ];
        if (isset($validated['catatan'])) {
            $updateData['catatan'] = $validated['catatan'];
        }

        DB::table('kebakaran')->where('id', $id)->update($updateData);

        return response()->json([
            'message' => 'Status lokasi kebakaran berhasil diperbarui menjadi ' . $validated['status'],
            'status' => $validated['status']
        ]);
    }

    // POST /api/kebakaran/{id}/unlock — Buka kunci lokasi kebakaran
    public function unlock($id)
    {
        $exists = DB::table('kebakaran')->where('id', $id)->first();
        if (!$exists) {
            return response()->json(['message' => 'Data lokasi kebakaran tidak ditemukan'], 404);
        }

        DB::table('kebakaran')->where('id', $id)->update([
            'is_locked' => false,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Kunci lokasi berhasil dibuka']);
    }

    // POST /api/kebakaran/{id}/laporan — Lengkapi Laporan Insiden
    public function updateLaporan(Request $request, $id)
    {
        $exists = DB::table('kebakaran')->where('id', $id)->first();
        if (!$exists) {
            return response()->json(['message' => 'Data lokasi kebakaran tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'no_laporan' => 'nullable|string|max:100|unique:kebakaran,no_laporan,' . $id,
            'waktu_kejadian' => 'nullable|date',
            'kecamatan_desa' => 'nullable|string|max:255',
            'jenis_objek' => 'nullable|string|max:255',
            'skala_keparahan' => 'nullable|string|in:Kecil,Menengah,Besar',
            'waktu_respon' => 'nullable|integer',
            'hidran_terdekat_digunakan' => 'nullable|string|max:255',
            'jarak_hidran' => 'nullable|numeric',
            'ketersediaan_air' => 'nullable|string|in:Cukup,Kurang,Kering',
            'jumlah_unit' => 'nullable|integer',
            'regu_petugas' => 'nullable|string|max:255',
            'sumber_laporan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
            'foto_dokumentasi' => 'nullable|image|max:5120', // Max 5MB
        ]);

        $updateData = collect($validated)->except(['foto_dokumentasi'])->toArray();
        $updateData['updated_at'] = now();
        $updateData['is_history'] = true;

        if ($request->hasFile('foto_dokumentasi')) {
            $path = $request->file('foto_dokumentasi')->store('dokumentasi', 'public');
            $updateData['foto_dokumentasi'] = $path;
        }

        DB::table('kebakaran')->where('id', $id)->update($updateData);

        return response()->json(['message' => 'Laporan kebakaran berhasil diperbarui']);
    }

    // DELETE /api/kebakaran/{id} — Hapus data history kebakaran
    public function destroy($id)
    {
        DB::table('kebakaran')->where('id', $id)->delete();

        return response()->json(['message' => 'Data history kebakaran berhasil dihapus']);
    }
}
