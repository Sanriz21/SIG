<?php

use App\Http\Controllers\HidranController;
use App\Http\Controllers\KebakaranController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/hidran-terdekat', [HidranController::class, 'terdekat']);
Route::apiResource('hidran', HidranController::class);

// Route untuk Kebakaran & History Kebakaran
Route::get('/kebakaran', [KebakaranController::class, 'index']);
Route::post('/kebakaran', [KebakaranController::class, 'store']);
Route::get('/kebakaran/{id}', [KebakaranController::class, 'show']);
Route::patch('/kebakaran/{id}/status', [KebakaranController::class, 'updateStatus']);
Route::post('/kebakaran/{id}/unlock', [KebakaranController::class, 'unlock']);
Route::post('/kebakaran/{id}/laporan', [KebakaranController::class, 'updateLaporan']);
Route::delete('/kebakaran/{id}', [KebakaranController::class, 'destroy']);

// ── Dashboard Statistics API ──────────────────────────────────────────────────
Route::get('/dashboard-stats', function (\Illuminate\Http\Request $request) {
    $dateFrom = $request->query('date_from');
    $dateTo   = $request->query('date_to');
    $status   = $request->query('status');
    $kecamatan = $request->query('kecamatan');

    // ── Hidran stats ──
    $hidranTotal  = DB::table('hidran')->count();
    $hidranAktif  = DB::table('hidran')->where('status', 'Aktif')->count();
    $hidranRusak  = DB::table('hidran')->where('status', 'Rusak')->count();
    $hidranPerbaikan = DB::table('hidran')->where('status', 'Perbaikan')->count();

    // ── Kebakaran query builder ──
    $q = DB::table('kebakaran');
    if ($dateFrom) $q->whereDate('created_at', '>=', $dateFrom);
    if ($dateTo)   $q->whereDate('created_at', '<=', $dateTo);
    if ($status)   $q->where('status', $status);
    if ($kecamatan) $q->where('kecamatan_desa', 'ilike', "%$kecamatan%");

    $kebakaranTotal    = (clone $q)->count();
    $kebakaranProses   = (clone $q)->where('status', 'Dalam Proses')->count();
    $kebakaranDicegah  = (clone $q)->where('status', 'Sudah Dicegah')->count();
    $kebakaranSelesai  = (clone $q)->where('status', 'Sudah Dipadamkan')->count();

    // ── Kebakaran per bulan (12 bulan terakhir) ──
    $perBulan = DB::select("
        SELECT TO_CHAR(created_at, 'YYYY-MM') as bulan,
               COUNT(*) as total
        FROM kebakaran
        WHERE created_at >= NOW() - INTERVAL '12 months'
        GROUP BY bulan
        ORDER BY bulan ASC
    ");

    // ── Kebakaran per kecamatan ──
    $perKecamatan = DB::table('kebakaran')
        ->select(DB::raw("COALESCE(NULLIF(TRIM(kecamatan_desa),''), 'Tidak Diketahui') as kecamatan"), DB::raw('COUNT(*) as total'))
        ->groupBy('kecamatan')
        ->orderByDesc('total')
        ->limit(8)
        ->get();

    // ── Skala keparahan distribution ──
    $perSkala = DB::table('kebakaran')
        ->select('skala_keparahan', DB::raw('COUNT(*) as total'))
        ->whereNotNull('skala_keparahan')
        ->groupBy('skala_keparahan')
        ->get();

    return response()->json([
        'hidran' => [
            'total'      => $hidranTotal,
            'aktif'      => $hidranAktif,
            'rusak'      => $hidranRusak,
            'perbaikan'  => $hidranPerbaikan,
        ],
        'kebakaran' => [
            'total'     => $kebakaranTotal,
            'proses'    => $kebakaranProses,
            'dicegah'   => $kebakaranDicegah,
            'selesai'   => $kebakaranSelesai,
        ],
        'per_bulan'    => $perBulan,
        'per_kecamatan' => $perKecamatan,
        'per_skala'    => $perSkala,
    ]);
});