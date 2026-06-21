<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporan = Laporan::count();

        $laporanSelesai = Laporan::where(
            'status',
            'selesai'
        )->count();

        $laporanDiproses = Laporan::where(
            'status',
            'diproses'
        )->count();

        $laporanDitolak = Laporan::where(
            'status',
            'ditolak'
        )->count();

        $laporanTerbaru = Laporan::latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalLaporan',
            'laporanSelesai',
            'laporanDiproses',
            'laporanDitolak',
            'laporanTerbaru'
        ));
    }
}