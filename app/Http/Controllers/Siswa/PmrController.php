<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalJaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmrController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa?->load(['anggotaPmr.jadwalJaga', 'pendaftaranPmr' => fn ($q) => $q->latest()]);

        $jadwalSemua = JadwalJaga::with('anggotaPmr.siswa.user')
            ->get()
            ->sortBy(fn ($j) => array_search($j->hari, JadwalJaga::HARI).$j->jam_jaga)
            ->groupBy('hari');

        return view('siswa.pmr.index', compact('siswa', 'jadwalSemua'));
    }

    public function daftar(Request $request)
    {
        $siswa = Auth::user()->siswa;

        if (! $siswa) {
            return back()->with('error', 'Lengkapi profil siswa terlebih dahulu.');
        }
        if ($siswa->anggotaPmr) {
            return back()->with('error', 'Anda sudah menjadi anggota PMR.');
        }
        if ($siswa->pendaftaranPmr()->where('status', 'Menunggu')->exists()) {
            return back()->with('error', 'Pendaftaran Anda sedang diproses.');
        }

        $request->validate(['alasan' => 'required|string|min:10']);

        $siswa->pendaftaranPmr()->create(['alasan' => $request->alasan, 'status' => 'Menunggu']);

        return back()->with('success', 'Pendaftaran PMR berhasil dikirim! Tunggu konfirmasi dari pembina.');
    }
}
