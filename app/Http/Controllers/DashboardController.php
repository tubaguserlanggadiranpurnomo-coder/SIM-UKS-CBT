<?php

namespace App\Http\Controllers;

use App\Models\AgendaKegiatan;
use App\Models\JadwalJaga;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Queries\LaporanQuery;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function indexPetugas()
    {
        // Raw SQL (lihat App\Queries\LaporanQuery)
        $stat = LaporanQuery::statistik();
        $grafik = LaporanQuery::kunjunganPerHari(7);
        $perStatus = LaporanQuery::kunjunganPerStatus();

        // ORM + eager loading
        $antrian = Kunjungan::with('user.siswa')
            ->where('status', 'Menunggu Validasi')
            ->oldest('date')
            ->take(5)
            ->get();

        $obatMenipis = Obat::menipis()->orderBy('stok')->take(5)->get();
        $obatKadaluarsa = Obat::hampirKadaluarsa(30)->orderBy('kadaluarsa')->take(5)->get();

        $agendaMendatang = AgendaKegiatan::withCount('peserta')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        $jagaHariIni = JadwalJaga::with('anggotaPmr.siswa.user')
            ->where('hari', now()->locale('id')->dayName)
            ->orderBy('jam_jaga')
            ->get();

        $totalSiswa = $stat->total_siswa ?? 0;
        $totalObat = $stat->total_obat ?? 0;
        $pendingCount = $stat->kunjungan_menunggu ?? 0;
        $totalKunjungan = $stat->total_kunjungan ?? 0;

        return view('petugas.dashboard', compact(
            'stat', 'grafik', 'perStatus', 'antrian', 'obatMenipis', 'obatKadaluarsa', 'agendaMendatang', 'jagaHariIni',
            'totalSiswa', 'totalObat', 'pendingCount', 'totalKunjungan'
        ));
    }

    public function indexSiswa()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user()->load('siswa.anggotaPmr.jadwalJaga');

        $kunjungan = $user->kunjungan()->with('obat')->latest('date')->take(5)->get();
        $kunjunganAktif = $user->kunjungan()->whereIn('status', ['Menunggu Validasi', 'Diperiksa', 'Istirahat'])->latest('date')->first();
        $totalKunjungan = $user->kunjungan()->count();

        $agenda = AgendaKegiatan::withCount('peserta')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(3)
            ->get();
        $agendaSaya = $user->agenda()->pluck('agenda_kegiatan.id')->all();

        $pendaftaranPmr = $user->siswa?->pendaftaranPmr()->latest()->first();
        $kunjungans = $kunjungan;

        return view('siswa.dashboard', compact(
            'user', 'kunjungan', 'kunjungans', 'kunjunganAktif', 'totalKunjungan', 'agenda', 'agendaSaya', 'pendaftaranPmr'
        ));
    }
}
