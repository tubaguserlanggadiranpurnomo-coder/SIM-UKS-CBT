@extends('layouts.app')

@section('title', $user->exists ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')

@section('content')
<x-page-header :title="$user->exists ? 'Edit Akun: ' . $user->name : 'Tambah Akun Petugas / Admin'" :subtitle="$user->exists ? 'Perbarui hak akses atau kata sandi akun' : 'Buatkan akun staf baru untuk mengakses sistem SIM-UKS.'">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="max-w-xl">
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-5">
            @csrf
            @if($user->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="label text-xs">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="input text-xs @error('name') border-rose-500 @enderror" required>
                @error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="label text-xs">Alamat Email <span class="text-rose-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="input text-xs @error('email') border-rose-500 @enderror" required>
                @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="role" class="label text-xs">Hak Akses / Peran <span class="text-rose-500">*</span></label>
                <select name="role" id="role" class="input text-xs @error('role') border-rose-500 @enderror" required>
                    <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas UKS (Pemeriksaan, Inventaris, Rekam Medis)</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh Seluruh Sistem)</option>
                </select>
                @error('role')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="label text-xs">
                    Kata Sandi {{ $user->exists ? '(Kosongkan bila tidak diubah)' : '<span class="text-rose-500">*</span>' }}
                </label>
                <input type="password" name="password" id="password" minlength="6" placeholder="{{ $user->exists ? '••••••••' : 'Minimal 6 karakter' }}" class="input text-xs @error('password') border-rose-500 @enderror" {{ $user->exists ? '' : 'required' }}>
                @error('password')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary text-xs">Batal</a>
                <button type="submit" class="btn btn-primary text-xs">
                    <i data-lucide="check" class="h-4 w-4"></i> {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
