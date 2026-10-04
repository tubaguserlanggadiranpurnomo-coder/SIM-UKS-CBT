<?php



namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan import Auth ini

class DashboardController extends Controller
{
   public function indexPetugas() {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalObat = Obat::count();
        $pendingCount = Kunjungan::where('status', 'Menunggu Validasi')->count();
        $totalKunjungan = Kunjungan::count();
        
        // Fitur Tambahan: Ambil obat yang stoknya 5 atau kurang
        $obatMenipis = Obat::where('stok', '<=', 5)->get();

        return view('petugas.dashboard', compact('totalSiswa', 'totalObat', 'pendingCount', 'totalKunjungan', 'obatMenipis'));
    }

    public function indexSiswa() {
        // 2. Gunakan Auth::id() agar IDE mengenalinya dengan baik
        $kunjungans = Kunjungan::where('user_id', Auth::id())->get();
        
        return view('siswa.dashboard', compact('kunjungans'));
    }
}