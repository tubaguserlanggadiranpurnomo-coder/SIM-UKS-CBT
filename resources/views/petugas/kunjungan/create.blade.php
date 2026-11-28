@extends('layouts.app')

@section('title', 'Catat Kunjungan Baru')

@section('content')
<x-page-header title="Catat Kunjungan Baru" subtitle="Input pencatatan siswa yang datang langsung berobat atau periksa ke ruang UKS.">
    <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-2xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ route('petugas.kunjungan.store') }}" class="space-y-6">
            @csrf

            {{-- Pilih Siswa --}}
            <div>
                <label for="user_id" class="label">Pilih Siswa <span class="text-rose-500">*</span></label>
                <select name="user_id" id="user_id" class="input @error('user_id') border-rose-500 @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ old('user_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }} 
                            @if($s->siswa)
                                (NIS: {{ $s->siswa->nis }} · {{ $s->siswa->rombel }} - {{ $s->siswa->rayon }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keluhan --}}
            <div>
                <label for="keluhan" class="label">Keluhan Siswa <span class="text-rose-500">*</span></label>
                <textarea name="keluhan" id="keluhan" rows="3" class="input @error('keluhan') border-rose-500 @enderror" placeholder="Contoh: Pusing, mual sejak jam pelajaran kedua..." required>{{ old('keluhan') }}</textarea>
                @error('keluhan')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal / Waktu Kunjungan --}}
            <div>
                <label for="date" class="label">Waktu Kunjungan</label>
                <input type="datetime-local" name="date" id="date" value="{{ old('date', now()->format('Y-m-d\TH:i')) }}" class="input @error('date') border-rose-500 @enderror">
                <p class="mt-1 text-xs text-slate-400">Biarkan default waktu sekarang jika siswa baru saja datang.</p>
                @error('date')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="check" class="h-4 w-4"></i> Simpan & Mulai Pemeriksaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
