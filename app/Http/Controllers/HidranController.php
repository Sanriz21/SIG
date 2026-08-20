<?php

namespace App\Http\Controllers;

use App\Models\Hidran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HidranController extends Controller
{
    // GET /api/hidran — ambil semua data hidran (buat ditampilkan di peta)
    public function index()
    {
        $hidran = DB::table('hidran')
            ->select(
                'id',
                'nama_hidran',
                'alamat',
                'jenis_hidran',
                'keterangan',
                'status',
                'debit_air',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat')
            )
            ->get();

        return response()->json($hidran);
    }

    // POST /api/hidran — tambah data hidran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_hidran' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'jenis_hidran' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|max:20',
            'debit_air' => 'nullable|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $id = DB::table('hidran')->insertGetId([
            'nama_hidran' => $validated['nama_hidran'],
            'alamat' => $validated['alamat'] ?? null,
            'jenis_hidran' => $validated['jenis_hidran'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => $validated['status'],
            'debit_air' => $validated['debit_air'] ?? null,
            'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$validated['lng']}, {$validated['lat']}), 4326)"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Hidran berhasil ditambahkan', 'id' => $id], 201);
    }

    // GET /api/hidran/{id} — lihat detail satu hidran
    public function show($id)
    {
        $hidran = DB::table('hidran')
            ->select(
                'id', 'nama_hidran', 'alamat', 'jenis_hidran', 'keterangan', 'status', 'debit_air',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat')
            )
            ->where('id', $id)
            ->first();

        if (!$hidran) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($hidran);
    }

    // PUT /api/hidran/{id} — update data hidran
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_hidran' => 'sometimes|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'jenis_hidran' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
            'status' => 'sometimes|string|max:20',
            'debit_air' => 'nullable|numeric',
            'lat' => 'sometimes|numeric',
            'lng' => 'sometimes|numeric',
        ]);

        $updateData = collect($validated)->only(['nama_hidran', 'alamat', 'jenis_hidran', 'keterangan', 'status', 'debit_air'])->toArray();
        $updateData['updated_at'] = now();

        if (isset($validated['lat']) && isset($validated['lng'])) {
            $updateData['geom'] = DB::raw("ST_SetSRID(ST_MakePoint({$validated['lng']}, {$validated['lat']}), 4326)");
        }

        DB::table('hidran')->where('id', $id)->update($updateData);

        return response()->json(['message' => 'Hidran berhasil diperbarui']);
    }

    // DELETE /api/hidran/{id} — hapus data hidran
    public function destroy($id)
    {
        DB::table('hidran')->where('id', $id)->delete();

        return response()->json(['message' => 'Hidran berhasil dihapus']);
    }

    // GET /api/hidran-terdekat?lat=..&lng=.. — cari 5 hidran terdekat dari titik kejadian
    public function terdekat(Request $request)
    {
        $validated = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $lat = $validated['lat'];
        $lng = $validated['lng'];

        $hidran = DB::table('hidran')
            ->select(
                'id', 'nama_hidran', 'alamat', 'jenis_hidran', 'keterangan', 'status', 'debit_air',
                DB::raw('ST_X(geom) as lng'),
                DB::raw('ST_Y(geom) as lat'),
                DB::raw("ROUND(ST_Distance(geom::geography, ST_SetSRID(ST_MakePoint($lng, $lat),
                 4326)::geography)::numeric, 1) as jarak_meter")
            )
            ->orderBy('jarak_meter', 'asc')
            ->limit(5)
            ->get();

        return response()->json($hidran);
    }
}