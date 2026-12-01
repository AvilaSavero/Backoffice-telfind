<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'laporan'  => DB::table('laporan_barang')->count(),
            'kategori' => DB::table('kategori')->count(),
            'klaim'    => DB::table('klaim_barang')->count(),
            'pengguna' => DB::table('users')->count(),
        ];

        $laporanTerbaru = DB::table('laporan_barang')
            ->orderByDesc('id_laporan')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'laporanTerbaru'));
    }
}