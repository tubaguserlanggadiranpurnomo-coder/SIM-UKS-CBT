<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AgendaKegiatan;
use App\Models\PesertaAgenda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD MASTER (tanpa relasi): Agenda Kegiatan + pengelolaan peserta.
 */
class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $waktu = $request->waktu ?? 'mendatang';

        $agenda = AgendaKegiatan::withCount([
            'peserta',
            'peserta as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir'),
        ])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_agenda', 'like', "%{$s}%")->orWhere('lokasi', 'like', "%{$s}%")))
            ->when($waktu === 'mendatang', fn ($q) => $q->whereDate('tanggal', '>=', today())->orderBy('tanggal'))
            ->when($waktu === 'selesai', fn ($q) => $q->whereDate('tanggal', '<', today())->orderByDesc('tanggal'))
            ->when($waktu === 'semua', fn ($q) => $q->orderByDesc('tanggal'))
            ->paginate(9)
            ->withQueryString();

        return view('petugas.agenda.index', compact('agenda', 'waktu'));
    }

    public function create()
    {
        return view('petugas.agenda.form', ['agenda' => new AgendaKegiatan]);
    }

    public function store(Request $request)
    {
        $agenda = AgendaKegiatan::create($this->validated($request));

        return redirect()->route('petugas.agenda.show', $agenda)->with('success', 'Agenda berhasil dibuat.');
    }

    public function show(AgendaKegiatan $agenda)
    {
        $agenda->load(['peserta' => fn ($q) => $q->with('user.siswa')->latest()]);

        $calonPeserta = User::whereNotIn('id', $agenda->peserta->pluck('user_id'))
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view('petugas.agenda.show', compact('agenda', 'calonPeserta'));
    }

    public function edit(AgendaKegiatan $agenda)
    {
        return view('petugas.agenda.form', compact('agenda'));
    }

    public function update(Request $request, AgendaKegiatan $agenda)
    {
        $agenda->update($this->validated($request));

        return redirect()->route('petugas.agenda.show', $agenda)->with('success', 'Agenda diperbarui.');
    }

    public function destroy(AgendaKegiatan $agenda)
    {
        $agenda->delete();

        return redirect()->route('petugas.agenda.index')->with('success', 'Agenda dihapus.');
    }

    /* ============ PESERTA ============ */

    public function tambahPeserta(Request $request, AgendaKegiatan $agenda)
    {
        $data = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        foreach ($data['user_ids'] as $uid) {
            PesertaAgenda::firstOrCreate(['agenda_id' => $agenda->id, 'user_id' => $uid]);
        }

        return back()->with('success', count($data['user_ids']).' peserta ditambahkan.');
    }

    public function kehadiran(Request $request, AgendaKegiatan $agenda)
    {
        $data = $request->validate([
            'kehadiran' => 'required|array',
            'kehadiran.*' => [Rule::in(PesertaAgenda::STATUS)],
        ]);

        foreach ($data['kehadiran'] as $pesertaId => $status) {
            $agenda->peserta()->whereKey($pesertaId)->update(['status_kehadiran' => $status]);
        }

        return back()->with('success', 'Kehadiran peserta disimpan.');
    }

    public function hapusPeserta(AgendaKegiatan $agenda, PesertaAgenda $peserta)
    {
        abort_unless($peserta->agenda_id === $agenda->id, 404);
        $peserta->delete();

        return back()->with('success', 'Peserta dihapus dari agenda.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_agenda' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
        ]);
    }
}
