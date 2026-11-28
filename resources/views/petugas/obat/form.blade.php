@extends('layouts.app')

@section('title', $obat->exists ? 'Edit Data Obat' : 'Tambah Obat Baru')

@section('content')
<x-page-header :title="$obat->exists ? 'Edit Data Obat' : 'Tambah Obat Baru'" :subtitle="$obat->exists ? 'Perbarui informasi obat '.$obat->nama_obat : 'Tambahkan obat baru ke master inventaris UKS.'">
    <a href="{{ route('petugas.obat.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ $obat->exists ? route('petugas.obat.update', $obat) : route('petugas.obat.store') }}" class="space-y-6">
            @csrf
            @if($obat->exists)
                @method('PUT')
            @endif

            {{-- Nama Obat --}}
            <div>
                <label for="nama_obat" class="label">Nama Obat <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" placeholder="Contoh: Paracetamol 500mg, Antasida Doen..." class="input @error('nama_obat') border-rose-500 @enderror" required>
                @error('nama_obat')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Satuan & Stok --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="satuan" class="label">Satuan <span class="text-rose-500">*</span></label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $obat->satuan) }}" placeholder="Tablet, Botol, Strip, Kapsul..." class="input @error('satuan') border-rose-500 @enderror" required>
                    @error('satuan')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok" class="label">Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', $obat->stok ?? 0) }}" class="input @error('stok') border-rose-500 @enderror" required>
                    @error('stok')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tanggal Kadaluarsa --}}
            <div>
                <label for="kadaluarsa" class="label">Tanggal Kadaluarsa (Expired)</label>
                <input type="date" name="kadaluarsa" id="kadaluarsa" value="{{ old('kadaluarsa', $obat->kadaluarsa?->format('Y-m-d')) }}" class="input @error('kadaluarsa') border-rose-500 @enderror">
                <p class="mt-1 text-xs text-slate-400">Dapat dikosongkan bila tidak terdapat masa expired khusus.</p>
                @error('kadaluarsa')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('petugas.obat.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="check" class="h-4 w-4"></i> {{ $obat->exists ? 'Simpan Perubahan' : 'Tambah Obat' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
