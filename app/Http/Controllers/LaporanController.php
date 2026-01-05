<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Dashboard Warga - Tampilkan semua laporan milik user yang login
     */
    public function index()
    {
        $laporan = Laporan::where('user_id', auth()->id())
            ->with('tanggapan.user')
            ->latest()
            ->get();

        return view('laporan.index', compact('laporan'));
    }

    /**
     * Form untuk membuat laporan baru
     */
    public function create()
    {
        return view('laporan.create');
    }

    /**
     * Simpan laporan baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        Laporan::create($validated);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim! Mohon tunggu tanggapan dari Admin.');
    }

    /**
     * Tampilkan detail laporan
     */
    public function show(Laporan $laporan)
    {
        // Pastikan user hanya bisa lihat laporan miliknya sendiri (kecuali admin)
        if (!auth()->user()->isAdmin() && $laporan->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }

        $laporan->load('user', 'tanggapan.user');
        return view('laporan.show', compact('laporan'));
    }

    /**
     * Hapus laporan (hanya pemilik laporan)
     */
    public function destroy(Laporan $laporan)
    {
        // Pastikan hanya pemilik yang bisa menghapus
        if ($laporan->user_id !== auth()->id()) {
            abort(403);
        }

        // Hapus foto jika ada
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
