<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Landing Page - Menampilkan laporan terbaru untuk transparansi
     */
    public function index()
    {
        $laporanTerbaru = Laporan::with('user', 'tanggapan')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('laporanTerbaru'));
    }
}
