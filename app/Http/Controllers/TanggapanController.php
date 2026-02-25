<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;

class TanggapanController extends Controller
{
    public function store(Request $request, Laporan $laporan)
    {
        $request->validate([
            'isi' => 'required|min:3',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan->id,
            'isi' => $request->isi,
        ]);

        return redirect()->back()->with('success', 'Tanggapan berhasil ditambahkan');
    }
}
