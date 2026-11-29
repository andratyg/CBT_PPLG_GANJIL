@extends('layouts.app')

@section('title', 'Nilai Saya | Aksara Wikrama')
@section('active_nav', 'nilai')

@push('style')
    <style>
        @media print {
            nav, footer, .no-print, #pilih-nama-modal { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
@endpush

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#354E5D] border border-[#4E7B7D]/50 text-[#D4E6DF] text-xs font-semibold tracking-wide mb-3">
                        <i class="ri-bar-chart-2-line text-sm" aria-hidden="true"></i>
                        <span>Rapor Evaluasi Belajar</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#F5E7CC] tracking-tight">
                        Nilai <span class="italic text-[#F2B5A7]">Saya</span>
                    </h1>
                    <p class="mt-2 text-sm text-[#DCE6EA] max-w-2xl leading-relaxed">
                        Pantau perkembangan nilai tugas, hasil evaluasi kuis, kehadiran kelas, dan unduh buku nilai pribadimu.
                    </p>
                </div>

                <div class="w-full md:w-auto">
                    <button type="button" onclick="openStudentModal()" class="w-full md:w-auto bg-[#F7EEDB] hover:bg-[#EFE1C9] border border-[#DFCEB2] rounded-2xl px-4 py-3 flex items-center justify-between gap-4 transition group cursor-pointer text-left min-h-[56px]">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-[#B83B2A] text-white font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $activeSiswa ? strtoupper(substr($activeSiswa->nama, 0, 2)) : 'SW' }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-sm font-bold text-[#17242C] group-hover:text-[#9C3022] transition block leading-snug truncate">
                                    {{ $activeSiswa ? $activeSiswa->nama : 'Pilih Siswa' }}
                                </span>
                                <span class="text-xs text-[#374B58] font-medium block mt-0.5 truncate">
                                    {{ $activeSiswa ? ($activeSiswa->rombel ?? 'Kelas X') . ' • NIS ' . ($activeSiswa->nis ?? '-') : 'Belum dipilih' }}
                                </span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-[#9C3022] bg-[#EFE1C9] border border-[#DFCEB2] px-2.5 py-1 rounded-lg shrink-0">
                            Ganti Siswa
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    @php
        $totalPresensi = ($kehadiranStats['hadir'] ?? 0) + ($kehadiranStats['izin'] ?? 0) + ($kehadiranStats['sakit'] ?? 0) + ($kehadiranStats['alpa'] ?? 0);
        $barWidthPersen = $totalPresensi > 0 ? ($kehadiranStats['persentase'] ?? 0) : 0;
        $sumTotal = max(1, (int) ($summaryStatus['total'] ?? 0));
        $pctTuntas = round((($summaryStatus['tuntas'] ?? 0) / $sumTotal) * 100);
        $pctRemedial = round((($summaryStatus['remedial'] ?? 0) / $sumTotal) * 100);
        $pctBelum = max(0, 100 - $pctTuntas - $pctRemedial);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-10 space-y-7">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            <button type="button" onclick="switchTab('tugas')" class="text-left bg-[#F7EEDB] hover:border-[#B83B2A]/60 rounded-2xl border border-[#DFCEB2] p-6 shadow-sm flex flex-col justify-between transition cursor-pointer">
                <div class="flex items-center justify-between gap-3 w-full">
                    <span class="text-sm font-bold text-[#374B58]">Rata-rata Nilai Tugas</span>
                    <div class="w-10 h-10 rounded-xl bg-[#243642] text-[#F5E7CC] flex items-center justify-center shrink-0 text-lg">
                        <i class="ri-book-open-line" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2.5">
                    <span class="font-display text-3xl sm:text-4xl font-bold text-[#17242C] tracking-tight">{{ number_format($rataTugas, 1) }}</span>
                    <span class="text-xs font-semibold text-[#374B58]">Dari {{ count($rekapTugas) }} tugas</span>
                </div>
            </button>

            <button type="button" onclick="switchTab('kuis')" class="text-left bg-[#F7EEDB] hover:border-[#3F6769]/60 rounded-2xl border border-[#DFCEB2] p-6 shadow-sm flex flex-col justify-between transition cursor-pointer">
                <div class="flex items-center justify-between gap-3 w-full">
                    <span class="text-sm font-bold text-[#374B58]">Rata-rata Nilai Kuis</span>
                    <div class="w-10 h-10 rounded-xl bg-[#3F6769] text-white flex items-center justify-center shrink-0 text-lg">
                        <i class="ri-medal-line" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2.5">
                    <span class="font-display text-3xl sm:text-4xl font-bold text-[#17242C] tracking-tight">{{ number_format($rataKuis, 1) }}</span>
                    <span class="text-xs font-semibold text-[#374B58]">Dari {{ count($rekapKuis) }} kuis</span>
                </div>
            </button>

            <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-bold text-[#374B58]">Total Poin Keaktifan</span>
                    <div class="w-10 h-10 rounded-xl bg-[#B83B2A] text-white flex items-center justify-center shrink-0 text-lg">
                        <i class="ri-star-smile-line" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2.5">
                    <span class="font-display text-3xl sm:text-4xl font-bold tracking-tight {{ $totalKeaktifan > 0 ? 'text-emerald-800' : ($totalKeaktifan < 0 ? 'text-rose-800' : 'text-[#17242C]') }}">
                        {{ $totalKeaktifan > 0 ? '+' : '' }}{{ $totalKeaktifan }}
                    </span>
                    @php
                        if ($totalKeaktifan >= 20) {
                            $keaktifanStatus = ['Sangat Aktif', 'text-emerald-800'];
                        } elseif ($totalKeaktifan >= 10) {
                            $keaktifanStatus = ['Aktif', 'text-amber-800'];
                        } elseif ($totalKeaktifan > 0) {
                            $keaktifanStatus = ['Cukup Aktif', 'text-[#3F6769]'];
                        } elseif ($totalKeaktifan === 0) {
                            $keaktifanStatus = ['Standar', 'text-[#374B58]'];
                        } else {
                            $keaktifanStatus = ['Perlu Ditingkatkan', 'text-rose-800'];
                        }
                    @endphp
                    <span class="text-xs sm:text-sm font-bold {{ $keaktifanStatus[1] }}">{{ $keaktifanStatus[0] }}</span>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="shrink-0">
                    <span class="text-[11px] font-bold text-[#374B58] tracking-wider uppercase block">KEHADIRAN KELAS</span>
                    <div class="flex items-baseline gap-2.5 mt-1">
                        <span class="font-display text-3xl sm:text-4xl font-bold text-[#17242C]">{{ $totalPresensi > 0 ? $kehadiranStats['persentase'] . '%' : '-' }}</span>
                        <span class="text-sm font-bold {{ $totalPresensi > 0 ? 'text-emerald-800' : 'text-[#374B58]' }}">{{ $kehadiranStats['keterangan'] }}</span>
                    </div>
                </div>

                <div class="flex-grow max-w-3xl">
                    <div class="w-full bg-[#EFE1C9] border border-[#DFCEB2] rounded-full h-3.5 overflow-hidden">
                        <div class="bg-[#3F6769] h-3.5 rounded-full transition-all duration-500" style="width: {{ $barWidthPersen }}%;"></div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-3 text-xs font-semibold text-[#374B58]">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            Hadir: <strong class="text-[#17242C]">{{ $kehadiranStats['hadir'] }}</strong>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#3F6769]"></span>
                            Izin: <strong class="text-[#17242C]">{{ $kehadiranStats['izin'] }}</strong>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                            Sakit: <strong class="text-[#17242C]">{{ $kehadiranStats['sakit'] }}</strong>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-700"></span>
                            Alpa: <strong class="text-[#17242C]">{{ $kehadiranStats['alpa'] }}</strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 pt-5 border-b border-[#DFCEB2] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-5 sm:space-x-7 overflow-x-auto">
                    <button
                        type="button"
                        id="tab-btn-excel"
                        onclick="switchTab('excel')"
                        class="pb-4 font-bold text-sm text-[#9C3022] border-b-2 border-[#B83B2A] transition cursor-pointer whitespace-nowrap flex items-center gap-2"
                    >
                        <i class="ri-table-line text-base" aria-hidden="true"></i>
                        <span>Buku Nilai Excel Saya</span>
                        @if($summaryStatus['belum'] > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">{{ $summaryStatus['belum'] }} Belum</span>
                        @endif
                    </button>
                    <button
                        type="button"
                        id="tab-btn-tugas"
                        onclick="switchTab('tugas')"
                        class="pb-4 font-semibold text-sm text-[#374B58] hover:text-[#17242C] border-b-2 border-transparent transition cursor-pointer whitespace-nowrap"
                    >
                        Nilai Tugas ({{ count($rekapTugas) }})
                    </button>
                    <button
                        type="button"
                        id="tab-btn-kuis"
                        onclick="switchTab('kuis')"
                        class="pb-4 font-semibold text-sm text-[#374B58] hover:text-[#17242C] border-b-2 border-transparent transition cursor-pointer whitespace-nowrap"
                    >
                        Nilai Kuis &amp; Ujian ({{ count($rekapKuis) }})
                    </button>
                </div>

                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] text-[#243642] text-xs font-bold self-start sm:self-auto mb-3 sm:mb-0">
                    <i class="ri-information-line text-sm text-[#9C3022] shrink-0" aria-hidden="true"></i>
                    <span>Kriteria Ketuntasan Minimal (KKM): 75</span>
                </div>
            </div>

            {{-- TAB 0: EXCEL --}}
            <div id="tab-content-excel" class="p-5 sm:p-7 space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-4 bg-[#EFE1C9] rounded-xl border border-[#DFCEB2]">
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-[#374B58] uppercase tracking-wider block">FILTER STATUS PENGERJAAN</span>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <button type="button" onclick="filterExcel('semua')" id="btn-filter-semua" class="filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#243642] text-[#F5E7CC] transition cursor-pointer min-h-[36px]">
                                Semua ({{ $summaryStatus['total'] }})
                            </button>
                            <button type="button" onclick="filterExcel('belum')" id="btn-filter-belum" class="filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#F7EEDB] text-amber-900 border border-amber-300 hover:bg-amber-50 transition cursor-pointer inline-flex items-center gap-1.5 min-h-[36px]">
                                <span class="w-2 h-2 rounded-full bg-amber-600 inline-block"></span>
                                <span>Belum Dikerjakan ({{ $summaryStatus['belum'] }})</span>
                            </button>
                            <button type="button" onclick="filterExcel('remedial')" id="btn-filter-remedial" class="filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#F7EEDB] text-rose-900 border border-rose-300 hover:bg-rose-50 transition cursor-pointer inline-flex items-center gap-1.5 min-h-[36px]">
                                <span class="w-2 h-2 rounded-full bg-rose-700 inline-block"></span>
                                <span>Di Bawah KKM ({{ $summaryStatus['remedial'] }})</span>
                            </button>
                            <button type="button" onclick="filterExcel('tuntas')" id="btn-filter-tuntas" class="filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#F7EEDB] text-emerald-900 border border-emerald-300 hover:bg-emerald-50 transition cursor-pointer inline-flex items-center gap-1.5 min-h-[36px]">
                                <span class="w-2 h-2 rounded-full bg-emerald-700 inline-block"></span>
                                <span>Tuntas ({{ $summaryStatus['tuntas'] }})</span>
                            </button>
                        </div>

                        @if(($summaryStatus['total'] ?? 0) > 0)
                            <div class="mt-3 max-w-md">
                                <div class="w-full h-2 rounded-full bg-[#DFCEB2] overflow-hidden flex">
                                    <div style="width: {{ $pctTuntas }}%" class="bg-emerald-700 h-full" title="Tuntas"></div>
                                    <div style="width: {{ $pctRemedial }}%" class="bg-rose-700 h-full" title="Di Bawah KKM"></div>
                                    <div style="width: {{ $pctBelum }}%" class="bg-amber-600 h-full" title="Belum / Menunggu"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 lg:text-right">
                        <div>
                            <span class="text-[11px] font-bold text-[#374B58] tracking-wider uppercase block">CARI &amp; EKSPOR RAPOR</span>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <div class="flex items-center gap-2 px-3 py-1.5 bg-white/85 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25">
                                    <i class="ri-search-line text-[#9C3022]" aria-hidden="true"></i>
                                    <label for="excel-search-input" class="sr-only">Cari judul atau kode evaluasi</label>
                                    <input type="text" id="excel-search-input" placeholder="Cari evaluasi / kode..." oninput="applyExcelFilters()" class="bg-transparent text-xs text-[#17242C] placeholder-[#6B5D47] focus:outline-none w-36 sm:w-44 min-h-[26px]" />
                                </div>
                                <button type="button" onclick="exportExcelCsv()" title="Unduh CSV" class="no-print px-3 py-2 rounded-xl bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer min-h-[38px]">
                                    <i class="ri-file-excel-2-line" aria-hidden="true"></i>
                                    <span class="hidden sm:inline">CSV</span>
                                </button>
                                <button type="button" onclick="window.print()" title="Cetak Rapor" class="no-print px-3 py-2 rounded-xl bg-[#3F6769] hover:bg-[#2F5254] text-white text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer min-h-[38px]">
                                    <i class="ri-printer-line" aria-hidden="true"></i>
                                    <span class="hidden sm:inline">Cetak</span>
                                </button>
                            </div>
                        </div>

                        <div>
                            <span class="text-[11px] font-bold text-[#374B58] uppercase tracking-wider block">TOTAL CAPAIAN TUNTAS</span>
                            <div class="flex items-center lg:justify-end gap-2 mt-1">
                                <span class="font-display text-2xl font-bold text-emerald-800">{{ $summaryStatus['tuntas'] }} / {{ $summaryStatus['total'] }}</span>
                                <span class="text-xs text-[#374B58] font-medium">Evaluasi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border border-[#C9B38F] rounded-xl overflow-hidden bg-white/80">
                    <div class="p-3 bg-[#EFE1C9] border-b border-[#C9B38F] flex flex-wrap items-center justify-between gap-2 text-xs text-[#17242C] font-mono">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="px-2 py-0.5 bg-emerald-800 text-white rounded font-bold text-[10px]">XLS</span>
                            <span id="excel-sheet-filename" class="font-bold text-[#17242C] truncate">LEMBAR_NILAI_{{ strtoupper(str_replace(' ', '_', $activeSiswa ? $activeSiswa->nama : 'SISWA')) }}.XLSX</span>
                        </div>
                        <span class="text-[11px] text-[#374B58]">Standar KKM: 75.0</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs border-collapse border border-[#DFCEB2] font-sans" id="tabel-excel-siswa">
                            <thead>
                                <tr class="bg-[#243642] text-[#F5E7CC] font-bold uppercase tracking-wider text-[11px] text-center">
                                    <th class="p-3 border border-[#354E5D] w-12">NO</th>
                                    <th class="p-3 border border-[#354E5D] w-24">KODE</th>
                                    <th class="p-3 border border-[#354E5D] w-24">KATEGORI</th>
                                    <th class="p-3 border border-[#354E5D] text-left min-w-[220px]">JUDUL EVALUASI &amp; PEMBELAJARAN</th>
                                    <th class="p-3 border border-[#354E5D] w-32">BATAS WAKTU</th>
                                    <th class="p-3 border border-[#354E5D] w-16">KKM</th>
                                    <th class="p-3 border border-[#354E5D] w-24">NILAI SAYA</th>
                                    <th class="p-3 border border-[#354E5D] w-40">STATUS CAPAIAN</th>
                                    <th class="p-3 border border-[#354E5D] w-36 text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#DFCEB2]">
                                @forelse($bukuNilaiExcelSiswa as $item)
                                    @php
                                        $key = $item['status_key'];
                                        $rowBg = 'bg-[#F7EEDB]/60';
                                        if ($key === 'belum') $rowBg = 'bg-amber-50/70';
                                        elseif ($key === 'remedial') $rowBg = 'bg-rose-50/70';
                                        elseif ($key === 'tuntas') $rowBg = 'bg-emerald-50/60';
                                    @endphp
                                    <tr class="excel-row-item hover:bg-[#EFE1C9]/70 transition {{ $rowBg }}"
                                        data-status="{{ $key }}"
                                        data-search="{{ strtolower($item['kode'] . ' ' . $item['kategori'] . ' ' . $item['judul']) }}"
                                        data-csv-row="{{ implode('|', [$item['no'], $item['kode'], $item['kategori'], str_replace('|', ' ', $item['judul']), $item['deadline'], $item['kkm'], ($item['is_dirahasiakan'] ?? false) ? 'Dirahasiakan' : ($item['skor'] ?? '-'), $key]) }}">
                                        <td class="p-3 border border-[#DFCEB2] text-center font-bold text-[#374B58] bg-[#EFE1C9]/70">
                                            {{ $item['no'] }}
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center font-mono font-bold text-[#17242C]">
                                            {{ $item['kode'] }}
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $item['kategori'] === 'Tugas' ? 'bg-[#DDEAE6] text-[#17242C]' : ($item['kategori'] === 'Ujian' ? 'bg-[#F0DEC4] text-[#9C3022]' : 'bg-[#EFE1C9] text-[#243642]') }}">
                                                {{ $item['kategori'] }}
                                            </span>
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-left font-bold text-[#17242C] leading-snug">
                                            {{ $item['judul'] }}
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center text-[#374B58] text-xs">
                                            {{ $item['deadline'] }}
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center font-mono font-bold text-[#374B58]">
                                            {{ $item['kkm'] }}
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center font-mono">
                                            @if($item['is_dirahasiakan'] ?? false)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                    <i class="ri-lock-line" aria-hidden="true"></i>
                                                    <span>Dirahasiakan</span>
                                                </span>
                                            @elseif($item['is_hanya_ceklis'] ?? false)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold whitespace-nowrap {{ ($item['status_ceklis'] ?? '') === 'ceklis' ? 'bg-emerald-100 text-emerald-900' : (($item['status_ceklis'] ?? '') === 'kkm' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-rose-100 text-rose-900') }}">
                                                    @if(($item['status_ceklis'] ?? '') === 'ceklis')
                                                        <i class="ri-check-line text-sm" aria-hidden="true"></i>
                                                        <span>Ceklis</span>
                                                    @elseif(($item['status_ceklis'] ?? '') === 'kkm')
                                                        <i class="ri-error-warning-line text-sm" aria-hidden="true"></i>
                                                        <span>KKM (!)</span>
                                                    @else
                                                        <i class="ri-close-line text-sm" aria-hidden="true"></i>
                                                        <span>Silang</span>
                                                    @endif
                                                </span>
                                            @elseif($item['skor'] !== null)
                                                <span class="text-base font-black {{ $item['skor'] >= ($item['kkm'] ?? 75) ? 'text-emerald-800' : 'text-rose-800' }}">
                                                    {{ $item['skor'] }}
                                                </span>
                                            @else
                                                <span class="text-[#6B5D47] font-bold">-</span>
                                            @endif
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-center">
                                            @if($item['is_hanya_ceklis'] ?? false)
                                                @if(($item['status_ceklis'] ?? '') === 'ceklis')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                        <i class="ri-check-line" aria-hidden="true"></i>
                                                        <span>Tuntas</span>
                                                    </span>
                                                @elseif(($item['status_ceklis'] ?? '') === 'kkm')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-amber-100 text-amber-900 border border-amber-300">
                                                        <i class="ri-error-warning-line" aria-hidden="true"></i>
                                                        <span>Perlu Perbaikan</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-rose-100 text-rose-900 border border-rose-300">
                                                        <i class="ri-close-line" aria-hidden="true"></i>
                                                        <span>Belum Selesai</span>
                                                    </span>
                                                @endif
                                            @elseif($key === 'tuntas')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                    <i class="ri-check-line" aria-hidden="true"></i>
                                                    <span>Tuntas</span>
                                                </span>
                                            @elseif($key === 'remedial')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-rose-100 text-rose-900 border border-rose-300">
                                                    <i class="ri-close-line" aria-hidden="true"></i>
                                                    <span>Di Bawah KKM</span>
                                                </span>
                                            @elseif($key === 'belum')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-amber-100 text-amber-900 border border-amber-300">
                                                    <i class="ri-error-warning-line" aria-hidden="true"></i>
                                                    <span>Belum Dikerjakan</span>
                                                </span>
                                            @elseif($key === 'menunggu')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-[#DDEAE6] text-[#17242C] border border-[#9BB7B0]">
                                                    <i class="ri-time-line" aria-hidden="true"></i>
                                                    <span>Menunggu Penilaian</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap bg-amber-100 text-amber-900 border border-amber-300">
                                                    <i class="ri-lock-line" aria-hidden="true"></i>
                                                    <span>Dirahasiakan</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-3 border border-[#DFCEB2] text-right">
                                            @if(!empty($item['action_url']))
                                                @if($key === 'belum')
                                                    <a href="{{ $item['action_url'] }}" class="whitespace-nowrap inline-flex items-center gap-1 px-3 py-1.5 bg-[#B83B2A] hover:bg-[#9C3022] text-white rounded-lg font-bold text-xs shadow-2xs transition">
                                                        <span>{{ $item['action_label'] }}</span>
                                                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                                    </a>
                                                @elseif($key === 'remedial')
                                                    <span class="text-rose-800 font-bold text-xs inline-flex items-center gap-1">
                                                        <span>Perlu Remedial</span>
                                                    </span>
                                                @else
                                                    <span class="text-emerald-800 font-bold text-xs inline-flex items-center gap-1">
                                                        <span>Selesai</span>
                                                        <i class="ri-check-line" aria-hidden="true"></i>
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-xs font-medium text-[#374B58] italic">Buku Fisik</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="p-8 text-center text-[#374B58] text-xs">
                                            Belum ada data evaluasi pembelajaran.
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="excel-empty-filter-row" class="hidden bg-[#F7EEDB]">
                                    <td colspan="9" class="p-8 text-center text-[#374B58] text-xs">
                                        <p class="font-bold text-sm text-[#17242C]">Tidak ada evaluasi yang cocok dengan filter ini.</p>
                                        <button type="button" onclick="resetExcelFilters()" class="mt-3 px-4 py-2 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold cursor-pointer">
                                            Reset Filter
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 1: NILAI TUGAS + FILTER --}}
            <div id="tab-content-tugas" class="hidden">
                <div class="p-4 sm:p-5 bg-[#EFE1C9] border-b border-[#DFCEB2] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#374B58]">Rekap Nilai Tugas</span>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white/85 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25">
                        <i class="ri-search-line text-[#9C3022]" aria-hidden="true"></i>
                        <label for="tugas-tab-search" class="sr-only">Cari tugas</label>
                        <input type="text" id="tugas-tab-search" placeholder="Cari judul tugas..." oninput="filterSimpleTab('tugas-tab-search', '.tugas-tab-row')" class="bg-transparent text-xs text-[#17242C] placeholder-[#6B5D47] focus:outline-none w-full sm:w-52 min-h-[26px]" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-[#F5E7CC] border-b border-[#354E5D] bg-[#243642]">
                                <th class="py-4 px-6 sm:px-8">JUDUL TUGAS</th>
                                <th class="py-4 px-6 text-center sm:text-left">TANGGAL RILIS</th>
                                <th class="py-4 px-6 text-center">SKOR</th>
                                <th class="py-4 px-6 sm:px-8 text-right">STATUS KELULUSAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB2] font-medium">
                            @forelse ($rekapTugas as $item)
                                <tr class="tugas-tab-row hover:bg-[#EFE1C9]/60 transition" data-tab-search="{{ strtolower($item['judul']) }}">
                                    <td class="py-4 px-6 sm:px-8 font-bold text-[#17242C]">
                                        {{ $item['judul'] }}
                                    </td>
                                    <td class="py-4 px-6 text-[#374B58] text-xs sm:text-sm">
                                        {{ $item['tanggal'] }}
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        @if ($item['skor'] !== null)
                                            <span class="text-base font-extrabold {{ $item['is_lulus'] ? 'text-emerald-800' : 'text-rose-800' }}">
                                                {{ $item['skor'] }}
                                            </span>
                                        @else
                                            <span class="text-[#374B58] font-semibold">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 sm:px-8 text-right">
                                        @if ($item['status'] === 'Lulus KKM')
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                Lulus KKM
                                            </span>
                                        @elseif ($item['status'] === 'Belum Lulus')
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-rose-100 text-rose-900 border border-rose-300">
                                                Belum Lulus
                                            </span>
                                        @elseif ($item['status'] === 'Menunggu Penilaian')
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-[#DDEAE6] text-[#17242C] border border-[#9BB7B0]">
                                                Menunggu Penilaian
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-[#EFE1C9] text-[#374B58] border border-[#DFCEB2]">
                                                Belum Mengumpulkan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-[#374B58] text-xs">
                                        Belum ada data nilai tugas untuk siswa ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 2: NILAI KUIS + FILTER --}}
            <div id="tab-content-kuis" class="hidden">
                <div class="p-4 sm:p-5 bg-[#EFE1C9] border-b border-[#DFCEB2] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#374B58]">Rekap Nilai Kuis &amp; Ujian</span>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white/85 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25">
                        <i class="ri-search-line text-[#9C3022]" aria-hidden="true"></i>
                        <label for="kuis-tab-search" class="sr-only">Cari kuis atau ujian</label>
                        <input type="text" id="kuis-tab-search" placeholder="Cari judul kuis..." oninput="filterSimpleTab('kuis-tab-search', '.kuis-tab-row')" class="bg-transparent text-xs text-[#17242C] placeholder-[#6B5D47] focus:outline-none w-full sm:w-52 min-h-[26px]" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-[#F5E7CC] border-b border-[#354E5D] bg-[#243642]">
                                <th class="py-4 px-6 sm:px-8">JUDUL KUIS</th>
                                <th class="py-4 px-6 text-center sm:text-left">TANGGAL KUIS</th>
                                <th class="py-4 px-6 text-center">KKM</th>
                                <th class="py-4 px-6 text-center">SKOR</th>
                                <th class="py-4 px-6 sm:px-8 text-right">STATUS KELULUSAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFCEB2] font-medium">
                            @forelse ($rekapKuis as $item)
                                <tr class="kuis-tab-row hover:bg-[#EFE1C9]/60 transition" data-tab-search="{{ strtolower($item['judul']) }}">
                                    <td class="py-4 px-6 sm:px-8 font-bold text-[#17242C]">
                                        {{ $item['judul'] }}
                                    </td>
                                    <td class="py-4 px-6 text-[#374B58] text-xs sm:text-sm">
                                        {{ $item['tanggal'] }}
                                    </td>
                                    <td class="py-4 px-6 text-center font-mono text-xs font-bold text-[#374B58]">
                                        {{ $item['kkm'] ?? 75 }}
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        @if ($item['is_dirahasiakan'] ?? false)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                <i class="ri-lock-line" aria-hidden="true"></i>
                                                <span>Dirahasiakan</span>
                                            </span>
                                        @elseif ($item['skor'] !== null)
                                            <span class="text-base font-extrabold {{ $item['is_lulus'] ? 'text-emerald-800' : 'text-rose-800' }}">
                                                {{ $item['skor'] }}
                                            </span>
                                        @else
                                            <span class="text-[#374B58] font-semibold">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 sm:px-8 text-right">
                                        @if ($item['is_dirahasiakan'] ?? false)
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                Menunggu Pengumuman
                                            </span>
                                        @elseif ($item['status'] === 'Lulus KKM')
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                Lulus KKM
                                            </span>
                                        @elseif ($item['status'] === 'Belum Lulus')
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-rose-100 text-rose-900 border border-rose-300">
                                                Belum Lulus
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-md text-xs font-bold bg-[#EFE1C9] text-[#374B58] border border-[#DFCEB2]">
                                                Belum Dikerjakan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-[#374B58] text-xs">
                                        Belum ada data kuis yang dikerjakan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="pilih-nama-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-lg bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-8 animate-modal-pop max-h-[92vh] overflow-y-auto">
            <button type="button" onclick="closeStudentModal()" aria-label="Tutup dialog" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center transition cursor-pointer">
                <i class="ri-close-line text-lg" aria-hidden="true"></i>
            </button>

            <div class="text-center mb-5">
                <div class="w-12 h-12 rounded-2xl bg-[#243642] text-[#F5E7CC] flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="ri-user-search-line" aria-hidden="true"></i>
                </div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] text-[#9C3022] text-[11px] font-bold tracking-wide uppercase">
                    Masuk Sebagai Siapa?
                </span>
                <h2 class="mt-2 font-display text-xl sm:text-2xl font-bold text-[#17242C]">
                    Pilih Nama Siswa
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[#374B58]">
                    Saring berdasar rombel atau ketik namamu untuk membuka buku nilai pribadi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 mb-3">
                <button type="button" onclick="setModalRombelFilter('')" data-modal-rombel="" class="modal-rombel-pill px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#243642] text-[#F5E7CC] cursor-pointer">
                    Semua Rombel
                </button>
                @foreach(($daftarRombel ?? []) as $rmb)
                    <button type="button" onclick="setModalRombelFilter('{{ $rmb }}')" data-modal-rombel="{{ $rmb }}" class="modal-rombel-pill px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#EFE1C9] text-[#17242C] border border-[#DFCEB2] hover:bg-[#DFCEB2] cursor-pointer">
                        {{ $rmb }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-center px-3.5 py-2.5 bg-white/80 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25 focus-within:border-[#B83B2A] mb-4">
                <i class="ri-search-line text-[#9C3022] mr-2.5 shrink-0" aria-hidden="true"></i>
                <input type="text" id="nama-search-input" placeholder="Ketik nama siswa..." oninput="debouncedFilterChoices()" onkeydown="handleSearchKeydown(event)" class="w-full text-sm font-medium text-[#17242C] placeholder-[#7A6D5B] bg-transparent focus:outline-none" />
            </div>

            <div id="student-choices-container" class="space-y-2 max-h-60 overflow-y-auto pr-1">
                @foreach ($allStudents as $s)
                    @php
                        $isSelected = $activeSiswa && $activeSiswa->id === $s->id;
                    @endphp
                    <div
                        onclick="selectChoice({{ $s->id }})"
                        ondblclick="submitChosenStudent({{ $s->id }})"
                        id="choice-row-{{ $s->id }}"
                        data-id="{{ $s->id }}"
                        data-rombel="{{ $s->rombel ?? '' }}"
                        data-name="{{ strtolower($s->nama) }}"
                        data-display-name="{{ $s->nama }}"
                        title="Klik untuk memilih {{ $s->nama }}, atau klik 2x untuk langsung melihat rapor"
                        class="choice-item p-3 rounded-xl border transition-all cursor-pointer flex items-center justify-between {{ $isSelected ? 'border-2 border-[#B83B2A] bg-[#EFE1C9] font-bold text-[#9C3022]' : 'border-[#DFCEB2] hover:border-[#3F6769] bg-white/75 font-medium text-[#17242C]' }}"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="avatar-badge w-9 h-9 rounded-full {{ $isSelected ? 'bg-[#B83B2A] text-white' : 'bg-[#243642] text-[#F5E7CC]' }} flex items-center justify-center font-bold text-xs shrink-0 transition-colors">
                                {{ strtoupper(substr($s->nama, 0, 2)) }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm leading-tight truncate">{{ $s->nama }}</span>
                                <span class="text-[11px] text-[#374B58] font-normal truncate">{{ $s->rombel ?? 'Kelas X' }} &bull; NIS {{ $s->nis ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="check-circle w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all shrink-0 {{ $isSelected ? 'border-[#B83B2A] bg-[#B83B2A] text-white' : 'border-[#C9B38F]' }}">
                            @if ($isSelected)
                                <i class="ri-check-line text-xs font-bold" aria-hidden="true"></i>
                            @endif
                        </div>
                    </div>
                @endforeach
                <div id="no-students-found" class="hidden py-6 text-center text-xs text-[#374B58]">
                    Nama siswa tidak ditemukan.
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#DFCEB2]">
                <button type="button" id="lanjutkan-nilai-btn" onclick="submitChosenStudent()" class="w-full py-3.5 px-6 bg-[#B83B2A] hover:bg-[#9C3022] active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-sm transition cursor-pointer min-h-[46px] flex items-center justify-center gap-2">
                    <span>{{ $activeSiswa ? 'Lanjutkan sebagai ' . explode(' ', $activeSiswa->nama)[0] : 'Lanjutkan ke Nilai Saya' }}</span>
                    <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let chosenStudentId = {{ $activeSiswa ? $activeSiswa->id : 'null' }};
        let searchDebounceTimer = null;
        let modalRombelFilter = '';

        function getActiveTab() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('tab')) return urlParams.get('tab');
            if (!document.getElementById('tab-content-tugas')?.classList.contains('hidden')) return 'tugas';
            if (!document.getElementById('tab-content-kuis')?.classList.contains('hidden')) return 'kuis';
            return 'excel';
        }

        function switchTab(tab) {
            const tabExcel = document.getElementById('tab-btn-excel');
            const tabTugas = document.getElementById('tab-btn-tugas');
            const tabKuis = document.getElementById('tab-btn-kuis');
            const contentExcel = document.getElementById('tab-content-excel');
            const contentTugas = document.getElementById('tab-content-tugas');
            const contentKuis = document.getElementById('tab-content-kuis');

            const activeClass = "pb-4 font-bold text-sm text-[#9C3022] border-b-2 border-[#B83B2A] transition cursor-pointer whitespace-nowrap flex items-center gap-2";
            const inactiveClass = "pb-4 font-semibold text-sm text-[#374B58] hover:text-[#17242C] border-b-2 border-transparent transition cursor-pointer whitespace-nowrap flex items-center gap-2";

            if (tabExcel) tabExcel.className = (tab === 'excel') ? activeClass : inactiveClass;
            if (tabTugas) tabTugas.className = (tab === 'tugas') ? activeClass : inactiveClass;
            if (tabKuis) tabKuis.className = (tab === 'kuis') ? activeClass : inactiveClass;

            if (contentExcel) contentExcel.classList.toggle('hidden', tab !== 'excel');
            if (contentTugas) contentTugas.classList.toggle('hidden', tab !== 'tugas');
            if (contentKuis) contentKuis.classList.toggle('hidden', tab !== 'kuis');

            try {
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('tab', tab);
                window.history.replaceState({}, '', currentUrl.toString());
            } catch (e) {}
        }

        function filterSimpleTab(inputId, rowSelector) {
            const q = (document.getElementById(inputId)?.value || '').trim().toLowerCase();
            document.querySelectorAll(rowSelector).forEach(r => {
                const hay = r.getAttribute('data-tab-search') || '';
                r.classList.toggle('hidden', q !== '' && !hay.includes(q));
            });
        }

        let activeExcelStatus = 'semua';

        function filterExcel(status) {
            activeExcelStatus = status;

            const btnSemua = document.getElementById('btn-filter-semua');
            const btnBelum = document.getElementById('btn-filter-belum');
            const btnRemedial = document.getElementById('btn-filter-remedial');
            const btnTuntas = document.getElementById('btn-filter-tuntas');

            if (btnSemua && btnBelum && btnRemedial && btnTuntas) {
                [btnSemua, btnBelum, btnRemedial, btnTuntas].forEach(b => {
                    b.className = "filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#F7EEDB] text-[#17242C] border border-[#DFCEB2] hover:bg-[#EFE1C9] transition cursor-pointer min-h-[36px] inline-flex items-center gap-1.5";
                });

                if (status === 'semua') {
                    btnSemua.className = "filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#243642] text-[#F5E7CC] transition cursor-pointer min-h-[36px]";
                } else if (status === 'belum') {
                    btnBelum.className = "filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-700 text-white transition cursor-pointer min-h-[36px] inline-flex items-center gap-1.5";
                } else if (status === 'remedial') {
                    btnRemedial.className = "filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-700 text-white transition cursor-pointer min-h-[36px] inline-flex items-center gap-1.5";
                } else if (status === 'tuntas') {
                    btnTuntas.className = "filter-excel-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-800 text-white transition cursor-pointer min-h-[36px] inline-flex items-center gap-1.5";
                }
            }

            applyExcelFilters();
        }

        function applyExcelFilters() {
            const q = (document.getElementById('excel-search-input')?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.excel-row-item');
            let visibleCount = 0;

            rows.forEach(r => {
                const s = r.getAttribute('data-status');
                const txt = r.getAttribute('data-search') || '';
                const matchStatus = activeExcelStatus === 'semua' || activeExcelStatus === s;
                const matchText = !q || txt.includes(q);
                const show = matchStatus && matchText;
                r.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            const emptyRow = document.getElementById('excel-empty-filter-row');
            if (emptyRow) emptyRow.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
        }

        function resetExcelFilters() {
            const input = document.getElementById('excel-search-input');
            if (input) input.value = '';
            filterExcel('semua');
        }

        function exportExcelCsv() {
            const visibleRows = Array.from(document.querySelectorAll('.excel-row-item:not(.hidden)'));
            if (visibleRows.length === 0) {
                if (window.showPortalToast) window.showPortalToast('Tidak ada baris untuk diekspor', 'error');
                return;
            }
            const header = ['No', 'Kode', 'Kategori', 'Judul Evaluasi', 'Batas Waktu', 'KKM', 'Nilai', 'Status'];
            const csvLines = [header.join(',')];
            visibleRows.forEach(row => {
                const raw = (row.getAttribute('data-csv-row') || '').split('|');
                const escaped = raw.map(v => '"' + String(v).replace(/"/g, '""') + '"');
                csvLines.push(escaped.join(','));
            });
            const blob = new Blob([csvLines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            const fname = (document.getElementById('excel-sheet-filename')?.textContent || 'LEMBAR_NILAI').replace(/\.XLSX$/i, '.csv');
            a.href = url;
            a.download = fname;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
            if (window.showPortalToast) window.showPortalToast('Rekap nilai berhasil diunduh (CSV)');
        }

        function setModalRombelFilter(rmb) {
            modalRombelFilter = rmb;
            document.querySelectorAll('.modal-rombel-pill').forEach(btn => {
                const active = (btn.getAttribute('data-modal-rombel') || '') === rmb;
                btn.className = active
                    ? 'modal-rombel-pill px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#243642] text-[#F5E7CC] cursor-pointer'
                    : 'modal-rombel-pill px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#EFE1C9] text-[#17242C] border border-[#DFCEB2] hover:bg-[#DFCEB2] cursor-pointer';
            });
            filterStudentChoices();
        }

        function openStudentModal() {
            const modal = document.getElementById('pilih-nama-modal');
            if (modal) {
                modal.classList.remove('hidden');
                const input = document.getElementById('nama-search-input');
                if (input) {
                    input.value = '';
                    filterStudentChoices();
                    setTimeout(() => input.focus(), 120);
                }
            }
        }

        function closeStudentModal() {
            const modal = document.getElementById('pilih-nama-modal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function selectChoice(id) {
            chosenStudentId = id;

            document.querySelectorAll('.choice-item').forEach(el => {
                const isTarget = el.getAttribute('data-id') == id;

                if (isTarget) {
                    el.classList.remove('border-[#DFCEB2]', 'hover:border-[#3F6769]', 'bg-white/75', 'font-medium', 'text-[#17242C]');
                    el.classList.add('border-2', 'border-[#B83B2A]', 'bg-[#EFE1C9]', 'text-[#9C3022]', 'font-bold');

                    const btnLanjut = document.getElementById('lanjutkan-nilai-btn');
                    const studentName = el.getAttribute('data-display-name');
                    if (btnLanjut && studentName) {
                        btnLanjut.innerHTML = `<span>Lanjutkan sebagai ${studentName.split(' ')[0]}</span><i class="ri-arrow-right-line"></i>`;
                    }
                } else {
                    el.classList.remove('border-2', 'border-[#B83B2A]', 'bg-[#EFE1C9]', 'text-[#9C3022]', 'font-bold');
                    el.classList.add('border-[#DFCEB2]', 'hover:border-[#3F6769]', 'bg-white/75', 'font-medium', 'text-[#17242C]');
                }

                const avatar = el.querySelector('.avatar-badge');
                if (avatar) {
                    avatar.className = `avatar-badge w-9 h-9 rounded-full ${isTarget ? 'bg-[#B83B2A] text-white' : 'bg-[#243642] text-[#F5E7CC]'} flex items-center justify-center font-bold text-xs shrink-0 transition-colors`;
                }

                const circle = el.querySelector('.check-circle');
                if (circle) {
                    circle.className = `check-circle w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all shrink-0 ${isTarget ? 'border-[#B83B2A] bg-[#B83B2A] text-white' : 'border-[#C9B38F]'}`;
                    circle.innerHTML = isTarget ? '<i class="ri-check-line text-xs font-bold"></i>' : '';
                }
            });
        }

        function debouncedFilterChoices() {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                filterStudentChoices();
            }, 250);
        }

        function handleSearchKeydown(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const visibleRow = document.querySelector('.choice-item:not(.hidden)');
                if (visibleRow) {
                    const id = parseInt(visibleRow.getAttribute('data-id'));
                    pickStudentImmediately(id);
                } else if (chosenStudentId) {
                    submitChosenStudent(chosenStudentId);
                }
            }
        }

        function filterStudentChoices() {
            const query = document.getElementById('nama-search-input').value.toLowerCase().trim();
            let visibleCount = 0;

            document.querySelectorAll('.choice-item').forEach(el => {
                const name = el.getAttribute('data-name') || '';
                const rombel = el.getAttribute('data-rombel') || '';
                const matchesName = !query || name.includes(query);
                const matchesRombel = !modalRombelFilter || rombel === modalRombelFilter;
                const matches = matchesName && matchesRombel;
                el.classList.toggle('hidden', !matches);
                if (matches) visibleCount++;
            });

            const noResultEl = document.getElementById('no-students-found');
            if (noResultEl) {
                noResultEl.classList.toggle('hidden', visibleCount > 0);
            }
        }

        function pickStudentImmediately(id) {
            selectChoice(id);
            const btn = document.getElementById('lanjutkan-nilai-btn');
            if (btn) {
                btn.innerHTML = '<i class="ri-loader-4-line animate-spin text-base"></i><span>Memuat...</span>';
            }
            submitChosenStudent(id);
        }

        function submitChosenStudent(specificId = null) {
            let targetId = specificId || chosenStudentId;

            if (!targetId) {
                const visibleRow = document.querySelector('.choice-item:not(.hidden)');
                if (visibleRow) {
                    targetId = parseInt(visibleRow.getAttribute('data-id'));
                }
            }

            if (!targetId) {
                @if($activeSiswa)
                    targetId = {{ $activeSiswa->id }};
                @endif
            }

            if (targetId) {
                const btn = document.getElementById('lanjutkan-nilai-btn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="ri-loader-4-line animate-spin text-base"></i><span>Memuat Rapor...</span>';
                }
                localStorage.setItem('cbt_student_id', targetId);
                const currentTab = getActiveTab();
                window.location.href = `/nilai?siswa_id=${targetId}&tab=${currentTab}`;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const hasSiswaId = urlParams.has('siswa_id');
            const tabParam = urlParams.get('tab');

            if (tabParam && ['excel', 'tugas', 'kuis'].includes(tabParam)) {
                switchTab(tabParam);
            }

            @if(isset($activeSiswa) && $activeSiswa)
                localStorage.setItem('cbt_student_id', '{{ $activeSiswa->id }}');
                localStorage.setItem('cbt_student_name', '{{ addslashes($activeSiswa->nama) }}');
                localStorage.setItem('cbt_student_rombel', '{{ addslashes($activeSiswa->rombel ?? '') }}');
            @endif

            const savedId = localStorage.getItem('cbt_student_id');
            if (savedId) {
                const targetRow = document.getElementById(`choice-row-${savedId}`);
                if (targetRow) {
                    selectChoice(parseInt(savedId));
                }
            }

            @if($showPilihModal ?? false)
                if (savedId && !hasSiswaId) {
                    const currentTab = getActiveTab();
                    window.location.replace(`/nilai?siswa_id=${savedId}&tab=${currentTab}`);
                    return;
                }
                openStudentModal();
            @endif
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeStudentModal();
        });
        document.getElementById('pilih-nama-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStudentModal();
            }
        });
    </script>
@endpush
