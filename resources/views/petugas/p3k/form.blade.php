@extends('layouts.app')

@section('title', $item->exists ? 'Edit Item P3K' : 'Tambah Item P3K')

@section('content')
<x-page-header :title="$item->exists ? 'Edit Item P3K' : 'Tambah Item P3K Baru'" :subtitle="$item->exists ? 'Perbarui informasi item ' . $item->nama_item : 'Tambahkan persediaan peralatan/obat P3K dan panduan alur rujukan.'">
    <a href="{{ route('petugas.p3k.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-2xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ $item->exists ? route('petugas.p3k.update', $item) : route('petugas.p3k.store') }}" class="space-y-6">
            @csrf
            @if($item->exists)
                @method('PUT')
            @endif

            {{-- Nama Item & Kategori --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama_item" class="label">Nama Item P3K <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_item" id="nama_item" value="{{ old('nama_item', $item->nama_item) }}" placeholder="Contoh: Kasa Steril, Tandu Lipat..." class="input @error('nama_item') border-rose-500 @enderror" required>
                    @error('nama_item')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="kategori" class="label">Kategori <span class="text-rose-500">*</span></label>
                    <select name="kategori" id="kategori" class="input @error('kategori') border-rose-500 @enderror" required>
                        @foreach(\App\Models\DataP3k::KATEGORI as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $item->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Jumlah, Satuan, Tanggal Kadaluarsa --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="jumlah" class="label">Jumlah Tersedia <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah" id="jumlah" min="0" value="{{ old('jumlah', $item->jumlah ?? 1) }}" class="input @error('jumlah') border-rose-500 @enderror" required>
                    @error('jumlah')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="satuan" class="label">Satuan Unit <span class="text-rose-500">*</span></label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $item->satuan ?? 'Pcs') }}" placeholder="Roll, Pcs, Botol..." class="input @error('satuan') border-rose-500 @enderror" required>
                    @error('satuan')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="kadaluarsa" class="label">Tanggal Expired</label>
                    <input type="date" name="kadaluarsa" id="kadaluarsa" value="{{ old('kadaluarsa', $item->kadaluarsa?->format('Y-m-d')) }}" class="input @error('kadaluarsa') border-rose-500 @enderror">
                    @error('kadaluarsa')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Lokasi Simpan --}}
            <div>
                <label for="lokasi_simpan" class="label">Lokasi Penyimpanan di Sekolah</label>
                <input type="text" name="lokasi_simpan" id="lokasi_simpan" value="{{ old('lokasi_simpan', $item->lokasi_simpan) }}" placeholder="Contoh: Kotak P3K Lab RPL, Ruang UKS Lemari B, Lapangan..." class="input @error('lokasi_simpan') border-rose-500 @enderror">
                @error('lokasi_simpan')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            {{-- Alur Rujukan & SOP --}}
            <div>
                <label for="alur_rujukan" class="label">Alur Rujukan / Tindakan Pertolongan Darurat</label>
                <textarea name="alur_rujukan" id="alur_rujukan" rows="3" placeholder="Contoh: Jika pendarahan tidak berhenti dalam 10 menit, segera hubungi Puskesmas Ciawi / RS terdekat..." class="input @error('alur_rujukan') border-rose-500 @enderror">{{ old('alur_rujukan', $item->alur_rujukan) }}</textarea>
                @error('alur_rujukan')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label for="catatan" class="label">Catatan Tambahan</label>
                <input type="text" name="catatan" id="catatan" value="{{ old('catatan', $item->catatan) }}" placeholder="Kondisi peralatan, petunjuk sterilisasi, dll." class="input">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('petugas.p3k.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="check" class="h-4 w-4"></i> {{ $item->exists ? 'Simpan Perubahan' : 'Tambah Item P3K' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
