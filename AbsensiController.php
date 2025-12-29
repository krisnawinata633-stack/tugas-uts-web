<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('absensi.index', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
        'mahasiswa_id' => 'required',
        'status' => 'required'
        ]);

        Absensi::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'status' => $request->status,
            'tanggal' => date('Y-m-d')
        ]);

        return redirect()->back()->with('success', 'Absensi Berhasil Disimpan!');
    }
}
