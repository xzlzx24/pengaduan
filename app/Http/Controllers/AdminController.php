<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard Admin - Tampilkan semua laporan
     */
    public function index(Request $request)
    {
        $query = Laporan::with('user', 'tanggapan')->latest();

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $laporan = $query->get();
        
        // Hitung statistik
        $stats = [
            'total' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'proses' => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
        ];

        return view('admin.index', compact('laporan', 'stats'));
    }

    /**
     * Tampilkan detail laporan untuk verifikasi
     */
    public function show(Laporan $laporan)
    {
        $laporan->load('user', 'tanggapan.user');
        return view('admin.show', compact('laporan'));
    }

    /**
     * Update status laporan
     */
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,proses,selesai,ditolak',
        ]);

        $laporan->update($validated);

        return redirect()->back()
            ->with('success', 'Status laporan berhasil diubah menjadi: ' . $validated['status']);
    }

    /**
     * Tambah tanggapan ke laporan
     */
    public function storeTanggapan(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'isi_tanggapan' => 'required|string',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan->id,
            'user_id' => auth()->id(),
            'isi_tanggapan' => $validated['isi_tanggapan'],
        ]);

        return redirect()->back()
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    /**
     * Hapus laporan (admin)
     */
    public function destroy(Laporan $laporan)
    {
        // Hapus foto jika ada
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
