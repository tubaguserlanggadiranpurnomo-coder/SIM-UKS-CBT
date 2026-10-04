<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan import Auth

class KunjunganController extends Controller
{
    // Siswa mengajukan izin
    public function store(Request $request) {
        $request->validate(['keluhan' => 'required']);
        
        Kunjungan::create([
            'user_id' => Auth::id(), // 2. Ubah menjadi Auth::id()
            'keluhan' => $request->keluhan,
            'status' => 'Menunggu Validasi'
        ]);
        
        return back()->with('success', 'Pengajuan izin kunjungan UKS berhasil dikirim.');
    }

    // Petugas melihat daftar kunjungan & rekam medis
    public function indexPetugas() { // 3. Ubah 'asonic' menjadi 'public function'
        $kunjungans = Kunjungan::with(['siswa', 'obat'])->latest()->get();
        $obats = Obat::all();
        
        return view('petugas.kunjungan.index', compact('kunjungans', 'obats'));
    }

    // Petugas memperbarui status, diagnosa, dan obat
    public function update(Request $request, Kunjungan $kunjungan) {
        $request->validate([
            'status' => 'required|in:Menunggu Validasi,Istirahat,Selesai',
            'diagnosa' => 'nullable',
            'obat_id' => 'nullable|exists:obats,id'
        ]);

        // Jika obat diberikan, kurangi stok obat
        if ($request->obat_id && $kunjungan->obat_id != $request->obat_id) {
            $obat = Obat::find($request->obat_id);
            if ($obat->stok > 0) {
                $obat->decrement('stok');
            }
        }

        $kunjungan->update($request->all());
        
        return back()->with('success', 'Data rekam medis & status berhasil diperbarui.');
    }
    // Mencetak surat izin UKS
    public function cetak($id) {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])->findOrFail($id);
        return view('petugas.kunjungan.cetak', compact('kunjungan'));
    }
}