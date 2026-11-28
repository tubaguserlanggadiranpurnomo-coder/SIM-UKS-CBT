<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\AgendaKegiatan;
use App\Models\PesertaAgenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $agenda = AgendaKegiatan::withCount('peserta')
            ->when($request->waktu !== 'selesai', fn ($q) => $q->whereDate('tanggal', '>=', today())->orderBy('tanggal'))
            ->when($request->waktu === 'selesai', fn ($q) => $q->whereDate('tanggal', '<', today())->orderByDesc('tanggal'))
            ->paginate(9)
            ->withQueryString();

        $saya = PesertaAgenda::where('user_id', Auth::id())->pluck('status_kehadiran', 'agenda_id');

        return view('siswa.agenda.index', compact('agenda', 'saya'));
    }

    public function ikut(AgendaKegiatan $agenda)
    {
        if ($agenda->tanggal->lt(today())) {
            return back()->with('error', 'Agenda sudah berlalu.');
        }

        PesertaAgenda::firstOrCreate(['agenda_id' => $agenda->id, 'user_id' => Auth::id()]);

        return back()->with('success', "Anda terdaftar sebagai peserta \"{$agenda->nama_agenda}\".");
    }

    public function batal(AgendaKegiatan $agenda)
    {
        PesertaAgenda::where('agenda_id', $agenda->id)->where('user_id', Auth::id())->where('status_kehadiran', 'Terdaftar')->delete();

        return back()->with('success', 'Pendaftaran agenda dibatalkan.');
    }
}
