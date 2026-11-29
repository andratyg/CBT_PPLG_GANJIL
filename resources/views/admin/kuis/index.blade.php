<!DOCTYPE html>
<html lang="id" data-world="guru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Kuis &amp; Ujian — Aksara Wikrama SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.96) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal-pop { animation: modalPop 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex overflow-x-hidden w-full max-w-full">

    <x-sidebar active="kuis" />

    <main class="lg:ml-64 flex-1 min-w-0 max-w-full overflow-x-hidden min-h-screen p-4 pt-20 sm:p-8 sm:pt-24 lg:p-10">
        <div class="max-w-7xl mx-auto w-full min-w-0">
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kuis &amp; Ujian</h1>
                    <p class="text-sm text-slate-500 mt-1">Kelola evaluasi pembelajaran, token akses, dan periksa lembar jawaban siswa.</p>
                </div>
                <button type="button" onclick="openModalBuatKuis()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-xs transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Buat Kuis Baru</span>
                </button>
            </div>

            <!-- Alerts -->
            @if(session("success"))
                <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200/80 rounded-2xl text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span class="font-medium">{{ session("success") }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-xs font-bold p-1 cursor-pointer">x</button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-6 px-4 py-3.5 bg-rose-50 border border-rose-200/80 rounded-2xl text-rose-800 text-sm shadow-xs">
                    <p class="font-bold mb-1">Terjadi Kesalahan:</p>
                    <ul class="list-disc list-inside text-xs space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <!-- Filter & Search Bar -->
            <form method="GET" action="{{ route('admin.kuis') }}" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 mb-8">
                <div class="flex items-center gap-3">
                    <select name="rombel" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="">Semua Rombel</option>
                        @foreach($daftarRombel as $r)<option value="{{ $r }}" {{ $selectedRombel == $r ? "selected" : "" }}>{{ $r }}</option>@endforeach
                    </select>
                </div>
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <input type="text" name="q" placeholder="Cari kuis atau evaluasi..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
            </form>

            <!-- ========================================================================= -->
            <!-- DAFTAR KARTU KUIS (BISA DIPENCET / DIKLIK UNTUK MELIHAT PESERTA & NILAI)    -->
            <!-- ========================================================================= -->
            @if($daftarKuis->isNotEmpty())
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Pilih Kuis untuk Melihat Hasil</h2>
                    <span class="text-xs text-slate-400">Klik kuis untuk menampilkan tabel nilai</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
                    @foreach($daftarKuis as $kuis)
                        @php
                            $isSelected = ($selectedKuis && $selectedKuis->id === $kuis->id);
                            $isUjian = ($kuis->tipe === 'ujian');
                        @endphp
                        <div class="relative rounded-2xl border transition-all duration-200 p-6 {{ $isSelected ? 'bg-blue-50/20 border-2 border-blue-600 shadow-md ring-4 ring-blue-500/10' : 'bg-white border-slate-200/90 hover:border-slate-300 hover:shadow-xs' }}">
                            
                            <!-- Clickable Card Body -->
                            <a href="{{ route('admin.kuis', ['kuis_id' => $kuis->id, 'rombel' => $selectedRombel, 'q' => $search]) }}" class="block">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $isUjian ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-sky-100 text-sky-800 border border-sky-200' }}">
                                            @if($isUjian)
                                                <svg class="w-3.5 h-3.5 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                <span>UJIAN</span>
                                            @else
                                                <svg class="w-3.5 h-3.5 text-sky-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                <span>KUIS</span>
                                            @endif
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                            {{ $kuis->durasi_menit }} Menit
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            {{ $kuis->soalKuis->count() }} Soal
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            KKM {{ $kuis->kkm ?? 75 }}
                                        </span>
                                        @if($isUjian)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                Wajib Layar Penuh
                                            </span>
                                        @endif
                                        @if($kuis->anti_contek)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Anti-Contek
                                            </span>
                                        @endif
                                        @if($kuis->acak_soal)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                Acak Soal
                                            </span>
                                        @endif
                                    </div>
                                    @if($isSelected)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-600 bg-blue-100/70 px-2 py-0.5 rounded-md shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                            Dipilih
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base font-bold text-slate-900 mb-1 leading-snug line-clamp-2">{{ $kuis->judul }}</h3>
                                <p class="text-xs text-slate-500 mb-2">Rombel: <strong class="text-slate-700 font-semibold">{{ $kuis->rombel ?? 'Semua' }}</strong></p>
                            </a>

                            <!-- Token & Visibilitas Section -->
                            <div class="my-3.5 p-3 bg-amber-50/70 border border-amber-200/80 rounded-xl flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">TOKEN UJIAN</span>
                                    <span id="label-token-{{ $kuis->id }}" class="text-sm font-black text-amber-950 tracking-wider font-mono">{{ $kuis->token }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="openModalUbahToken({{ $kuis->id }}, '{{ addslashes($kuis->judul) }}', '{{ $kuis->token }}')" class="px-2.5 py-1.5 bg-white hover:bg-amber-100 text-amber-800 text-xs font-semibold rounded-lg border border-amber-200 transition cursor-pointer flex items-center gap-1" title="Ubah token kuis ini">
                                        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        <span>Ubah</span>
                                    </button>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ $kuis->token }}').then(() => showToast('Token {{ $kuis->token }} disalin!'))" class="px-2.5 py-1.5 bg-white hover:bg-amber-100 text-amber-800 text-xs font-semibold rounded-lg border border-amber-200 transition cursor-pointer">
                                        Salin
                                    </button>
                                </div>
                            </div>

                            @if($isUjian)
                                <div class="mb-2.5 px-3 py-2 rounded-xl flex items-center justify-between text-xs {{ $kuis->tampilkan_nilai ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-amber-50 border border-amber-200 text-amber-800' }}">
                                    <span class="font-semibold flex items-center gap-1.5">
                                        @if($kuis->tampilkan_nilai)
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span>Nilai: <strong>Terlihat Siswa</strong></span>
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                            <span>Nilai: <strong>Disembunyikan</strong></span>
                                        @endif
                                    </span>
                                    <form action="{{ route('admin.kuis.toggle-nilai', $kuis->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-white hover:bg-slate-100 rounded-lg border text-[11px] font-bold transition cursor-pointer shadow-2xs">
                                            {{ $kuis->tampilkan_nilai ? 'Sembunyikan' : 'Rilis Nilai' }}
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <!-- Toggle & Pengaturan Mode Anti-Contek -->
                            <div class="mb-3 px-3 py-2 rounded-xl flex items-center justify-between gap-2 text-xs {{ $kuis->anti_contek ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-slate-50 border border-slate-200 text-slate-600' }}">
                                <span class="font-semibold flex items-center gap-1.5 min-w-0">
                                    <svg class="w-3.5 h-3.5 shrink-0 {{ $kuis->anti_contek ? 'text-rose-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                    @if($kuis->anti_contek)
                                        <span class="truncate">Anti-Contek: <strong>Aktif</strong> ({{ ($kuis->maks_pelanggaran ?? 3) > 0 ? 'Maks ' . ($kuis->maks_pelanggaran ?? 3) . 'x' : 'Log saja' }})</span>
                                    @else
                                        <span class="truncate">Anti-Contek: <strong>Nonaktif</strong></span>
                                    @endif
                                </span>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="openModalAturAntiContek({{ $kuis->id }}, '{{ addslashes($kuis->judul) }}', {{ $kuis->anti_contek ? 'true' : 'false' }}, {{ $kuis->maks_pelanggaran ?? 3 }}, {{ $kuis->acak_soal ? 'true' : 'false' }}, {{ $isUjian ? 'true' : 'false' }})" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 rounded-lg border border-slate-200 text-[11px] font-bold transition cursor-pointer shadow-2xs">
                                        Atur
                                    </button>
                                    <form action="{{ route('admin.kuis.toggle-anti-contek', $kuis->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-white hover:bg-slate-100 rounded-lg border text-[11px] font-bold transition cursor-pointer shadow-2xs">
                                            {{ $kuis->anti_contek ? 'Matikan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Kontrol Akses Token & Jadwal Ujian -->
                            @php
                                $aksesKuis = $kuis->cekStatusAkses();
                                $aksesKode = $aksesKuis['status_kode'];
                                $aksesBoxClass = match($aksesKode) {
                                    'dibuka'      => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                    'belum_mulai' => 'bg-sky-50 border-sky-200 text-sky-800',
                                    'berakhir'    => 'bg-amber-50 border-amber-200 text-amber-800',
                                    default       => 'bg-slate-100 border-slate-300 text-slate-700',
                                };
                                $aksesDotClass = match($aksesKode) {
                                    'dibuka'      => 'bg-emerald-500',
                                    'belum_mulai' => 'bg-sky-500',
                                    'berakhir'    => 'bg-amber-500',
                                    default       => 'bg-slate-500',
                                };
                                $mulaiVal = $kuis->waktu_mulai ? $kuis->waktu_mulai->format('Y-m-d\TH:i') : '';
                                $selesaiVal = $kuis->waktu_selesai ? $kuis->waktu_selesai->format('Y-m-d\TH:i') : '';
                            @endphp
                            <div class="mb-3 px-3 py-2 rounded-xl border flex items-center justify-between gap-2 text-xs {{ $aksesBoxClass }}">
                                <div class="min-w-0">
                                    <span class="font-semibold flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full shrink-0 {{ $aksesDotClass }}"></span>
                                        <span class="truncate">Akses: <strong>{{ $aksesKuis['label'] }}</strong></span>
                                    </span>
                                    @if($kuis->waktu_selesai)
                                        <span class="block text-[10px] opacity-80 truncate mt-0.5">Batas: {{ $kuis->waktu_selesai->format('d M Y H:i') }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="openModalAturJadwal({{ $kuis->id }}, '{{ addslashes($kuis->judul) }}', '{{ $mulaiVal }}', '{{ $selesaiVal }}', {{ ($kuis->is_dibuka !== false) ? 'true' : 'false' }})" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 rounded-lg border border-slate-200 text-[11px] font-bold transition cursor-pointer shadow-2xs">
                                        Jadwal
                                    </button>
                                    <form action="{{ route('admin.kuis.toggle-akses', $kuis->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-white hover:bg-slate-100 rounded-lg border text-[11px] font-bold transition cursor-pointer shadow-2xs">
                                            {{ ($kuis->is_dibuka !== false) ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Footer of Card -->
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                                <a href="{{ route('admin.kuis', ['kuis_id' => $kuis->id, 'rombel' => $selectedRombel, 'q' => $search]) }}" class="text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1">
                                    <span>Lihat Hasil Siswa</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>

                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="bukaModalEditKuis({{ $kuis->id }})" class="text-blue-600 hover:text-blue-800 font-semibold cursor-pointer">
                                        Edit
                                    </button>
                                    <button type="button" onclick="openModalUbahKkm({{ $kuis->id }}, '{{ addslashes($kuis->judul) }}', {{ $kuis->kkm ?? 75 }})" class="text-indigo-600 hover:text-indigo-800 font-semibold cursor-pointer">
                                        Atur KKM
                                    </button>
                                    <form action="{{ route('admin.kuis.destroy', $kuis->id) }}" method="POST" onsubmit="return confirm('Hapus kuis ini beserta seluruh hasil dan soalnya?')">
                                        @csrf @method("DELETE")
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ========================================================================= -->
                <!-- HASIL & EVALUASI PENGERJAAN KUIS SISWA                                    -->
                <!-- ========================================================================= -->
                @if($selectedKuis)
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8 mb-12">
                        
                        <!-- Header Hasil -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">HASIL PENGERJAAN KUIS</span>
                                    <span class="text-xs text-slate-400">&bull; Rombel: <strong class="text-slate-700">{{ $selectedKuis->rombel ?? 'Semua' }}</strong></span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                    {{ $selectedKuis->judul }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                    Klik tombol <strong>"Lihat Lembar Jawaban"</strong> untuk melihat rincian benar/salah per soal dan memberi nilai esai.
                                </p>
                            </div>

                            <!-- Meta Summary Pills -->
                            <div class="flex flex-wrap items-center gap-3">
                                <div class="px-4 py-2 bg-slate-50 rounded-xl border border-slate-200/80 text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">PESERTA</span>
                                    <span class="text-sm font-extrabold text-slate-800">{{ $statistikKuis['sudah_mengerjakan'] }} / {{ $statistikKuis['total_siswa'] }}</span>
                                </div>
                                <div class="px-4 py-2 bg-slate-50 rounded-xl border border-slate-200/80 text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">RATA-RATA</span>
                                    <span class="text-sm font-extrabold text-blue-600">{{ $statistikKuis['rata_rata'] }}</span>
                                </div>
                                <button type="button" onclick="bukaModalEditKuis({{ $selectedKuis->id }})" class="px-4 py-2 bg-blue-50/80 hover:bg-blue-100/80 rounded-xl border border-blue-200/80 text-center transition cursor-pointer" title="Klik untuk mengedit judul, durasi, rombel, dan butir soal kuis ini">
                                    <span class="text-[10px] font-bold text-blue-500 uppercase tracking-wider block">EDIT EVALUASI</span>
                                    <span class="text-sm font-extrabold text-blue-700 inline-flex items-center gap-1">
                                        <span>Edit Soal</span>
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                    </span>
                                </button>
                                <button type="button" onclick="openModalUbahKkm({{ $selectedKuis->id }}, '{{ addslashes($selectedKuis->judul) }}', {{ $selectedKuis->kkm ?? 75 }})" class="px-4 py-2 bg-indigo-50/70 hover:bg-indigo-100/80 rounded-xl border border-indigo-200/80 text-center transition cursor-pointer" title="Klik untuk mengubah nilai KKM evaluasi ini">
                                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider block">NILAI KKM</span>
                                    <span class="text-sm font-extrabold text-indigo-700 inline-flex items-center gap-1">
                                        <span>{{ $selectedKuis->kkm ?? 75 }}</span>
                                        <svg class="w-3 h-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </span>
                                </button>
                                <button type="button" onclick="openModalAturAntiContek({{ $selectedKuis->id }}, '{{ addslashes($selectedKuis->judul) }}', {{ $selectedKuis->anti_contek ? 'true' : 'false' }}, {{ $selectedKuis->maks_pelanggaran ?? 3 }}, {{ $selectedKuis->acak_soal ? 'true' : 'false' }}, {{ $selectedKuis->tipe === 'ujian' ? 'true' : 'false' }})" class="px-4 py-2 rounded-xl border text-center transition cursor-pointer {{ $selectedKuis->anti_contek ? 'bg-rose-50/80 hover:bg-rose-100/80 border-rose-200/80' : 'bg-slate-50 hover:bg-slate-100 border-slate-200/80' }}" title="Klik untuk mengatur mode anti-contek evaluasi ini">
                                    <span class="text-[10px] font-bold uppercase tracking-wider block {{ $selectedKuis->anti_contek ? 'text-rose-500' : 'text-slate-400' }}">ANTI-CONTEK</span>
                                    <span class="text-sm font-extrabold inline-flex items-center gap-1 {{ $selectedKuis->anti_contek ? 'text-rose-700' : 'text-slate-600' }}">
                                        <span>{{ $selectedKuis->anti_contek ? 'Aktif' : 'Nonaktif' }}</span>
                                        <svg class="w-3 h-3 {{ $selectedKuis->anti_contek ? 'text-rose-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </span>
                                </button>
                                <div class="px-4 py-2 bg-slate-50 rounded-xl border border-slate-200/80 text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">LULUS KKM (&ge; {{ $selectedKuis->kkm ?? 75 }})</span>
                                    <span class="text-sm font-extrabold text-emerald-600">{{ $statistikKuis['lulus_kkm'] }} Siswa</span>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================================= -->
                        <!-- LIVE MONITORING PENGAWAS REAL-TIME + PAKSA KUMPULKAN + RESET LOG          -->
                        <!-- ========================================================================= -->
                        <div class="mt-6 p-4 sm:p-5 rounded-2xl bg-slate-50/90 border border-slate-200/90" id="live-monitor-section">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span id="live-dot-indicator" class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        LIVE MONITORING PENGAWAS
                                    </span>
                                    <span class="text-xs font-semibold text-slate-600">
                                        Sedang Online: <strong id="live-online-count" class="text-emerald-700">0</strong>
                                    </span>
                                    <span class="text-xs font-semibold text-slate-600">
                                        &bull; Pelanggaran: <strong id="live-violation-total" class="text-rose-600">{{ $statistikKuis['total_pelanggaran'] ?? 0 }}</strong>
                                    </span>
                                    <span class="text-[11px] text-slate-400" id="live-last-updated">Memuat...</span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" id="btn-toggle-admin-alarm" onclick="toggleAdminAlarmSound()" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer">
                                        Alarm Guru: Nonaktif
                                    </button>
                                    <button type="button" id="btn-toggle-live-auto" onclick="toggleLiveAutoRefresh()" class="px-3 py-1.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition cursor-pointer">
                                        Auto-Refresh: Aktif (5 dtk)
                                    </button>
                                    <button type="button" onclick="fetchLiveMonitor()" class="px-3 py-1.5 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition cursor-pointer">
                                        Segarkan
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 overflow-x-auto bg-white rounded-xl border border-slate-200/80">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="text-[10px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/70">
                                            <th class="py-2.5 px-3.5">SISWA</th>
                                            <th class="py-2.5 px-3.5 text-center">STATUS SESI</th>
                                            <th class="py-2.5 px-3.5 text-center">FOKUS LAYAR</th>
                                            <th class="py-2.5 px-3.5 text-center">SISA WAKTU</th>
                                            <th class="py-2.5 px-3.5 text-center">PELANGGARAN TERAKHIR</th>
                                            <th class="py-2.5 px-3.5 text-right">TINDAKAN PENGAWAS</th>
                                        </tr>
                                    </thead>
                                    <tbody id="live-monitor-tbody" class="divide-y divide-slate-100">
                                        <tr>
                                            <td colspan="6" class="py-4 text-center text-slate-400">Menghubungkan ke live monitoring...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tabel Peserta Siswa -->
                        <div class="mt-6 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/50">
                                        <th class="py-3.5 px-4 w-12 text-center">NO</th>
                                        <th class="py-3.5 px-4">SISWA</th>
                                        <th class="py-3.5 px-4 text-center">STATUS</th>
                                        <th class="py-3.5 px-4 text-center">ANALISIS PG</th>
                                        <th class="py-3.5 px-4 text-center">NILAI TOTAL</th>
                                        <th class="py-3.5 px-4 text-center">STATUS KKM ({{ $selectedKuis->kkm ?? 75 }})</th>
                                        <th class="py-3.5 px-4 text-center">PELANGGARAN</th>
                                        <th class="py-3.5 px-4 text-right">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    @forelse($rekapPeserta as $index => $item)
                                        @php
                                            $s = $item['siswa'];
                                            $sudah = $item['sudah_mengerjakan'];
                                            $skor = $item['total_skor'];
                                            $initials = strtoupper(substr($s->nama, 0, 2));
                                        @endphp
                                        <tr class="hover:bg-slate-50/60 transition" id="row-siswa-{{ $s->id }}">
                                            <td class="py-3.5 px-4 text-center text-xs text-slate-400 font-semibold">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                        {{ $initials }}
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-slate-900 leading-tight">{{ $s->nama }}</p>
                                                        <p class="text-[11px] text-slate-400 font-normal">NIS: {{ $s->nis ?? '-' }} &bull; {{ $s->rombel }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                @if($sudah)
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                        <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                                        Selesai
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                                        Belum Mengerjakan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                @if($sudah)
                                                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                                        <span class="text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">{{ $item['pg_benar'] }} Benar</span>
                                                        <span class="text-rose-600 bg-rose-50 px-2 py-0.5 rounded">{{ $item['pg_salah'] }} Salah</span>
                                                    </div>
                                                @else
                                                    <span class="text-slate-400 text-xs">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                @if($skor !== null)
                                                    <span id="label-total-skor-{{ $s->id }}" class="text-base font-extrabold {{ $item['is_lulus'] ? 'text-emerald-600' : 'text-rose-600' }}">
                                                        {{ $skor }}
                                                    </span>
                                                    <span class="text-xs text-slate-400">/ 100</span>
                                                @else
                                                    <span class="text-slate-400 font-semibold">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center" id="label-status-kkm-{{ $s->id }}">
                                                @if($skor !== null)
                                                    @if($item['is_lulus'])
                                                        <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Lulus KKM</span>
                                                    @else
                                                        <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/60">Belum Lulus</span>
                                                    @endif
                                                @else
                                                    <span class="text-slate-300">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                @php
                                                    $jmlPel = $item['jumlah_pelanggaran'] ?? 0;
                                                    $maksPel = $selectedKuis->maks_pelanggaran ?? 3;
                                                @endphp
                                                @if($jmlPel > 0)
                                                    <button type="button" onclick="bukaDetailJawabanSiswa({{ $selectedKuis->id }}, {{ $s->id }})" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-bold cursor-pointer transition {{ ($maksPel > 0 && $jmlPel >= $maksPel) ? 'bg-rose-100 text-rose-800 border border-rose-300 hover:bg-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-300 hover:bg-amber-200' }}" title="Klik untuk melihat detail log pelanggaran">
                                                        <span>{{ $jmlPel }}x</span>
                                                    </button>
                                                @elseif($sudah)
                                                    <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Aman (0)</span>
                                                @else
                                                    <span class="text-slate-300">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-right">
                                                @if($sudah)
                                                    <button type="button" onclick="bukaDetailJawabanSiswa({{ $selectedKuis->id }}, {{ $s->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs rounded-xl transition cursor-pointer shadow-2xs">
                                                        <span>Lihat Lembar Jawaban</span>
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                    </button>
                                                @else
                                                    <button type="button" disabled class="px-3 py-1.5 bg-slate-100 text-slate-400 font-medium text-xs rounded-xl cursor-not-allowed">
                                                        Belum Ada Data
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="py-8 text-center text-slate-400 text-xs">
                                                Tidak ada data siswa ditemukan untuk rombel ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($analisisSoal)
                            @include('admin.kuis._analisis-soal')
                        @endif
                    </div>
                @endif

            @else
                <!-- Empty State jika belum ada kuis sama sekali -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-12 shadow-xs text-center max-w-4xl mx-auto">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 relative">
                        <svg class="w-10 h-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                        <div class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xs font-bold absolute bottom-0 right-0 border-2 border-white">+</div>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-2">Belum Ada Kuis yang Dibuat</h2>
                    <p class="text-sm text-slate-500 max-w-lg mx-auto mb-6">Mulai buat kuis baru dengan soal pilihan ganda atau esai untuk evaluasi siswa.</p>
                    <button type="button" onclick="openModalBuatKuis()" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-xs transition cursor-pointer mb-12">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        <span>Buat Kuis Baru</span>
                    </button>
                </div>
            @endif
        </div>
    </main>

    <!-- Toast Notification -->
    <div id="toast-notif" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;background:#1e293b;color:#fff;padding:12px 20px;border-radius:16px;font-size:13px;font-weight:600;box-shadow:0 8px 32px rgba(0,0,0,0.18)"></div>

    <!-- ========================================================================= -->
    <!-- MODAL DETAIL LEMBAR JAWABAN SISWA & KOREKSI ESAI                          -->
    <!-- ========================================================================= -->
    <div id="modal-detail-siswa" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-3xl w-full shadow-2xl border border-slate-100 my-8 animate-modal-pop max-h-[90vh] flex flex-col">
            
            <!-- Modal Header -->
            <button type="button" onclick="closeModalDetailSiswa()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="pb-4 border-b border-slate-100">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider block">LEMBAR JAWABAN SISWA</span>
                        <h3 class="text-xl font-extrabold text-slate-900 mt-0.5" id="detail-modal-nama-siswa">-</h3>
                        <p class="text-xs text-slate-500" id="detail-modal-sub-siswa">-</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">NILAI TOTAL</span>
                        <div>
                            <span class="text-2xl font-black text-blue-600" id="detail-modal-skor-total">0</span>
                            <span class="text-xs text-slate-400">/ 100</span>
                        </div>
                        <span class="text-[11px] font-semibold text-indigo-600" id="detail-modal-kkm-label">KKM: 75</span>
                    </div>
                </div>
            </div>

            <!-- Modal Body: Scrollable Question Items -->
            <div id="detail-modal-soal-list" class="flex-1 overflow-y-auto py-4 space-y-4 pr-1">
                <!-- Diinjeksi oleh JavaScript -->
            </div>

            <!-- Modal Footer -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Nilai esai yang disimpan akan langsung memperbarui total nilai siswa.</span>
                <button type="button" onclick="closeModalDetailSiswa()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL BUAT KUIS DENGAN PEMILIHAN BOBOT OTOMATIS VS MANUAL                 -->
    <!-- ========================================================================= -->
    <div id="modal-buat-kuis" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl border border-slate-100 max-h-[92vh] flex flex-col animate-modal-pop">
            <button type="button" onclick="closeModalBuatKuis()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-2 mb-1 shrink-0">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Aksara Wikrama</span>
                <span class="text-xs text-slate-400">&bull; Evaluasi Pembelajaran</span>
            </div>
            <h3 class="text-xl font-bold text-slate-900 shrink-0">Buat Kuis / Ujian Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5 shrink-0 pb-3 border-b border-slate-100">Atur tipe evaluasi, durasi, nilai KKM, token ujian, metode pembobotan, dan butir soal evaluasi.</p>

            <form action="{{ route('admin.kuis.store') }}" method="POST" class="mt-4 space-y-5 overflow-y-auto flex-1 pr-2" id="form-buat-kuis">
                @csrf

                <!-- Pilihan Tipe: Kuis vs Ujian -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">TIPE EVALUASI <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="p-3 bg-white border-2 border-blue-500 rounded-xl flex items-center gap-2.5 cursor-pointer transition" id="card-tipe-kuis">
                            <input type="radio" name="tipe" value="kuis" checked onchange="handleTipeChange('kuis')" class="text-blue-600 focus:ring-blue-500" />
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Kuis / Latihan</span>
                                    <span class="text-[10px] text-slate-500">Nilai langsung tampil</span>
                                </div>
                            </div>
                        </label>
                        <label class="p-3 bg-white border-2 border-slate-200 rounded-xl flex items-center gap-2.5 cursor-pointer hover:border-purple-400 transition" id="card-tipe-ujian">
                            <input type="radio" name="tipe" value="ujian" onchange="handleTipeChange('ujian')" class="text-purple-600 focus:ring-purple-500" />
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Ujian Resmi</span>
                                    <span class="text-[10px] text-slate-500">Bisa sembunyikan nilai</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Opsi Visibilitas Nilai Ujian (Muncul jika Ujian dipilih) -->
                <div id="container-opsi-nilai-ujian" class="hidden p-3.5 bg-purple-50/70 border border-purple-200/80 rounded-2xl">
                    <div class="flex items-start gap-3">
                        <input type="hidden" name="tampilkan_nilai" value="0" />
                        <input type="checkbox" name="tampilkan_nilai" id="tampilkan_nilai_checkbox" value="1" class="mt-1 w-4 h-4 text-purple-600 rounded focus:ring-purple-500 cursor-pointer" />
                        <div>
                            <label for="tampilkan_nilai_checkbox" class="text-xs font-bold text-purple-950 cursor-pointer block">Tampilkan Nilai ke Siswa Setelah Selesai</label>
                            <p class="text-[11px] text-purple-700 mt-0.5">Jika tidak dicentang, hasil dan skor ujian akan dirahasiakan pengawas hingga pengumuman resmi.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">ROMBEL TUJUAN <span class="text-rose-500">*</span></label>
                    <select name="rombel" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer font-medium">
                        <option value="" disabled selected>Pilih rombel target kuis...</option>
                        @foreach($daftarRombel as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">JUDUL KUIS / UJIAN <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" required placeholder="Contoh: Penilaian Tengah Semester — Pemrograman Web" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-medium" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="durasi_menit_input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">DURASI (MENIT) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="durasi_menit_input" name="durasi_menit" value="60" min="1" max="300" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 pr-16 font-semibold" />
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">MENIT</span>
                        </div>
                    </div>

                    <div>
                        <label for="kkm_input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NILAI KKM <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="kkm_input" name="kkm" value="75" min="0" max="100" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 pr-16 font-semibold" />
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">/ 100</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Batas minimal kelulusan (0 sampai 100).</p>
                    </div>
                </div>

                <!-- Jadwal Akses Ujian (Opsional) -->
                <div class="p-4 bg-sky-50/50 border border-sky-200/80 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-sky-900 uppercase tracking-wider">JADWAL AKSES TOKEN (OPSIONAL)</span>
                        <span class="text-[10px] font-semibold text-sky-700">Kosongkan jika langsung terbuka</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="waktu_mulai_input" class="block text-[11px] font-bold text-slate-700 mb-1">Jadwal Mulai Dibuka</label>
                            <input type="datetime-local" id="waktu_mulai_input" name="waktu_mulai" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                        </div>
                        <div>
                            <label for="waktu_selesai_input" class="block text-[11px] font-bold text-slate-700 mb-1">Batas Akhir Akses</label>
                            <input type="datetime-local" id="waktu_selesai_input" name="waktu_selesai" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                        </div>
                    </div>
                </div>

                <!-- ========================================================================= -->
                <!-- PENGATURAN KEAMANAN UJIAN (ANTI-CONTEK & ACAK SOAL)                       -->
                <!-- ========================================================================= -->
                <div class="p-4 bg-rose-50/50 border border-rose-200/80 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-rose-900 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            KEAMANAN &amp; ANTI-CONTEK
                        </span>
                        <span id="badge-anti-contek-status" class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-200 text-slate-700">Nonaktif</span>
                    </div>

                    <label class="flex items-start gap-3 p-3 bg-white rounded-xl border border-rose-200/70 cursor-pointer">
                        <input type="hidden" name="anti_contek" value="0" />
                        <input type="checkbox" name="anti_contek" id="anti_contek_checkbox" value="1" onchange="toggleAntiContekOptions()" class="mt-0.5 w-4 h-4 text-rose-600 rounded focus:ring-rose-500 cursor-pointer" />
                        <div class="flex-1">
                            <span class="text-xs font-bold text-slate-900 block">Aktifkan Mode Anti-Contek Ketat</span>
                            <span class="text-[11px] text-slate-500 block mt-0.5">Wajib layar penuh, deteksi pindah tab/aplikasi dan split-screen, deteksi ekstensi Always Active Window, blokir salin/tempel/cetak/DevTools, serta catat log pelanggaran.</span>
                        </div>
                    </label>

                    <div id="container-maks-pelanggaran" class="hidden pl-1">
                        <label for="maks_pelanggaran_input" class="block text-[11px] font-bold text-rose-900 uppercase tracking-wider mb-1">
                            Batas Maksimal Pelanggaran Sebelum Auto-Submit
                        </label>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                            <div class="relative w-40">
                                <input type="number" id="maks_pelanggaran_input" name="maks_pelanggaran" value="3" min="0" max="20" class="w-full px-3 py-2 pr-12 bg-white border border-rose-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20" />
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400">KALI</span>
                            </div>
                            <span class="text-[11px] text-rose-800/80">Isi <strong>0</strong> jika hanya ingin mencatat log tanpa auto-submit otomatis.</span>
                        </div>
                    </div>

                    <label class="flex items-start gap-3 p-3 bg-white rounded-xl border border-slate-200/80 cursor-pointer">
                        <input type="hidden" name="acak_soal" value="0" />
                        <input type="checkbox" name="acak_soal" id="acak_soal_checkbox" value="1" class="mt-0.5 w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer" />
                        <div class="flex-1">
                            <span class="text-xs font-bold text-slate-900 block">Acak Urutan Soal &amp; Opsi Jawaban</span>
                            <span class="text-[11px] text-slate-500 block mt-0.5">Setiap siswa mendapat urutan nomor soal dan pilihan ganda (A/B/C/D) yang berbeda.</span>
                        </div>
                    </label>
                </div>

                <!-- Token Generator (Otomatis vs Kustom Manual) -->
                <div class="p-4 bg-amber-50/60 border border-amber-200/80 rounded-2xl transition-all">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-amber-900 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            PENGATURAN TOKEN UJIAN
                        </span>
                        <span id="badge-mode-token" class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200/60 transition-colors">
                            Otomatis
                        </span>
                    </div>
                    <p class="text-[11px] text-amber-800/80 mb-3">
                        Token dibuat otomatis oleh sistem, atau Anda bisa <strong>klik token di bawah untuk mengetik token sendiri</strong> secara manual (Contoh: PAS-2026, UTS-INDO).
                    </p>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 bg-white rounded-xl border border-amber-200 shadow-2xs">
                        <div class="flex-1">
                            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">TOKEN AKSES KUIS (KLIK UNTUK EDIT MANUAL)</span>
                            <div class="relative mt-0.5">
                                <input 
                                    type="text" 
                                    name="token" 
                                    id="token_input" 
                                    maxlength="20"
                                    oninput="handleCustomTokenInput(this)" 
                                    placeholder="Contoh: PAS-2026" 
                                    class="text-xl sm:text-2xl font-black text-amber-950 tracking-wider bg-transparent border-b-2 border-transparent hover:border-amber-300 focus:border-amber-500 focus:outline-none w-full font-mono uppercase transition-colors" 
                                />
                            </div>
                        </div>
                        <button type="button" onclick="acakToken()" class="px-3.5 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold rounded-xl border border-amber-200 shadow-2xs transition cursor-pointer shrink-0 flex items-center justify-center gap-1.5 active:scale-95">
                            <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Acak Ulang</span>
                        </button>
                    </div>
                </div>

                <!-- ========================================================================= -->
                <!-- PENGATURAN PEMBOBOTAN NILAI (OTOMATIS VS MANUAL)                         -->
                <!-- ========================================================================= -->
                <div class="p-4 bg-slate-50 border border-slate-200/90 rounded-2xl">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">METODE PEMBOBOTAN SOAL</span>
                        <span id="label-total-bobot-indicator" class="text-xs font-bold px-2 py-0.5 rounded-md bg-blue-100 text-blue-700">Total: 0 Poin</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-3">Pilih apakah bobot nilai tiap soal dibagi rata secara otomatis atau ditentukan manual per soal.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="p-3 bg-white border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-blue-400 transition" id="label-mode-otomatis">
                            <input type="radio" name="mode_bobot" value="otomatis" checked onchange="handleModeBobotChange('otomatis')" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    Otomatis (Bagi Rata)
                                </span>
                                <span class="text-[11px] text-slate-500">Bobot total 100 dibagi rata ke seluruh butir soal.</span>
                            </div>
                        </label>
                        <label class="p-3 bg-white border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-blue-400 transition" id="label-mode-manual">
                            <input type="radio" name="mode_bobot" value="manual" onchange="handleModeBobotChange('manual')" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Manual (Per Soal)
                                </span>
                                <span class="text-[11px] text-slate-500">Anda dapat menentukan bobot skor untuk tiap soal.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Daftar Soal -->
                <div class="pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-slate-900">Daftar Soal Evaluasi</h4>
                            <span id="soal-count-badge" class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">0 Soal</span>
                        </div>
                        <span class="text-xs text-slate-400">Tambahkan butir soal</span>
                    </div>

                    <div id="soal-container" class="space-y-4 mb-4 max-h-[38vh] overflow-y-auto pr-1">
                        <!-- soal diinjeksi JS -->
                    </div>

                    <div class="flex gap-2">
                        <button type="button" onclick="tambahSoal('pilihan_ganda')" class="flex-1 py-3 border-2 border-dashed border-blue-200 hover:border-blue-400 rounded-2xl text-xs font-semibold text-blue-500 hover:text-blue-700 flex items-center justify-center gap-2 transition cursor-pointer bg-blue-50/30 hover:bg-blue-50">
                            + Pilihan Ganda
                        </button>
                        <button type="button" onclick="tambahSoal('esai')" class="flex-1 py-3 border-2 border-dashed border-purple-200 hover:border-purple-400 rounded-2xl text-xs font-semibold text-purple-500 hover:text-purple-700 flex items-center justify-center gap-2 transition cursor-pointer bg-purple-50/30 hover:bg-purple-50">
                            + Esai Singkat
                        </button>
                    </div>

                    @include('admin.kuis._impor-soal', ['target' => 'buat'])
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100 shrink-0 sticky bottom-0 bg-white">
                    <button type="button" onclick="closeModalBuatKuis()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:opacity-95 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">Simpan &amp; Terbitkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: EDIT KUIS & BUTIR SOAL SETELAH DITERBITKAN                         -->
    <!-- ========================================================================= -->
    <div id="modal-edit-kuis" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl border border-slate-100 max-h-[92vh] flex flex-col animate-modal-pop">
            <button type="button" onclick="closeModalEditKuis()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-2 mb-1 shrink-0">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Aksara Wikrama</span>
                <span class="text-xs text-slate-400">&bull; Edit Evaluasi &amp; Butir Soal</span>
            </div>
            <h3 class="text-xl font-bold text-slate-900 shrink-0">Edit Kuis / Ujian</h3>
            <p class="text-xs text-slate-500 mt-0.5 shrink-0 pb-3 border-b border-slate-100">Perbarui judul, rombel tujuan, durasi, KKM, dan ubah atau tambah butir soal evaluasi.</p>

            <form id="form-edit-kuis" action="" method="POST" class="mt-4 space-y-5 overflow-y-auto flex-1 pr-2">
                @csrf
                @method('PUT')

                <!-- Pilihan Tipe -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">TIPE EVALUASI <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="p-3 bg-white border-2 border-slate-200 rounded-xl flex items-center gap-2.5 cursor-pointer transition" id="card-edit-tipe-kuis">
                            <input type="radio" name="tipe" id="edit-radio-tipe-kuis" value="kuis" onchange="handleEditTipeChange('kuis')" class="text-blue-600 focus:ring-blue-500" />
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Kuis / Latihan</span>
                                    <span class="text-[10px] text-slate-500">Nilai langsung tampil</span>
                                </div>
                            </div>
                        </label>
                        <label class="p-3 bg-white border-2 border-slate-200 rounded-xl flex items-center gap-2.5 cursor-pointer transition" id="card-edit-tipe-ujian">
                            <input type="radio" name="tipe" id="edit-radio-tipe-ujian" value="ujian" onchange="handleEditTipeChange('ujian')" class="text-purple-600 focus:ring-purple-500" />
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Ujian Resmi</span>
                                    <span class="text-[10px] text-slate-500">Wajib layar penuh</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">ROMBEL TUJUAN <span class="text-rose-500">*</span></label>
                    <select name="rombel" id="edit-kuis-rombel" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer font-medium">
                        <option value="">Semua Rombel</option>
                        @foreach($daftarRombel as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">JUDUL KUIS / UJIAN <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" id="edit-kuis-judul" required placeholder="Contoh: Penilaian Tengah Semester" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-medium" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit-kuis-durasi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">DURASI (MENIT) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="edit-kuis-durasi" name="durasi_menit" value="60" min="1" max="300" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 pr-16 font-semibold" />
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">MENIT</span>
                        </div>
                    </div>

                    <div>
                        <label for="edit-kuis-kkm" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NILAI KKM <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="edit-kuis-kkm" name="kkm" value="75" min="0" max="100" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 pr-16 font-semibold" />
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">/ 100</span>
                        </div>
                    </div>
                </div>

                <!-- Pembobotan Nilai Edit -->
                <div class="p-4 bg-slate-50 border border-slate-200/90 rounded-2xl">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">METODE PEMBOBOTAN SOAL</span>
                        <span id="label-edit-bobot-indicator" class="text-xs font-bold px-2 py-0.5 rounded-md bg-blue-100 text-blue-700">Total: 0 Poin</span>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="p-3 bg-white border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-blue-400 transition" id="label-edit-mode-otomatis">
                            <input type="radio" name="mode_bobot" id="edit-bobot-otomatis" value="otomatis" checked onchange="handleEditModeBobotChange('otomatis')" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">Otomatis (Bagi Rata)</span>
                                <span class="text-[11px] text-slate-500">Bobot total 100 dibagi rata ke butir soal.</span>
                            </div>
                        </label>
                        <label class="p-3 bg-white border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-blue-400 transition" id="label-edit-mode-manual">
                            <input type="radio" name="mode_bobot" id="edit-bobot-manual" value="manual" onchange="handleEditModeBobotChange('manual')" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">Manual (Per Soal)</span>
                                <span class="text-[11px] text-slate-500">Tentukan bobot skor tersendiri untuk tiap butir.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Butir Soal Edit -->
                <div class="pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-slate-900">Butir Soal Evaluasi</h4>
                            <span id="edit-soal-count-badge" class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">0 Soal</span>
                        </div>
                        <span class="text-xs text-slate-400">Edit, tambah, atau hapus butir soal</span>
                    </div>

                    <div id="edit-soal-container" class="space-y-4 mb-4 max-h-[42vh] overflow-y-auto pr-1">
                        <!-- Diisi dinamis oleh JS saat modal dibuka -->
                    </div>

                    <div class="flex gap-2">
                        <button type="button" onclick="tambahSoalEdit('pilihan_ganda')" class="flex-1 py-3 border-2 border-dashed border-blue-200 hover:border-blue-400 rounded-2xl text-xs font-semibold text-blue-500 hover:text-blue-700 flex items-center justify-center gap-2 transition cursor-pointer bg-blue-50/30 hover:bg-blue-50">
                            + Pilihan Ganda Baru
                        </button>
                        <button type="button" onclick="tambahSoalEdit('esai')" class="flex-1 py-3 border-2 border-dashed border-purple-200 hover:border-purple-400 rounded-2xl text-xs font-semibold text-purple-500 hover:text-purple-700 flex items-center justify-center gap-2 transition cursor-pointer bg-purple-50/30 hover:bg-purple-50">
                            + Esai Singkat Baru
                        </button>
                    </div>

                    @include('admin.kuis._impor-soal', ['target' => 'edit'])
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100 shrink-0 sticky bottom-0 bg-white">
                    <button type="button" onclick="closeModalEditKuis()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">Simpan Perubahan Kuis</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: UBAH TOKEN KUIS / UJIAN (OTOMATIS / KUSTOM MANUAL)                 -->
    <!-- ========================================================================= -->
    <div id="modal-ubah-token" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100 animate-modal-pop">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Ubah Token Ujian</h3>
                        <p class="text-xs text-slate-400 font-medium line-clamp-1" id="ubah-token-judul-kuis">Nama Kuis</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalUbahToken()" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="form-ubah-token" method="POST" action="" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Token Akses Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            name="token" 
                            id="input-ubah-token" 
                            required 
                            maxlength="20"
                            placeholder="Contoh: PAS-2026 atau ID-9921-KP"
                            class="w-full px-4 py-3 bg-amber-50/50 border border-amber-300 rounded-xl text-lg font-black text-amber-950 font-mono tracking-wider uppercase focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" 
                            oninput="this.value = this.value.toUpperCase().replace(/\s+/g, '-')"
                        />
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Ketik manual token kustom atau klik tombol acak di bawah untuk buat otomatis.</p>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <button type="button" onclick="acakTokenEdit()" class="inline-flex items-center gap-1.5 px-3 py-2 bg-amber-100/70 hover:bg-amber-100 text-amber-900 text-xs font-bold rounded-xl border border-amber-200 transition cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Acak Otomatis</span>
                    </button>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeModalUbahToken()" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                            Simpan Token
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: UBAH NILAI KKM KUIS / UJIAN                                        -->
    <!-- ========================================================================= -->
    <div id="modal-ubah-kkm" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100 animate-modal-pop">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Atur Nilai KKM</h3>
                        <p class="text-xs text-slate-500 font-medium line-clamp-1" id="ubah-kkm-judul-kuis">Nama Kuis</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalUbahKkm()" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal KKM">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="form-ubah-kkm" method="POST" action="" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="input-ubah-kkm" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nilai KKM Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="number"
                            name="kkm"
                            id="input-ubah-kkm"
                            required
                            min="0"
                            max="100"
                            placeholder="75"
                            class="w-full px-4 py-3 pr-16 bg-indigo-50/40 border border-indigo-300 rounded-xl text-lg font-extrabold text-indigo-950 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
                        />
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-indigo-500">/ 100</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1.5">Status kelulusan siswa pada evaluasi ini akan langsung menyesuaikan KKM baru.</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilihan Cepat</span>
                    <div class="grid grid-cols-4 gap-2">
                        <button type="button" onclick="setPresetKkm(70)" class="py-2 bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-300 rounded-xl text-xs font-bold transition cursor-pointer">70</button>
                        <button type="button" onclick="setPresetKkm(75)" class="py-2 bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-300 rounded-xl text-xs font-bold transition cursor-pointer">75</button>
                        <button type="button" onclick="setPresetKkm(78)" class="py-2 bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-300 rounded-xl text-xs font-bold transition cursor-pointer">78</button>
                        <button type="button" onclick="setPresetKkm(80)" class="py-2 bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-300 rounded-xl text-xs font-bold transition cursor-pointer">80</button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalUbahKkm()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:text-slate-800 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Simpan KKM
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: ATUR KEAMANAN & MODE ANTI-CONTEK                                   -->
    <!-- ========================================================================= -->
    <div id="modal-atur-anti-contek" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100 animate-modal-pop">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Atur Mode Anti-Contek</h3>
                        <p class="text-xs text-slate-500 font-medium line-clamp-1" id="atur-ac-judul-kuis">Nama Kuis</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalAturAntiContek()" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal anti-contek">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="form-atur-anti-contek" method="POST" action="" class="mt-5 space-y-4">
                @csrf

                <div class="p-3.5 rounded-2xl border border-rose-200/80 bg-rose-50/40 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-rose-900 uppercase tracking-wider">Status Anti-Contek</span>
                        <span id="badge-edit-ac-status" class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-200 text-slate-700">Nonaktif</span>
                    </div>

                    <label class="flex items-start gap-3 p-3 bg-white rounded-xl border border-rose-200/70 cursor-pointer">
                        <input type="hidden" name="anti_contek" value="0" />
                        <input type="checkbox" name="anti_contek" id="input-edit-anti-contek" value="1" onchange="toggleEditAntiContekOptions()" class="mt-0.5 w-4 h-4 text-rose-600 rounded focus:ring-rose-500 cursor-pointer" />
                        <div class="flex-1">
                            <span class="text-xs font-bold text-slate-900 block">Aktifkan Mode Anti-Contek</span>
                            <span class="text-[11px] text-slate-500 block mt-0.5">Deteksi pindah tab, split-screen, ekstensi Always Active Window, blokir salin/tempel/DevTools, serta rekam log pelanggaran.</span>
                        </div>
                    </label>

                    <div id="container-edit-maks-pelanggaran" class="space-y-2">
                        <label for="input-edit-maks-pelanggaran" class="block text-[11px] font-bold text-rose-900 uppercase tracking-wider">
                            Batas Maksimal Pelanggaran (Auto-Submit)
                        </label>
                        <div class="relative">
                            <input
                                type="number"
                                name="maks_pelanggaran"
                                id="input-edit-maks-pelanggaran"
                                min="0"
                                max="20"
                                value="3"
                                class="w-full px-3.5 py-2.5 pr-14 bg-white border border-rose-200 rounded-xl text-sm font-extrabold text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20"
                            />
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400">KALI</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="setPresetMaksPelanggaran(0)" class="py-1.5 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 hover:border-rose-300 rounded-lg text-[11px] font-bold transition cursor-pointer">0 (Log Saja)</button>
                            <button type="button" onclick="setPresetMaksPelanggaran(3)" class="py-1.5 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 hover:border-rose-300 rounded-lg text-[11px] font-bold transition cursor-pointer">3x Batas</button>
                            <button type="button" onclick="setPresetMaksPelanggaran(5)" class="py-1.5 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 hover:border-rose-300 rounded-lg text-[11px] font-bold transition cursor-pointer">5x Batas</button>
                        </div>
                    </div>
                </div>

                <label class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                    <input type="hidden" name="acak_soal" value="0" />
                    <input type="checkbox" name="acak_soal" id="input-edit-acak-soal" value="1" class="mt-0.5 w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer" />
                    <div class="flex-1">
                        <span class="text-xs font-bold text-slate-900 block">Acak Urutan Soal &amp; Opsi Jawaban</span>
                        <span class="text-[11px] text-slate-500 block mt-0.5">Setiap siswa menerima urutan soal dan pilihan jawaban yang berbeda.</span>
                    </div>
                </label>

                <p id="info-edit-ac-ujian" class="hidden text-[11px] text-slate-500 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-2">
                    Catatan: Karena ini adalah <strong>Ujian Resmi</strong>, mode layar penuh (fullscreen) tetap diwajibkan meskipun pengawasan anti-contek dimatikan.
                </p>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalAturAntiContek()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:text-slate-800 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: ATUR JADWAL & AKSES TOKEN UJIAN                                    -->
    <!-- ========================================================================= -->
    <div id="modal-atur-jadwal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100 animate-modal-pop">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Jadwal &amp; Akses Token</h3>
                        <p class="text-xs text-slate-500 font-medium line-clamp-1" id="atur-jadwal-judul-kuis">Nama Kuis</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalAturJadwal()" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal jadwal">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="form-atur-jadwal" method="POST" action="" class="mt-5 space-y-4">
                @csrf

                <label class="flex items-start gap-3 p-3 bg-emerald-50/60 rounded-xl border border-emerald-200/80 cursor-pointer">
                    <input type="hidden" name="is_dibuka" value="0" />
                    <input type="checkbox" name="is_dibuka" id="input-edit-is-dibuka" value="1" class="mt-0.5 w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500 cursor-pointer" />
                    <div class="flex-1">
                        <span class="text-xs font-bold text-slate-900 block">Buka Akses Token untuk Siswa</span>
                        <span class="text-[11px] text-slate-500 block mt-0.5">Jika dimatikan, siswa tidak dapat memasukkan token atau masuk ke halaman ujian.</span>
                    </div>
                </label>

                <div>
                    <label for="input-edit-waktu-mulai" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jadwal Mulai Dibuka</label>
                    <input type="datetime-local" name="waktu_mulai" id="input-edit-waktu-mulai" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>

                <div>
                    <label for="input-edit-waktu-selesai" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Batas Akhir Akses (Opsional)</label>
                    <input type="datetime-local" name="waktu_selesai" id="input-edit-waktu-selesai" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                    <div class="flex items-center justify-between mt-1.5">
                        <span class="text-[11px] text-slate-500">Kosongkan jika tidak ada batas waktu penutupan otomatis.</span>
                        <button type="button" onclick="clearEditJadwalBatas()" class="text-[11px] font-bold text-sky-600 hover:text-sky-800 cursor-pointer">Kosongkan</button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalAturJadwal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:text-slate-800 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Interactive Logic -->
    <script>
        let soalIndex = 0;
        let currentModeBobot = 'otomatis';
        let isTokenAuto = true;

        function openModalBuatKuis() {
            document.getElementById("modal-buat-kuis").classList.remove("hidden");
            if (!document.getElementById("token_input").value) acakToken();
            if (document.querySelectorAll(".soal-item").length === 0) {
                tambahSoal('pilihan_ganda');
            }
        }

        function closeModalBuatKuis() {
            document.getElementById("modal-buat-kuis").classList.add("hidden");
        }

        function acakToken() {
            var n = Math.floor(1000 + Math.random() * 9000);
            var c = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            var r = c[Math.floor(Math.random()*c.length)] + c[Math.floor(Math.random()*c.length)];
            const tokenInput = document.getElementById("token_input");
            if (tokenInput) {
                tokenInput.value = "ID-" + n + "-" + r;
            }
            isTokenAuto = true;
            updateTokenBadge();
        }

        function handleCustomTokenInput(el) {
            el.value = el.value.toUpperCase().replace(/\s+/g, '-');
            isTokenAuto = false;
            updateTokenBadge();
        }

        function updateTokenBadge() {
            const badge = document.getElementById("badge-mode-token");
            if (!badge) return;
            if (isTokenAuto) {
                badge.className = "px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200/60 transition-colors";
                badge.textContent = "Otomatis";
            } else {
                badge.className = "px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200/60 transition-colors";
                badge.textContent = "Kustom Guru";
            }
        }

        function openModalUbahToken(kuisId, judul, currentToken) {
            document.getElementById("form-ubah-token").action = `/admin/kuis/${kuisId}/update-token`;
            document.getElementById("ubah-token-judul-kuis").textContent = judul;
            const input = document.getElementById("input-ubah-token");
            input.value = currentToken;
            document.getElementById("modal-ubah-token").classList.remove("hidden");
            setTimeout(() => {
                input.focus();
                input.select();
            }, 100);
        }

        function closeModalUbahToken() {
            document.getElementById("modal-ubah-token").classList.add("hidden");
        }

        function openModalUbahKkm(kuisId, judul, currentKkm) {
            document.getElementById("form-ubah-kkm").action = `/admin/kuis/${kuisId}/update-kkm`;
            document.getElementById("ubah-kkm-judul-kuis").textContent = judul;
            const input = document.getElementById("input-ubah-kkm");
            input.value = currentKkm;
            document.getElementById("modal-ubah-kkm").classList.remove("hidden");
            setTimeout(() => {
                input.focus();
                input.select();
            }, 100);
        }

        function closeModalUbahKkm() {
            document.getElementById("modal-ubah-kkm").classList.add("hidden");
        }

        function setPresetKkm(val) {
            const input = document.getElementById("input-ubah-kkm");
            if (input) {
                input.value = val;
                input.focus();
            }
        }

        function openModalAturAntiContek(kuisId, judul, isAktif, maksPelanggaran, isAcakSoal, isUjian) {
            document.getElementById("form-atur-anti-contek").action = `/admin/kuis/${kuisId}/update-anti-contek`;
            document.getElementById("atur-ac-judul-kuis").textContent = judul;
            document.getElementById("input-edit-anti-contek").checked = Boolean(isAktif);
            document.getElementById("input-edit-maks-pelanggaran").value = (maksPelanggaran !== null && maksPelanggaran !== undefined) ? maksPelanggaran : 3;
            document.getElementById("input-edit-acak-soal").checked = Boolean(isAcakSoal);
            const infoUjian = document.getElementById("info-edit-ac-ujian");
            if (infoUjian) {
                infoUjian.classList.toggle("hidden", !Boolean(isUjian));
            }
            toggleEditAntiContekOptions();
            document.getElementById("modal-atur-anti-contek").classList.remove("hidden");
        }

        function closeModalAturAntiContek() {
            document.getElementById("modal-atur-anti-contek").classList.add("hidden");
        }

        function toggleEditAntiContekOptions() {
            const cb = document.getElementById("input-edit-anti-contek");
            const container = document.getElementById("container-edit-maks-pelanggaran");
            const badge = document.getElementById("badge-edit-ac-status");
            if (!cb) return;
            if (cb.checked) {
                container?.classList.remove("hidden");
                if (badge) {
                    badge.textContent = "Aktif";
                    badge.className = "px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white";
                }
            } else {
                container?.classList.add("hidden");
                if (badge) {
                    badge.textContent = "Nonaktif";
                    badge.className = "px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-200 text-slate-700";
                }
            }
        }

        function setPresetMaksPelanggaran(val) {
            const input = document.getElementById("input-edit-maks-pelanggaran");
            if (input) {
                input.value = val;
                input.focus();
            }
        }

        function acakTokenEdit() {
            var n = Math.floor(1000 + Math.random() * 9000);
            var c = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            var r = c[Math.floor(Math.random()*c.length)] + c[Math.floor(Math.random()*c.length)];
            document.getElementById("input-ubah-token").value = "ID-" + n + "-" + r;
        }

        function toggleAntiContekOptions() {
            const cb = document.getElementById("anti_contek_checkbox");
            const container = document.getElementById("container-maks-pelanggaran");
            const badge = document.getElementById("badge-anti-contek-status");
            if (!cb) return;
            if (cb.checked) {
                container?.classList.remove("hidden");
                if (badge) {
                    badge.textContent = "Aktif";
                    badge.className = "px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-600 text-white";
                }
            } else {
                container?.classList.add("hidden");
                if (badge) {
                    badge.textContent = "Nonaktif";
                    badge.className = "px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-200 text-slate-700";
                }
            }
        }

        function handleTipeChange(tipe) {
            const containerOpsi = document.getElementById("container-opsi-nilai-ujian");
            const cardKuis = document.getElementById("card-tipe-kuis");
            const cardUjian = document.getElementById("card-tipe-ujian");
            const antiContekCb = document.getElementById("anti_contek_checkbox");
            const acakSoalCb = document.getElementById("acak_soal_checkbox");

            if (tipe === 'ujian') {
                containerOpsi.classList.remove('hidden');
                cardUjian.classList.add('border-purple-600', 'bg-purple-50/30');
                cardUjian.classList.remove('border-slate-200');
                cardKuis.classList.remove('border-blue-500', 'bg-blue-50/30');
                cardKuis.classList.add('border-slate-200');
                if (antiContekCb) {
                    antiContekCb.checked = true;
                    toggleAntiContekOptions();
                }
                if (acakSoalCb) {
                    acakSoalCb.checked = true;
                }
            } else {
                containerOpsi.classList.add('hidden');
                cardKuis.classList.add('border-blue-500', 'bg-blue-50/30');
                cardKuis.classList.remove('border-slate-200');
                cardUjian.classList.remove('border-purple-600', 'bg-purple-50/30');
                cardUjian.classList.add('border-slate-200');
                if (antiContekCb) {
                    antiContekCb.checked = false;
                    toggleAntiContekOptions();
                }
                if (acakSoalCb) {
                    acakSoalCb.checked = false;
                }
            }
        }

        function handleModeBobotChange(mode) {
            currentModeBobot = mode;
            document.querySelectorAll('.input-bobot-container').forEach(el => {
                el.classList.toggle('hidden', mode === 'otomatis');
            });
            document.querySelectorAll('.badge-bobot-auto').forEach(el => {
                el.classList.toggle('hidden', mode === 'manual');
            });
            hitungTotalBobot();
        }

        function hitungTotalBobot() {
            var count = document.querySelectorAll(".soal-item").length;
            var indicator = document.getElementById("label-total-bobot-indicator");

            if (currentModeBobot === 'otomatis') {
                var perSoal = count > 0 ? (100 / count).toFixed(1) : 0;
                indicator.textContent = "Total: 100 Poin (" + perSoal + "/soal)";
                indicator.className = "text-xs font-bold px-2 py-0.5 rounded-md bg-blue-100 text-blue-700";
            } else {
                var total = 0;
                document.querySelectorAll(".input-bobot-val").forEach(input => {
                    var val = parseFloat(input.value) || 0;
                    total += val;
                });
                indicator.textContent = "Total: " + total + " Poin";
                indicator.className = total === 100 
                    ? "text-xs font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800" 
                    : "text-xs font-bold px-2 py-0.5 rounded-md bg-amber-100 text-amber-800";
            }
        }

        function updateSoalCount() {
            var count = document.getElementById("soal-container").querySelectorAll(".soal-item").length;
            document.getElementById("soal-count-badge").textContent = count + " Soal";
            hitungTotalBobot();
        }

        function tambahSoal(jenis) {
            var container = document.getElementById("soal-container");
            var idx = soalIndex++;
            var nomorVisual = container.querySelectorAll(".soal-item").length + 1;
            var div = document.createElement("div");
            div.className = "soal-item p-4 border border-slate-200 rounded-2xl bg-white space-y-3";
            div.dataset.idx = idx;

            var defaultBobot = 20;

            if (jenis === "pilihan_ganda") {
                div.innerHTML =
                    '<input type="hidden" name="soal[' + idx + '][jenis_soal]" value="pilihan_ganda">' +
                    '<div class="flex items-center justify-between">' +
                        '<div class="flex items-center gap-2">' +
                            '<span class="w-6 h-6 rounded-full bg-blue-700 text-white flex items-center justify-center text-xs font-bold soal-nomor">' + nomorVisual + '</span>' +
                            '<span class="text-xs font-bold text-slate-700">PILIHAN GANDA</span>' +
                            '<span class="badge-bobot-auto ' + (currentModeBobot === 'manual' ? 'hidden' : '') + ' px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600">Bobot: Otomatis</span>' +
                        '</div>' +
                        '<div class="flex items-center gap-3">' +
                            '<div class="input-bobot-container ' + (currentModeBobot === 'otomatis' ? 'hidden' : '') + ' flex items-center gap-1.5">' +
                                '<span class="text-[10px] font-bold text-slate-400">BOBOT:</span>' +
                                '<input type="number" name="soal[' + idx + '][bobot]" value="' + defaultBobot + '" min="1" max="100" oninput="hitungTotalBobot()" class="input-bobot-val w-16 px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800 text-center" />' +
                                '<span class="text-[10px] text-slate-400">Poin</span>' +
                            '</div>' +
                            '<button type="button" onclick="hapusSoal(this)" class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer px-2 py-1 hover:bg-rose-50 rounded-lg transition">Hapus Soal</button>' +
                        '</div>' +
                    '</div>' +
                    '<input type="text" name="soal[' + idx + '][pertanyaan]" required placeholder="Tulis pertanyaan pilihan ganda di sini..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20" />' +
                    '<div class="space-y-2 text-xs">' +
                        buildPilihan(idx, 'A') +
                        buildPilihan(idx, 'B') +
                        buildPilihan(idx, 'C') +
                        buildPilihan(idx, 'D') +
                        '<input type="hidden" name="soal[' + idx + '][kunci_jawaban]" id="kunci-' + idx + '" value="">' +
                        '<p class="text-[10px] text-blue-500 font-medium mt-1">Klik huruf A/B/C/D untuk menandai jawaban yang benar</p>' +
                    '</div>';
            } else {
                div.innerHTML =
                    '<input type="hidden" name="soal[' + idx + '][jenis_soal]" value="esai">' +
                    '<div class="flex items-center justify-between">' +
                        '<div class="flex items-center gap-2">' +
                            '<span class="w-6 h-6 rounded-full bg-purple-700 text-white flex items-center justify-center text-xs font-bold soal-nomor">' + nomorVisual + '</span>' +
                            '<span class="text-xs font-bold text-slate-700">ESAI SINGKAT</span>' +
                            '<span class="badge-bobot-auto ' + (currentModeBobot === 'manual' ? 'hidden' : '') + ' px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-600">Bobot: Otomatis</span>' +
                        '</div>' +
                        '<div class="flex items-center gap-3">' +
                            '<div class="input-bobot-container ' + (currentModeBobot === 'otomatis' ? 'hidden' : '') + ' flex items-center gap-1.5">' +
                                '<span class="text-[10px] font-bold text-slate-400">BOBOT:</span>' +
                                '<input type="number" name="soal[' + idx + '][bobot]" value="' + defaultBobot + '" min="1" max="100" oninput="hitungTotalBobot()" class="input-bobot-val w-16 px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800 text-center" />' +
                                '<span class="text-[10px] text-slate-400">Poin</span>' +
                            '</div>' +
                            '<button type="button" onclick="hapusSoal(this)" class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer px-2 py-1 hover:bg-rose-50 rounded-lg transition">Hapus Soal</button>' +
                        '</div>' +
                    '</div>' +
                    '<textarea name="soal[' + idx + '][pertanyaan]" rows="3" required placeholder="Tulis pertanyaan esai. Siswa akan menjawab secara bebas..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20"></textarea>' +
                    '<p class="text-[10px] text-slate-400">Soal esai dinilai secara manual oleh guru pada lembar pengerjaan siswa.</p>';
            }
            container.appendChild(div);
            updateSoalCount();
            div.scrollIntoView({ behavior: "smooth", block: "nearest" });
        }

        function buildPilihan(idx, huruf) {
            return '<div class="p-2.5 border border-slate-200 rounded-xl flex items-center gap-2.5 hover:border-slate-300 transition kunci-opt" data-huruf="' + huruf + '">' +
                '<button type="button" onclick="setKunci(this,' + idx + ',\'' + huruf + '\')" class="kunci-btn w-6 h-6 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center font-bold text-[10px] transition cursor-pointer">' + huruf + '</button>' +
                '<input type="text" name="soal[' + idx + '][pilihan_' + huruf.toLowerCase() + ']" required placeholder="Isi pilihan ' + huruf + '" class="flex-1 bg-transparent border-none focus:outline-none text-slate-700 text-xs" />' +
            '</div>';
        }

        function hapusSoal(btn) {
            var item = btn.closest(".soal-item");
            if (confirm("Hapus soal ini?")) {
                item.remove();
                renumberSoal();
                updateSoalCount();
            }
        }

        function renumberSoal() {
            var items = document.querySelectorAll(".soal-item");
            items.forEach(function(item, i) {
                var badge = item.querySelector(".soal-nomor");
                if (badge) badge.textContent = i + 1;
            });
        }

        function setKunci(btn, idx, huruf) {
            var soalEl = btn.closest(".soal-item");
            soalEl.querySelectorAll(".kunci-opt").forEach(function(opt) {
                opt.classList.remove("border-emerald-400", "bg-emerald-50");
                opt.classList.add("border-slate-200");
                var b = opt.querySelector(".kunci-btn");
                b.classList.remove("bg-emerald-600", "text-white", "border-emerald-600");
                b.classList.add("border-slate-300", "bg-white");
            });
            var activeOpt = soalEl.querySelector("[data-huruf='" + huruf + "']");
            activeOpt.classList.add("border-emerald-400", "bg-emerald-50");
            activeOpt.classList.remove("border-slate-200");
            btn.classList.add("bg-emerald-600", "text-white", "border-emerald-600");
            btn.classList.remove("border-slate-300", "bg-white");
            document.getElementById("kunci-" + idx).value = huruf;
        }

        function showToast(msg) {
            var t = document.getElementById("toast-notif");
            t.textContent = msg;
            t.style.display = "block";
            setTimeout(function() { t.style.display = "none"; }, 2500);
        }

        // =========================================================================
        // IMPOR SOAL DARI EXCEL (MODAL BUAT & EDIT KUIS)
        // =========================================================================
        async function imporSoalExcel(input, target) {
            const berkas = input.files[0];
            if (!berkas) return;

            const tombol = document.getElementById('btn-impor-' + target);
            const label = tombol.querySelector('.label-impor');
            const kotakGalat = document.getElementById('impor-galat-' + target);
            kotakGalat.classList.add('hidden');
            tombol.disabled = true;
            label.textContent = 'Membaca berkas…';

            const data = new FormData();
            data.append('berkas', berkas);

            try {
                const res = await fetch("{{ route('admin.kuis.impor-soal') }}", {
                    method: 'POST',
                    body: data,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const hasil = await res.json().catch(() => ({}));

                if (!res.ok || !hasil.success) {
                    const galat = hasil.galat && hasil.galat.length
                        ? hasil.galat
                        : (hasil.errors ? Object.values(hasil.errors).flat() : []);
                    tampilkanGalatImpor(kotakGalat, hasil.message || 'Berkas tidak bisa diimpor.', galat);
                    return;
                }

                tambahkanSoalImpor(hasil.soal, hasil.semua_berbobot, target);
                showToast(hasil.soal.length + ' soal ditambahkan dari Excel. Periksa lalu simpan.');
            } catch (e) {
                tampilkanGalatImpor(kotakGalat, 'Koneksi ke server terputus. Coba impor lagi.', []);
            } finally {
                tombol.disabled = false;
                label.textContent = 'Impor dari Excel';
                input.value = '';
            }
        }

        function tampilkanGalatImpor(kotak, pesan, daftar) {
            const maks = 8;
            let html = '<p class="font-bold">' + escapeHtml(pesan) + '</p>';
            if (daftar.length) {
                html += '<ul class="mt-1.5 space-y-0.5 list-disc pl-4">' +
                    daftar.slice(0, maks).map(g => '<li>' + escapeHtml(g) + '</li>').join('') + '</ul>';
                if (daftar.length > maks) {
                    html += '<p class="mt-1.5 font-semibold">dan ' + (daftar.length - maks) + ' masalah lain.</p>';
                }
            }
            kotak.innerHTML = html;
            kotak.classList.remove('hidden');
            kotak.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function tambahkanSoalImpor(daftarSoal, semuaBerbobot, target) {
            const isEdit = target === 'edit';
            const wadah = document.getElementById(isEdit ? 'edit-soal-container' : 'soal-container');
            const kelasItem = isEdit ? '.edit-soal-item' : '.soal-item';

            // Buang soal yang masih kosong (mis. soal bawaan saat modal dibuka) agar tidak menahan tombol Simpan.
            wadah.querySelectorAll(kelasItem).forEach(item => {
                const pertanyaan = item.querySelector('[name$="[pertanyaan]"]');
                if (pertanyaan && !pertanyaan.value.trim()) item.remove();
            });

            if (semuaBerbobot) {
                const modal = document.getElementById(isEdit ? 'modal-edit-kuis' : 'modal-buat-kuis');
                const radio = modal.querySelector('input[name="mode_bobot"][value="manual"]');
                if (radio) radio.checked = true;
                isEdit ? handleEditModeBobotChange('manual') : handleModeBobotChange('manual');
            }

            const jumlahAwal = wadah.querySelectorAll(kelasItem).length;
            daftarSoal.forEach(soal => {
                if (isEdit) {
                    tambahSoalEdit(soal.jenis_soal, soal);
                } else {
                    tambahSoal(soal.jenis_soal);
                    isiSoalBaru(wadah.lastElementChild, soal);
                }
            });

            isEdit ? (renumberSoalEdit(), updateSoalCountEdit()) : (renumberSoal(), updateSoalCount());
            const pertamaBaru = wadah.querySelectorAll(kelasItem)[jumlahAwal];
            if (pertamaBaru) pertamaBaru.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function isiSoalBaru(item, soal) {
            const idx = item.dataset.idx;
            const isi = (nama, nilai) => {
                const el = item.querySelector('[name="soal[' + idx + '][' + nama + ']"]');
                if (el && nilai !== null && nilai !== undefined) el.value = nilai;
            };
            isi('pertanyaan', soal.pertanyaan);
            isi('bobot', soal.bobot);
            if (soal.jenis_soal === 'pilihan_ganda') {
                ['a', 'b', 'c', 'd'].forEach(h => isi('pilihan_' + h, soal['pilihan_' + h]));
                const tombolKunci = item.querySelector('.kunci-opt[data-huruf="' + soal.kunci_jawaban + '"] .kunci-btn');
                if (tombolKunci) setKunci(tombolKunci, idx, soal.kunci_jawaban);
            }
        }

        // =========================================================================
        // DETAIL JAWABAN SISWA & KOREKSI ESAI
        // =========================================================================
        let currentKuisId = null;
        let currentSiswaId = null;

        function bukaDetailJawabanSiswa(kuisId, siswaId) {
            currentKuisId = kuisId;
            currentSiswaId = siswaId;

            const modal = document.getElementById("modal-detail-siswa");
            const container = document.getElementById("detail-modal-soal-list");
            container.innerHTML = '<div class="py-12 text-center text-slate-400 text-xs">Memuat lembar jawaban siswa...</div>';
            modal.classList.remove("hidden");

            fetch(`/admin/kuis/detail-siswa?kuis_id=${kuisId}&siswa_id=${siswaId}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        container.innerHTML = '<div class="py-12 text-center text-rose-500 text-xs">Gagal memuat data jawaban.</div>';
                        return;
                    }

                    document.getElementById("detail-modal-nama-siswa").textContent = data.siswa.nama;
                    document.getElementById("detail-modal-sub-siswa").textContent = `NIS: ${data.siswa.nis || '-'} • Rombel: ${data.siswa.rombel || '-'} • Rayon: ${data.siswa.rayon || '-'}`;
                    document.getElementById("detail-modal-skor-total").textContent = data.total_skor;
                    document.getElementById("detail-modal-skor-total").className = "text-2xl font-black " + (data.is_lulus ? "text-emerald-600" : "text-rose-600");
                    const kkmLabel = document.getElementById("detail-modal-kkm-label");
                    if (kkmLabel) {
                        const kkmVal = data.kkm ?? (data.kuis ? data.kuis.kkm : 75);
                        kkmLabel.textContent = `KKM: ${kkmVal}`;
                    }

                    // Render log pelanggaran anti-contek jika ada
                    const pelanggaranMap = {
                        pindah_tab: 'Berpindah Tab / Minimize',
                        tab_background_raf: 'Tab di Latar Belakang (Anti-Bypass rAF)',
                        ekstensi_terdeteksi: 'Ekstensi Always Active Window / Spoofing Terdeteksi',
                        multi_monitor: 'Monitor Kedua (Multi-Monitor) Terdeteksi',
                        blur_jendela: 'Keluar Fokus Jendela',
                        keluar_fullscreen: 'Keluar Mode Layar Penuh',
                        layar_diperkecil: 'Jendela Diperkecil / Split-Screen',
                        devtools_terbuka: 'DevTools / Inspect Terbuka',
                        percobaan_screenshot: 'Percobaan Screenshot / PrintScreen',
                        input_tidak_wajar: 'Injeksi / Penempelan Teks Esai Tidak Wajar',
                        salin_teks: 'Percobaan Salin / Tempel',
                        klik_kanan: 'Klik Kanan Diblokir',
                        shortcut_terlarang: 'Shortcut / DevTools Diblokir',
                        cetak_halaman: 'Percobaan Cetak / Simpan PDF',
                        dipaksa_kumpul_guru: 'Dihentikan Paksa oleh Guru Pengawas',
                        auto_submit_pelanggaran: 'Auto-Submit (Batas Pelanggaran Tercapai)'
                    };

                    let pelanggaranHtml = '';
                    if (data.pelanggaran && data.pelanggaran.length > 0) {
                        const rowsPel = data.pelanggaran.map((p, idx) => `
                            <div class="flex items-start justify-between gap-3 py-2 ${idx > 0 ? 'border-t border-rose-200/70' : ''} text-xs">
                                <div>
                                    <span class="font-bold text-rose-900">${pelanggaranMap[p.jenis] || p.jenis}</span>
                                    ${p.keterangan ? `<p class="text-[11px] text-rose-700 mt-0.5">${p.keterangan}</p>` : ''}
                                </div>
                                <span class="text-[11px] font-mono text-rose-600 shrink-0">${p.waktu}</span>
                            </div>
                        `).join('');

                        pelanggaranHtml = `
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 mb-2">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs font-extrabold text-rose-900 uppercase tracking-wider">Catatan Pelanggaran Anti-Contek</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-600 text-white">${data.pelanggaran.length} Kejadian</span>
                                </div>
                                <div>${rowsPel}</div>
                            </div>
                        `;
                    }

                    // Render list of questions
                    container.innerHTML = pelanggaranHtml + data.soal.map(s => {
                        const isPG = s.jenis_soal === 'pilihan_ganda';
                        let answerHtml = '';

                        if (isPG) {
                            const isBenar = s.is_benar;
                            const badge = isBenar 
                                ? '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800"><svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Benar (+' + s.skor + ' Poin)</span>'
                                : '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800"><svg class="w-3.5 h-3.5 text-rose-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg> Salah (0 Poin)</span>';

                            let optionsHtml = '';
                            ['a', 'b', 'c', 'd'].forEach(letter => {
                                const cap = letter.toUpperCase();
                                const optVal = s['pilihan_' + letter];
                                if (!optVal) return;

                                const isSiswaPick = s.jawaban_siswa && s.jawaban_siswa.toUpperCase() === cap;
                                const isKunci = s.kunci_jawaban && s.kunci_jawaban.toUpperCase() === cap;

                                let optStyle = "border-slate-200 bg-white text-slate-700";
                                let optBadge = "";

                                if (isKunci) {
                                    optStyle = "border-emerald-400 bg-emerald-50/70 text-emerald-900 font-bold";
                                    optBadge = '<span class="ml-auto text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Kunci Jawaban</span>';
                                }
                                if (isSiswaPick && !isKunci) {
                                    optStyle = "border-rose-400 bg-rose-50/70 text-rose-900 font-bold";
                                    optBadge = '<span class="ml-auto text-[10px] font-bold text-rose-700 bg-rose-100 px-2 py-0.5 rounded">Jawaban Siswa</span>';
                                } else if (isSiswaPick && isKunci) {
                                    optBadge = '<span class="ml-auto inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded"><svg class="w-3 h-3 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Jawaban Benar Siswa</span>';
                                }

                                optionsHtml += `
                                    <div class="p-2.5 rounded-xl border text-xs flex items-center gap-2 ${optStyle}">
                                        <span class="w-5 h-5 rounded-full border flex items-center justify-center font-bold text-[10px] ${isSiswaPick ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'}">${cap}</span>
                                        <span class="flex-1">${optVal}</span>
                                        ${optBadge}
                                    </div>
                                `;
                            });

                            answerHtml = `
                                <div class="mt-3 space-y-2">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="text-slate-500">Pilihan Jawaban Siswa: <strong class="text-slate-900 font-extrabold">${s.jawaban_siswa || 'Tidak Menjawab'}</strong></span>
                                        ${badge}
                                    </div>
                                    ${optionsHtml}
                                </div>
                            `;
                        } else {
                            // ESAI
                            answerHtml = `
                                <div class="mt-3 space-y-3">
                                    <div>
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">JAWABAN SISWA:</span>
                                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 leading-relaxed font-normal">
                                            ${s.jawaban_siswa ? s.jawaban_siswa.replace(/\\n/g, '<br>') : '<em class="text-slate-400">Siswa tidak memberikan jawaban esai.</em>'}
                                        </div>
                                    </div>
                                    <div class="p-3 bg-purple-50/60 border border-purple-200/80 rounded-xl flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider block">NILAI / SKOR GURU (MAKS ${s.bobot} POIN)</span>
                                            <span class="text-xs text-purple-600">Berikan penilaian manual untuk esai ini.</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="number" id="input-skor-esai-${s.soal_id}" value="${s.skor !== null ? s.skor : ''}" min="0" max="${s.bobot}" placeholder="0" class="w-20 px-3 py-1.5 bg-white border border-purple-300 rounded-lg text-xs font-bold text-slate-900 text-center focus:outline-none focus:ring-2 focus:ring-purple-400" />
                                            <button type="button" onclick="simpanNilaiEsaiSiswa(${kuisId}, ${siswaId}, ${s.soal_id}, ${s.bobot})" class="px-3.5 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold shadow-2xs transition cursor-pointer">
                                                Simpan Nilai
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }

                        return `
                            <div class="p-4 sm:p-5 rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs">${s.nomor}</span>
                                        <span class="text-xs font-bold ${isPG ? 'text-blue-600' : 'text-purple-600'} uppercase">${isPG ? 'Pilihan Ganda' : 'Esai'}</span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Bobot: ${s.bobot} Poin</span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900 leading-snug">${s.pertanyaan}</h4>
                                ${answerHtml}
                            </div>
                        `;
                    }).join('');
                })
                .catch(err => {
                    console.error(err);
                    container.innerHTML = '<div class="py-12 text-center text-rose-500 text-xs">Terjadi kesalahan koneksi server.</div>';
                });
        }

        function closeModalDetailSiswa() {
            document.getElementById("modal-detail-siswa").classList.add("hidden");
        }

        function simpanNilaiEsaiSiswa(kuisId, siswaId, soalId, maxBobot) {
            const input = document.getElementById(`input-skor-esai-${soalId}`);
            const skor = parseFloat(input.value);

            if (isNaN(skor) || skor < 0 || skor > maxBobot) {
                alert(`Nilai esai harus berupa angka antara 0 dan ${maxBobot}.`);
                return;
            }

            fetch("{{ route('admin.kuis.nilai-esai') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    kuis_id: kuisId,
                    siswa_id: siswaId,
                    soal_id: soalId,
                    skor: skor
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    document.getElementById("detail-modal-skor-total").textContent = data.total_skor;
                    document.getElementById("detail-modal-skor-total").className = "text-2xl font-black " + (data.is_lulus ? "text-emerald-600" : "text-rose-600");

                    // Update nilai dan status KKM di tabel utama jika ada
                    const labelSkorTabel = document.getElementById(`label-total-skor-${siswaId}`);
                    if (labelSkorTabel) {
                        labelSkorTabel.textContent = data.total_skor;
                        labelSkorTabel.className = "text-base font-extrabold " + (data.is_lulus ? "text-emerald-600" : "text-rose-600");
                    }
                    const labelStatusKkm = document.getElementById(`label-status-kkm-${siswaId}`);
                    if (labelStatusKkm) {
                        labelStatusKkm.innerHTML = data.is_lulus
                            ? '<span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Lulus KKM</span>'
                            : '<span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/60">Belum Lulus</span>';
                    }
                } else {
                    alert(data.message || "Gagal menyimpan nilai esai.");
                }
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi kesalahan saat menyimpan nilai.");
            });
        }

        // =========================================================================
        // MODAL JADWAL & LIVE MONITORING PENGAWAS REAL-TIME
        // =========================================================================
        function openModalAturJadwal(kuisId, judul, waktuMulai, waktuSelesai, isDibuka) {
            document.getElementById("form-atur-jadwal").action = `/admin/kuis/${kuisId}/update-jadwal`;
            document.getElementById("atur-jadwal-judul-kuis").textContent = judul;
            document.getElementById("input-edit-waktu-mulai").value = waktuMulai || '';
            document.getElementById("input-edit-waktu-selesai").value = waktuSelesai || '';
            document.getElementById("input-edit-is-dibuka").checked = Boolean(isDibuka);
            document.getElementById("modal-atur-jadwal").classList.remove("hidden");
        }

        function closeModalAturJadwal() {
            document.getElementById("modal-atur-jadwal").classList.add("hidden");
        }

        function clearEditJadwalBatas() {
            const el = document.getElementById("input-edit-waktu-selesai");
            if (el) el.value = '';
        }

        const selectedLiveKuisId = {{ $selectedKuis ? $selectedKuis->id : 'null' }};
        let liveMonitorTimer = null;
        let liveAutoRefresh = true;
        let adminAlarmSoundEnabled = false;
        let lastKnownViolationId = null;
        let adminAudioCtx = null;

        const livePelanggaranLabel = {
            pindah_tab: 'Pindah Tab',
            tab_background_raf: 'Tab Background (rAF)',
            ekstensi_terdeteksi: 'Ekstensi Terlarang',
            multi_monitor: 'Multi-Monitor',
            blur_jendela: 'Keluar Fokus',
            keluar_fullscreen: 'Keluar Fullscreen',
            layar_diperkecil: 'Split-Screen',
            devtools_terbuka: 'DevTools Terbuka',
            percobaan_screenshot: 'Screenshot',
            input_tidak_wajar: 'Injeksi Esai',
            salin_teks: 'Copy / Paste',
            shortcut_terlarang: 'Shortcut Diblokir',
            cetak_halaman: 'Cetak / PDF',
            dipaksa_kumpul_guru: 'Dipaksa Kumpul Guru',
            auto_submit_pelanggaran: 'Auto-Submit Pelanggaran'
        };

        function playAdminAlarmDing() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                if (!adminAudioCtx) adminAudioCtx = new AudioCtx();
                if (adminAudioCtx.state === 'suspended') adminAudioCtx.resume().catch(() => {});
                const now = adminAudioCtx.currentTime + 0.02;
                [880, 1175].forEach((freq, idx) => {
                    const osc = adminAudioCtx.createOscillator();
                    const gain = adminAudioCtx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.16);
                    gain.gain.setValueAtTime(0.001, now + idx * 0.16);
                    gain.gain.exponentialRampToValueAtTime(0.3, now + idx * 0.16 + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.16 + 0.15);
                    osc.connect(gain);
                    gain.connect(adminAudioCtx.destination);
                    osc.start(now + idx * 0.16);
                    osc.stop(now + idx * 0.16 + 0.16);
                });
            } catch (e) {}
        }

        function toggleAdminAlarmSound() {
            adminAlarmSoundEnabled = !adminAlarmSoundEnabled;
            const btn = document.getElementById('btn-toggle-admin-alarm');
            if (adminAlarmSoundEnabled) {
                playAdminAlarmDing();
                if (btn) {
                    btn.textContent = 'Alarm Guru: Aktif';
                    btn.className = 'px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-bold transition cursor-pointer';
                }
                showToast('Alarm notifikasi pelanggaran di perangkat guru diaktifkan.');
            } else {
                if (btn) {
                    btn.textContent = 'Alarm Guru: Nonaktif';
                    btn.className = 'px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer';
                }
            }
        }

        function toggleLiveAutoRefresh() {
            liveAutoRefresh = !liveAutoRefresh;
            const btn = document.getElementById('btn-toggle-live-auto');
            const dot = document.getElementById('live-dot-indicator');
            if (liveAutoRefresh) {
                if (btn) {
                    btn.textContent = 'Auto-Refresh: Aktif (5 dtk)';
                    btn.className = 'px-3 py-1.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition cursor-pointer';
                }
                if (dot) dot.classList.add('animate-pulse');
                startLiveMonitorPolling();
            } else {
                if (btn) {
                    btn.textContent = 'Auto-Refresh: Dijeda';
                    btn.className = 'px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 text-xs font-bold transition cursor-pointer';
                }
                if (dot) dot.classList.remove('animate-pulse');
                if (liveMonitorTimer) clearInterval(liveMonitorTimer);
            }
        }

        function formatSisaWaktuLive(detik) {
            if (detik === null || detik === undefined) return '-';
            const m = Math.floor(detik / 60);
            const s = detik % 60;
            return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }

        function fetchLiveMonitor() {
            if (!selectedLiveKuisId) return;
            const tbody = document.getElementById('live-monitor-tbody');
            if (!tbody) return;

            fetch(`/admin/kuis/${selectedLiveKuisId}/live-monitor`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) return;

                const onlineEl = document.getElementById('live-online-count');
                const violEl = document.getElementById('live-violation-total');
                const updatedEl = document.getElementById('live-last-updated');

                if (onlineEl) onlineEl.textContent = data.online_count;
                if (violEl) violEl.textContent = data.total_pelanggaran;
                if (updatedEl) updatedEl.textContent = `Diperbarui ${data.server_time}`;

                // Bunyikan alarm di laptop guru jika ada pelanggaran baru masuk
                if (lastKnownViolationId !== null && data.latest_violation_id > lastKnownViolationId) {
                    if (adminAlarmSoundEnabled) {
                        playAdminAlarmDing();
                    }
                    showToast('Pelanggaran ujian baru terdeteksi pada peserta.');
                }
                lastKnownViolationId = data.latest_violation_id;

                if (!data.peserta || data.peserta.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="py-4 text-center text-slate-400">Belum ada peserta pada rombel ini.</td></tr>';
                    return;
                }

                // Prioritaskan menampilkan peserta yang sedang aktif, bermasalah, atau sudah mulai (maks 15 baris agar ringkas)
                const rows = data.peserta.map(p => {
                    const isAlert = (p.jumlah_pelanggaran > 0 || (p.status_sesi === 'online' && !p.fokus_aktif));
                    const rowClass = isAlert ? 'bg-rose-50/50 hover:bg-rose-50' : 'hover:bg-slate-50/70';

                    let statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">Belum Mulai</span>';
                    if (p.status_sesi === 'online') {
                        statusBadge = `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>Online (${escapeHtml(p.last_seen_ago)})</span>`;
                    } else if (p.status_sesi === 'offline') {
                        statusBadge = `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">Terputus (${escapeHtml(p.last_seen_ago)})</span>`;
                    } else if (p.status_sesi === 'dipaksa_kumpul') {
                        statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">Dihentikan Pengawas</span>';
                    } else if (p.status_sesi === 'selesai') {
                        statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700">Selesai</span>';
                    }

                    let fokusHtml = '<span class="text-slate-300">-</span>';
                    if (p.status_sesi === 'online') {
                        fokusHtml = p.fokus_aktif
                            ? '<span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Fokus</span>'
                            : '<span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200">Tidak Fokus</span>';
                    }

                    let pelHtml = '<span class="text-emerald-600 font-semibold">Aman (0)</span>';
                    if (p.jumlah_pelanggaran > 0) {
                        const lastLabel = p.pelanggaran_terakhir
                            ? `${livePelanggaranLabel[p.pelanggaran_terakhir.jenis] || p.pelanggaran_terakhir.jenis} (${p.pelanggaran_terakhir.waktu})`
                            : '';
                        pelHtml = `<div class="inline-flex flex-col items-center">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200">${p.jumlah_pelanggaran}x Pelanggaran</span>
                            ${lastLabel ? `<span class="text-[10px] text-rose-600 mt-0.5">${escapeHtml(lastLabel)}</span>` : ''}
                        </div>`;
                    }

                    const safeNama = escapeHtml(p.nama).replace(/'/g, "\\'");
                    const canForce = (p.status_sesi === 'online' || p.status_sesi === 'offline');
                    const canReset = (p.jumlah_pelanggaran > 0 || p.status_sesi === 'dipaksa_kumpul');

                    let aksiHtml = '<span class="text-slate-300">-</span>';
                    if (canForce || canReset) {
                        aksiHtml = '<div class="inline-flex items-center justify-end gap-1.5">';
                        if (canForce) {
                            aksiHtml += `<button type="button" onclick="forceSubmitSiswa(${selectedLiveKuisId}, ${p.siswa_id}, '${safeNama}')" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-[11px] font-bold transition cursor-pointer">Paksa Kumpul</button>`;
                        }
                        if (canReset) {
                            aksiHtml += `<button type="button" onclick="resetPelanggaranSiswa(${selectedLiveKuisId}, ${p.siswa_id}, '${safeNama}')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-bold transition cursor-pointer">Reset Log</button>`;
                        }
                        aksiHtml += '</div>';
                    }

                    return `<tr class="${rowClass} transition">
                        <td class="py-2.5 px-3.5">
                            <p class="font-bold text-slate-900 leading-tight">${escapeHtml(p.nama)}</p>
                            <p class="text-[10px] text-slate-400">NIS: ${escapeHtml(p.nis)} &bull; ${escapeHtml(p.rombel)}</p>
                        </td>
                        <td class="py-2.5 px-3.5 text-center">${statusBadge}</td>
                        <td class="py-2.5 px-3.5 text-center">${fokusHtml}</td>
                        <td class="py-2.5 px-3.5 text-center font-mono font-bold text-slate-700">${formatSisaWaktuLive(p.sisa_detik)}</td>
                        <td class="py-2.5 px-3.5 text-center">${pelHtml}</td>
                        <td class="py-2.5 px-3.5 text-right">${aksiHtml}</td>
                    </tr>`;
                }).join('');

                tbody.innerHTML = rows;
            })
            .catch(() => {});
        }

        function startLiveMonitorPolling() {
            if (!selectedLiveKuisId) return;
            if (liveMonitorTimer) clearInterval(liveMonitorTimer);
            fetchLiveMonitor();
            if (liveAutoRefresh) {
                liveMonitorTimer = setInterval(fetchLiveMonitor, 5000);
            }
        }

        function forceSubmitSiswa(kuisId, siswaId, nama) {
            const alasan = prompt(`Paksa kumpulkan ujian untuk ${nama}?\nMasukkan alasan (opsional):`, 'Dihentikan paksa oleh guru pengawas.');
            if (alasan === null) return;

            fetch(`/admin/kuis/${kuisId}/force-submit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ siswa_id: siswaId, alasan: alasan })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    fetchLiveMonitor();
                } else {
                    alert(data.message || 'Gagal mengirim perintah paksa kumpulkan.');
                }
            })
            .catch(() => alert('Terjadi kesalahan koneksi server.'));
        }

        function resetPelanggaranSiswa(kuisId, siswaId, nama) {
            if (!confirm(`Reset seluruh catatan pelanggaran dan buka kunci sesi untuk ${nama}?`)) return;

            fetch(`/admin/kuis/${kuisId}/reset-pelanggaran`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ siswa_id: siswaId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    fetchLiveMonitor();
                } else {
                    alert(data.message || 'Gagal mereset log pelanggaran.');
                }
            })
            .catch(() => alert('Terjadi kesalahan koneksi server.'));
        }

        if (selectedLiveKuisId) {
            document.addEventListener('DOMContentLoaded', startLiveMonitorPolling);
        }

        // =========================================================================
        // EDIT KUIS & BUTIR SOAL SETELAH DITERBITKAN
        // =========================================================================
        let editSoalIndex = 0;
        let currentEditModeBobot = 'otomatis';

        function bukaModalEditKuis(kuisId) {
            const modal = document.getElementById("modal-edit-kuis");
            const form = document.getElementById("form-edit-kuis");
            const container = document.getElementById("edit-soal-container");

            form.action = `/admin/kuis/${kuisId}`;
            container.innerHTML = '<div class="py-12 text-center text-slate-400 text-xs">Memuat butir soal dan data evaluasi...</div>';
            modal.classList.remove("hidden");

            fetch(`/admin/kuis/${kuisId}/edit-data`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert("Gagal memuat data kuis.");
                    closeModalEditKuis();
                    return;
                }

                const kuis = data.kuis;
                document.getElementById("edit-kuis-judul").value = kuis.judul || '';
                document.getElementById("edit-kuis-durasi").value = kuis.durasi_menit || 60;
                document.getElementById("edit-kuis-kkm").value = kuis.kkm ?? 75;
                document.getElementById("edit-kuis-rombel").value = kuis.rombel || '';

                const tipe = kuis.tipe === 'ujian' ? 'ujian' : 'kuis';
                const radioTipe = document.getElementById(`edit-radio-tipe-${tipe}`);
                if (radioTipe) radioTipe.checked = true;
                handleEditTipeChange(tipe);

                container.innerHTML = '';
                editSoalIndex = 0;

                if (kuis.soal && kuis.soal.length > 0) {
                    kuis.soal.forEach(s => {
                        tambahSoalEdit(s.jenis_soal || 'pilihan_ganda', s);
                    });
                } else {
                    tambahSoalEdit('pilihan_ganda');
                }
                updateSoalCountEdit();
            })
            .catch(() => {
                alert("Terjadi kesalahan koneksi saat memuat data kuis.");
                closeModalEditKuis();
            });
        }

        function closeModalEditKuis() {
            const modal = document.getElementById("modal-edit-kuis");
            if (modal) modal.classList.add("hidden");
        }

        function handleEditTipeChange(tipe) {
            const cardKuis = document.getElementById('card-edit-tipe-kuis');
            const cardUjian = document.getElementById('card-edit-tipe-ujian');
            if (!cardKuis || !cardUjian) return;

            if (tipe === 'ujian') {
                cardUjian.classList.add('border-purple-600', 'bg-purple-50/30');
                cardUjian.classList.remove('border-slate-200');
                cardKuis.classList.remove('border-blue-500', 'bg-blue-50/30');
                cardKuis.classList.add('border-slate-200');
            } else {
                cardKuis.classList.add('border-blue-500', 'bg-blue-50/30');
                cardKuis.classList.remove('border-slate-200');
                cardUjian.classList.remove('border-purple-600', 'bg-purple-50/30');
                cardUjian.classList.add('border-slate-200');
            }
        }

        function handleEditModeBobotChange(mode) {
            currentEditModeBobot = mode;
            document.querySelectorAll('.edit-input-bobot-container').forEach(el => {
                el.classList.toggle('hidden', mode === 'otomatis');
            });
            document.querySelectorAll('.edit-badge-bobot-auto').forEach(el => {
                el.classList.toggle('hidden', mode === 'manual');
            });
            hitungTotalBobotEdit();
        }

        function hitungTotalBobotEdit() {
            const container = document.getElementById("edit-soal-container");
            if (!container) return;
            const count = container.querySelectorAll(".edit-soal-item").length;
            const indicator = document.getElementById("label-edit-bobot-indicator");
            if (!indicator) return;

            if (currentEditModeBobot === 'otomatis') {
                const perSoal = count > 0 ? (100 / count).toFixed(1) : 0;
                indicator.textContent = `Total: 100 Poin (${perSoal}/soal)`;
                indicator.className = "text-xs font-bold px-2 py-0.5 rounded-md bg-blue-100 text-blue-700";
            } else {
                let total = 0;
                container.querySelectorAll(".edit-input-bobot-val").forEach(input => {
                    total += parseFloat(input.value) || 0;
                });
                indicator.textContent = `Total: ${total} Poin`;
                indicator.className = total === 100 
                    ? "text-xs font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800" 
                    : "text-xs font-bold px-2 py-0.5 rounded-md bg-amber-100 text-amber-800";
            }
        }

        function updateSoalCountEdit() {
            const container = document.getElementById("edit-soal-container");
            if (!container) return;
            const count = container.querySelectorAll(".edit-soal-item").length;
            const badge = document.getElementById("edit-soal-count-badge");
            if (badge) badge.textContent = `${count} Soal`;
            hitungTotalBobotEdit();
        }

        function tambahSoalEdit(jenis, data) {
            data = data || null;
            const container = document.getElementById("edit-soal-container");
            const idx = editSoalIndex++;
            const nomorVisual = container.querySelectorAll(".edit-soal-item").length + 1;
            const div = document.createElement("div");
            div.className = "edit-soal-item p-4 border border-slate-200 rounded-2xl bg-white space-y-3";
            div.dataset.idx = idx;

            const defaultBobot = (data && data.bobot) ? data.bobot : 20;
            const existingIdInput = (data && data.id) ? `<input type="hidden" name="soal[${idx}][id]" value="${data.id}">` : '';
            const pertanyaanVal = data && data.pertanyaan ? escapeHtml(data.pertanyaan) : '';

            if (jenis === "pilihan_ganda") {
                const kunci = (data && data.kunci_jawaban) ? data.kunci_jawaban.toUpperCase() : '';
                div.innerHTML =
                    existingIdInput +
                    `<input type="hidden" name="soal[${idx}][jenis_soal]" value="pilihan_ganda">` +
                    '<div class="flex items-center justify-between">' +
                        '<div class="flex items-center gap-2">' +
                            `<span class="w-6 h-6 rounded-full bg-blue-700 text-white flex items-center justify-center text-xs font-bold edit-soal-nomor">${nomorVisual}</span>` +
                            '<span class="text-xs font-bold text-slate-700">PILIHAN GANDA</span>' +
                            `<span class="edit-badge-bobot-auto ${currentEditModeBobot === 'manual' ? 'hidden' : ''} px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600">Bobot: Otomatis</span>` +
                        '</div>' +
                        '<div class="flex items-center gap-3">' +
                            `<div class="edit-input-bobot-container ${currentEditModeBobot === 'otomatis' ? 'hidden' : ''} flex items-center gap-1.5">` +
                                '<span class="text-[10px] font-bold text-slate-400">BOBOT:</span>' +
                                `<input type="number" name="soal[${idx}][bobot]" value="${defaultBobot}" min="1" max="100" oninput="hitungTotalBobotEdit()" class="edit-input-bobot-val w-16 px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800 text-center" />` +
                                '<span class="text-[10px] text-slate-400">Poin</span>' +
                            '</div>' +
                            '<button type="button" onclick="hapusSoalEdit(this)" class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer px-2 py-1 hover:bg-rose-50 rounded-lg transition">Hapus Soal</button>' +
                        '</div>' +
                    '</div>' +
                    `<input type="text" name="soal[${idx}][pertanyaan]" value="${pertanyaanVal}" required placeholder="Tulis pertanyaan pilihan ganda di sini..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20" />` +
                    '<div class="space-y-2 text-xs">' +
                        buildPilihanEdit(idx, 'A', data ? data.pilihan_a : '', kunci === 'A') +
                        buildPilihanEdit(idx, 'B', data ? data.pilihan_b : '', kunci === 'B') +
                        buildPilihanEdit(idx, 'C', data ? data.pilihan_c : '', kunci === 'C') +
                        buildPilihanEdit(idx, 'D', data ? data.pilihan_d : '', kunci === 'D') +
                        `<input type="hidden" name="soal[${idx}][kunci_jawaban]" id="edit-kunci-${idx}" value="${kunci}">` +
                        '<p class="text-[10px] text-blue-500 font-medium mt-1">Klik huruf A/B/C/D untuk menandai jawaban yang benar</p>' +
                    '</div>';
            } else {
                div.innerHTML =
                    existingIdInput +
                    `<input type="hidden" name="soal[${idx}][jenis_soal]" value="esai">` +
                    '<div class="flex items-center justify-between">' +
                        '<div class="flex items-center gap-2">' +
                            `<span class="w-6 h-6 rounded-full bg-purple-700 text-white flex items-center justify-center text-xs font-bold edit-soal-nomor">${nomorVisual}</span>` +
                            '<span class="text-xs font-bold text-slate-700">ESAI SINGKAT</span>' +
                            `<span class="edit-badge-bobot-auto ${currentEditModeBobot === 'manual' ? 'hidden' : ''} px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-600">Bobot: Otomatis</span>` +
                        '</div>' +
                        '<div class="flex items-center gap-3">' +
                            `<div class="edit-input-bobot-container ${currentEditModeBobot === 'otomatis' ? 'hidden' : ''} flex items-center gap-1.5">` +
                                '<span class="text-[10px] font-bold text-slate-400">BOBOT:</span>' +
                                `<input type="number" name="soal[${idx}][bobot]" value="${defaultBobot}" min="1" max="100" oninput="hitungTotalBobotEdit()" class="edit-input-bobot-val w-16 px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800 text-center" />` +
                                '<span class="text-[10px] text-slate-400">Poin</span>' +
                            '</div>' +
                            '<button type="button" onclick="hapusSoalEdit(this)" class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer px-2 py-1 hover:bg-rose-50 rounded-lg transition">Hapus Soal</button>' +
                        '</div>' +
                    '</div>' +
                    `<textarea name="soal[${idx}][pertanyaan]" rows="3" required placeholder="Tulis pertanyaan esai. Siswa akan menjawab secara bebas..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20">${pertanyaanVal}</textarea>` +
                    '<p class="text-[10px] text-slate-400">Soal esai dinilai secara manual oleh guru pada lembar pengerjaan siswa.</p>';
            }

            container.appendChild(div);
            updateSoalCountEdit();
            div.scrollIntoView({ behavior: "smooth", block: "nearest" });
        }

        function buildPilihanEdit(idx, huruf, val, isKunci) {
            val = val || '';
            const valEscaped = val ? escapeHtml(val) : '';
            const activeBorderClass = isKunci ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200';
            const activeBtnClass = isKunci ? 'bg-emerald-600 text-white border-emerald-600' : 'border-slate-300 bg-white text-slate-700';

            return `<div class="p-2.5 border rounded-xl flex items-center gap-2.5 hover:border-slate-300 transition edit-kunci-opt ${activeBorderClass}" data-huruf="${huruf}">` +
                `<button type="button" onclick="setKunciEdit(this, ${idx}, '${huruf}')" class="edit-kunci-btn w-6 h-6 rounded-full border-2 flex items-center justify-center font-bold text-[10px] transition cursor-pointer ${activeBtnClass}">${huruf}</button>` +
                `<input type="text" name="soal[${idx}][pilihan_${huruf.toLowerCase()}]" value="${valEscaped}" required placeholder="Isi pilihan ${huruf}" class="flex-1 bg-transparent border-none focus:outline-none text-slate-700 text-xs" />` +
            '</div>';
        }

        function setKunciEdit(btn, idx, huruf) {
            const soalEl = btn.closest(".edit-soal-item");
            soalEl.querySelectorAll(".edit-kunci-opt").forEach(opt => {
                opt.classList.remove("border-emerald-400", "bg-emerald-50");
                opt.classList.add("border-slate-200");
                const b = opt.querySelector(".edit-kunci-btn");
                b.classList.remove("bg-emerald-600", "text-white", "border-emerald-600");
                b.classList.add("border-slate-300", "bg-white", "text-slate-700");
            });
            const activeOpt = soalEl.querySelector(`[data-huruf='${huruf}']`);
            if (activeOpt) {
                activeOpt.classList.add("border-emerald-400", "bg-emerald-50");
                activeOpt.classList.remove("border-slate-200");
            }
            btn.classList.add("bg-emerald-600", "text-white", "border-emerald-600");
            btn.classList.remove("border-slate-300", "bg-white", "text-slate-700");
            const hiddenKunci = document.getElementById(`edit-kunci-${idx}`);
            if (hiddenKunci) hiddenKunci.value = huruf;
        }

        function hapusSoalEdit(btn) {
            const item = btn.closest(".edit-soal-item");
            if (confirm("Hapus soal ini dari evaluasi?")) {
                item.remove();
                renumberSoalEdit();
                updateSoalCountEdit();
            }
        }

        function renumberSoalEdit() {
            const items = document.querySelectorAll(".edit-soal-item");
            items.forEach((item, i) => {
                const badge = item.querySelector(".edit-soal-nomor");
                if (badge) badge.textContent = i + 1;
            });
        }

        // Close on backdrop click
        document.getElementById("modal-edit-kuis").addEventListener("click", function(e) {
            if (e.target === this) closeModalEditKuis();
        });
        document.getElementById("modal-detail-siswa").addEventListener("click", function(e) {
            if (e.target === this) closeModalDetailSiswa();
        });
        document.getElementById("modal-buat-kuis").addEventListener("click", function(e) {
            if (e.target === this) closeModalBuatKuis();
        });
        document.getElementById("modal-ubah-token").addEventListener("click", function(e) {
            if (e.target === this) closeModalUbahToken();
        });
        document.getElementById("modal-ubah-kkm").addEventListener("click", function(e) {
            if (e.target === this) closeModalUbahKkm();
        });
        document.getElementById("modal-atur-anti-contek").addEventListener("click", function(e) {
            if (e.target === this) closeModalAturAntiContek();
        });
        document.getElementById("modal-atur-jadwal").addEventListener("click", function(e) {
            if (e.target === this) closeModalAturJadwal();
        });

        // Close active modal on Escape key
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                closeModalEditKuis();
                closeModalAturJadwal();
                closeModalAturAntiContek();
                closeModalUbahKkm();
                closeModalUbahToken();
                closeModalDetailSiswa();
                closeModalBuatKuis();
            }
        });
    </script>
</body>
</html>
