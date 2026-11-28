<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::with('obat')
            ->where('user_id', Auth::id())
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('date')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.kunjungan.index', compact('kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keluhan' => 'required|string|max:255',
            'keluhan_cepat' => 'nullable|array',
        ]);

        $aktif = Kunjungan::where('user_id', Auth::id())->where('status', 'Menunggu Validasi')->exists();
        if ($aktif) {
            return back()->with('error', 'Anda masih memiliki pengajuan yang menunggu validasi petugas.');
        }

        $keluhan = collect($request->keluhan_cepat ?? [])->push($request->keluhan)->filter()->unique()->implode(', ');

        Kunjungan::create([
            'user_id' => Auth::id(),
            'keluhan' => mb_substr($keluhan, 0, 255),
            'status' => 'Menunggu Validasi',
            'date' => now(),
        ]);

        return back()->with('success', 'Pengajuan kunjungan UKS berhasil dikirim. Silakan menuju ruang UKS.');
    }

    public function show(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->user_id === Auth::id(), 403);
        $kunjungan->load('obat');

        return view('siswa.kunjungan.show', compact('kunjungan'));
    }

    public function batal(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->user_id === Auth::id(), 403);

        if ($kunjungan->status !== 'Menunggu Validasi') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        $kunjungan->delete();

        return back()->with('success', 'Pengajuan kunjungan dibatalkan.');
    }
}
