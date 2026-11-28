<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-UKS · SMK Wikrama Bogor</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style type="text/tailwindcss">@theme { --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="bg-white font-sans text-slate-800 antialiased">
    <nav class="sticky top-0 z-30 border-b border-slate-100 bg-white/80 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 text-white"><i data-lucide="cross" class="h-5 w-5"></i></div>
                <span class="text-lg font-extrabold text-emerald-800">SIM-UKS</span>
            </a>
            <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#fitur" class="hover:text-emerald-700">Fitur</a>
                <a href="#alur" class="hover:text-emerald-700">Alur Layanan</a>
                <a href="#agenda" class="hover:text-emerald-700">Agenda</a>
            </div>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-100 via-white to-white"></div>
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:py-28">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span> UKS Digital SMK Wikrama Bogor
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                    Sakit di sekolah? <span class="bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text text-transparent">UKS siap membantu</span> dengan cepat.
                </h1>
                <p class="mt-5 max-w-lg text-lg text-slate-600">Ajukan kunjungan UKS dari HP, pantau status pemeriksaan, lihat obat yang diberikan, dan ikuti kegiatan PMR — semuanya tercatat rapi.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700">
                        Mulai Sekarang <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-6 py-3.5 font-semibold text-slate-700 hover:bg-slate-50">Lihat Fitur</a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 -z-10 rounded-[2rem] bg-gradient-to-tr from-emerald-200 to-teal-100 blur-2xl"></div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <p class="font-bold">Status Kunjungan</p>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">Istirahat</span>
                    </div>
                    <div class="mt-5 space-y-4">
                        @foreach([['check-circle-2', 'Pengajuan dikirim', '07:42', 'emerald'], ['stethoscope', 'Diperiksa petugas UKS', '07:50', 'emerald'], ['bed', 'Istirahat di ruang UKS', '07:55', 'indigo'], ['home', 'Selesai / kembali ke kelas', '—', 'slate']] as [$i, $t, $j, $c])
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 place-items-center rounded-xl bg-{{ $c }}-50 text-{{ $c }}-600"><i data-lucide="{{ $i }}" class="h-4 w-4"></i></div>
                                <p class="flex-1 text-sm font-medium {{ $c === 'slate' ? 'text-slate-400' : '' }}">{{ $t }}</p>
                                <span class="text-xs text-slate-400">{{ $j }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 rounded-2xl bg-slate-50 p-4 text-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">Obat diberikan</p>
                        <p class="mt-1 font-semibold">Paracetamol 500mg · 1 tablet</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="bg-slate-50 py-20">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-extrabold tracking-tight">Semua kebutuhan UKS dalam satu tempat</h2>
                <p class="mt-3 text-slate-600">Dirancang untuk siswa, petugas UKS, dan pembina PMR.</p>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['send', 'Pengajuan Online', 'Siswa mengajukan kunjungan UKS beserta keluhannya tanpa antre.'],
                    ['clipboard-plus', 'Rekam Medis Digital', 'Diagnosa, tindakan & obat tercatat dan dapat dilihat kembali.'],
                    ['pill', 'Stok Obat Otomatis', 'Stok berkurang otomatis saat obat diberikan, lengkap dengan peringatan kadaluarsa.'],
                    ['heart-pulse', 'Manajemen PMR', 'Pendaftaran anggota, jabatan, dan jadwal jaga UKS.'],
                    ['calendar-days', 'Agenda Kegiatan', 'Donor darah, penyuluhan, pelatihan P3K — daftar & absensi peserta.'],
                    ['file-spreadsheet', 'Laporan Excel & PDF', 'Rekap kunjungan & stok obat siap cetak dalam sekali klik.'],
                ] as [$i, $t, $d])
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600"><i data-lucide="{{ $i }}" class="h-6 w-6"></i></div>
                        <h3 class="mt-4 font-bold">{{ $t }}</h3>
                        <p class="mt-1.5 text-sm text-slate-600">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ALUR --}}
    <section id="alur" class="py-20">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-center text-3xl font-extrabold tracking-tight">Alur layanan UKS</h2>
            <div class="mt-12 grid gap-6 md:grid-cols-4">
                @foreach(['Masuk / daftar akun siswa', 'Ajukan kunjungan & tulis keluhan', 'Petugas memeriksa & memberi obat', 'Terima surat keterangan bila perlu'] as $n => $s)
                    <div class="relative rounded-2xl border border-slate-200 p-6">
                        <span class="text-5xl font-extrabold text-emerald-100">0{{ $n + 1 }}</span>
                        <p class="mt-2 font-semibold">{{ $s }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AGENDA --}}
    <section id="agenda" class="bg-gradient-to-br from-emerald-700 to-teal-900 py-20 text-white">
        <div class="mx-auto max-w-6xl px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight">Agenda kegiatan terdekat</h2>
                    <p class="mt-2 text-emerald-100">Ikuti kegiatan kesehatan di sekolah.</p>
                </div>
                <a href="{{ route('login') }}" class="rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-emerald-700">Daftar Kegiatan</a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse($agenda as $a)
                    <div class="rounded-2xl bg-white/10 p-6 backdrop-blur ring-1 ring-white/20">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-white px-3 py-2 text-center text-emerald-700">
                                <p class="text-xl font-extrabold leading-none">{{ $a->tanggal->format('d') }}</p>
                                <p class="text-[10px] font-bold uppercase">{{ $a->tanggal->translatedFormat('M') }}</p>
                            </div>
                            <p class="font-bold">{{ $a->nama_agenda }}</p>
                        </div>
                        <p class="mt-4 flex items-center gap-2 text-sm text-emerald-100"><i data-lucide="map-pin" class="h-4 w-4"></i> {{ $a->lokasi }}</p>
                    </div>
                @empty
                    <p class="text-emerald-100">Belum ada agenda terjadwal.</p>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="py-8 text-center text-sm text-slate-500">© {{ date('Y') }} Unit Kesehatan Sekolah · SMK Wikrama Bogor</footer>
    <script>lucide.createIcons();</script>
</body>
</html>
