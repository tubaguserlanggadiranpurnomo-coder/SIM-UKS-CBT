@extends('layouts.app')

@section('title', $agenda->exists ? 'Edit Agenda Kegiatan' : 'Buat Agenda Kegiatan')

@section('content')
<x-page-header :title="$agenda->exists ? 'Edit Agenda UKS' : 'Buat Agenda Kegiatan Baru'" :subtitle="$agenda->exists ? 'Perbarui jadwal dan informasi kegiatan ' . $agenda->nama_agenda : 'Rencanakan kegiatan kesehatan atau penyuluhan UKS SMK Wikrama.'">
    <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ $agenda->exists ? route('petugas.agenda.update', $agenda) : route('petugas.agenda.store') }}" class="space-y-5">
            @csrf
            @if($agenda->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nama_agenda" class="label text-xs">Nama Agenda Kegiatan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_agenda" id="nama_agenda" value="{{ old('nama_agenda', $agenda->nama_agenda) }}" placeholder="Contoh: Donor Darah Sukarela, Penyuluhan Bahaya Rokok..." class="input text-xs @error('nama_agenda') border-rose-500 @enderror" required>
                @error('nama_agenda')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal" class="label text-xs">Tanggal Pelaksanaan <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $agenda->tanggal?->format('Y-m-d') ?? date('Y-m-d')) }}" class="input text-xs @error('tanggal') border-rose-500 @enderror" required>
                    @error('tanggal')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="lokasi" class="label text-xs">Lokasi Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $agenda->lokasi) }}" placeholder="Contoh: Aula Gedung B, Lapangan..." class="input text-xs @error('lokasi') border-rose-500 @enderror" required>
                    @error('lokasi')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="keterangan" class="label text-xs">Deskripsi & Keterangan Kegiatan</label>
                <textarea name="keterangan" id="keterangan" rows="4" placeholder="Jelaskan tujuan, syarat peserta, perlengkapan yang perlu dibawa..." class="input text-xs @error('keterangan') border-rose-500 @enderror">{{ old('keterangan', $agenda->keterangan) }}</textarea>
                @error('keterangan')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary text-xs">Batal</a>
                <button type="submit" class="btn btn-primary text-xs">
                    <i data-lucide="check" class="h-4 w-4"></i> {{ $agenda->exists ? 'Simpan Perubahan' : 'Buat Agenda' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
