<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelanggan = Pelanggan::count();
        $totalLayanan = Layanan::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('trans_total');
        $transaksiTerbaru = Transaksi::with(['pelanggan', 'layanan'])
            ->orderByDesc('trans_tgl_masuk')
            ->orderByDesc('trans_id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPelanggan', 'totalLayanan', 'totalTransaksi', 'totalPendapatan', 'transaksiTerbaru'
        ));
    }
}
