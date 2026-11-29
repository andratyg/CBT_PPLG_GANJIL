<!DOCTYPE html>
<html lang="id" data-world="guru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Latihan &amp; Tugas — Aksara Wikrama SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }
        /* Scrollbar khusus untuk container kartu tugas agar rapi dan tidak mengganggu */
        .tugas-scroll-container::-webkit-scrollbar {
            height: 6px;
        }
        .tugas-scroll-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 9999px;
        }
        .tugas-scroll-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .tugas-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex overflow-x-hidden w-full max-w-full">

    <x-sidebar active="tugas" />

    <main class="lg:ml-64 flex-1 min-w-0 max-w-full overflow-x-hidden min-h-screen p-4 pt-20 sm:p-8 sm:pt-24 lg:p-10">
        <div class="max-w-7xl mx-auto w-full min-w-0">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Latihan &amp; Tugas</h1>
                    <p class="text-sm text-slate-500 mt-1">Buat penugasan, jelaskan instruksi, dan pantau pengumpulan siswa.</p>
                </div>
                <button type="button" onclick="openModalBuatTugas()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambahkan Tugas
                </button>
            </div>

            {{-- FLASH --}}
            @if(session('success'))
                <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 font-bold text-xs p-1">x</button>
                </div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="mb-6 px-4 py-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-sm">
                    <p class="font-bold mb-1">Periksa kembali formulir:</p>
                    <ul class="list-disc list-inside text-xs space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- TUGAS CARDS (Maksimal 4 kolom x 2 baris terlihat, jika lebih hanya area kartu yang bisa digeser) --}}
            @if($daftarTugas->isNotEmpty())
                <div class="mb-8 w-full max-w-full overflow-hidden">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-700">Daftar Penugasan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">{{ $daftarTugas->count() }} Tugas</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] text-slate-400 mr-1 hidden sm:inline">Geser horizontal untuk melihat tugas lain</span>
                            <button type="button" onclick="scrollTugas('left')" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition shadow-2xs cursor-pointer" title="Geser ke kiri">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                            </button>
                            <button type="button" onclick="scrollTugas('right')" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition shadow-2xs cursor-pointer" title="Geser ke kanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Scrollable Container (HANYA AREA INI YANG DAPAT DIGESER) --}}
                    <div id="tugasScrollWrapper"
                        class="w-full max-w-full overflow-x-auto pb-3 pt-1 tugas-scroll-container cursor-grab select-none"
                        style="-webkit-overflow-scrolling:touch; scroll-behavior: smooth;">
                        <div style="display:grid; grid-template-rows:repeat(2,minmax(0,1fr)); grid-auto-flow:column; grid-auto-columns:250px; gap:16px; width:max-content;">
                            @foreach($daftarTugas as $tugas)
                                @php
                                    $isSelected = ($selectedTugas && $selectedTugas->id === $tugas->id);
                                    $terlambat = $tugas->deadline && \Carbon\Carbon::parse($tugas->deadline)->isPast();
                                @endphp
                                <a href="{{ route('admin.tugas', ['tugas_id' => $tugas->id]) }}"
                                    class="task-card block p-5 rounded-2xl bg-white border transition shadow-xs hover:shadow-md cursor-pointer select-none {{ $isSelected ? 'border-2 border-blue-500 ring-2 ring-blue-500/10' : 'border-slate-200 hover:border-slate-300' }}">
                                    <div class="flex items-center justify-between mb-3">
                                        @if($isSelected)
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-600 border border-blue-200">Dipilih</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500">Tugas</span>
                                        @endif
                                        @if($terlambat)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600">Berakhir</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">Aktif</span>
                                        @endif
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 line-clamp-2 mb-2" style="min-height:2.5rem;">{{ $tugas->judul }}</h3>
                                    <p class="text-[11px] text-slate-400">
                                        Tenggat: {{ $tugas->deadline ? \Carbon\Carbon::parse($tugas->deadline)->translatedFormat('d M Y, H:i') : 'Tanpa Tenggat' }}
                                    </p>
                                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                        <span class="text-slate-500 font-semibold">{{ $tugas->pengumpulan_tugas_count }} dikumpul</span>
                                        <span class="text-blue-500 font-bold">Lihat &rarr;</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-12 shadow-xs text-center mb-8">
                    <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Belum Ada Tugas</h3>
                    <p class="text-sm text-slate-400 mb-5">Buat tugas pertama untuk siswa. Anda bisa menjelaskan cara pengerjaan secara detail.</p>
                    <button type="button" onclick="openModalBuatTugas()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                        + Tambahkan Tugas Pertama
                    </button>
                </div>
            @endif

            {{-- DETAIL TUGAS TERPILIH --}}
            @if($selectedTugas)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">

                    {{-- Detail Header: Judul + Instruksi --}}
                    <div class="p-6 border-b border-slate-100">
                        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                            {{-- Kiri: Info Tugas --}}
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-slate-900">{{ $selectedTugas->judul }}</h2>
                                        <p class="text-xs text-slate-500">
                                            Tenggat: {{ $selectedTugas->deadline ? \Carbon\Carbon::parse($selectedTugas->deadline)->translatedFormat('d F Y, H:i') : '—' }}
                                            &bull; {{ $pengumpulanMap->count() }} dari {{ $daftarSiswa->count() }} siswa mengumpulkan
                                        </p>
                                    </div>
                                </div>

                                {{-- Instruksi Tugas (utama) --}}
                                @if($selectedTugas->instruksi)
                                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-2xl">
                                        <div class="flex items-center gap-2 mb-2">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                            </svg>
                                            <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Instruksi Pengerjaan Tugas</span>
                                        </div>
                                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $selectedTugas->instruksi }}</p>
                                    </div>
                                @else
                                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                                        <p class="text-sm text-slate-400 italic">Belum ada instruksi pengerjaan yang ditambahkan untuk tugas ini.</p>
                                    </div>
                                @endif
                            </div>

                            {{-- Kanan: Action Buttons --}}
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" onclick="openModalEditTugas({{ $selectedTugas->id }}, @js($selectedTugas->judul), @js($selectedTugas->instruksi), '{{ $selectedTugas->deadline ? \Carbon\Carbon::parse($selectedTugas->deadline)->format('Y-m-d\TH:i') : '' }}')"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 text-xs font-semibold rounded-xl transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    Edit Tugas
                                </button>
                                <form action="{{ route('admin.tugas.destroy', $selectedTugas->id) }}" method="POST" onsubmit="return confirm('Hapus tugas \'{{ addslashes($selectedTugas->judul) }}\' beserta seluruh berkas pengumpulan siswa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        Hapus Tugas
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        @php
                            $totalSiswa = $daftarSiswa->count();
                            $totalKumpul = $pengumpulanMap->count();
                            $pct = $totalSiswa > 0 ? round(($totalKumpul / $totalSiswa) * 100) : 0;
                        @endphp
                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-slate-600">Progress Pengumpulan</span>
                                <span class="font-bold text-slate-800">{{ $totalKumpul }}/{{ $totalSiswa }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Filter & Pencarian Siswa --}}
                    @php
                        $jumlahDikumpulkan = $daftarSiswa->filter(function ($s) use ($pengumpulanMap) {
                            $p = $pengumpulanMap->get($s->id);
                            return $p && in_array($p->status, ['Sudah', 'Terlambat']);
                        })->count();
                        $jumlahPerluDinilai = $daftarSiswa->filter(function ($s) use ($pengumpulanMap) {
                            $p = $pengumpulanMap->get($s->id);
                            return $p && in_array($p->status, ['Sudah', 'Terlambat']) && $p->skor === null;
                        })->count();
                        $jumlahBelumKumpul = $daftarSiswa->count() - $jumlahDikumpulkan;
                    @endphp
                    <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2" id="filter-status-tabs">
                            <button type="button" onclick="setTugasFilter('semua', this)" data-filter="semua"
                                class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-2xs transition cursor-pointer">
                                Semua ({{ $daftarSiswa->count() }})
                            </button>
                            <button type="button" onclick="setTugasFilter('dikumpul', this)" data-filter="dikumpul"
                                class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                Dikumpulkan (<span id="count-dikumpul">{{ $jumlahDikumpulkan }}</span>)
                            </button>
                            <button type="button" onclick="setTugasFilter('perlu_dinilai', this)" data-filter="perlu_dinilai"
                                class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white border border-amber-200 text-amber-800 hover:bg-amber-50 transition cursor-pointer">
                                Perlu Dinilai (<span id="count-perlu-dinilai">{{ $jumlahPerluDinilai }}</span>)
                            </button>
                            <button type="button" onclick="setTugasFilter('belum', this)" data-filter="belum"
                                class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                Belum Kumpul ({{ $jumlahBelumKumpul }})
                            </button>
                        </div>
                        <div class="relative w-full lg:w-72">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input type="text" id="search-siswa-tugas" oninput="filterSiswaTugas()" placeholder="Cari nama, NIS, atau rombel..."
                                class="w-full pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                        </div>
                    </div>

                    {{-- Tabel Penilaian Siswa --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-6 w-12 text-center">No</th>
                                    <th class="py-3.5 px-6">Nama Siswa</th>
                                    <th class="py-3.5 px-6 text-center">Status</th>
                                    <th class="py-3.5 px-6">Waktu Kumpul</th>
                                    <th class="py-3.5 px-6 text-center w-40">Skor (0-100)</th>
                                    <th class="py-3.5 px-6 text-center">Simpan</th>
                                    <th class="py-3.5 px-6 text-center">Pemeriksaan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100" id="tbody-siswa-tugas">
                                @foreach($daftarSiswa as $idx => $siswa)
                                    @php
                                        $pengumpulan = $pengumpulanMap->get($siswa->id);
                                        $status = $pengumpulan->status ?? 'Belum';
                                        $isSubmitted = in_array($status, ['Sudah', 'Terlambat']);
                                        $skor = ($pengumpulan && $pengumpulan->skor !== null) ? $pengumpulan->skor : '';
                                        $catatan = $pengumpulan->catatan ?? '';
                                        $waktuKumpul = ($pengumpulan && $pengumpulan->waktu_kumpul)
                                            ? \Carbon\Carbon::parse($pengumpulan->waktu_kumpul)->translatedFormat('d M Y, H:i')
                                            : '-';
                                        $needsGrade = $isSubmitted && $skor === '';
                                    @endphp
                                    <tr id="row-siswa-{{ $siswa->id }}"
                                        data-submitted="{{ $isSubmitted ? '1' : '0' }}"
                                        data-graded="{{ $skor !== '' ? '1' : '0' }}"
                                        data-search="{{ mb_strtolower($siswa->nama . ' ' . ($siswa->nis ?? '') . ' ' . ($siswa->rombel ?? '')) }}"
                                        class="siswa-tugas-row hover:bg-slate-50/80 transition-colors {{ $needsGrade ? 'bg-amber-50/35' : '' }}">
                                        <td class="py-4 px-6 text-center text-slate-400 font-medium text-xs">{{ $idx + 1 }}</td>
                                        <td class="py-4 px-6">
                                            <p class="font-bold text-slate-900 text-sm">{{ $siswa->nama }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $siswa->nis ?? '-' }} &bull; {{ $siswa->rombel ?? '-' }}</p>
                                            <p id="catatan-preview-{{ $siswa->id }}" class="text-[11px] text-blue-700 mt-1 {{ empty($catatan) ? 'hidden' : '' }}">
                                                Catatan: <span class="catatan-text">{{ $catatan }}</span>
                                            </p>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="inline-flex flex-col items-center gap-1">
                                                @if($status === 'Sudah')
                                                    <span id="status-badge-{{ $siswa->id }}" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">Dikumpul</span>
                                                @elseif($status === 'Terlambat')
                                                    <span id="status-badge-{{ $siswa->id }}" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">Terlambat</span>
                                                @else
                                                    <span id="status-badge-{{ $siswa->id }}" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Belum</span>
                                                @endif

                                                @if($needsGrade)
                                                    <span id="badge-nilai-{{ $siswa->id }}" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                        Perlu Dinilai
                                                    </span>
                                                @elseif($skor !== '')
                                                    <span id="badge-nilai-{{ $siswa->id }}" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        Dinilai
                                                    </span>
                                                @else
                                                    <span id="badge-nilai-{{ $siswa->id }}" class="hidden"></span>
                                                @endif
                                            </div>
                                        </td>
                                        <td id="waktu-kumpul-{{ $siswa->id }}" class="py-4 px-6 text-xs text-slate-600 whitespace-nowrap">{{ $waktuKumpul }}</td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="inline-flex flex-col items-center gap-1">
                                                <input type="number"
                                                    id="skor-input-{{ $siswa->id }}"
                                                    min="0" max="100" step="1"
                                                    value="{{ $skor }}"
                                                    data-last-saved="{{ $skor }}"
                                                    placeholder="0-100"
                                                    aria-label="Skor nilai {{ $siswa->nama }}"
                                                    onkeydown="if(event.key === 'Enter'){ event.preventDefault(); simpanSkor({{ $selectedTugas->id }}, {{ $siswa->id }}, false); }"
                                                    onchange="simpanSkor({{ $selectedTugas->id }}, {{ $siswa->id }}, true)"
                                                    class="w-24 px-3 py-1.5 text-center text-sm font-semibold rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 bg-white text-slate-800" />
                                                <span id="skor-status-{{ $siswa->id }}" class="text-[10px] font-semibold text-emerald-700 hidden">Tersimpan</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <button type="button"
                                                onclick="simpanSkor({{ $selectedTugas->id }}, {{ $siswa->id }}, false)"
                                                id="btn-skor-{{ $siswa->id }}"
                                                class="px-4 py-2 text-xs font-semibold rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 transition cursor-pointer">
                                                Simpan
                                            </button>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="inline-flex items-center justify-center gap-2">
                                                <button type="button"
                                                    onclick="openModalPeriksaTugas({{ $selectedTugas->id }}, {{ $siswa->id }})"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold {{ $isSubmitted ? 'bg-slate-900 hover:bg-slate-800 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }} transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    Periksa
                                                </button>
                                                @if($isSubmitted && !empty($pengumpulan->path_file))
                                                    <a href="{{ asset('storage/' . $pengumpulan->path_file) }}" target="_blank"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-blue-200 bg-blue-50/70 hover:bg-blue-100 text-xs font-semibold text-blue-700 transition"
                                                        title="Buka berkas di tab baru">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                                                        Berkas
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="empty-filter-tugas" class="hidden py-10 px-6 text-center text-sm text-slate-500">
                            Tidak ada data siswa yang cocok dengan filter atau pencarian.
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </main>

    {{-- MODAL BUAT TUGAS --}}
    <div id="modal-buat-tugas" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-xl w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModalBuatTugas()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">x</button>

            <div class="flex items-center gap-3 mb-1">
                <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Buat Tugas Baru</h3>
                    <p class="text-xs text-slate-500">Buat penugasan dan jelaskan cara pengerjaannya untuk siswa</p>
                </div>
            </div>

            <form action="{{ route('admin.tugas.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                {{-- Judul --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Tugas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" required
                        placeholder="Contoh: Latihan Struktur Kontrol — IF dan SWITCH"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                {{-- Instruksi (the key field!) --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Instruksi &amp; Cara Pengerjaan <span class="text-rose-500">*</span>
                    </label>
                    <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-3 mb-2">
                        <p class="text-[11px] text-blue-600 font-semibold">Jelaskan kepada siswa:</p>
                        <ul class="text-[11px] text-blue-500 list-disc list-inside mt-1 space-y-0.5">
                            <li>Apa yang harus dikerjakan siswa?</li>
                            <li>Bagaimana cara mengerjakannya (langkah-langkah)?</li>
                            <li>Format atau ketentuan pengumpulan</li>
                            <li>Referensi atau sumber yang boleh digunakan</li>
                        </ul>
                    </div>
                    <textarea name="instruksi" rows="7" required
                        placeholder="Contoh:
Kerjakan latihan berikut ini secara mandiri:

1. Buat program sederhana menggunakan struktur kontrol IF-ELSE untuk menentukan nilai siswa (A/B/C/D/E berdasarkan nilai angka).

2. Buat juga program menggunakan SWITCH untuk menampilkan nama hari berdasarkan angka 1-7.

Ketentuan:
- Gunakan bahasa pemrograman PHP
- Simpan dalam file .php dan kumpulkan via sistem ini
- Deadline tepat waktu, keterlambatan akan mengurangi nilai

Sumber: Modul Pertemuan 3 yang sudah dibagikan."
                        class="w-full px-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 leading-relaxed"></textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Instruksi yang jelas membantu siswa mengerjakan tugas dengan benar.</p>
                </div>

                {{-- Deadline --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tenggat Waktu Pengumpulan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="deadline" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                    <p class="text-[10px] text-slate-400 mt-1">Siswa tidak dapat mengumpulkan setelah tenggat waktu ini.</p>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalBuatTugas()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-sm transition cursor-pointer">
                        Terbitkan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT TUGAS --}}
    <div id="modal-edit-tugas" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-xl w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModalEditTugas()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">x</button>

            <div class="flex items-center gap-3 mb-1">
                <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Edit Tugas</h3>
                    <p class="text-xs text-slate-500">Perbarui judul, instruksi pengerjaan, atau tenggat waktu tugas</p>
                </div>
            </div>

            <form id="form-edit-tugas" action="" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div>
                    <label for="edit_judul_input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Tugas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" id="edit_judul_input" required
                        placeholder="Contoh: Latihan Struktur Kontrol"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                {{-- Instruksi --}}
                <div>
                    <label for="edit_instruksi_input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Instruksi &amp; Cara Pengerjaan <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="instruksi" id="edit_instruksi_input" rows="7" required
                        class="w-full px-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 leading-relaxed"></textarea>
                </div>

                {{-- Deadline --}}
                <div>
                    <label for="edit_deadline_input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tenggat Waktu Pengumpulan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="deadline" id="edit_deadline_input" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalEditTugas()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-sm transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PERIKSA PENGUMPULAN & PENILAIAN SISWA --}}
    <div id="modal-periksa-tugas" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModalPeriksaTugas()" aria-label="Tutup modal periksa tugas"
                class="absolute top-5 right-5 w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-3 mb-4 pr-10">
                <div class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center font-bold text-xs shrink-0" id="periksa-inisial">
                    SW
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900" id="periksa-nama-siswa">Memuat data siswa...</h3>
                    <p class="text-xs text-slate-500" id="periksa-meta-siswa">NIS: - &bull; Rombel: -</p>
                </div>
            </div>

            <div id="periksa-loading" class="py-10 text-center text-sm text-slate-500">
                Memuat detail pengumpulan tugas...
            </div>

            <form id="form-periksa-tugas" onsubmit="submitModalPeriksaTugas(event)" class="hidden space-y-5">
                <input type="hidden" id="periksa-tugas-id" value="">
                <input type="hidden" id="periksa-siswa-id" value="">

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="text-slate-500 font-medium">Status Pengumpulan:</span>
                            <span id="periksa-status-badge" class="ml-1.5 inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700">-</span>
                        </div>
                        <span class="text-slate-600 font-medium" id="periksa-waktu-kumpul">-</span>
                    </div>

                    <div id="periksa-berkas-card" class="hidden pt-3 border-t border-slate-200/80 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white p-3 rounded-xl border border-slate-200">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                                <span id="periksa-file-name" class="text-xs font-semibold text-slate-800 truncate">berkas.pdf</span>
                            </div>
                            <a id="periksa-file-link" href="#" target="_blank"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shrink-0">
                                Buka / Unduh Berkas
                            </a>
                        </div>
                        <div id="periksa-preview-wrap" class="hidden">
                            <iframe id="periksa-preview-frame" src="" class="hidden w-full h-72 rounded-xl border border-slate-200 bg-white"></iframe>
                            <img id="periksa-preview-img" src="" alt="Pratinjau berkas tugas siswa" class="hidden max-h-72 mx-auto rounded-xl border border-slate-200 bg-white object-contain" />
                        </div>
                    </div>

                    <div id="periksa-no-berkas" class="hidden pt-2 border-t border-slate-200/80 text-xs text-slate-500">
                        Siswa belum mengunggah berkas tugas. Guru tetap dapat memberikan nilai secara langsung jika penilaian dilakukan luring/praktik.
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="periksa-skor-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Skor Nilai (0-100) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" id="periksa-skor-input" min="0" max="100" step="1" required placeholder="0 - 100"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-base font-bold text-slate-900 text-center focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="periksa-catatan-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan / Feedback Guru (Opsional)
                        </label>
                        <textarea id="periksa-catatan-input" rows="3" maxlength="1000"
                            placeholder="Tulis apresiasi atau masukan untuk siswa..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500"></textarea>
                    </div>
                </div>

                <div class="pt-4 flex flex-col-reverse sm:flex-row justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModalPeriksaTugas()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                    <button type="submit" id="btn-submit-periksa"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Nilai &amp; Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TOAST NOTIFIKASI --}}
    <div id="tugas-toast" role="status" aria-live="polite"
        class="hidden fixed bottom-6 right-6 z-50 px-4 py-3 rounded-2xl bg-slate-900 text-white text-xs sm:text-sm font-semibold shadow-lg flex items-center gap-2.5">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="tugas-toast-text">Nilai berhasil disimpan.</span>
    </div>

    <script>
        var currentTugasFilter = 'semua';

        function openModalBuatTugas() {
            document.getElementById('modal-buat-tugas').classList.remove('hidden');
        }
        function closeModalBuatTugas() {
            document.getElementById('modal-buat-tugas').classList.add('hidden');
        }

        function openModalEditTugas(tugasId, judul, instruksi, deadline) {
            document.getElementById('form-edit-tugas').action = '/admin/tugas/' + tugasId;
            document.getElementById('edit_judul_input').value = judul || '';
            document.getElementById('edit_instruksi_input').value = instruksi || '';
            document.getElementById('edit_deadline_input').value = deadline || '';
            document.getElementById('modal-edit-tugas').classList.remove('hidden');
        }
        function closeModalEditTugas() {
            document.getElementById('modal-edit-tugas').classList.add('hidden');
        }

        function closeModalPeriksaTugas() {
            document.getElementById('modal-periksa-tugas').classList.add('hidden');
            var frame = document.getElementById('periksa-preview-frame');
            var img = document.getElementById('periksa-preview-img');
            if (frame) frame.src = '';
            if (img) img.src = '';
        }

        function getTugasCsrfToken() {
            var meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
        }

        var toastTimer = null;
        function showTugasToast(msg, isError) {
            var el = document.getElementById('tugas-toast');
            var txt = document.getElementById('tugas-toast-text');
            if (!el || !txt) return;
            txt.textContent = msg;
            el.classList.remove('hidden', 'bg-slate-900', 'bg-rose-700');
            el.classList.add(isError ? 'bg-rose-700' : 'bg-slate-900');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(function() {
                el.classList.add('hidden');
            }, 3000);
        }

        function setTugasFilter(filter, btnEl) {
            currentTugasFilter = filter;
            document.querySelectorAll('.tugas-filter-btn').forEach(function(b) {
                b.classList.remove('bg-blue-600', 'text-white', 'font-bold', 'shadow-2xs');
                b.classList.add('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            });
            if (btnEl) {
                btnEl.classList.remove('bg-white', 'text-slate-600', 'text-amber-800', 'border', 'border-slate-200', 'border-amber-200', 'font-semibold');
                btnEl.classList.add('bg-blue-600', 'text-white', 'font-bold', 'shadow-2xs');
            }
            filterSiswaTugas();
        }

        function filterSiswaTugas() {
            var qInput = document.getElementById('search-siswa-tugas');
            var q = qInput ? qInput.value.trim().toLowerCase() : '';
            var rows = document.querySelectorAll('.siswa-tugas-row');
            var visibleCount = 0;

            rows.forEach(function(row) {
                var isSubmitted = row.getAttribute('data-submitted') === '1';
                var isGraded = row.getAttribute('data-graded') === '1';
                var searchHay = row.getAttribute('data-search') || '';

                var matchFilter = true;
                if (currentTugasFilter === 'dikumpul') {
                    matchFilter = isSubmitted;
                } else if (currentTugasFilter === 'perlu_dinilai') {
                    matchFilter = isSubmitted && !isGraded;
                } else if (currentTugasFilter === 'belum') {
                    matchFilter = !isSubmitted;
                }

                var matchQuery = !q || searchHay.indexOf(q) !== -1;
                if (matchFilter && matchQuery) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            var emptyEl = document.getElementById('empty-filter-tugas');
            if (emptyEl) {
                emptyEl.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
            }
        }

        function syncRowAfterGrade(siswaId, skorInt, catatan, statusStr) {
            var input = document.getElementById('skor-input-' + siswaId);
            var row = document.getElementById('row-siswa-' + siswaId);
            var badgeNilai = document.getElementById('badge-nilai-' + siswaId);
            var statusBadge = document.getElementById('status-badge-' + siswaId);
            var catatanPreview = document.getElementById('catatan-preview-' + siswaId);

            if (input) {
                input.value = skorInt;
                input.setAttribute('data-last-saved', String(skorInt));
            }
            if (row) {
                row.setAttribute('data-submitted', '1');
                row.setAttribute('data-graded', '1');
                row.classList.remove('bg-amber-50/35');
            }
            if (statusBadge && statusBadge.textContent.trim() === 'Belum') {
                statusBadge.textContent = statusStr === 'Terlambat' ? 'Terlambat' : 'Dikumpul';
                statusBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200';
            }
            if (badgeNilai) {
                badgeNilai.textContent = 'Dinilai';
                badgeNilai.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
            }
            if (catatanPreview && typeof catatan === 'string') {
                var textSpan = catatanPreview.querySelector('.catatan-text');
                if (catatan.trim() !== '') {
                    if (textSpan) textSpan.textContent = catatan.trim();
                    catatanPreview.classList.remove('hidden');
                } else {
                    if (textSpan) textSpan.textContent = '';
                    catatanPreview.classList.add('hidden');
                }
            }

            // Perbarui hitungan filter tab secara real-time
            var rows = document.querySelectorAll('.siswa-tugas-row');
            var countDikumpul = 0;
            var countPerluDinilai = 0;
            rows.forEach(function(r) {
                var sub = r.getAttribute('data-submitted') === '1';
                var grd = r.getAttribute('data-graded') === '1';
                if (sub) countDikumpul++;
                if (sub && !grd) countPerluDinilai++;
            });
            var elDikumpul = document.getElementById('count-dikumpul');
            var elPerlu = document.getElementById('count-perlu-dinilai');
            if (elDikumpul) elDikumpul.textContent = countDikumpul;
            if (elPerlu) elPerlu.textContent = countPerluDinilai;
        }

        function simpanSkor(tugasId, siswaId, isAutoSave) {
            var input = document.getElementById('skor-input-' + siswaId);
            var btn = document.getElementById('btn-skor-' + siswaId);
            var statusEl = document.getElementById('skor-status-' + siswaId);
            if (!input) return;

            var rawVal = input.value.trim();
            if (rawVal === '') {
                if (!isAutoSave) {
                    alert('Masukkan skor yang valid (0-100)!');
                }
                return;
            }

            var skorNum = Number(rawVal);
            if (isNaN(skorNum) || skorNum < 0 || skorNum > 100) {
                alert('Masukkan skor yang valid antara 0 sampai 100!');
                return;
            }

            var skorInt = Math.round(skorNum);
            if (isAutoSave && String(skorInt) === input.getAttribute('data-last-saved')) {
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }

            fetch('/admin/tugas/nilai/' + tugasId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getTugasCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _token: getTugasCsrfToken(),
                    siswa_id: siswaId,
                    skor: skorInt
                })
            })
            .then(function(res) {
                return res.text().then(function(text) {
                    var parsed = {};
                    try { parsed = JSON.parse(text); } catch (e) {}
                    return { ok: res.ok, status: res.status, data: parsed };
                });
            })
            .then(function(result) {
                if (result.ok && result.data && result.data.success) {
                    syncRowAfterGrade(siswaId, skorInt, null, result.data.data ? result.data.data.status : 'Sudah');
                    if (statusEl) {
                        statusEl.classList.remove('hidden');
                        setTimeout(function() { statusEl.classList.add('hidden'); }, 2500);
                    }
                    if (btn) {
                        btn.textContent = 'Tersimpan';
                        btn.className = 'px-4 py-2 text-xs font-bold rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-200 transition cursor-pointer';
                        setTimeout(function() {
                            btn.disabled = false;
                            btn.textContent = 'Simpan';
                            btn.className = 'px-4 py-2 text-xs font-semibold rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 transition cursor-pointer';
                        }, 2000);
                    }
                    showTugasToast('Nilai ' + skorInt + ' berhasil disimpan.');
                } else {
                    var errMsg = (result.data && result.data.message) ? result.data.message : ('Gagal menyimpan nilai (HTTP ' + result.status + ').');
                    alert(errMsg);
                    showTugasToast(errMsg, true);
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Simpan';
                    }
                }
            })
            .catch(function() {
                alert('Terjadi kesalahan koneksi saat menyimpan skor.');
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Simpan';
                }
            });
        }

        function openModalPeriksaTugas(tugasId, siswaId) {
            var modal = document.getElementById('modal-periksa-tugas');
            var loading = document.getElementById('periksa-loading');
            var form = document.getElementById('form-periksa-tugas');

            loading.classList.remove('hidden');
            form.classList.add('hidden');
            modal.classList.remove('hidden');

            fetch('/admin/tugas/' + tugasId + '/siswa/' + siswaId + '/detail', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (!data.success) {
                    alert(data.message || 'Gagal memuat detail tugas siswa.');
                    closeModalPeriksaTugas();
                    return;
                }

                var s = data.siswa;
                var p = data.pengumpulan;

                document.getElementById('periksa-tugas-id').value = tugasId;
                document.getElementById('periksa-siswa-id').value = siswaId;
                document.getElementById('periksa-inisial').textContent = (s.nama || 'SW').substring(0, 2).toUpperCase();
                document.getElementById('periksa-nama-siswa').textContent = s.nama || '-';
                document.getElementById('periksa-meta-siswa').textContent = 'NIS: ' + (s.nis || '-') + ' • ' + (s.rombel || '-');

                var statusBadge = document.getElementById('periksa-status-badge');
                var waktuEl = document.getElementById('periksa-waktu-kumpul');
                var berkasCard = document.getElementById('periksa-berkas-card');
                var noBerkas = document.getElementById('periksa-no-berkas');
                var previewWrap = document.getElementById('periksa-preview-wrap');
                var previewFrame = document.getElementById('periksa-preview-frame');
                var previewImg = document.getElementById('periksa-preview-img');

                previewWrap.classList.add('hidden');
                previewFrame.classList.add('hidden');
                previewImg.classList.add('hidden');
                previewFrame.src = '';
                previewImg.src = '';

                if (p && (p.status === 'Sudah' || p.status === 'Terlambat')) {
                    statusBadge.textContent = p.status === 'Terlambat' ? 'Terlambat' : 'Sudah Dikumpul';
                    statusBadge.className = p.status === 'Terlambat'
                        ? 'ml-1.5 inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200'
                        : 'ml-1.5 inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
                    waktuEl.textContent = p.waktu_kumpul ? ('Dikumpul: ' + p.waktu_kumpul) : '';
                } else {
                    statusBadge.textContent = 'Belum Mengumpulkan';
                    statusBadge.className = 'ml-1.5 inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700';
                    waktuEl.textContent = '-';
                }

                if (p && p.file_url) {
                    berkasCard.classList.remove('hidden');
                    noBerkas.classList.add('hidden');
                    document.getElementById('periksa-file-name').textContent = p.file_name || 'berkas-tugas';
                    document.getElementById('periksa-file-link').href = p.file_url;

                    var lowerUrl = p.file_url.toLowerCase();
                    if (lowerUrl.endsWith('.pdf')) {
                        previewWrap.classList.remove('hidden');
                        previewFrame.src = p.file_url;
                        previewFrame.classList.remove('hidden');
                    } else if (/\.(png|jpe?g|gif|webp)$/.test(lowerUrl)) {
                        previewWrap.classList.remove('hidden');
                        previewImg.src = p.file_url;
                        previewImg.classList.remove('hidden');
                    }
                } else {
                    berkasCard.classList.add('hidden');
                    noBerkas.classList.remove('hidden');
                }

                document.getElementById('periksa-skor-input').value = (p && p.skor !== null && p.skor !== undefined) ? p.skor : '';
                document.getElementById('periksa-catatan-input').value = (p && p.catatan) ? p.catatan : '';

                loading.classList.add('hidden');
                form.classList.remove('hidden');
                document.getElementById('periksa-skor-input').focus();
            })
            .catch(function() {
                alert('Terjadi kesalahan saat mengambil detail tugas siswa.');
                closeModalPeriksaTugas();
            });
        }

        function submitModalPeriksaTugas(e) {
            e.preventDefault();
            var tugasId = document.getElementById('periksa-tugas-id').value;
            var siswaId = document.getElementById('periksa-siswa-id').value;
            var skorRaw = document.getElementById('periksa-skor-input').value.trim();
            var catatan = document.getElementById('periksa-catatan-input').value;
            var btn = document.getElementById('btn-submit-periksa');

            var skorNum = Number(skorRaw);
            if (skorRaw === '' || isNaN(skorNum) || skorNum < 0 || skorNum > 100) {
                alert('Skor harus berupa angka antara 0 sampai 100!');
                return;
            }
            var skorInt = Math.round(skorNum);

            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            fetch('/admin/tugas/nilai/' + tugasId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getTugasCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _token: getTugasCsrfToken(),
                    siswa_id: siswaId,
                    skor: skorInt,
                    catatan: catatan
                })
            })
            .then(function(res) {
                return res.text().then(function(text) {
                    var parsed = {};
                    try { parsed = JSON.parse(text); } catch (e) {}
                    return { ok: res.ok, status: res.status, data: parsed };
                });
            })
            .then(function(result) {
                btn.disabled = false;
                btn.textContent = 'Simpan Nilai & Catatan';
                if (result.ok && result.data && result.data.success) {
                    syncRowAfterGrade(siswaId, skorInt, catatan, result.data.data ? result.data.data.status : 'Sudah');
                    closeModalPeriksaTugas();
                    showTugasToast('Nilai & catatan siswa berhasil disimpan.');
                } else {
                    alert((result.data && result.data.message) ? result.data.message : ('Gagal menyimpan penilaian (HTTP ' + result.status + ').'));
                }
            })
            .catch(function() {
                btn.disabled = false;
                btn.textContent = 'Simpan Nilai & Catatan';
                alert('Terjadi kesalahan koneksi server.');
            });
        }

        document.getElementById('modal-buat-tugas').addEventListener('click', function(e) {
            if (e.target === this) closeModalBuatTugas();
        });
        document.getElementById('modal-edit-tugas').addEventListener('click', function(e) {
            if (e.target === this) closeModalEditTugas();
        });
        document.getElementById('modal-periksa-tugas').addEventListener('click', function(e) {
            if (e.target === this) closeModalPeriksaTugas();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModalBuatTugas();
                closeModalEditTugas();
                closeModalPeriksaTugas();
            }
        });

        // Auto buka modal jika ada error validasi
        @if(isset($errors) && $errors->any())
            openModalBuatTugas();
        @endif

        // Navigasi Geser Tugas (Tombol Panah Kiri / Kanan)
        function scrollTugas(direction) {
            var wrapper = document.getElementById('tugasScrollWrapper');
            if (!wrapper) return;
            var scrollDistance = 270 * 2; // geser sejauh 2 kolom kartu
            wrapper.scrollBy({
                left: direction === 'left' ? -scrollDistance : scrollDistance,
                behavior: 'smooth'
            });
        }

        // Drag to scroll dengan mouse & wheel horizontal support
        (function() {
            var slider = document.getElementById('tugasScrollWrapper');
            if (!slider) return;

            var isDown = false;
            var startX = 0;
            var scrollLeft = 0;
            var moved = 0;

            slider.addEventListener('mousedown', function(e) {
                isDown = true;
                moved = 0;
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
                slider.style.cursor = 'grabbing';
            });

            slider.addEventListener('mouseleave', function() {
                isDown = false;
                slider.style.cursor = 'grab';
            });

            window.addEventListener('mouseup', function() {
                if (isDown) {
                    isDown = false;
                    slider.style.cursor = 'grab';
                }
            });

            slider.addEventListener('mousemove', function(e) {
                if (!isDown) return;
                e.preventDefault();
                var x = e.pageX - slider.offsetLeft;
                var walk = (x - startX);
                moved += Math.abs(walk);
                slider.scrollLeft = scrollLeft - walk;
            });

            // Cegah klik tautan jika pengguna sedang menggeser (drag)
            slider.addEventListener('click', function(e) {
                if (moved > 6) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);

            // Dukungan mouse wheel untuk geser horizontal pada area tugas
            slider.addEventListener('wheel', function(e) {
                if (e.deltaY !== 0 && !e.shiftKey) {
                    if (slider.scrollWidth > slider.clientWidth) {
                        e.preventDefault();
                        slider.scrollLeft += e.deltaY;
                    }
                }
            }, { passive: false });
        })();
    </script>
</body>
</html>
