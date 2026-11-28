@extends('layouts.app')

@section('title', $siswa->exists ? 'Edit Data Siswa' : 'Tambah Siswa Baru')

@section('content')
<x-page-header :title="$siswa->exists ? 'Edit Data Siswa' : 'Tambah Siswa Baru'" :subtitle="$siswa->exists ? 'Perbarui informasi siswa ' . ($siswa->user->name ?? '') : 'Tambahkan siswa baru dan buatkan akun login SIM-UKS.'">
    <a href="{{ route('petugas.siswa.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-2xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ $siswa->exists ? route('petugas.siswa.update', $siswa) : route('petugas.siswa.store') }}" class="space-y-6">
            @csrf
            @if($siswa->exists)
                @method('PUT')
            @endif

            {{-- Nama Lengkap & Email --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="label">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $siswa->user->name ?? '') }}" placeholder="Nama sesuai dapodik..." class="input @error('name') border-rose-500 @enderror" required>
                    @error('name')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="label">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $siswa->user->email ?? '') }}" placeholder="email@smkwikrama.sch.id" class="input @error('email') border-rose-500 @enderror" required>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- NIS, Rombel, Rayon --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="nis" class="label">NIS Siswa <span class="text-rose-500">*</span></label>
                    <input type="text" name="nis" id="nis" value="{{ old('nis', $siswa->nis) }}" placeholder="Contoh: 12209123" class="input @error('nis') border-rose-500 @enderror" required>
                    @error('nis')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="rombel" class="label">Rombel <span class="text-rose-500">*</span></label>
                    <input type="text" name="rombel" id="rombel" value="{{ old('rombel', $siswa->rombel) }}" placeholder="PPLG XII-2" class="input @error('rombel') border-rose-500 @enderror" required>
                    @error('rombel')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="rayon" class="label">Rayon <span class="text-rose-500">*</span></label>
                    <input type="text" name="rayon" id="rayon" value="{{ old('rayon', $siswa->rayon) }}" placeholder="Ciawi 1" class="input @error('rayon') border-rose-500 @enderror" required>
                    @error('rayon')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Jenis Kelamin & Golongan Darah --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="jenis_kelamin" class="label">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="input @error('jenis_kelamin') border-rose-500 @enderror" required>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="golongan_darah" class="label">Golongan Darah</label>
                    <select name="golongan_darah" id="golongan_darah" class="input @error('golongan_darah') border-rose-500 @enderror">
                        <option value="">-- Pilih Golongan Darah --</option>
                        @foreach(['A', 'B', 'AB', 'O'] as $g)
                            <option value="{{ $g }}" {{ old('golongan_darah', $siswa->golongan_darah) === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                    @error('golongan_darah')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Password Akun --}}
            <div>
                <label for="password" class="label">
                    Kata Sandi Akun {{ $siswa->exists ? '(Kosongkan jika tidak ingin mengubah)' : '(Opsional)' }}
                </label>
                <input type="password" name="password" id="password" minlength="6" placeholder="{{ $siswa->exists ? '••••••••' : 'Default = NIS siswa jika dikosongkan' }}" class="input @error('password') border-rose-500 @enderror">
                <p class="mt-1 text-xs text-slate-400">
                    {{ $siswa->exists ? 'Biarkan kosong untuk mempertahankan password lama.' : 'Jika tidak diisi, password default otomatis menggunakan nomor NIS siswa.' }}
                </p>
                @error('password')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('petugas.siswa.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="check" class="h-4 w-4"></i> {{ $siswa->exists ? 'Simpan Perubahan' : 'Tambah Siswa' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
