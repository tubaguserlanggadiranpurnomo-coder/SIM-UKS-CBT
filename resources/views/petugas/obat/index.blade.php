@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
<x-page-header title="Inventaris Obat UKS" subtitle="Kelola master data obat, stok persediaan, dan masa kadaluarsa obat.">
    <a href="{{ route('petugas.obat.create') }}" class="btn btn-primary">
        <i data-lucide="plus" class="h-4 w-4"></i> Tambah Obat Baru
    </a>
</x-page-header>

{{-- Ringkasan Kartu --}}
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="card p-4">
        <p class="text-xs font-semibold text-slate-500">Total Jenis Obat</p>
        <p class="mt-1 text-2xl font-black text-slate-800">{{ $ringkasan['total'] }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs font-semibold text-slate-500">Total Unit Stok</p>
        <p class="mt-1 text-2xl font-black text-slate-800">{{ $ringkasan['total_stok'] }}</p>
    </div>
    <a href="{{ route('petugas.obat.index', ['kondisi' => 'menipis']) }}" class="card p-4 transition hover:border-amber-300 {{ request('kondisi') === 'menipis' ? 'ring-2 ring-amber-500' : '' }}">
        <p class="text-xs font-semibold text-amber-600">Stok Menipis (≤10)</p>
        <p class="mt-1 text-2xl font-black text-amber-600">{{ $ringkasan['menipis'] }}</p>
    </a>
    <a href="{{ route('petugas.obat.index', ['kondisi' => 'kadaluarsa']) }}" class="card p-4 transition hover:border-rose-300 {{ request('kondisi') === 'kadaluarsa' ? 'ring-2 ring-rose-500' : '' }}">
        <p class="text-xs font-semibold text-rose-600">Hampir Kadaluarsa (&le;30 hari)</p>
        <p class="mt-1 text-2xl font-black text-rose-600">{{ $ringkasan['kadaluarsa'] }}</p>
    </a>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.obat.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Pencarian Obat</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama obat..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Satuan</label>
            <select name="satuan" class="input text-xs">
                <option value="">Semua Satuan</option>
                @foreach($satuanList as $sat)
                    <option value="{{ $sat }}" {{ request('satuan') === $sat ? 'selected' : '' }}>{{ $sat }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'satuan', 'kondisi']))
                <a href="{{ route('petugas.obat.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Obat --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">
                        <x-sort-link field="nama_obat" label="Nama Obat" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">Satuan</th>
                    <th class="th">
                        <x-sort-link field="stok" label="Stok" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">Status Stok</th>
                    <th class="th">
                        <x-sort-link field="kadaluarsa" label="Kadaluarsa" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($obat as $o)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center text-xs font-semibold text-slate-400">
                            {{ $loop->iteration + ($obat->currentPage() - 1) * $obat->perPage() }}
                        </td>
                        <td class="td font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <i data-lucide="pill" class="h-4 w-4 text-emerald-600 shrink-0"></i>
                                {{ $o->nama_obat }}
                            </div>
                        </td>
                        <td class="td text-slate-600">{{ $o->satuan }}</td>
                        <td class="td font-bold {{ $o->stok <= 10 ? 'text-amber-600' : 'text-slate-800' }}">
                            {{ $o->stok }}
                        </td>
                        <td class="td">
                            @if($o->stok <= 0)
                                <x-badge color="rose">Habis</x-badge>
                            @elseif($o->stok <= 10)
                                <x-badge color="amber">Menipis</x-badge>
                            @else
                                <x-badge color="emerald">Aman</x-badge>
                            @endif
                        </td>
                        <td class="td whitespace-nowrap text-xs">
                            @if($o->kadaluarsa)
                                @php
                                    $isExpired = $o->kadaluarsa->isPast();
                                    $isSoon = !$isExpired && $o->kadaluarsa->diffInDays(now()) <= 30;
                                @endphp
                                <span class="{{ $isExpired ? 'font-bold text-rose-600' : ($isSoon ? 'font-semibold text-amber-600' : 'text-slate-600') }}">
                                    {{ $o->kadaluarsa->translatedFormat('d M Y') }}
                                    @if($isExpired) (Kadaluarsa) @elseif($isSoon) (Segera) @endif
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('petugas.obat.edit', $o) }}" class="btn btn-secondary btn-sm p-1.5" title="Edit Obat">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <form action="{{ route('petugas.obat.destroy', $o) }}" method="POST" data-confirm="Hapus data obat {{ $o->nama_obat }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus Obat">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty icon="pill" title="Tidak ada data obat" message="Belum ada data obat yang terdaftar atau sesuai kriteria pencarian.">
                                <a href="{{ route('petugas.obat.create') }}" class="btn btn-primary btn-sm mt-3">
                                    <i data-lucide="plus" class="h-4 w-4"></i> Tambah Obat Baru
                                </a>
                            </x-empty>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($obat->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $obat->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
