@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<x-page-header title="Data Master Siswa" subtitle="Kelola direktori siswa SMK Wikrama Bogor, akun pengguna, dan riwayat kesehatan.">
    <a href="{{ route('petugas.siswa.create') }}" class="btn btn-primary">
        <i data-lucide="user-plus" class="h-4 w-4"></i> Tambah Siswa Baru
    </a>
</x-page-header>

{{-- Filter & Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.siswa.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Cari Siswa</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS siswa..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Rombel</label>
            <select name="rombel" class="input text-xs">
                <option value="">Semua Rombel</option>
                @foreach($rombelList as $r)
                    <option value="{{ $r }}" {{ request('rombel') === $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label text-xs">Rayon</label>
            <select name="rayon" class="input text-xs">
                <option value="">Semua Rayon</option>
                @foreach($rayonList as $ry)
                    <option value="{{ $ry }}" {{ request('rayon') === $ry ? 'selected' : '' }}>{{ $ry }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'rombel', 'rayon', 'jenis_kelamin']))
                <a href="{{ route('petugas.siswa.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Siswa --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">
                        <x-sort-link field="name" label="Nama Siswa" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">
                        <x-sort-link field="nis" label="NIS" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">
                        <x-sort-link field="rombel" label="Rombel" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">
                        <x-sort-link field="rayon" label="Rayon" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">JK / Goldar</th>
                    <th class="th">Status PMR</th>
                    <th class="th text-center">
                        <x-sort-link field="kunjungan_count" label="Kunjungan" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($siswa as $s)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center text-xs font-semibold text-slate-400">
                            {{ $loop->iteration + ($siswa->currentPage() - 1) * $siswa->perPage() }}
                        </td>
                        <td class="td font-medium text-slate-800">
                            <div class="flex items-center gap-2.5">
                                <div class="grid h-8 w-8 place-items-center rounded-xl bg-emerald-100 font-bold text-xs text-emerald-800">
                                    {{ substr($s->user->name ?? 'S', 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $s->user->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $s->user->email ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="td font-mono text-xs font-semibold text-slate-700">{{ $s->nis }}</td>
                        <td class="td text-xs text-slate-600">{{ $s->rombel }}</td>
                        <td class="td text-xs text-slate-600">{{ $s->rayon }}</td>
                        <td class="td text-xs text-slate-600">
                            {{ $s->jenis_kelamin }} @if($s->golongan_darah) <span class="font-bold text-rose-600">({{ $s->golongan_darah }})</span> @endif
                        </td>
                        <td class="td text-xs">
                            @if($s->anggotaPmr)
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-bold text-[11px] text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                    {{ $s->anggotaPmr->jabatan }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="td text-center text-xs font-bold text-slate-700">
                            {{ $s->kunjungan_count }}x
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('petugas.siswa.show', $s) }}" class="btn btn-secondary btn-sm p-1.5" title="Detail Siswa">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                                <a href="{{ route('petugas.siswa.edit', $s) }}" class="btn btn-secondary btn-sm p-1.5" title="Edit Data">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <form action="{{ route('petugas.siswa.destroy', $s) }}" method="POST" data-confirm="Hapus data siswa ini beserta akun pengguna dan riwayat terkait?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus Siswa">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <x-empty icon="users" title="Tidak ada data siswa" message="Belum ada data siswa yang cocok dengan filter pencarian Anda." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($siswa->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $siswa->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
