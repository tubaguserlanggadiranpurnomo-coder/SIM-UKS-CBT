@extends('layouts.app')

@section('title', 'Detail Kunjungan UKS')

@section('content')
<x-page-header title="Detail Kunjungan UKS" subtitle="Informasi hasil pemeriksaan dan tindakan petugas UKS.">
    <a href="{{ route('siswa.kunjungan.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-2xl">
    <div class="card p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <span class="text-xs text-slate-400">Tanggal & Waktu</span>
                <p class="font-bold text-slate-800">{{ ($kunjungan->date ?? $kunjungan->created_at ?? now())->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <x-badge :color="$kunjungan->status_color">{{ $kunjungan->status }}</x-badge>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Keluhan Yang Diajukan</span>
            <p class="mt-1 rounded-xl bg-slate-50 p-3 text-sm font-semibold text-slate-800 border border-slate-100">
                {{ $kunjungan->keluhan }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Hasil Diagnosa</span>
                <p class="mt-1 text-sm font-semibold text-slate-800">
                    {{ $kunjungan->diagnosa ?: 'Belum diisi oleh petugas' }}
                </p>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tindakan Petugas</span>
                <p class="mt-1 text-sm font-semibold text-slate-800">
                    {{ $kunjungan->tindakan ?: 'Belum diisi oleh petugas' }}
                </p>
            </div>
        </div>

        @if($kunjungan->obat->isNotEmpty())
            <div class="border-t border-slate-100 pt-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Obat Yang Diberikan</span>
                <ul class="mt-2 space-y-2">
                    @foreach($kunjungan->obat as $ob)
                        <li class="flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-800 border border-emerald-100">
                            <i data-lucide="pill" class="h-4 w-4 text-emerald-600"></i>
                            <span>{{ $ob->nama_obat }} &mdash; <strong>{{ $ob->pivot->jumlah }} {{ $ob->satuan }}</strong></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($kunjungan->petugas)
            <div class="border-t border-slate-100 pt-4 flex items-center justify-between text-xs text-slate-500">
                <span>Petugas Pemeriksa:</span>
                <span class="font-bold text-slate-700">{{ $kunjungan->petugas->name }}</span>
            </div>
        @endif
    </div>
</div>
@endsection
