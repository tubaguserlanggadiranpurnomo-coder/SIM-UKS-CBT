@extends('layouts.app')

@section('title', 'Kelola Peserta: ' . $agenda->nama_agenda)

@section('content')
<x-page-header :title="$agenda->nama_agenda" :subtitle="$agenda->tanggal->translatedFormat('l, d F Y') . ' · Lokasi: ' . $agenda->lokasi">
    <div class="flex items-center gap-2">
        <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
        <a href="{{ route('petugas.agenda.edit', $agenda) }}" class="btn btn-secondary">
            <i data-lucide="pencil" class="h-4 w-4"></i> Edit
        </a>
    </div>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Form Tambah Peserta Baru --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="card p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i data-lucide="user-plus" class="h-4 w-4 text-emerald-600"></i>
                Daftarkan Peserta
            </h3>
            <p class="text-xs text-slate-400 mb-4">Pilih satu atau beberapa siswa/guru untuk didaftarkan pada agenda ini.</p>

            <form method="POST" action="{{ route('petugas.agenda.peserta.tambah', $agenda) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="label text-xs">Pilih Pengguna / Siswa</label>
                    <select name="user_ids[]" multiple size="8" class="input text-xs" required>
                        @foreach($calonPeserta as $cp)
                            <option value="{{ $cp->id }}">{{ $cp->name }} ({{ $cp->role }})</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-slate-400">Tahan tombol Ctrl (Windows) untuk memilih lebih dari satu.</p>
                </div>

                <button type="submit" class="btn btn-primary w-full text-xs">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i> Daftarkan Sebagai Peserta
                </button>
            </form>
        </div>

        @if($agenda->keterangan)
            <div class="card p-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Agenda</h4>
                <p class="text-xs text-slate-600 whitespace-pre-line">{{ $agenda->keterangan }}</p>
            </div>
        @endif
    </div>

    {{-- Daftar & Presensi Kehadiran Peserta --}}
    <div class="lg:col-span-2">
        <div class="card overflow-hidden">
            <form method="POST" action="{{ route('petugas.agenda.kehadiran', $agenda) }}">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between border-b border-slate-100 p-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Daftar Presensi Peserta ({{ $agenda->peserta->count() }})</h3>
                        <p class="text-xs text-slate-400">Tandai status kehadiran peserta kegiatan</p>
                    </div>
                    @if($agenda->peserta->isNotEmpty())
                        <button type="submit" class="btn btn-primary btn-sm text-xs">
                            <i data-lucide="save" class="h-3.5 w-3.5"></i> Simpan Presensi
                        </button>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                            <tr>
                                <th class="th w-12 text-center">#</th>
                                <th class="th">Nama Peserta</th>
                                <th class="th">Rombel / Rayon</th>
                                <th class="th">Status Kehadiran</th>
                                <th class="th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($agenda->peserta as $p)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="td text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="td font-bold text-slate-800">
                                        {{ $p->user->name ?? 'User' }}
                                    </td>
                                    <td class="td text-slate-600">
                                        {{ $p->user->siswa->rombel ?? '-' }} · {{ $p->user->siswa->rayon ?? '-' }}
                                    </td>
                                    <td class="td">
                                        <select name="kehadiran[{{ $p->id }}]" class="input text-xs py-1 w-36 font-semibold">
                                            @foreach(\App\Models\PesertaAgenda::STATUS as $st)
                                                <option value="{{ $st }}" {{ $p->status_kehadiran === $st ? 'selected' : '' }}>
                                                    {{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="td text-right">
                                        <button type="submit" form="hapus-peserta-{{ $p->id }}" class="btn btn-danger btn-sm p-1.5" title="Hapus dari daftar">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <x-empty icon="users" title="Belum ada peserta" message="Daftarkan peserta dari form sebelah kiri." />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            @foreach($agenda->peserta as $p)
                <form id="hapus-peserta-{{ $p->id }}" action="{{ route('petugas.agenda.peserta.hapus', [$agenda, $p]) }}" method="POST" data-confirm="Hapus {{ $p->user->name ?? 'peserta ini' }} dari agenda?">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
