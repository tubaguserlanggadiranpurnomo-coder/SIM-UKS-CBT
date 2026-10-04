<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIM UKS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-emerald-700">Register Akun SIM-UKS</h2>
        
        <!-- Menampilkan Pesan Error Validasi -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                    class="w-full border border-slate-300 rounded p-2 focus:ring focus:ring-emerald-300 focus:outline-none">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                    class="w-full border border-slate-300 rounded p-2 focus:ring focus:ring-emerald-300 focus:outline-none">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-slate-700">Password</label>
                <input type="password" name="password" required 
                    class="w-full border border-slate-300 rounded p-2 focus:ring focus:ring-emerald-300 focus:outline-none"
                    placeholder="Minimal 6 karakter">
            </div>

            <!-- Pilihan Role Akses -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1 text-slate-700">Daftar Sebagai</label>
                <select name="role" required class="w-full border border-slate-300 rounded p-2 focus:ring focus:ring-emerald-300 focus:outline-none bg-white">
                    <option value="" disabled selected>-- Pilih Peran --</option>
                    <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas UKS</option>
                </select>
            </div>
            
            <button type="submit" class="w-full bg-emerald-600 text-white p-2 rounded font-bold hover:bg-emerald-700 transition duration-200">
                Register
            </button>
        </form>
        
        <p class="mt-4 text-sm text-center text-slate-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-emerald-600 font-semibold hover:underline">Login di sini</a>
        </p>
    </div>
</body>
</html>