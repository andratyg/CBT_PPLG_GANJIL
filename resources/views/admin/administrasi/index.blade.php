<!DOCTYPE html>
<html lang="id" data-world="guru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrasi &amp; Nilai Siswa — Aksara Wikrama SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- jQuery & DataTables CSS & JS CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <style>
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }

        /* Custom Tailwind Styling for DataTables */
        .dataTables_wrapper {
            padding: 1.25rem;
        }
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
            padding: 0.5rem 0.875rem;
            background-color: #F8FAFC;
            font-size: 0.8125rem;
            color: #1E293B;
            outline: none;
            transition: all 0.2s;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            background-color: #FFFFFF;
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            color: #64748B;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #E2E8F0;
            border-radius: 0.625rem;
            padding: 0.35rem 1.75rem 0.35rem 0.75rem;
            background-color: #F8FAFC;
            font-size: 0.8125rem;
            color: #334155;
            outline: none;
            cursor: pointer;
        }
        .dataTables_wrapper .dataTables_info {
            padding-top: 1.25rem;
            font-size: 0.8125rem;
            color: #64748B;
        }
        .dataTables_wrapper .dataTables_paginate {
            padding-top: 1rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.625rem !important;
            padding: 0.35rem 0.75rem !important;
            border: 1px solid #E2E8F0 !important;
            background: #FFFFFF !important;
            color: #475569 !important;
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            margin: 0 2px !important;
            transition: all 0.15s ease !important;
            cursor: pointer !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #F1F5F9 !important;
            color: #1E293B !important;
            border-color: #CBD5E1 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #2563EB !important;
            color: #FFFFFF !important;
            border-color: #2563EB !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
            background: #F8FAFC !important;
            border-color: #E2E8F0 !important;
        }
        table.dataTable thead th {
            border-bottom: 1px solid #E2E8F0 !important;
            padding: 0.875rem 1.5rem !important;
            font-size: 0.6875rem !important;
            font-weight: 700 !important;
            color: #64748B !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            background-color: #F8FAFC !important;
        }
        table.dataTable tbody td {
            border-top: 1px solid #F1F5F9 !important;
            padding: 0.875rem 1.5rem !important;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #E2E8F0 !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex overflow-x-hidden w-full max-w-full">

    <!-- LEFT SIDEBAR -->
    <x-sidebar active="administrasi" />

    <!-- MAIN CONTENT AREA -->
    <main class="lg:ml-64 flex-1 min-w-0 max-w-full overflow-x-hidden min-h-screen p-4 pt-20 sm:p-8 sm:pt-24 lg:p-10">
        <div class="max-w-7xl mx-auto w-full min-w-0">

            <!-- TOP HEADER WITH TABS & ACTION -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Administrasi &amp; Data</h1>
                    <p class="text-sm text-slate-500 mt-1">Pusat kendali data siswa, jurnal mengajar guru, poin keaktifan, dan buku rekap nilai lengkap.</p>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    @if($tab === 'jurnal')
                        <button type="button" onclick="openModalTambahJurnal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Jurnal</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- FLASH ALERTS -->
            @if(session('success'))
                <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200/80 rounded-2xl text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 p-1 rounded-lg hover:bg-emerald-100/50 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-6 px-4 py-3.5 bg-rose-50 border border-rose-200/80 rounded-2xl text-rose-800 text-sm shadow-xs">
                    <div class="flex items-center gap-2.5 mb-1.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span class="font-bold">Terjadi Kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 ml-7">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('import_warnings'))
                <div class="mb-6 px-4 py-3.5 bg-amber-50 border border-amber-200/80 rounded-2xl text-amber-900 text-sm shadow-xs">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span class="font-bold">Catatan Baris yang Dilewati Saat Import:</span>
                        </div>
                        <button type="button" onclick="this.closest('div.mb-6').remove()" class="text-amber-600 hover:text-amber-900 p-1 rounded-lg hover:bg-amber-100/60 transition cursor-pointer" aria-label="Tutup peringatan">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 ml-7">
                        @foreach (session('import_warnings') as $warn)
                            <li>{{ $warn }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- NAVIGATION TABS PILL (4 PILIHAN) -->
            <div class="flex items-center gap-2.5 mb-8 flex-wrap">
                <!-- 1. Data Siswa -->
                <a href="{{ route('admin.administrasi', ['tab' => 'siswa']) }}" 
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'siswa' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Data Siswa</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'siswa' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $totalSiswa ?? 0 }}</span>
                </a>

                <!-- 2. Jurnal Mengajar -->
                <a href="{{ route('admin.administrasi', ['tab' => 'jurnal']) }}" 
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'jurnal' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span>Jurnal Mengajar</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'jurnal' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $daftarJurnal->count() }}</span>
                </a>

                <!-- 3. Poin Keaktifan -->
                <a href="{{ route('admin.administrasi', ['tab' => 'keaktifan']) }}" 
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'keaktifan' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                    </svg>
                    <span>Poin Keaktifan</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'keaktifan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $daftarKeaktifan->count() }}</span>
                </a>

                <!-- 4. Rekap Nilai -->
                <a href="{{ route('admin.administrasi', ['tab' => 'nilai']) }}" 
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'nilai' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.143 2.143L15 7.5" />
                    </svg>
                    <span>Rekap Nilai</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'nilai' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $rekapBukuNilai->count() }}</span>
                </a>
            </div>

            <!-- ========================================================================= -->
            <!-- TAB 1: DATA SISWA (SERVER-SIDE YAJRA DATATABLES)                          -->
            <!-- ========================================================================= -->
            @if($tab === 'siswa')
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-6">
                    <!-- Table Actions Toolbar -->
                    <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                        <!-- Custom Rombel Filter -->
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Filter Rombel:</span>
                            <select id="filterRombel" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                                <option value="">Semua Rombel</option>
                                @foreach($daftarRombel as $r)
                                    <option value="{{ $r }}" {{ ($selectedRombel ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <button type="button" onclick="openModalImportSiswa()" class="px-4 py-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs sm:text-sm rounded-xl border border-emerald-200/90 transition flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span>Import Excel</span>
                            </button>

                            <button type="button" onclick="exportSiswaExcel()" class="px-4 py-2.5 bg-white hover:bg-emerald-50 text-emerald-700 font-semibold text-xs sm:text-sm rounded-xl border border-emerald-300 transition flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Export Excel</span>
                            </button>

                            <button type="button" onclick="openModalTambahRombel()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-xl border border-slate-200/80 transition flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Tambah Rombel</span>
                            </button>

                            <button type="button" onclick="openModalTambahSiswa()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Tambah Siswa Baru</span>
                            </button>
                        </div>
                    </div>

                    <!-- Siswa Table (DataTables Server-Side) -->
                    <div class="overflow-x-auto">
                        <table id="siswaTable" class="w-full text-left text-sm text-slate-600">
                            <thead>
                                <tr>
                                    <th class="w-20" title="Nomor urut otomatis sesuai abjad nama">No. Urut</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Rombel</th>
                                    <th>Rayon</th>
                                    <th title="Kode akses awal siswa adalah NIS">Kode Akses</th>
                                    <th class="text-right w-36">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- ========================================================================= -->
            <!-- TAB 2: JURNAL MENGAJAR (Sesuai Figma: Jurnal Mengajar — Daftar.png)        -->
            <!-- ========================================================================= -->
            @if($tab === 'jurnal')
                <div class="space-y-4">
                    @forelse($daftarJurnal as $jurnal)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:border-slate-300 transition">
                            <div class="flex items-center justify-between gap-4 mb-2">
                                <div class="flex items-center gap-2 text-xs font-bold text-blue-600 uppercase tracking-wider">
                                    <span>{{ $jurnal->tanggal ? \Carbon\Carbon::parse($jurnal->tanggal)->translatedFormat('d M Y') : '18 SEP 2024' }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-slate-500 font-semibold lowercase">Pertemuan ke-{{ $jurnal->pertemuan_ke }}</span>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if(!empty($jurnal->hambatan))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <span>Ada Hambatan</span>
                                        </span>
                                    @endif

                                    <button type="button" 
                                            onclick="editJurnal({{ $jurnal->pertemuan_id }}, '{{ addslashes($jurnal->topik) }}', '{{ addslashes($jurnal->uraian_kegiatan) }}', '{{ addslashes($jurnal->hambatan ?? '') }}')"
                                            class="text-slate-400 hover:text-slate-600 p-1" title="Edit Jurnal">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 mb-2">{{ $jurnal->topik }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $jurnal->uraian_kegiatan }}</p>

                            @if(!empty($jurnal->hambatan))
                                <div class="mt-3.5 p-3 rounded-xl bg-amber-50/60 border border-amber-200/60 text-xs text-amber-900">
                                    <span class="font-bold">Catatan Hambatan:</span> {{ $jurnal->hambatan }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400">
                            Belum ada catatan jurnal mengajar.
                        </div>
                    @endforelse
                </div>
            @endif

            <!-- ========================================================================= -->
            <!-- TAB 2: POIN KEAKTIFAN (Sesuai Figma: Poin Keaktifan — Daftar.png)          -->
            <!-- ========================================================================= -->
            @if($tab === 'keaktifan')
                <div>
                    <!-- Search Input -->
                    <div class="relative max-w-md mb-6">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <form method="GET" action="{{ route('admin.administrasi') }}">
                            <input type="hidden" name="tab" value="keaktifan" />
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama siswa..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20" onchange="this.form.submit()" />
                        </form>
                    </div>

                    <!-- Leaderboard Table -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-4 px-6 w-24">Urutan</th>
                                    <th class="py-4 px-6">Nama Siswa</th>
                                    <th class="py-4 px-6 text-center">Total Poin</th>
                                    <th class="py-4 px-6 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($daftarKeaktifan as $rank => $item)
                                    @php
                                        $poinVal = (int) $item->total_poin;
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors" id="row-keaktifan-{{ $item->id }}">
                                        <td class="py-4 px-6 font-bold text-slate-800">
                                            <div class="flex items-center gap-1.5">
                                                <span>{{ $rank + 1 }}</span>
                                                @if($rank === 0)
                                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 text-amber-600" title="Peringkat 1">
                                                        <svg class="w-3.5 h-3.5 fill-amber-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                    </span>
                                                @elseif($rank === 1)
                                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-slate-200 text-slate-600" title="Peringkat 2">
                                                        <svg class="w-3.5 h-3.5 fill-slate-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                    </span>
                                                @elseif($rank === 2)
                                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-orange-100 text-orange-700" title="Peringkat 3">
                                                        <svg class="w-3.5 h-3.5 fill-orange-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 font-bold text-slate-900">
                                            <div class="flex flex-col items-start">
                                                <button type="button" 
                                                        onclick="openModalRiwayatPoin({{ $item->id }})" 
                                                        class="text-left font-bold text-slate-900 hover:text-blue-600 hover:underline cursor-pointer inline-flex items-center gap-1.5 group transition-colors"
                                                        title="Klik untuk melihat histori & perolehan poin {{ $item->nama }}">
                                                    <span class="group-hover:text-blue-600">{{ $item->nama }}</span>
                                                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-blue-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </button>
                                                <span class="text-[11px] font-normal text-slate-400 mt-0.5">NIS: {{ $item->nis ?? '-' }} &bull; {{ $item->rombel ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <button type="button" 
                                                    onclick="openModalRiwayatPoin({{ $item->id }})" 
                                                    class="cursor-pointer transition hover:scale-105 inline-block" 
                                                    title="Klik untuk melihat histori perolehan poin {{ $item->nama }}">
                                                <span id="badge-total-poin-{{ $item->id }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $poinVal > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($poinVal < 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-600 border border-slate-200') }}">
                                                    {{ $poinVal > 0 ? '+' : '' }}{{ $poinVal }} Poin
                                                </span>
                                            </button>
                                        </td>
                                        <td class="py-4 px-6 text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                                <!-- Tombol Tambah Poin -->
                                                <button type="button" 
                                                        onclick="openModalPoin({{ $item->id }}, '{{ addslashes($item->nama) }}', 'tambah')"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold border border-emerald-200 transition cursor-pointer"
                                                        title="Beri Tambahan Poin (+)">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                                    <span>Tambah</span>
                                                </button>
                                                <!-- Tombol Kurangi Poin -->
                                                <button type="button" 
                                                        onclick="openModalPoin({{ $item->id }}, '{{ addslashes($item->nama) }}', 'kurang')"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200 transition cursor-pointer"
                                                        title="Kurangi Poin / Beri Pengurangan (-)">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                                                    <span>Kurangi</span>
                                                </button>
                                                <!-- Tombol Riwayat Poin -->
                                                <button type="button" 
                                                        onclick="openModalRiwayatPoin({{ $item->id }})"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer"
                                                        title="Lihat Log & Riwayat Poin Siswa">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span>Riwayat</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400">
                                            Data siswa tidak ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif($tab === 'nilai')
                <!-- ========================================================================= -->
                <!-- TAB 3: REKAP NILAI SISWA (BUKU NILAI / LEDGER EXCEL SPREADSHEET)          -->
                <!-- ========================================================================= -->
                <div class="space-y-6">
                    
                    <!-- Toolbar & Filters (Rombel / Rayon / Semua + Tambah Kolom) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-4">
                        <form method="GET" action="{{ route('admin.administrasi') }}" class="flex flex-wrap items-center gap-3 flex-1">
                            <input type="hidden" name="tab" value="nilai">
                            
                            <!-- Mode Filter: Semua / Per Rombel / Per Rayon -->
                            <div class="inline-flex p-1 bg-slate-100 rounded-xl text-xs font-bold text-slate-600">
                                <a href="{{ route('admin.administrasi', ['tab' => 'nilai', 'filter_type' => 'semua', 'q' => $search]) }}"
                                   class="px-3 py-1.5 rounded-lg transition {{ $filterType === 'semua' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'hover:text-slate-900' }}">
                                    Semua
                                </a>
                                <a href="{{ route('admin.administrasi', ['tab' => 'nilai', 'filter_type' => 'rombel', 'rombel' => $selectedRombel ?: ($daftarRombel->first() ?? ''), 'q' => $search]) }}"
                                   class="px-3 py-1.5 rounded-lg transition {{ $filterType === 'rombel' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'hover:text-slate-900' }}">
                                    Per Rombel
                                </a>
                                <a href="{{ route('admin.administrasi', ['tab' => 'nilai', 'filter_type' => 'rayon', 'rayon' => $selectedRayon ?: ($daftarRayon->first() ?? ''), 'q' => $search]) }}"
                                   class="px-3 py-1.5 rounded-lg transition {{ $filterType === 'rayon' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'hover:text-slate-900' }}">
                                    Per Rayon
                                </a>
                            </div>

                            <input type="hidden" name="filter_type" value="{{ $filterType }}">

                            <!-- Dropdown jika Mode Rombel -->
                            @if($filterType === 'rombel')
                                <div class="w-full sm:w-48">
                                    <select name="rombel" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                                        <option value="">-- Pilih Rombel --</option>
                                        @foreach($daftarRombel as $r)
                                            <option value="{{ $r }}" {{ $selectedRombel === $r ? 'selected' : '' }}>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @elseif($filterType === 'rayon')
                                <div class="w-full sm:w-48">
                                    <select name="rayon" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                                        <option value="">-- Pilih Rayon --</option>
                                        @foreach($daftarRayon as $ry)
                                            <option value="{{ $ry }}" {{ $selectedRayon === $ry ? 'selected' : '' }}>{{ $ry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Search Input -->
                            <div class="relative flex-1 min-w-[200px] max-w-sm">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg>
                                <input type="text" name="q" placeholder="Cari nama atau NIS..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-medium" />
                            </div>

                            @if(!empty($selectedRombel) || !empty($selectedRayon) || !empty($search) || $filterType !== 'semua')
                                <a href="{{ route('admin.administrasi', ['tab' => 'nilai', 'filter_type' => 'semua']) }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition text-center">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <!-- Action Buttons: Pengaturan Tabel & Bobot, + Tambah Kolom, & Unduh CSV -->
                        <div class="flex flex-wrap items-center gap-2 self-end xl:self-auto">
                            <button type="button" onclick="openModalPengaturanTabel()" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer" title="Pengaturan Nama Kolom, Header Tabel, dan Bobot Nilai">
                                <svg class="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Pengaturan Tabel &amp; Bobot</span>
                            </button>
                            <button type="button" onclick="openModalTambahKolom()" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                <svg class="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>+ Tambah Kolom</span>
                            </button>
                            <button type="button" onclick="openModalExportCsv()" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                <svg class="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Ekspor Nilai</span>
                            </button>
                        </div>
                    </div>

                    <!-- 4 Summary Stats Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-4 bg-white rounded-2xl border border-slate-200/90 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">TOTAL SISWA</span>
                            <span class="text-2xl font-black text-slate-800 mt-0.5 block">{{ $statNilai['total_siswa'] }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">Siswa terdaftar</span>
                        </div>
                        <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-200/80 shadow-2xs">
                            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">TUNTAS KKM (&ge; 75)</span>
                            <span class="text-2xl font-black text-emerald-700 mt-0.5 block">{{ $statNilai['tuntas'] }}</span>
                            <span class="text-[11px] text-emerald-600 font-medium">Siswa nilai tuntas</span>
                        </div>
                        <div class="p-4 bg-rose-50/60 rounded-2xl border border-rose-200/80 shadow-2xs">
                            <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">REMEDIAL (&lt; 75)</span>
                            <span class="text-2xl font-black text-rose-700 mt-0.5 block">{{ $statNilai['remedial'] }}</span>
                            <span class="text-[11px] text-rose-600 font-medium">Perlu bimbingan</span>
                        </div>
                        <div class="p-4 bg-blue-50/60 rounded-2xl border border-blue-200/80 shadow-2xs">
                            <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">RATA-RATA KELAS</span>
                            <span class="text-2xl font-black text-blue-700 mt-0.5 block">{{ number_format($statNilai['rata_kelas'], 1) }}</span>
                            <span class="text-[11px] text-blue-600 font-medium">Standar KKM: 75.0</span>
                        </div>
                    </div>

                    <!-- EXCEL SPREADSHEET TABLE -->
                    <div class="bg-white rounded-2xl border border-slate-300 shadow-sm overflow-hidden">
                        <div class="p-3 bg-slate-100 border-b border-slate-300 flex items-center justify-between text-xs text-slate-600 font-mono">
                            <div class="flex items-center gap-3 font-semibold">
                                <span class="px-2 py-0.5 bg-emerald-700 text-white rounded font-bold text-[11px]">XLS</span>
                                <span>BUKU_NILAI_{{ strtoupper(str_replace(' ', '_', $filterType === 'rombel' ? ($selectedRombel ?: 'ROMBEL') : ($filterType === 'rayon' ? ($selectedRayon ?: 'RAYON') : 'SEMUA_SISWA'))) }}.XLSX</span>
                            </div>
                            <span class="text-[11px] text-slate-500">KKM: 75.0 &bull; Bobot: {{ $pengaturanNilai->header_tugas }} {{ $pengaturanNilai->bobot_tugas }}% | {{ $pengaturanNilai->header_kuis }} {{ $pengaturanNilai->bobot_kuis }}%</span>
                        </div>

                        <div class="overflow-x-auto max-h-[68vh] overflow-y-auto">
                            <table id="tabel-buku-nilai-excel" class="w-full text-xs border-collapse border border-slate-300 font-sans">
                                
                                <!-- Multi-level Excel Header -->
                                <thead class="sticky top-0 z-20 bg-slate-200 text-slate-800 font-bold border-b-2 border-slate-400">
                                    <!-- Row 1: Group Headers -->
                                    <tr class="border-b border-slate-300 text-center uppercase tracking-wider text-[11px]">
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-12">NO</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-24">NIS</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 min-w-[170px] text-left">NAMA SISWA</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-24">ROMBEL</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-24">RAYON</th>
                                        
                                        <!-- Tugas Header Group -->
                                        <th colspan="{{ $daftarTugas->count() + 1 }}" class="p-2 border border-slate-300 bg-blue-100/90 text-blue-900">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <span>{{ $pengaturanNilai->header_tugas }} ({{ $pengaturanNilai->bobot_tugas }}%)</span>
                                                <button type="button" onclick="openModalPengaturanTabel('tugas')" class="p-0.5 hover:bg-blue-200/80 rounded text-blue-800 transition cursor-pointer" title="Edit Nama Header &amp; Bobot">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                </button>
                                            </div>
                                        </th>

                                        <!-- Kuis/Ujian Header Group -->
                                        <th colspan="{{ $daftarKuis->count() + 1 }}" class="p-2 border border-slate-300 bg-purple-100/90 text-purple-900">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <span>{{ $pengaturanNilai->header_kuis }} ({{ $pengaturanNilai->bobot_kuis }}%)</span>
                                                <button type="button" onclick="openModalPengaturanTabel('kuis')" class="p-0.5 hover:bg-purple-200/80 rounded text-purple-800 transition cursor-pointer" title="Edit Nama Header &amp; Bobot">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                </button>
                                            </div>
                                        </th>

                                        <!-- Kolom Penilaian Tambahan / Buku / Manual -->
                                        @if($daftarKolomKustom->isNotEmpty())
                                            <th colspan="{{ $daftarKolomKustom->count() }}" class="p-2 border border-slate-300 bg-amber-100/90 text-amber-900">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <span>{{ $pengaturanNilai->header_manual }}</span>
                                                    <button type="button" onclick="openModalPengaturanTabel('manual')" class="p-0.5 hover:bg-amber-200/80 rounded text-amber-900 transition cursor-pointer" title="Edit Nama Header Tabel">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                    </button>
                                                </div>
                                            </th>
                                        @endif

                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-20 text-center">NILAI AKHIR</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-slate-200 w-28 text-center">STATUS KKM</th>
                                        <th rowspan="2" class="p-2.5 border border-slate-300 bg-amber-100 text-amber-950 w-28 text-center">
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 fill-amber-600 text-amber-600" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                <span>POIN KEAKTIFAN</span>
                                            </div>
                                        </th>
                                    </tr>

                                    <!-- Row 2: Sub-column Headers -->
                                    <tr class="text-center text-[10px] text-slate-700">
                                        @php
                                            $aliasTugas = $pengaturanNilai->alias_tugas ?? [];
                                            $aliasKuis = $pengaturanNilai->alias_kuis ?? [];
                                        @endphp
                                        @foreach($daftarTugas as $idx => $t)
                                            @php
                                                $lblT = !empty($aliasTugas[$t->id]) ? $aliasTugas[$t->id] : ('T' . ($idx + 1));
                                            @endphp
                                            <th class="p-2 border border-slate-300 bg-blue-50/70 hover:bg-blue-100 transition cursor-help w-14" title="{{ $t->judul }} (Batas: {{ $t->deadline ?? '-' }})">
                                                <div class="flex items-center justify-center gap-0.5">
                                                    <span>{{ $lblT }}</span>
                                                    <button type="button" onclick="openModalPengaturanTabel('kolom-tugas')" class="p-0.5 text-slate-400 hover:text-blue-700 transition cursor-pointer" title="Ubah Nama Kolom Tugas">
                                                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                    </button>
                                                </div>
                                            </th>
                                        @endforeach
                                        <th class="p-2 border border-slate-300 bg-blue-200/80 text-blue-950 font-black w-16">
                                            RATA T
                                        </th>

                                        @foreach($daftarKuis as $idx => $k)
                                            @php
                                                $lblK = !empty($aliasKuis[$k->id]) ? $aliasKuis[$k->id] : (($k->tipe === 'ujian' ? 'U' : 'K') . ($idx + 1));
                                            @endphp
                                            <th class="p-2 border border-slate-300 bg-purple-50/70 hover:bg-purple-100 transition cursor-help w-14" title="{{ $k->judul }} (Tipe: {{ strtoupper($k->tipe ?? 'kuis') }}, KKM: {{ $k->kkm ?? 75 }})">
                                                <div class="flex items-center justify-center gap-0.5">
                                                    <span>{{ $lblK }}</span>
                                                    <button type="button" onclick="openModalPengaturanTabel('kolom-kuis')" class="p-0.5 text-slate-400 hover:text-purple-700 transition cursor-pointer" title="Ubah Nama Kolom Kuis/Evaluasi">
                                                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                    </button>
                                                </div>
                                            </th>
                                        @endforeach
                                        <th class="p-2 border border-slate-300 bg-purple-200/80 text-purple-950 font-black w-16">
                                            RATA E
                                        </th>

                                        @foreach($daftarKolomKustom as $kol)
                                            <th class="p-2 border border-slate-300 bg-amber-50/80 hover:bg-amber-100 transition min-w-[155px] text-center" title="{{ $kol->judul }} (KKM: {{ $kol->kkm }})">
                                                <div class="flex items-center justify-between gap-1 mb-1">
                                                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-amber-200/90 text-amber-950 uppercase tracking-tight">
                                                        {{ $kol->kategori }}
                                                    </span>
                                                    <div class="flex items-center gap-1">
                                                        <button type="button" onclick="openModalEditKolom({{ $kol->id }}, '{{ addslashes($kol->judul) }}', '{{ $kol->kategori }}', {{ $kol->kkm }}, '{{ $kol->tipe_tampilan }}')" class="p-1 hover:bg-white rounded text-slate-500 hover:text-slate-800 transition cursor-pointer" title="Edit Pengaturan Kolom">
                                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                        </button>
                                                        <form action="{{ route('admin.administrasi.kolom.destroy', $kol->id) }}" method="POST" onsubmit="return confirm('Hapus kolom \'{{ addslashes($kol->judul) }}\'? Seluruh nilai di kolom ini akan dihapus.')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1 hover:bg-rose-100 rounded text-rose-500 hover:text-rose-700 transition cursor-pointer" title="Hapus Kolom">
                                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                <div class="font-bold text-[11px] text-slate-800 line-clamp-1 leading-tight mb-1">{{ $kol->judul }}</div>
                                                @if($kol->tipe_tampilan === 'hanya_ceklis')
                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200" title="Murid hanya melihat simbol status">
                                                        <svg class="w-3 h-3 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        <span>Hanya Ceklis</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200" title="Murid melihat skor angka dan status">
                                                        <svg class="w-3 h-3 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span>Nilai &amp; Ceklis</span>
                                                    </span>
                                                @endif
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <!-- Excel Body -->
                                <tbody class="divide-y divide-slate-200">
                                    @forelse($rekapBukuNilai as $index => $item)
                                        @php
                                            $s = $item['siswa'];
                                            $tugasScores = $item['nilai_tugas'];
                                            $kuisScores = $item['nilai_kuis'];
                                            $rataT = $item['rata_tugas'];
                                            $rataK = $item['rata_kuis'];
                                            $finalScore = $item['nilai_akhir'];
                                            $status = $item['status'];
                                        @endphp
                                        <tr class="hover:bg-amber-50/40 transition font-mono">
                                            <!-- NO -->
                                            <td class="p-2 border border-slate-300 text-center font-bold text-slate-500 bg-slate-50/80">
                                                {{ $index + 1 }}
                                            </td>

                                            <!-- NIS -->
                                            <td class="p-2 border border-slate-300 text-center text-slate-600">
                                                {{ $s->nis ?? '-' }}
                                            </td>

                                            <!-- NAMA -->
                                            <td class="p-2 border border-slate-300 text-left font-sans font-bold text-slate-900 whitespace-nowrap">
                                                <button type="button" 
                                                        onclick="openModalRiwayatPoin({{ $s->id }})" 
                                                        class="hover:text-blue-600 hover:underline cursor-pointer text-left font-bold transition-colors inline-flex items-center gap-1.5 group" 
                                                        title="Klik untuk lihat riwayat poin {{ $s->nama }}">
                                                    <span class="group-hover:text-blue-600">{{ $s->nama }}</span>
                                                    <svg class="w-3 h-3 text-slate-400 group-hover:text-blue-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </button>
                                            </td>

                                            <!-- ROMBEL -->
                                            <td class="p-2 border border-slate-300 text-center font-sans text-xs text-slate-500 whitespace-nowrap">
                                                {{ $s->rombel ?? '-' }}
                                            </td>

                                            <!-- RAYON -->
                                            <td class="p-2 border border-slate-300 text-center font-sans text-xs text-slate-500 whitespace-nowrap">
                                                {{ $s->rayon ?? '-' }}
                                            </td>

                                            <!-- NILAI TUGAS -->
                                            @foreach($daftarTugas as $t)
                                                @php
                                                    $val = $tugasScores[$t->id] ?? null;
                                                @endphp
                                                <td class="p-2 border border-slate-300 text-center {{ $val !== null ? ($val >= 75 ? 'bg-emerald-50/70 text-emerald-800 font-bold' : 'bg-rose-50/70 text-rose-800 font-bold') : 'bg-slate-50/50 text-slate-300' }}">
                                                    {{ $val !== null ? $val : '-' }}
                                                </td>
                                            @endforeach

                                            <!-- RATA TUGAS -->
                                            <td class="p-2 border border-slate-300 text-center font-extrabold bg-blue-50/50 text-blue-900">
                                                {{ $rataT !== null ? number_format($rataT, 1) : '-' }}
                                            </td>

                                            <!-- NILAI KUIS & UJIAN -->
                                            @foreach($daftarKuis as $k)
                                                @php
                                                    $val = $kuisScores[$k->id] ?? null;
                                                    $kkmK = $k->kkm ?? 75;
                                                @endphp
                                                <td class="p-2 border border-slate-300 text-center {{ $val !== null ? ($val >= $kkmK ? 'bg-emerald-50/70 text-emerald-800 font-bold' : 'bg-rose-50/70 text-rose-800 font-bold') : 'bg-slate-50/50 text-slate-300' }}">
                                                    {{ $val !== null ? $val : '-' }}
                                                </td>
                                            @endforeach

                                            <!-- RATA EVALUASI -->
                                            <td class="p-2 border border-slate-300 text-center font-extrabold bg-purple-50/50 text-purple-900">
                                                {{ $rataK !== null ? number_format($rataK, 1) : '-' }}
                                            </td>

                                            <!-- PENILAIAN BUKU / MANUAL (KOLOM KUSTOM) -->
                                            @foreach($daftarKolomKustom as $kol)
                                                @php
                                                    $kData = $item['nilai_kolom'][$kol->id] ?? ['status' => 'silang', 'skor' => null];
                                                    $st = $kData['status'];
                                                    $sk = $kData['skor'];
                                                @endphp
                                                <td class="p-2 border border-slate-300 text-center bg-amber-50/20 cell-kolom-{{ $kol->id }}-{{ $s->id }}">
                                                    <div class="flex flex-col items-center gap-1.5">
                                                        <!-- Segmented Ceklis Buttons: Tuntas, KKM, Silang -->
                                                        <div class="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 shadow-2xs">
                                                            <button type="button"
                                                                    onclick="simpanNilaiKolom({{ $kol->id }}, {{ $s->id }}, 'ceklis')"
                                                                    id="btn-ceklis-{{ $kol->id }}-{{ $s->id }}"
                                                                    class="px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer {{ $st === 'ceklis' ? 'bg-emerald-600 text-white ring-1 ring-emerald-700' : 'text-slate-400 hover:text-emerald-700 hover:bg-emerald-50' }}"
                                                                    title="Ceklis: Tuntas">
                                                                <svg class="w-3.5 h-3.5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                            </button>
                                                            <button type="button"
                                                                    onclick="simpanNilaiKolom({{ $kol->id }}, {{ $s->id }}, 'kkm')"
                                                                    id="btn-kkm-{{ $kol->id }}-{{ $s->id }}"
                                                                    class="px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer {{ $st === 'kkm' ? 'bg-amber-500 text-white ring-1 ring-amber-600' : 'text-slate-400 hover:text-amber-700 hover:bg-amber-50' }}"
                                                                    title="KKM: Di Bawah KKM / Tanda Seru (!)">
                                                                !
                                                            </button>
                                                            <button type="button"
                                                                    onclick="simpanNilaiKolom({{ $kol->id }}, {{ $s->id }}, 'silang')"
                                                                    id="btn-silang-{{ $kol->id }}-{{ $s->id }}"
                                                                    class="px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer {{ $st === 'silang' ? 'bg-rose-600 text-white ring-1 ring-rose-700' : 'text-slate-400 hover:text-rose-700 hover:bg-rose-50' }}"
                                                                    title="Silang: Belum Selesai">
                                                                <svg class="w-3.5 h-3.5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>

                                                        <!-- Input Nilai Angka (Opsional) -->
                                                        <div class="flex items-center gap-1">
                                                            <input type="number"
                                                                   min="0"
                                                                   max="100"
                                                                   placeholder="Skor"
                                                                   value="{{ $sk !== null ? $sk : '' }}"
                                                                   id="skor-{{ $kol->id }}-{{ $s->id }}"
                                                                   data-current-status="{{ $st }}"
                                                                   onchange="simpanNilaiKolom({{ $kol->id }}, {{ $s->id }}, this.getAttribute('data-current-status'), this.value)"
                                                                   class="w-14 text-center px-1 py-0.5 rounded border border-slate-200 bg-white font-mono text-xs focus:ring-1 focus:ring-blue-500 focus:outline-none"
                                                                   title="Nilai angka opsional (bisa dikosongkan jika hanya ceklis)" />
                                                            <span id="save-icon-{{ $kol->id }}-{{ $s->id }}" class="text-[10px] text-emerald-600 font-bold opacity-0 transition-opacity">
                                                                <svg class="w-3 h-3 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endforeach

                                            <!-- NILAI AKHIR -->
                                            <td class="p-2 border border-slate-300 text-center text-sm font-black {{ $finalScore !== null ? ($finalScore >= 75 ? 'bg-emerald-100/90 text-emerald-900' : 'bg-rose-100/90 text-rose-900') : 'text-slate-300' }}">
                                                {{ $finalScore !== null ? number_format($finalScore, 1) : '-' }}
                                            </td>

                                            <!-- STATUS KKM -->
                                            <td class="p-2 border border-slate-300 text-center font-sans text-xs">
                                                @if($status === 'Tuntas')
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-bold text-[10px] bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                        <svg class="w-3 h-3 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        <span>TUNTAS</span>
                                                    </span>
                                                @elseif($status === 'Remedial')
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-bold text-[10px] bg-rose-100 text-rose-800 border border-rose-300">
                                                        <svg class="w-3 h-3 text-rose-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        <span>REMEDIAL</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-bold text-[10px] bg-amber-100 text-amber-900 border border-amber-300" title="{{ $item['tugas_belum'] }} tugas & {{ $item['kuis_belum'] }} kuis belum selesai">
                                                        <svg class="w-3.5 h-3.5 text-amber-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v9.5m0 4.5h.01"/></svg>
                                                        <span>BELUM LENGKAP</span>
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- POIN KEAKTIFAN (PALING UJUNG KANAN) -->
                                            <td class="p-2 border border-slate-300 text-center font-sans">
                                                <button type="button" 
                                                        onclick="openModalRiwayatPoin({{ $s->id }})" 
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-black bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 shadow-2xs transition cursor-pointer hover:scale-105" 
                                                        title="Klik untuk lihat riwayat poin {{ $s->nama }}">
                                                    <svg class="w-3.5 h-3.5 fill-amber-500 text-amber-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                    <span>{{ $item['poin_keaktifan'] ?? 0 }}</span>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ 8 + $daftarTugas->count() + $daftarKuis->count() + $daftarKolomKustom->count() }}" class="p-8 text-center text-slate-400 font-sans text-xs">
                                                Tidak ada data siswa ditemukan untuk kriteria filter ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                <!-- Excel Footer: Class Average -->
                                <tfoot class="sticky bottom-0 z-10 bg-slate-200 text-slate-900 font-black border-t-2 border-slate-400 text-center">
                                    <tr class="font-mono text-xs">
                                        <td colspan="5" class="p-2.5 border border-slate-300 text-right pr-4 uppercase tracking-wider font-bold">
                                            RATA-RATA KELAS (AVERAGE):
                                        </td>
                                        @foreach($daftarTugas as $t)
                                            <td class="p-2 border border-slate-300 bg-blue-100/70 text-blue-900">
                                                {{ $rataKolomTugas[$t->id] !== null ? number_format($rataKolomTugas[$t->id], 1) : '-' }}
                                            </td>
                                        @endforeach
                                        <td class="p-2 border border-slate-300 bg-blue-200 text-blue-950 font-extrabold">
                                            -
                                        </td>
                                        @foreach($daftarKuis as $k)
                                            <td class="p-2 border border-slate-300 bg-purple-100/70 text-purple-900">
                                                {{ $rataKolomKuis[$k->id] !== null ? number_format($rataKolomKuis[$k->id], 1) : '-' }}
                                            </td>
                                        @endforeach
                                        <td class="p-2 border border-slate-300 bg-purple-200 text-purple-950 font-extrabold">
                                            -
                                        </td>

                                        <!-- Rata-rata per kolom kustom -->
                                        @foreach($daftarKolomKustom as $kol)
                                            @php
                                                 $stat = $statKolomKustom[$kol->id] ?? null;
                                            @endphp
                                            <td class="p-2 border border-slate-300 bg-amber-100/70 text-amber-950 font-bold text-center text-[10px]">
                                                @if($stat)
                                                    <div>T: {{ $stat['ceklis'] }} | K: {{ $stat['kkm'] }} | B: {{ $stat['silang'] }}</div>
                                                    @if($stat['rata'] !== null)
                                                        <div class="text-[9px] text-slate-600 font-extrabold">Rata: {{ number_format($stat['rata'], 1) }}</div>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        @endforeach

                                        <td class="p-2 border border-slate-300 bg-amber-200 text-amber-950 text-sm font-black">
                                            {{ number_format($statNilai['rata_kelas'], 1) }}
                                        </td>
                                        <td class="p-2 border border-slate-300 text-slate-400 text-[11px] font-normal">
                                            -
                                        </td>
                                        <td class="p-2 border border-slate-300 bg-amber-100 text-amber-900 text-center text-xs font-black">
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 fill-amber-600 text-amber-600" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                <span>{{ $rekapBukuNilai->sum('poin_keaktifan') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Legend & Explanation -->
                    <div class="p-4 bg-white rounded-2xl border border-slate-200/90 text-xs text-slate-600 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4 flex-wrap">
                            <span class="font-bold text-slate-700">Keterangan Warna Sel:</span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-emerald-100 border border-emerald-400 inline-block"></span>
                                <span>Hijau: Tuntas KKM (&ge; 75)</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-rose-100 border border-rose-400 inline-block"></span>
                                <span>Merah: Di Bawah KKM / Remedial (&lt; 75)</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-slate-100 border border-slate-300 inline-block"></span>
                                <span>Strip (-): Belum Mengerjakan / Belum Dinilai</span>
                            </span>
                        </div>
                        <span class="text-slate-400 font-mono text-[11px]">Formula: Nilai Akhir = (Rata {{ $pengaturanNilai->header_tugas }} &times; {{ $pengaturanNilai->bobot_tugas }}%) + (Rata {{ $pengaturanNilai->header_kuis }} &times; {{ $pengaturanNilai->bobot_kuis }}%)</span>
                    </div>

                </div>
            @endif

        </div>
    </main>

    <!-- ========================================================================= -->
    <!-- MODAL: TAMBAH JURNAL (Sesuai Figma: Jurnal Mengajar — Tambah.png)          -->
    <!-- ========================================================================= -->
    <div id="modal-tambah-jurnal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModalTambahJurnal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-xl font-bold text-slate-900">Tambah Jurnal Mengajar</h3>

            <form action="{{ route('admin.administrasi.jurnal.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <!-- Pilih Pertemuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Pertemuan <span class="text-rose-500">*</span></label>
                    <select name="pertemuan_id" id="jurnal_pertemuan_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="" disabled selected>Pilih Sesi Pertemuan</option>
                        @foreach($daftarPertemuan as $p)
                            <option value="{{ $p->id }}">Pertemuan ke-{{ $p->pertemuan_ke }} ({{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') : 'Tanggal Umum' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Topik Bahasan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Topik Bahasan</label>
                    <input type="text" name="topik" id="jurnal_topik" required placeholder="Contoh: Manajemen User & Hak Akses" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <!-- Uraian Kegiatan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Uraian Kegiatan <span class="text-rose-500">*</span></label>
                    <textarea name="uraian_kegiatan" id="jurnal_uraian" rows="4" required placeholder="Ceritakan kegiatan pembelajaran hari ini, minimal 15 karakter" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                </div>

                <!-- Hambatan (opsional) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hambatan (opsional)</label>
                    <textarea name="hambatan" id="jurnal_hambatan" rows="3" placeholder="Kosongkan jika tidak ada hambatan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalTambahJurnal()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">Simpan Jurnal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: KELOLA POIN KEAKTIFAN (TAMBAH / KURANGI POIN SISWA)                -->
    <!-- ========================================================================= -->
    <div id="modal-tambah-poin" onclick="if(event.target === this) closeModalTambahPoin()" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 animate-modal-pop">
            <button type="button" onclick="closeModalTambahPoin()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-2 mb-1">
                <span id="badge-poin-mode" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    Tambah Poin
                </span>
                <span class="text-xs text-slate-400">&bull; Poin Keaktifan</span>
            </div>
            <h3 class="text-xl font-bold text-slate-900" id="modal-poin-title">Tambah Poin Keaktifan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Siswa: <span id="poin_nama_siswa" class="font-bold text-slate-800">Ahmad Fauzi</span></p>

            <form action="{{ route('admin.administrasi.keaktifan.store') }}" method="POST" class="mt-5 space-y-4" id="form-keaktifan">
                @csrf
                <input type="hidden" name="siswa_id" id="poin_siswa_id" />
                <input type="hidden" name="tipe_aksi" id="poin_tipe_aksi" value="tambah" />

                <!-- Pilihan Tipe Aksi: Tambah (+) vs Kurangi (-) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">JENIS AKSI POIN</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" 
                                onclick="setPoinMode('tambah')" 
                                id="btn-mode-tambah"
                                class="p-3 rounded-xl border-2 border-emerald-500 bg-emerald-50/50 text-emerald-800 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah (+)</span>
                        </button>
                        <button type="button" 
                                onclick="setPoinMode('kurang')" 
                                id="btn-mode-kurang"
                                class="p-3 rounded-xl border-2 border-slate-200 bg-white text-slate-600 hover:border-rose-300 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                            <span>Kurangi (&minus;)</span>
                        </button>
                    </div>
                </div>

                <!-- Stepper Jumlah Poin -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700" id="label-jumlah-poin">Jumlah Poin Ditambahkan</label>
                        <span class="text-[11px] text-slate-400">1 - 100 Poin</span>
                    </div>
                    <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                        <button type="button" onclick="adjustPoin(-1)" class="w-12 h-11 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition font-bold text-base cursor-pointer">
                            &minus;
                        </button>
                        <input type="number" name="poin" id="input_poin" value="5" min="1" max="100" class="flex-1 text-center bg-transparent border-none font-bold text-slate-900 text-base focus:outline-none" />
                        <button type="button" onclick="adjustPoin(1)" class="w-12 h-11 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition font-bold text-base cursor-pointer">
                            +
                        </button>
                    </div>
                    <!-- Quick Preset Badges -->
                    <div class="flex items-center gap-1.5 mt-2 flex-wrap">
                        <span class="text-[11px] text-slate-400 font-semibold">Cepat:</span>
                        <button type="button" onclick="setPoinValue(1)" class="px-2.5 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">1</button>
                        <button type="button" onclick="setPoinValue(2)" class="px-2.5 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">2</button>
                        <button type="button" onclick="setPoinValue(5)" class="px-2.5 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">5</button>
                        <button type="button" onclick="setPoinValue(10)" class="px-2.5 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">10</button>
                        <button type="button" onclick="setPoinValue(20)" class="px-2.5 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">20</button>
                    </div>
                </div>

                <!-- Pertemuan Terkait & Tanggal Perolehan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pertemuan Terkait <span class="text-rose-500">*</span></label>
                        <select name="pertemuan_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                            @foreach($daftarPertemuan as $p)
                                <option value="{{ $p->id }}">Pertemuan ke-{{ $p->pertemuan_ke }} ({{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') : '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Perolehan</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer" />
                    </div>
                </div>

                <!-- Keterangan / Alasan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan / Keterangan <span class="text-rose-500">*</span></label>
                    <input type="text" name="keterangan" id="input_keterangan" required placeholder="Contoh: Aktif bertanya saat diskusi..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                    <!-- Quick Suggestions -->
                    <div id="quick-suggestions-container" class="mt-2">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block mb-1">Rekomendasi Alasan:</span>
                        <div id="quick-suggestions" class="flex items-center gap-1.5 flex-wrap">
                            <!-- Populated dynamically via JS -->
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalTambahPoin()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" id="btn-submit-poin" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Tambah Poin
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: RIWAYAT & LOG POIN KEAKTIFAN SISWA                                 -->
    <!-- ========================================================================= -->
    <div id="modal-riwayat-poin" onclick="if(event.target === this) closeModalRiwayatPoin()" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-xl w-full shadow-2xl border border-slate-100 max-h-[88vh] flex flex-col animate-modal-pop">
            <button type="button" onclick="closeModalRiwayatPoin()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100 transition cursor-pointer" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Header -->
            <div class="pb-3.5 border-b border-slate-100 shrink-0">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>HISTORI & RIWAYAT POIN</span>
                    </span>
                    <span class="text-xs text-slate-400">&bull; Sumber Pertemuan & Tanggal Perolehan</span>
                </div>
                <div class="flex items-center justify-between gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-2xl bg-blue-600 text-white font-extrabold text-base flex items-center justify-center shadow-xs shrink-0" id="riwayat_avatar_initial">
                            -
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate" id="riwayat_nama_siswa">-</h3>
                            <p class="text-xs text-slate-500 font-medium truncate mt-0.5" id="riwayat_nis_rombel">-</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">TOTAL POIN</span>
                        <span class="text-2xl font-black text-slate-900" id="riwayat_total_poin">0</span>
                    </div>
                </div>
            </div>

            <!-- List Body -->
            <div id="riwayat-poin-list" class="flex-1 overflow-y-auto py-3.5 space-y-2.5 pr-1 min-h-[160px]">
                <div class="py-10 text-center text-xs text-slate-400 flex flex-col items-center justify-center gap-2">
                    <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memuat riwayat poin...</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="pt-3.5 border-t border-slate-100 shrink-0 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-riwayat-tambah-cepat" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Poin</span>
                    </button>
                    <button type="button" id="btn-riwayat-kurang-cepat" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                        <span>Kurangi Poin</span>
                    </button>
                </div>
                <button type="button" onclick="closeModalRiwayatPoin()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: TAMBAH KOLOM PENILAIAN (Tugas di Buku / Portofolio / Praktikum)     -->
    <!-- ========================================================================= -->
    <div id="modal-tambah-kolom" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModalTambahKolom()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Tambah Kolom Penilaian</h3>
                    <p class="text-xs text-slate-500">Tugas di buku catatan, portofolio manual, atau latihan luar web</p>
                </div>
            </div>

            <form action="{{ route('admin.administrasi.kolom.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf

                <!-- Judul Kolom -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama / Judul Kolom <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" required placeholder="Contoh: Catatan Buku Hal 45 / PR Bab 3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-medium" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kategori -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Penilaian <span class="text-rose-500">*</span></label>
                        <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                            <option value="buku" selected>Buku Catatan / PR</option>
                            <option value="tugas">Tugas Manual / Fisik</option>
                            <option value="praktik">Praktikum / Portofolio</option>
                            <option value="keaktifan">Keaktifan Khusus</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- KKM -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nilai KKM <span class="text-rose-500">*</span></label>
                        <input type="number" name="kkm" value="75" min="0" max="100" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-mono" />
                    </div>
                </div>

                <!-- Terapkan Untuk Rombel -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Terapkan Untuk Rombel</label>
                    <select name="rombel" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="">Semua Rombel (Seluruh Siswa)</option>
                        @foreach($daftarRombel as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                    <span class="text-[11px] text-slate-400 mt-1 block">Pilih rombel tertentu atau biarkan untuk semua rombel.</span>
                </div>

                <!-- Pengaturan Tampilan Untuk Siswa (Sesuai Permintaan User) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Tampilan Nilai Untuk Siswa <span class="text-rose-500">*</span></label>
                    <div class="space-y-2.5">
                        <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                            <input type="radio" name="tipe_tampilan" value="hanya_ceklis" checked class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Hanya Tampilkan Status Ceklis (Rekomendasi Tugas Buku)</span>
                                <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">Siswa hanya melihat status kelulusan (Tuntas, KKM, Belum Selesai). Skor angka tidak dimunculkan.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                            <input type="radio" name="tipe_tampilan" value="nilai_dan_ceklis" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Tampilkan Nilai Angka &amp; Ceklis</span>
                                <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">Siswa dapat melihat nilai skor angka (0-100) beserta status kelulusannya.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalTambahKolom()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">Tambah Kolom</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: EDIT PENGATURAN KOLOM PENILAIAN                                     -->
    <!-- ========================================================================= -->
    <div id="modal-edit-kolom" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModalEditKolom()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-xl font-bold text-slate-900">Edit Pengaturan Kolom</h3>
            <p class="text-xs text-slate-500 mt-0.5">Ubah judul, KKM, dan opsi visibilitas nilai untuk siswa</p>

            <form id="form-edit-kolom" action="" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama / Judul Kolom <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" id="edit_kolom_judul" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-medium" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Penilaian <span class="text-rose-500">*</span></label>
                        <select name="kategori" id="edit_kolom_kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                            <option value="buku">Buku Catatan / PR</option>
                            <option value="tugas">Tugas Manual / Fisik</option>
                            <option value="praktik">Praktikum / Portofolio</option>
                            <option value="keaktifan">Keaktifan Khusus</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nilai KKM <span class="text-rose-500">*</span></label>
                        <input type="number" name="kkm" id="edit_kolom_kkm" min="0" max="100" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-mono" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Tampilan Nilai Untuk Siswa <span class="text-rose-500">*</span></label>
                    <div class="space-y-2.5">
                        <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                            <input type="radio" name="tipe_tampilan" id="edit_kolom_hanya_ceklis" value="hanya_ceklis" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Hanya Tampilkan Status Ceklis</span>
                                <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">Siswa hanya melihat status kelulusan (Tuntas, KKM, Belum Selesai), skor angka tidak dimunculkan.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                            <input type="radio" name="tipe_tampilan" id="edit_kolom_nilai_dan_ceklis" value="nilai_dan_ceklis" class="mt-0.5 text-blue-600 focus:ring-blue-500" />
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Tampilkan Nilai Angka &amp; Ceklis</span>
                                <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">Siswa dapat melihat nilai skor angka beserta status kelulusannya.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalEditKolom()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: PENGATURAN HEADER TABEL & BOBOT NILAI                              -->
    <!-- ========================================================================= -->
    <div id="modal-pengaturan-tabel" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl border border-slate-100 max-h-[90vh] flex flex-col">
            <button type="button" onclick="closeModal('modal-pengaturan-tabel')" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Header Modal -->
            <div class="flex items-center gap-3 shrink-0 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Pengaturan Tabel &amp; Bobot Rekap Nilai</h3>
                    <p class="text-xs text-slate-500">Ubah nama header grup, bobot persentase nilai akhir, serta nama kolom tugas &amp; kuis.</p>
                </div>
            </div>

            <!-- Subtabs inside modal -->
            <div class="flex items-center gap-2 border-b border-slate-200 mb-4 pb-2 shrink-0">
                <button type="button" id="tab-btn-modal-header" onclick="switchModalSettingsTab('header')" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-900 text-white transition cursor-pointer">
                    Header &amp; Bobot Nilai
                </button>
                <button type="button" id="tab-btn-modal-kolom" onclick="switchModalSettingsTab('kolom')" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">
                    Label &amp; Nama Kolom LMS
                </button>
            </div>

            <form action="{{ route('admin.administrasi.pengaturan-nilai.update') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <!-- Content Area (Scrollable) -->
                <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                    
                    <!-- TAB SECTION 1: HEADER & BOBOT -->
                    <div id="modal-settings-content-header" class="space-y-3">

                        <!-- Kategori 1: Tugas LMS -->
                        <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-200/80 space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-blue-900 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    <span>Kategori 1: Tugas &amp; Latihan</span>
                                </span>
                                <!-- Toggle Bobot -->
                                <label class="flex items-center gap-2 cursor-pointer" title="Aktifkan jika kategori ini dihitung ke nilai akhir">
                                    <input type="hidden" name="pakai_bobot_tugas" value="0">
                                    <input type="checkbox" name="pakai_bobot_tugas" value="1" id="toggle_bobot_tugas" {{ $pengaturanNilai->pakai_bobot_tugas ? 'checked' : '' }} onchange="toggleBobotInput('tugas', this.checked)" class="sr-only peer">
                                    <div class="relative w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:bg-blue-600"></div>
                                    <span class="text-[11px] font-semibold text-slate-600">Pakai Bobot</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Header Tabel</label>
                                    <input type="text" name="header_tugas" id="input_header_tugas" value="{{ $pengaturanNilai->header_tugas }}" required placeholder="Contoh: LATIHAN & TUGAS LMS" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                                </div>
                                <div id="wrap_bobot_tugas" class="{{ $pengaturanNilai->pakai_bobot_tugas ? '' : 'opacity-40 pointer-events-none' }}">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Nilai (%)</label>
                                    <div class="relative">
                                        <input type="number" name="bobot_tugas" id="input_bobot_tugas" value="{{ $pengaturanNilai->bobot_tugas }}" min="0" max="100" required oninput="calcTotalBobotPreview()" class="w-full px-3 py-2 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori 2: Kuis & Ujian -->
                        <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-200/80 space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-purple-900 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                                    <span>Kategori 2: Kuis &amp; Evaluasi</span>
                                </span>
                                <label class="flex items-center gap-2 cursor-pointer" title="Aktifkan jika kategori ini dihitung ke nilai akhir">
                                    <input type="hidden" name="pakai_bobot_kuis" value="0">
                                    <input type="checkbox" name="pakai_bobot_kuis" value="1" id="toggle_bobot_kuis" {{ $pengaturanNilai->pakai_bobot_kuis ? 'checked' : '' }} onchange="toggleBobotInput('kuis', this.checked)" class="sr-only peer">
                                    <div class="relative w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:bg-purple-600"></div>
                                    <span class="text-[11px] font-semibold text-slate-600">Pakai Bobot</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Header Tabel</label>
                                    <input type="text" name="header_kuis" id="input_header_kuis" value="{{ $pengaturanNilai->header_kuis }}" required placeholder="Contoh: KUIS & UJIAN LMS" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-purple-500/20" />
                                </div>
                                <div id="wrap_bobot_kuis" class="{{ $pengaturanNilai->pakai_bobot_kuis ? '' : 'opacity-40 pointer-events-none' }}">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Nilai (%)</label>
                                    <div class="relative">
                                        <input type="number" name="bobot_kuis" id="input_bobot_kuis" value="{{ $pengaturanNilai->bobot_kuis }}" min="0" max="100" required oninput="calcTotalBobotPreview()" class="w-full px-3 py-2 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold font-mono focus:outline-none focus:ring-2 focus:ring-purple-500/20" />
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori 3: Buku & Penilaian Manual -->
                        <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/80 space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-amber-900 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                                    <span>Kategori 3: Buku &amp; Penilaian Manual</span>
                                </span>
                                <label class="flex items-center gap-2 cursor-pointer" title="Aktifkan jika kategori ini dihitung ke nilai akhir">
                                    <input type="hidden" name="pakai_bobot_manual" value="0">
                                    <input type="checkbox" name="pakai_bobot_manual" value="1" id="toggle_bobot_manual" {{ ($pengaturanNilai->pakai_bobot_manual ?? false) ? 'checked' : '' }} onchange="toggleBobotInput('manual', this.checked)" class="sr-only peer">
                                    <div class="relative w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:bg-amber-500"></div>
                                    <span class="text-[11px] font-semibold text-slate-600">Pakai Bobot</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Header Tabel</label>
                                    <input type="text" name="header_manual" id="input_header_manual" value="{{ $pengaturanNilai->header_manual }}" required placeholder="Contoh: TUGAS BUKU & PENILAIAN MANUAL" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20" />
                                </div>
                                <div id="wrap_bobot_manual" class="{{ ($pengaturanNilai->pakai_bobot_manual ?? false) ? '' : 'opacity-40 pointer-events-none' }}">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Nilai (%)</label>
                                    <div class="relative">
                                        <input type="number" name="bobot_manual" id="input_bobot_manual" value="{{ $pengaturanNilai->bobot_manual ?? 0 }}" min="0" max="100" oninput="calcTotalBobotPreview()" class="w-full px-3 py-2 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20" />
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori Kustom (Dynamic) -->
                        <div id="container-kategori-kustom" class="space-y-3">
                            @foreach(($pengaturanNilai->kategori_kustom ?? []) as $ki => $kat)
                            @php
                                $katColors = ['emerald', 'rose', 'sky', 'indigo', 'fuchsia'];
                                $col = $katColors[$ki % count($katColors)];
                            @endphp
                            <div class="p-4 rounded-2xl bg-{{ $col }}-50/50 border border-{{ $col }}-200/80 space-y-3 kategori-kustom-item" data-index="{{ $ki }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-{{ $col }}-900 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-{{ $col }}-600"></span>
                                        <span>Kategori {{ $ki + 4 }}: Tambahan</span>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="hidden" name="kategori_kustom[{{ $ki }}][pakai_bobot]" value="0">
                                            <input type="checkbox" name="kategori_kustom[{{ $ki }}][pakai_bobot]" value="1" {{ !empty($kat['pakai_bobot']) ? 'checked' : '' }} onchange="calcTotalBobotPreview()" class="sr-only peer">
                                            <div class="relative w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:bg-{{ $col }}-600"></div>
                                            <span class="text-[11px] font-semibold text-slate-600">Pakai Bobot</span>
                                        </label>
                                        <button type="button" onclick="hapusKategoriKustom(this)" class="p-1 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer" title="Hapus kategori ini">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Header Tabel</label>
                                        <input type="text" name="kategori_kustom[{{ $ki }}][header]" value="{{ $kat['header'] }}" placeholder="Contoh: UJIAN PRAKTEK" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-{{ $col }}-500/20" />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Nilai (%)</label>
                                        <div class="relative">
                                            <input type="number" name="kategori_kustom[{{ $ki }}][bobot]" value="{{ $kat['bobot'] ?? 0 }}" min="0" max="100" oninput="calcTotalBobotPreview()" class="w-full px-3 py-2 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold font-mono focus:outline-none focus:ring-2 focus:ring-{{ $col }}-500/20" />
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Tombol Tambah Kategori -->
                        <button type="button" onclick="tambahKategoriKustom()" class="w-full flex items-center justify-center gap-2 py-2.5 border-2 border-dashed border-slate-300 hover:border-blue-400 hover:bg-blue-50/30 text-slate-500 hover:text-blue-600 rounded-2xl text-xs font-bold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Tambah Kategori Penilaian
                        </button>

                        <!-- Total Weight Summary Box -->
                        <div id="box-bobot-preview" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span class="font-bold text-slate-700">Total Bobot Nilai Akhir:</span>
                                <span id="text-total-bobot" class="font-mono font-black text-sm text-slate-900">100%</span>
                            </div>
                            <span id="badge-total-bobot" class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-800">Seimbang (100%)</span>
                        </div>
                    </div>

                    <!-- TAB SECTION 2: LABEL & NAMA KOLOM LMS -->
                    <div id="modal-settings-content-kolom" class="hidden space-y-4">
                        <div class="p-3 bg-slate-50 rounded-xl text-[11px] text-slate-600 border border-slate-200">
                            <strong>Keterangan:</strong> Anda dapat mengubah label singkatan kolom tabel (misal <code>T1</code> menjadi <code>T1 (HTML)</code>) serta mengubah judul tugas / kuis secara langsung di bawah ini.
                        </div>

                        <!-- Kolom Tugas LMS -->
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-900 block mb-2">Kolom Tugas LMS:</span>
                            <div class="space-y-2">
                                @forelse($daftarTugas as $idx => $t)
                                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row items-stretch sm:items-center gap-2 text-xs">
                                        <span class="w-10 text-center font-bold font-mono px-2 py-1 bg-blue-100 text-blue-800 rounded">T{{ $idx + 1 }}</span>
                                        <div class="w-full sm:w-36">
                                            <input type="text" name="alias_tugas[{{ $t->id }}]" value="{{ $pengaturanNilai->alias_tugas[$t->id] ?? '' }}" placeholder="Label: T{{ $idx + 1 }}" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500" title="Label singkatan di header tabel" />
                                        </div>
                                        <div class="flex-1">
                                            <input type="text" name="judul_tugas[{{ $t->id }}]" value="{{ $t->judul }}" placeholder="Judul Tugas Lengkap" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" title="Judul Tugas" />
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Belum ada tugas dibuat.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Kolom Kuis LMS -->
                        <div class="pt-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-purple-900 block mb-2">Kolom Kuis &amp; Ujian LMS:</span>
                            <div class="space-y-2">
                                @forelse($daftarKuis as $idx => $k)
                                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row items-stretch sm:items-center gap-2 text-xs">
                                        <span class="w-10 text-center font-bold font-mono px-2 py-1 bg-purple-100 text-purple-800 rounded">{{ ($k->tipe === 'ujian' ? 'U' : 'K') . ($idx + 1) }}</span>
                                        <div class="w-full sm:w-36">
                                            <input type="text" name="alias_kuis[{{ $k->id }}]" value="{{ $pengaturanNilai->alias_kuis[$k->id] ?? '' }}" placeholder="Label: {{ ($k->tipe === 'ujian' ? 'U' : 'K') . ($idx + 1) }}" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-purple-500" title="Label singkatan di header tabel" />
                                        </div>
                                        <div class="flex-1">
                                            <input type="text" name="judul_kuis[{{ $k->id }}]" value="{{ $k->judul }}" placeholder="Judul Kuis Lengkap" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-purple-500" title="Judul Kuis" />
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Belum ada kuis dibuat.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Modal -->
                <div class="pt-4 mt-4 flex items-center justify-between border-t border-slate-100 shrink-0">
                    <span class="text-[11px] text-slate-400">* Perubahan bobot otomatis memperbarui nilai akhir semua siswa</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeModal('modal-pengaturan-tabel')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-black text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span>Simpan Pengaturan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: TAMBAH SISWA                                                       -->
    <!-- ========================================================================= -->
    <div id="modal-tambah-siswa" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModal('modal-tambah-siswa')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <h3 class="text-lg font-bold text-slate-900">Tambah Siswa Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Daftarkan siswa baru ke dalam rombel &amp; database.</p>
            <div class="mt-2 text-[11px] text-blue-600 bg-blue-50/70 border border-blue-100 rounded-lg px-3 py-1.5 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Nomor urut siswa otomatis diurutkan sesuai abjad nama (A &rarr; Z).</span>
            </div>

            <form action="{{ route('admin.master.siswa.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIS (8 Digit)</label>
                    <input type="text" name="nis" required maxlength="8" placeholder="Contoh: 12511245" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Siswa</label>
                    <input type="text" name="nama" required placeholder="Contoh: Muhammad Farhan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rombel / Kelas</label>
                    <select name="rombel" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        @foreach($daftarRombel as $r)
                            <option value="{{ $r }}" {{ ($selectedRombel ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rayon Siswa</label>
                    <input type="text" name="rayon" required placeholder="Contoh: Cicurug 3 / Ciawi 1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-tambah-siswa')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: EDIT SISWA                                                         -->
    <!-- ========================================================================= -->
    <div id="modal-edit-siswa" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModal('modal-edit-siswa')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <h3 class="text-lg font-bold text-slate-900">Perbarui Data Siswa</h3>
            <p class="text-xs text-slate-500 mt-0.5">Ubah NIS, nama, rombel, atau rayon siswa.</p>

            <form id="form-edit-siswa" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIS (8 Digit)</label>
                    <input type="text" id="edit-siswa-nis" name="nis" required maxlength="8" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Siswa</label>
                    <input type="text" id="edit-siswa-nama" name="nama" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rombel / Kelas</label>
                    <select id="edit-siswa-rombel" name="rombel" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        @foreach($daftarRombel as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rayon Siswa</label>
                    <input type="text" id="edit-siswa-rayon" name="rayon" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-edit-siswa')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: TAMBAH ROMBEL                                                      -->
    <!-- ========================================================================= -->
    <div id="modal-tambah-rombel" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModal('modal-tambah-rombel')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <h3 class="text-lg font-bold text-slate-900">Tambah Rombel Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Buat rombel atau kelas baru untuk siswa.</p>

            <form action="{{ route('admin.master.rombel.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Rombel / Kelas</label>
                    <input type="text" name="nama" required placeholder="Contoh: XI PPLG 3 atau XII RPL 1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-tambah-rombel')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs">Simpan Rombel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: IMPORT DATA SISWA DARI EXCEL                                       -->
    <!-- ========================================================================= -->
    <div id="modal-import-siswa" onclick="if(event.target === this) closeModal('modal-import-siswa')" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-lg w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModal('modal-import-siswa')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal import">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Import Data Siswa dari Excel</h3>
                    <p class="text-xs text-slate-500">Unggah berkas Excel (.xlsx, .xls) atau CSV berisi daftar siswa.</p>
                </div>
            </div>

            <!-- Panduan & Unduh Template -->
            <div class="mt-4 p-3.5 bg-emerald-50/70 border border-emerald-200/80 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-emerald-900">
                    <p class="font-bold">Format Kolom: NIS, Nama, Rombel, Rayon</p>
                    <p class="text-[11px] text-emerald-700 mt-0.5">Sistem mendeteksi baris header otomatis, termasuk berkas hasil Export Excel.</p>
                </div>
                <a href="{{ route('admin.master.siswa.template-excel') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-white hover:bg-emerald-100/60 text-emerald-800 border border-emerald-300 rounded-xl text-xs font-bold transition shrink-0">
                    <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Unduh Template</span>
                </a>
            </div>

            <form action="{{ route('admin.master.siswa.import-excel') }}" method="POST" enctype="multipart/form-data" onsubmit="handleImportSubmit(this)" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="input-file-excel-siswa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Pilih Berkas Excel / CSV <span class="text-rose-500">*</span>
                    </label>
                    <label for="input-file-excel-siswa" class="flex flex-col items-center justify-center w-full p-5 border-2 border-dashed border-slate-300 hover:border-emerald-400 rounded-2xl bg-slate-50/70 hover:bg-emerald-50/30 transition cursor-pointer text-center">
                        <svg class="w-8 h-8 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span id="import-file-label" class="text-xs font-bold text-slate-700">Klik untuk memilih berkas Excel (.xlsx, .xls, .csv)</span>
                        <span class="text-[11px] text-slate-500 mt-0.5">Maksimal ukuran berkas 5 MB</span>
                        <input type="file" id="input-file-excel-siswa" name="file_excel" accept=".xlsx,.xls,.csv" required onchange="handleImportFileSelected(this)" class="hidden" />
                    </label>
                </div>

                <div>
                    <label for="import-default-rombel" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Rombel Default (Opsional)
                    </label>
                    <select id="import-default-rombel" name="default_rombel" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                        <option value="">Gunakan kolom Rombel / Kelas dari file Excel</option>
                        @foreach($daftarRombel as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Dipakai jika berkas Excel tidak memiliki kolom Rombel/Kelas.</p>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jika NIS Sudah Terdaftar</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:border-emerald-400 flex items-start gap-2.5 cursor-pointer transition">
                            <input type="radio" name="mode_duplikat" value="lewati" checked class="mt-0.5 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
                            <div>
                                <span class="block text-xs font-bold text-slate-800">Lewati Data Lama</span>
                                <span class="block text-[11px] text-slate-500">Hanya tambahkan siswa baru.</span>
                            </div>
                        </label>
                        <label class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:border-emerald-400 flex items-start gap-2.5 cursor-pointer transition">
                            <input type="radio" name="mode_duplikat" value="perbarui" class="mt-0.5 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
                            <div>
                                <span class="block text-xs font-bold text-slate-800">Perbarui Data</span>
                                <span class="block text-[11px] text-slate-500">Timpa nama, rombel, dan rayon.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-import-siswa')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl cursor-pointer transition">Batal</button>
                    <button type="submit" id="btn-submit-import-siswa" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-xs cursor-pointer transition inline-flex items-center gap-2">
                        <span>Mulai Import Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL: UNDUH / EKSPOR CSV REKAP NILAI                                     -->
    <!-- ========================================================================= -->
    <div id="modal-export-csv" onclick="if(event.target === this) closeModal('modal-export-csv')" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" style="display: none;">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-lg w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModal('modal-export-csv')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <svg class="w-5 h-5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Ekspor Rekap Buku Nilai</h3>
                    <p class="text-xs text-slate-500">Pilih format berkas dan cakupan data nilai yang ingin diekspor.</p>
                </div>
            </div>

            <form id="form-export-csv" onsubmit="submitExportCsv(event)" class="mt-5 space-y-4">
                <!-- PILIHAN FORMAT BERKAS -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilihan Format Berkas:</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="relative flex items-start gap-2.5 p-3 rounded-2xl border-2 border-emerald-500 bg-emerald-50/40 cursor-pointer transition hover:bg-emerald-50/60">
                            <input type="radio" name="export_format" value="xlsx" checked class="mt-1 text-emerald-600 focus:ring-emerald-500 w-4 h-4 cursor-pointer" />
                            <div class="flex-1">
                                <span class="block text-xs font-black text-slate-800 flex items-center gap-1.5">
                                    Excel (.xlsx)
                                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700">Rekomendasi</span>
                                </span>
                                <span class="block text-[11px] text-slate-500 leading-snug mt-0.5">Lebar kolom otomatis pas, berwarna rapi, dan nama/tugas tidak terpotong.</span>
                            </div>
                        </label>

                        <label class="relative flex items-start gap-2.5 p-3 rounded-2xl border border-slate-200 bg-slate-50 cursor-pointer transition hover:bg-slate-100/60">
                            <input type="radio" name="export_format" value="csv" class="mt-1 text-emerald-600 focus:ring-emerald-500 w-4 h-4 cursor-pointer" />
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-800">CSV (.csv)</span>
                                <span class="block text-[11px] text-slate-500 leading-snug mt-0.5">Teks standar UTF-8 pemisah titik-koma (;) kompatibel Excel.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Cakupan Siswa:</label>
                    <div class="space-y-2.5">
                        <!-- Pilihan 1: Semua Siswa -->
                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/20 cursor-pointer transition">
                            <input type="radio" name="filter_type" value="semua" id="export_filter_semua" onchange="toggleExportFilterOptions()" {{ ($filterType ?? 'semua') === 'semua' ? 'checked' : '' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-800">Semua Siswa</span>
                                <span class="block text-[11px] text-slate-500">Unduh seluruh siswa dari semua rombel dan rayon tanpa batas filter.</span>
                            </div>
                        </label>

                        <!-- Pilihan 2: Per Rombel -->
                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/20 cursor-pointer transition">
                            <input type="radio" name="filter_type" value="rombel" id="export_filter_rombel" onchange="toggleExportFilterOptions()" {{ ($filterType ?? '') === 'rombel' ? 'checked' : '' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-800">Per Rombel / Kelas</span>
                                <span class="block text-[11px] text-slate-500 mb-2">Hanya unduh nilai siswa untuk rombel/kelas tertentu.</span>
                                
                                <div id="export_select_rombel_container" class="{{ ($filterType ?? '') === 'rombel' ? '' : 'hidden' }} mt-2">
                                    <select name="rombel" id="export_select_rombel" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                        @foreach($daftarRombel as $r)
                                            <option value="{{ $r }}" {{ ($selectedRombel ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </label>

                        <!-- Pilihan 3: Per Rayon -->
                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/20 cursor-pointer transition">
                            <input type="radio" name="filter_type" value="rayon" id="export_filter_rayon" onchange="toggleExportFilterOptions()" {{ ($filterType ?? '') === 'rayon' ? 'checked' : '' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-800">Per Rayon</span>
                                <span class="block text-[11px] text-slate-500 mb-2">Hanya unduh nilai siswa untuk rayon tertentu.</span>

                                <div id="export_select_rayon_container" class="{{ ($filterType ?? '') === 'rayon' ? '' : 'hidden' }} mt-2">
                                    <select name="rayon" id="export_select_rayon" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                        @foreach($daftarRayon as $ry)
                                            <option value="{{ $ry }}" {{ ($selectedRayon ?? '') === $ry ? 'selected' : '' }}>{{ $ry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModal('modal-export-csv')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Unduh Berkas Nilai</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            @if($tab === 'siswa')
                let siswaTable = $('#siswaTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searchDelay: 350, // Debounce delay 350ms (0.35s)
                    ajax: {
                        url: "{{ route('admin.administrasi.siswa.data') }}",
                        data: function (d) {
                            d.rombel = $('#filterRombel').val();
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'w-16 text-slate-400 font-medium' },
                        { data: 'nis', name: 'nis' },
                        { data: 'nama', name: 'nama' },
                        { data: 'rombel', name: 'rombel' },
                        { data: 'rayon', name: 'rayon' },
                        { data: 'status_kode', name: 'status_kode', orderable: false, searchable: false },
                        { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-right' }
                    ],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Cari nama, NIS, rayon...",
                        lengthMenu: "Tampilkan _MENU_ siswa",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ siswa",
                        infoEmpty: "Data siswa tidak ditemukan",
                        infoFiltered: "(disaring dari _MAX_ total)",
                        zeroRecords: "Tidak ada siswa yang sesuai",
                        paginate: {
                            previous: "‹",
                            next: "›"
                        },
                        processing: '<div class="text-blue-600 text-xs font-semibold py-2">Memuat data dari server...</div>'
                    },
                    order: [[2, 'asc']] // Sort default nama A-Z
                });

                $('#filterRombel').on('change', function () {
                    siswaTable.draw();
                });
            @endif
        });

        function closeModal(modalId) {
            const el = document.getElementById(modalId);
            if (el) {
                el.classList.add('hidden');
                el.style.display = 'none';
            }
        }

        function openModal(modalId) {
            const el = document.getElementById(modalId);
            if (el) {
                el.classList.remove('hidden');
                el.style.display = 'flex';
            }
        }

        function openModalTambahRombel() {
            document.getElementById('modal-tambah-rombel').classList.remove('hidden');
        }

        function openModalTambahSiswa() {
            document.getElementById('modal-tambah-siswa').classList.remove('hidden');
        }

        function openModalImportSiswa() {
            const modal = document.getElementById('modal-import-siswa');
            if (modal) {
                // Pra-pilih rombel default jika user sedang memfilter satu rombel
                const filterVal = document.getElementById('filterRombel')?.value || '';
                const defaultSelect = document.getElementById('import-default-rombel');
                if (defaultSelect && filterVal) {
                    defaultSelect.value = filterVal;
                }
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
            }
        }

        function handleImportFileSelected(input) {
            const label = document.getElementById('import-file-label');
            if (!label) return;
            if (input.files && input.files.length > 0) {
                label.textContent = 'Berkas dipilih: ' + input.files[0].name;
                label.className = 'text-xs font-bold text-emerald-700';
            } else {
                label.textContent = 'Klik untuk memilih berkas Excel (.xlsx, .xls, .csv)';
                label.className = 'text-xs font-bold text-slate-700';
            }
        }

        function handleImportSubmit(form) {
            const btn = document.getElementById('btn-submit-import-siswa');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengimpor data...';
            }
            return true;
        }

        function exportSiswaExcel() {
            const rombel = document.getElementById('filterRombel')?.value || '';
            const baseUrl = "{{ route('admin.master.siswa.export-excel') }}";
            const url = rombel ? `${baseUrl}?rombel=${encodeURIComponent(rombel)}` : baseUrl;
            window.location.href = url;
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal('modal-import-siswa');
            }
        });

        function openModalEditSiswa(id, nis, nama, rombel, rayon) {
            document.getElementById('form-edit-siswa').action = `/admin/master/siswa/${id}`;
            document.getElementById('edit-siswa-nis').value = nis;
            document.getElementById('edit-siswa-nama').value = nama;

            const rombelSelect = document.getElementById('edit-siswa-rombel');
            if (rombel && !Array.from(rombelSelect.options).some(opt => opt.value === rombel)) {
                const opt = new Option(rombel, rombel, true, true);
                rombelSelect.add(opt);
            }
            rombelSelect.value = rombel;

            document.getElementById('edit-siswa-rayon').value = rayon;
            document.getElementById('modal-edit-siswa').classList.remove('hidden');
        }

        function openModalTambahJurnal() {
            document.getElementById('jurnal_pertemuan_id').value = '';
            document.getElementById('jurnal_topik').value = '';
            document.getElementById('jurnal_uraian').value = '';
            document.getElementById('jurnal_hambatan').value = '';
            document.getElementById('modal-tambah-jurnal').classList.remove('hidden');
        }

        function closeModalTambahJurnal() {
            document.getElementById('modal-tambah-jurnal').classList.add('hidden');
        }

        function editJurnal(pertemuanId, topik, uraian, hambatan) {
            document.getElementById('jurnal_pertemuan_id').value = pertemuanId;
            document.getElementById('jurnal_topik').value = topik;
            document.getElementById('jurnal_uraian').value = uraian;
            document.getElementById('jurnal_hambatan').value = hambatan;
            document.getElementById('modal-tambah-jurnal').classList.remove('hidden');
        }

        let currentPoinMode = 'tambah';
        let currentRiwayatSiswa = null;

        const saranTambahPoin = [
            'Aktif bertanya saat materi',
            'Menjawab pertanyaan guru',
            'Mempresentasikan tugas kelompok',
            'Membantu teman sekelas',
            'Disiplin & tuntas latihan tepat waktu',
            'Inisiatif solusi saat praktikum'
        ];

        const saranKurangPoin = [
            'Terlambat masuk kelas',
            'Mengganggu ketertiban saat KBM',
            'Tidak membawa buku/laptop',
            'Tidak menyelesaikan tugas tepat waktu',
            'Meninggalkan kelas tanpa izin',
            'Pelanggaran tata tertib kelas'
        ];

        function openModalPoin(siswaId, siswaNama, mode = 'tambah', defaultPoin = 5) {
            document.getElementById('poin_siswa_id').value = siswaId;
            document.getElementById('poin_nama_siswa').textContent = siswaNama;
            setPoinMode(mode);
            setPoinValue(defaultPoin);
            document.getElementById('input_keterangan').value = '';
            document.getElementById('modal-tambah-poin').classList.remove('hidden');
        }

        // Backward compatibility
        function openModalTambahPoin(siswaId, siswaNama) {
            openModalPoin(siswaId, siswaNama, 'tambah');
        }

        function closeModalTambahPoin() {
            document.getElementById('modal-tambah-poin').classList.add('hidden');
        }

        function setPoinMode(mode) {
            currentPoinMode = mode;
            document.getElementById('poin_tipe_aksi').value = mode;

            const badge = document.getElementById('badge-poin-mode');
            const title = document.getElementById('modal-poin-title');
            const labelJumlah = document.getElementById('label-jumlah-poin');
            const btnTambah = document.getElementById('btn-mode-tambah');
            const btnKurang = document.getElementById('btn-mode-kurang');
            const btnSubmit = document.getElementById('btn-submit-poin');
            const inputKeterangan = document.getElementById('input_keterangan');

            if (mode === 'tambah') {
                badge.className = "px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800";
                badge.textContent = "Tambah Poin";
                title.textContent = "Tambah Poin Keaktifan";
                labelJumlah.textContent = "Jumlah Poin Ditambahkan";
                
                btnTambah.className = "p-3 rounded-xl border-2 border-emerald-500 bg-emerald-50/50 text-emerald-800 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer";
                btnKurang.className = "p-3 rounded-xl border-2 border-slate-200 bg-white text-slate-600 hover:border-rose-300 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer";

                btnSubmit.className = "px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer";
                btnSubmit.textContent = "Simpan Tambah Poin";

                inputKeterangan.placeholder = "Contoh: Aktif bertanya saat diskusi...";
            } else {
                badge.className = "px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800";
                badge.textContent = "Kurangi Poin";
                title.textContent = "Kurangi Poin Keaktifan";
                labelJumlah.textContent = "Jumlah Poin Dikurangkan";

                btnKurang.className = "p-3 rounded-xl border-2 border-rose-500 bg-rose-50/50 text-rose-800 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer";
                btnTambah.className = "p-3 rounded-xl border-2 border-slate-200 bg-white text-slate-600 hover:border-emerald-300 flex items-center justify-center gap-2 font-bold text-xs transition cursor-pointer";

                btnSubmit.className = "px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer";
                btnSubmit.textContent = "Simpan Kurangi Poin";

                inputKeterangan.placeholder = "Contoh: Terlambat masuk kelas...";
            }

            renderQuickSuggestions();
        }

        function setPoinValue(val) {
            document.getElementById('input_poin').value = Math.max(1, Math.min(100, parseInt(val) || 1));
        }

        function adjustPoin(delta) {
            const input = document.getElementById('input_poin');
            let val = parseInt(input.value) || 1;
            val = Math.max(1, Math.min(100, val + delta));
            input.value = val;
        }

        function renderQuickSuggestions() {
            const list = currentPoinMode === 'tambah' ? saranTambahPoin : saranKurangPoin;
            const container = document.getElementById('quick-suggestions');
            container.innerHTML = list.map(item => `
                <button type="button" 
                        onclick="selectKeteranganSuggestion('${item}')"
                        class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition text-[11px] font-medium cursor-pointer">
                    + ${item}
                </button>
            `).join('');
        }

        function selectKeteranganSuggestion(text) {
            document.getElementById('input_keterangan').value = text;
        }

        // =========================================================================
        // RIWAYAT & LOG POIN KEAKTIFAN SISWA
        // =========================================================================
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function openModalRiwayatPoin(siswaId) {
            const modal = document.getElementById('modal-riwayat-poin');
            const list = document.getElementById('riwayat-poin-list');
            list.innerHTML = `
                <div class="py-12 text-center text-xs text-slate-400 flex flex-col items-center justify-center gap-2">
                    <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memuat riwayat perolehan poin...</span>
                </div>
            `;
            modal.classList.remove('hidden');

            fetch(`/admin/administrasi/keaktifan/riwayat/${siswaId}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        list.innerHTML = '<div class="py-12 text-center text-xs text-rose-500">Gagal memuat riwayat poin.</div>';
                        return;
                    }

                    currentRiwayatSiswa = data.siswa;
                    document.getElementById('riwayat_nama_siswa').textContent = data.siswa.nama;
                    document.getElementById('riwayat_nis_rombel').textContent = `NIS: ${data.siswa.nis || '-'} • Rombel: ${data.siswa.rombel || '-'} • Rayon: ${data.siswa.rayon || '-'}`;
                    
                    // Avatar Inisial
                    const nameParts = (data.siswa.nama || 'S').trim().split(/\s+/);
                    const initials = (nameParts[0][0] + (nameParts[1] ? nameParts[1][0] : '')).toUpperCase();
                    const avatarEl = document.getElementById('riwayat_avatar_initial');
                    if (avatarEl) avatarEl.textContent = initials;

                    // Total Poin
                    const totalEl = document.getElementById('riwayat_total_poin');
                    totalEl.textContent = (data.total_poin > 0 ? '+' : '') + data.total_poin;
                    totalEl.className = "text-2xl font-black " + (data.total_poin > 0 ? "text-emerald-600" : (data.total_poin < 0 ? "text-rose-600" : "text-slate-800"));

                    // Setup quick buttons
                    document.getElementById('btn-riwayat-tambah-cepat').onclick = function() {
                        closeModalRiwayatPoin();
                        openModalPoin(data.siswa.id, data.siswa.nama, 'tambah');
                    };
                    document.getElementById('btn-riwayat-kurang-cepat').onclick = function() {
                        closeModalRiwayatPoin();
                        openModalPoin(data.siswa.id, data.siswa.nama, 'kurang');
                    };

                    if (!data.riwayat || data.riwayat.length === 0) {
                        list.innerHTML = `
                            <div class="py-12 text-center flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum Ada Riwayat Poin</p>
                                <p class="text-xs text-slate-400 mt-1 max-w-xs text-center">Siswa ini belum memiliki catatan riwayat penambahan atau pengurangan poin keaktifan.</p>
                            </div>
                        `;
                        return;
                    }

                    list.innerHTML = data.riwayat.map(r => {
                        const isPlus = r.poin > 0;
                        const isMinus = r.poin < 0;
                        const badgeClass = isPlus 
                            ? "bg-emerald-50 text-emerald-700 border-emerald-200" 
                            : (isMinus ? "bg-rose-50 text-rose-700 border-rose-200" : "bg-slate-100 text-slate-600 border-slate-200");
                        const sign = isPlus ? "+" : "";

                        return `
                            <div class="p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 bg-white hover:border-blue-200 hover:shadow-xs transition flex items-start justify-between gap-3 shadow-2xs" id="item-riwayat-${r.id}">
                                <div class="flex-1 min-w-0">
                                    <!-- Baris Atas: Besaran Poin & Tanggal Perolehan -->
                                    <div class="flex items-center gap-2 mb-2 flex-wrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-xs font-bold ${badgeClass} border">
                                            ${isPlus ? '<svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>' : ''}
                                            ${isMinus ? '<svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>' : ''}
                                            <span>${sign}${r.poin} Poin</span>
                                        </span>

                                        <!-- Kapan: Tanggal Perolehan Poin -->
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200/70" title="Tanggal perolehan poin">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>${escapeHtml(r.tanggal_lengkap || r.tanggal)}</span>
                                        </span>
                                    </div>

                                    <!-- Darimana: Sumber Pertemuan & Topik / Bab -->
                                    <div class="mb-1.5 flex items-center gap-1.5 text-xs text-slate-600 flex-wrap">
                                        <span class="font-bold text-slate-800 inline-flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <span>${escapeHtml(r.pertemuan)}</span>
                                        </span>
                                        ${r.topik ? `<span class="text-slate-300">&bull;</span><span class="text-slate-600 font-medium">${escapeHtml(r.topik)}</span>` : ''}
                                    </div>

                                    <!-- Alasan / Keterangan Aktivitas -->
                                    <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block mb-0.5">Alasan / Aktivitas:</span>
                                        <p class="text-xs font-bold text-slate-800 leading-relaxed">${escapeHtml(r.keterangan)}</p>
                                    </div>
                                </div>

                                <!-- Tombol Hapus Log Poin -->
                                <button type="button" 
                                        onclick="hapusRiwayatPoin(${r.id}, ${siswaId})"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer shrink-0 mt-0.5" 
                                        title="Hapus Catatan Poin Ini">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        `;
                    }).join('');
                })
                .catch(err => {
                    console.error(err);
                    list.innerHTML = '<div class="py-12 text-center text-xs text-rose-500">Terjadi kesalahan koneksi server.</div>';
                });
        }

        function closeModalRiwayatPoin() {
            document.getElementById('modal-riwayat-poin').classList.add('hidden');
        }

        function hapusRiwayatPoin(keaktifanId, siswaId) {
            if (!confirm('Hapus catatan poin ini? Total poin siswa akan dihitung ulang.')) return;

            fetch(`/admin/administrasi/keaktifan/${keaktifanId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const el = document.getElementById(`item-riwayat-${keaktifanId}`);
                    if (el) el.remove();

                    // Check if list is empty
                    const list = document.getElementById('riwayat-poin-list');
                    if (list && list.querySelectorAll('[id^="item-riwayat-"]').length === 0) {
                        list.innerHTML = `
                            <div class="py-12 text-center flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum Ada Riwayat Poin</p>
                                <p class="text-xs text-slate-400 mt-1 max-w-xs text-center">Siswa ini belum memiliki catatan riwayat penambahan atau pengurangan poin keaktifan.</p>
                            </div>
                        `;
                    }

                    // Update total modal
                    const totalEl = document.getElementById('riwayat_total_poin');
                    totalEl.textContent = (data.total_poin > 0 ? '+' : '') + data.total_poin;
                    totalEl.className = "text-2xl font-black " + (data.total_poin > 0 ? "text-emerald-600" : (data.total_poin < 0 ? "text-rose-600" : "text-slate-800"));

                    // Update total tabel utama jika ada
                    const tabelBadge = document.getElementById(`badge-total-poin-${siswaId}`);
                    if (tabelBadge) {
                        tabelBadge.textContent = (data.total_poin > 0 ? '+' : '') + data.total_poin + ' Poin';
                        tabelBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-bold " + 
                            (data.total_poin > 0 ? "bg-emerald-50 text-emerald-700 border border-emerald-200" : (data.total_poin < 0 ? "bg-rose-50 text-rose-700 border border-rose-200" : "bg-slate-100 text-slate-600 border border-slate-200"));
                    }
                } else {
                    alert(data.message || 'Gagal menghapus catatan poin.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan saat menghapus catatan.');
            });
        }

        // =========================================================================
        // KOLOM PENILAIAN TAMBAHAN (BUKU / MANUAL) & SIMPAN NILAI AJAX
        // =========================================================================
        function openModalTambahKolom() {
            document.getElementById('modal-tambah-kolom').classList.remove('hidden');
        }

        function closeModalTambahKolom() {
            document.getElementById('modal-tambah-kolom').classList.add('hidden');
        }

        function openModalEditKolom(id, judul, kategori, kkm, tipeTampilan) {
            document.getElementById('form-edit-kolom').action = '/admin/administrasi/kolom/' + id;
            document.getElementById('edit_kolom_judul').value = judul;
            document.getElementById('edit_kolom_kategori').value = kategori;
            document.getElementById('edit_kolom_kkm').value = kkm;
            if (tipeTampilan === 'hanya_ceklis') {
                document.getElementById('edit_kolom_hanya_ceklis').checked = true;
            } else {
                document.getElementById('edit_kolom_nilai_dan_ceklis').checked = true;
            }
            document.getElementById('modal-edit-kolom').classList.remove('hidden');
        }

        function closeModalEditKolom() {
            document.getElementById('modal-edit-kolom').classList.add('hidden');
        }

        function simpanNilaiKolom(kolomId, siswaId, statusCeklis, skor) {
            const skorInput = document.getElementById('skor-' + kolomId + '-' + siswaId);
            if (skor === undefined && skorInput) {
                skor = skorInput.value;
            }

            const btnCeklis = document.getElementById('btn-ceklis-' + kolomId + '-' + siswaId);
            const btnKkm = document.getElementById('btn-kkm-' + kolomId + '-' + siswaId);
            const btnSilang = document.getElementById('btn-silang-' + kolomId + '-' + siswaId);
            const saveIcon = document.getElementById('save-icon-' + kolomId + '-' + siswaId);

            if (btnCeklis && btnKkm && btnSilang) {
                [btnCeklis, btnKkm, btnSilang].forEach(btn => {
                    btn.className = 'px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer text-slate-400 hover:text-slate-700 hover:bg-slate-100';
                });
                if (statusCeklis === 'ceklis') {
                    btnCeklis.className = 'px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer bg-emerald-600 text-white ring-1 ring-emerald-700';
                } else if (statusCeklis === 'kkm') {
                    btnKkm.className = 'px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer bg-amber-500 text-white ring-1 ring-amber-600';
                } else {
                    btnSilang.className = 'px-2 py-0.5 rounded text-[11px] font-black transition cursor-pointer bg-rose-600 text-white ring-1 ring-rose-700';
                }
            }

            if (skorInput) {
                skorInput.setAttribute('data-current-status', statusCeklis);
            }

            fetch('{{ route("admin.administrasi.kolom.nilai") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    kolom_penilaian_id: kolomId,
                    siswa_id: siswaId,
                    status_ceklis: statusCeklis,
                    skor: skor !== '' ? skor : null
                })
            })
            .then(res => res.json())
            .then(data => {
                if (saveIcon) {
                    saveIcon.classList.remove('opacity-0');
                    setTimeout(() => {
                        saveIcon.classList.add('opacity-0');
                    }, 1500);
                }
            })
            .catch(err => {
                console.error('Gagal menyimpan nilai kolom:', err);
            });
        }

        function openModalExportCsv() {
            openModal('modal-export-csv');
            toggleExportFilterOptions();
        }

        function submitExportCsv(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            const filterType = document.querySelector('input[name="filter_type"]:checked')?.value || 'semua';
            const exportFormat = document.querySelector('input[name="export_format"]:checked')?.value || 'xlsx';
            let url = '{{ route("admin.administrasi.export-nilai-csv") }}?format=' + encodeURIComponent(exportFormat) + '&filter_type=' + encodeURIComponent(filterType);

            if (filterType === 'rombel') {
                const rombel = document.getElementById('export_select_rombel')?.value || '';
                url += '&rombel=' + encodeURIComponent(rombel);
            } else if (filterType === 'rayon') {
                const rayon = document.getElementById('export_select_rayon')?.value || '';
                url += '&rayon=' + encodeURIComponent(rayon);
            }

            const searchInput = document.querySelector('input[name="q"]');
            if (searchInput && searchInput.value.trim()) {
                url += '&q=' + encodeURIComponent(searchInput.value.trim());
            }

            // Segera tutup modal dan hilangkan backdrop secara instan
            closeModal('modal-export-csv');

            // Download file via anchor tanpa membekukan halaman
            const downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.setAttribute('download', '');
            document.body.appendChild(downloadLink);
            downloadLink.click();
            setTimeout(() => {
                downloadLink.remove();
            }, 300);
        }

        function toggleExportFilterOptions() {
            const radioRombel = document.getElementById('export_filter_rombel');
            const radioRayon = document.getElementById('export_filter_rayon');
            const rombelContainer = document.getElementById('export_select_rombel_container');
            const rayonContainer = document.getElementById('export_select_rayon_container');
            const selectRombel = document.getElementById('export_select_rombel');
            const selectRayon = document.getElementById('export_select_rayon');

            if (radioRombel && rombelContainer) {
                if (radioRombel.checked) {
                    rombelContainer.classList.remove('hidden');
                    if (selectRombel) selectRombel.disabled = false;
                } else {
                    rombelContainer.classList.add('hidden');
                    if (selectRombel) selectRombel.disabled = true;
                }
            }

            if (radioRayon && rayonContainer) {
                if (radioRayon.checked) {
                    rayonContainer.classList.remove('hidden');
                    if (selectRayon) selectRayon.disabled = false;
                } else {
                    rayonContainer.classList.add('hidden');
                    if (selectRayon) selectRayon.disabled = true;
                }
            }
        }

        function exportBukuNilaiCsv() {
            openModalExportCsv();
        }

        function openModalPengaturanTabel(targetSection = '') {
            openModal('modal-pengaturan-tabel');
            if (targetSection === 'kolom-tugas' || targetSection === 'kolom-kuis') {
                switchModalSettingsTab('kolom');
            } else {
                switchModalSettingsTab('header');
                setTimeout(() => {
                    if (targetSection === 'tugas') {
                        document.getElementById('input_header_tugas')?.focus();
                    } else if (targetSection === 'kuis') {
                        document.getElementById('input_header_kuis')?.focus();
                    } else if (targetSection === 'manual') {
                        document.getElementById('input_header_manual')?.focus();
                    }
                }, 100);
            }
            calcTotalBobotPreview();
        }

        function switchModalSettingsTab(tab) {
            const btnHeader = document.getElementById('tab-btn-modal-header');
            const btnKolom = document.getElementById('tab-btn-modal-kolom');
            const secHeader = document.getElementById('modal-settings-content-header');
            const secKolom = document.getElementById('modal-settings-content-kolom');

            if (tab === 'kolom') {
                if (btnHeader) btnHeader.className = "px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer";
                if (btnKolom) btnKolom.className = "px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-900 text-white transition cursor-pointer";
                if (secHeader) secHeader.classList.add('hidden');
                if (secKolom) secKolom.classList.remove('hidden');
            } else {
                if (btnHeader) btnHeader.className = "px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-900 text-white transition cursor-pointer";
                if (btnKolom) btnKolom.className = "px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer";
                if (secHeader) secHeader.classList.remove('hidden');
                if (secKolom) secKolom.classList.add('hidden');
            }
        }

        function calcTotalBobotPreview() {
            let total = 0;

            const togT = document.getElementById('toggle_bobot_tugas');
            const togK = document.getElementById('toggle_bobot_kuis');
            const togM = document.getElementById('toggle_bobot_manual');

            if (togT && togT.checked) {
                total += parseInt(document.getElementById('input_bobot_tugas')?.value) || 0;
            }
            if (togK && togK.checked) {
                total += parseInt(document.getElementById('input_bobot_kuis')?.value) || 0;
            }
            if (togM && togM.checked) {
                total += parseInt(document.getElementById('input_bobot_manual')?.value) || 0;
            }

            // Kategori kustom
            document.querySelectorAll('.kategori-kustom-item').forEach(item => {
                const togPakai = item.querySelector('input[type="checkbox"][name*="pakai_bobot"]');
                const inputBobot = item.querySelector('input[type="number"][name*="bobot"]');
                if (togPakai && togPakai.checked && inputBobot) {
                    total += parseInt(inputBobot.value) || 0;
                }
            });

            const textEl = document.getElementById('text-total-bobot');
            const badgeEl = document.getElementById('badge-total-bobot');

            if (textEl) textEl.textContent = `${total}%`;
            if (badgeEl) {
                if (total === 100) {
                    badgeEl.className = "px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-800";
                    badgeEl.textContent = "Seimbang (100%)";
                } else if (total === 0) {
                    badgeEl.className = "px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-600";
                    badgeEl.textContent = "Tanpa Bobot";
                } else {
                    badgeEl.className = "px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-100 text-amber-800";
                    badgeEl.textContent = `Total: ${total}% (Bukan 100%)`;
                }
            }
        }

        function toggleBobotInput(key, isChecked) {
            const wrap = document.getElementById(`wrap_bobot_${key}`);
            if (wrap) {
                if (isChecked) {
                    wrap.classList.remove('opacity-40', 'pointer-events-none');
                } else {
                    wrap.classList.add('opacity-40', 'pointer-events-none');
                }
            }
            calcTotalBobotPreview();
        }

        let _kustomIndex = {{ count($pengaturanNilai->kategori_kustom ?? []) }};
        const _kustomColors = ['emerald', 'rose', 'sky', 'indigo', 'fuchsia'];

        function tambahKategoriKustom() {
            const container = document.getElementById('container-kategori-kustom');
            if (!container) return;

            const existingItems = container.querySelectorAll('.kategori-kustom-item');
            const displayNum = existingItems.length + 4; // Kategori 1-3 sudah ada
            const col = _kustomColors[existingItems.length % _kustomColors.length];
            const idx = _kustomIndex++;

            const el = document.createElement('div');
            el.className = `p-4 rounded-2xl border space-y-3 kategori-kustom-item bg-${col}-50/50 border-${col}-200/80`;
            el.dataset.index = idx;
            el.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-${col}-900 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-${col}-600"></span>
                        <span>Kategori ${displayNum}: Tambahan</span>
                    </span>
                    <div class="flex items-center gap-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="kategori_kustom[${idx}][pakai_bobot]" value="0">
                            <input type="checkbox" name="kategori_kustom[${idx}][pakai_bobot]" value="1" onchange="calcTotalBobotPreview()" class="sr-only peer">
                            <div class="relative w-9 h-5 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:bg-${col}-600"></div>
                            <span class="text-[11px] font-semibold text-slate-600">Pakai Bobot</span>
                        </label>
                        <button type="button" onclick="hapusKategoriKustom(this)" class="p-1 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer" title="Hapus kategori ini">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Header Tabel</label>
                        <input type="text" name="kategori_kustom[${idx}][header]" placeholder="Contoh: UJIAN PRAKTEK" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-${col}-500/20" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Nilai (%)</label>
                        <div class="relative">
                            <input type="number" name="kategori_kustom[${idx}][bobot]" value="0" min="0" max="100" oninput="calcTotalBobotPreview()" class="w-full px-3 py-2 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold font-mono focus:outline-none focus:ring-2 focus:ring-${col}-500/20" />
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                        </div>
                    </div>
                </div>`;

            container.appendChild(el);
            calcTotalBobotPreview();
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function hapusKategoriKustom(btn) {
            const item = btn.closest('.kategori-kustom-item');
            if (item) {
                item.style.opacity = '0';
                item.style.transform = 'scale(0.95)';
                item.style.transition = 'all 0.15s ease';
                setTimeout(() => { item.remove(); calcTotalBobotPreview(); }, 150);
            }
        }
    </script>
</body>
</html>
