<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with('user')->latest()->get();
        return view('petugas.kelola-laporan', compact('laporans'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['user', 'tanggapans']);
        return view('petugas.laporan-detail', compact('laporan'));
    }

    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $laporan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status laporan berhasil diubah');
    }
}
