@extends('layouts.app')

@section('title', 'Materi Pembelajaran | Aksara Wikrama')
@section('active_nav', 'materi')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10 sm:py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#354E5D] border border-[#4E7B7D]/50 text-[#D4E6DF] text-xs font-semibold tracking-wide mb-3">
                        <i class="ri-book-open-line text-sm" aria-hidden="true"></i>
                        <span>Modul Ajar &amp; Bahan Bacaan</span>
                    </span>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F5E7CC] tracking-tight leading-tight">
                        Materi <span class="italic text-[#F2B5A7]">Bahasa Indonesia</span>
                    </h1>

                    <p class="mt-3 text-sm sm:text-base text-[#DCE6EA] max-w-2xl leading-relaxed">
                        Kumpulan modul ajar terstruktur per bab dalam format PDF, slide presentasi, tautan referensi, dan video penjelasan Bahasa Indonesia.
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                        <div class="px-4 py-3 rounded-xl bg-[#1A2832] border border-[#354E5D] flex items-center justify-between gap-3 text-xs font-semibold">
                            <span class="inline-flex items-center gap-2 text-[#D1E0DC]">
                                <i class="ri-folder-3-line text-base text-[#F2B5A7]" aria-hidden="true"></i>
                                <span>{{ $totalBab ?? ($daftarBab ? count($daftarBab) : 0) }} Bab Tersedia</span>
                            </span>
                            <span class="text-[#F5E7CC] font-bold">{{ $totalMateri ?? 0 }} Bahan Ajar</span>
                        </div>

                        <div class="px-4 py-3 rounded-xl bg-[#1A2832] border border-[#354E5D]">
                            <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                                <span class="text-[#D1E0DC]">Progres Belajar Lokal</span>
                                <div class="flex items-center gap-2">
                                    <span id="materi-progress-text" class="text-[#9BB7B0] font-bold">0 / {{ $totalMateri ?? 0 }}</span>
                                    <button type="button" id="materi-reset-progress-btn" onclick="resetAllMateriDone()" class="hidden text-[11px] text-[#F39682] hover:underline cursor-pointer font-semibold">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#354E5D] overflow-hidden">
                                <div id="materi-progress-bar" class="h-full bg-[#B83B2A] rounded-full transition-all duration-300" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 flex justify-start lg:justify-end">
                    <div class="w-full max-w-xs bg-[#F7EEDB] p-2.5 rounded-2xl border border-[#DFCEB2] shadow-lg">
                        <div class="overflow-hidden rounded-xl aspect-[4/3] bg-[#DFCEB2]">
                            <img src="{{ asset('images/guest/card-materi-1.jpg') }}" alt="Ilustrasi rak modul dan bahan belajar Bahasa Indonesia" class="w-full h-full object-cover">
                        </div>
                        <div class="pt-2.5 px-1 flex items-center justify-between text-xs text-[#243642] font-semibold">
                            <span>Arsip Modul Siswa</span>
                            <span class="text-[#9C3022]">Akses Bebas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $materiViewerMap = [];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        @if ($daftarBab && count($daftarBab) > 0)
            {{-- Toolbar Interaktif: Cari, Filter Tipe File, Filter Selesai, dan Lompat BAB --}}
            <div class="bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl p-4 sm:p-5 mb-8 space-y-4 shadow-xs">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 px-3.5 py-2 bg-white/85 border border-[#DFCEB2] rounded-xl flex-1 focus-within:ring-2 focus-within:ring-[#B83B2A]/25 focus-within:border-[#B83B2A]">
                        <i class="ri-search-line text-[#9C3022] text-base shrink-0" aria-hidden="true"></i>
                        <label for="materi-search-input" class="sr-only">Cari materi pembelajaran</label>
                        <input type="text"
                               id="materi-search-input"
                               placeholder="Cari judul materi, topik, atau nama bab..."
                               oninput="applyMateriFilters()"
                               class="w-full bg-transparent text-sm text-[#17242C] placeholder-[#6B5D47] focus:outline-none min-h-[34px]" />
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach(['ALL' => 'Semua', 'PDF' => 'PDF', 'VIDEO' => 'Video', 'WORD' => 'DOCX', 'PPT' => 'Slide', 'LINK' => 'Tautan'] as $keyType => $labelType)
                            <button type="button"
                                    onclick="setMateriTypeFilter('{{ $keyType }}')"
                                    data-materi-type="{{ $keyType }}"
                                    class="materi-type-btn px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] {{ $keyType === 'ALL' ? 'bg-[#243642] text-[#F5E7CC]' : 'bg-[#EFE1C9] text-[#17242C] border border-[#DFCEB2] hover:bg-[#E4D1B1]' }}">
                                {{ $labelType }}
                            </button>
                        @endforeach

                        <button type="button"
                                id="btn-filter-uncompleted"
                                onclick="toggleOnlyUncompleted()"
                                class="px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] bg-[#EFE1C9] text-[#9C3022] border border-[#DFCEB2] hover:bg-[#E4D1B1] inline-flex items-center gap-1.5">
                            <i class="ri-focus-2-line" aria-hidden="true"></i>
                            <span>Belum Selesai</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[#DFCEB2]">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#374B58] mr-1">Lompat ke Bab:</span>
                        @foreach ($daftarBab as $bab)
                            @php
                                $navMateriList = $bab->materi ?? ($bab['materi'] ?? collect());
                                $rawNavTitle = $bab->nama_bab ?? ($bab['judul'] ?? 'Bab Pembelajaran');
                                $navBadge = 'BAB ' . $loop->iteration;
                                if (preg_match('/^(BAB\s+[IVXLCDM\d]+)\s*[:—–\-]\s*(.*)$/iu', $rawNavTitle, $mNav)) {
                                    $navBadge = strtoupper(trim($mNav[1]));
                                } elseif (($bab->id ?? 0) === 0) {
                                    $navBadge = $bab['kode'] ?? ('BAB ' . $loop->iteration);
                                }
                            @endphp
                            @if ($navMateriList->isNotEmpty() || !empty($bab['materi']))
                                <a href="#bab-{{ $bab->id ?? $loop->iteration }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EFE1C9] hover:bg-[#E4D1B1] border border-[#DFCEB2] text-xs font-semibold text-[#17242C] transition min-h-[36px]">
                                    <i class="ri-bookmark-line text-[#9C3022]" aria-hidden="true"></i>
                                    <span>{{ $navBadge }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    <span id="materi-result-count" class="text-xs font-bold text-[#374B58]">
                        Menampilkan {{ $totalMateri ?? 0 }} materi
                    </span>
                </div>
            </div>
        @endif

        <div id="materi-chapters-container" class="space-y-10">
            @forelse ($daftarBab as $bab)
                @php
                    $rawTitle = $bab->nama_bab ?? ($bab['judul'] ?? 'Bab Pembelajaran');
                    if (preg_match('/^(BAB\s+[IVXLCDM\d]+)\s*[:—–\-]\s*(.*)$/iu', $rawTitle, $matches)) {
                        $kodeBab = strtoupper(trim($matches[1]));
                        $judulBab = trim($matches[2]);
                    } elseif (($bab->id ?? 0) === 0) {
                        $kodeBab = $bab['kode'] ?? ('BAB ' . ($loop->iteration));
                        $judulBab = $rawTitle;
                    } else {
                        $kodeBab = 'BAB ' . ($loop->iteration);
                        $judulBab = $rawTitle;
                    }
                    $materiList = $bab->materi ?? ($bab['materi'] ?? collect());
                    $babAnchorId = 'bab-' . ($bab->id ?? $loop->iteration);
                @endphp

                @if($materiList->isNotEmpty() || !empty($bab['materi']))
                    <section id="{{ $babAnchorId }}" class="bab-section scroll-mt-24">
                        <button type="button"
                                onclick="toggleBabAccordion('{{ $babAnchorId }}')"
                                aria-expanded="true"
                                class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-3 border-b border-[#DFCEB2] text-left cursor-pointer group">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="px-3 py-1 rounded-lg bg-[#243642] text-[#F5E7CC] text-xs font-bold tracking-wider uppercase">
                                    {{ $kodeBab }}
                                </span>
                                <h2 class="font-display text-xl sm:text-2xl font-bold text-[#17242C] group-hover:text-[#9C3022] transition-colors tracking-tight">
                                    {{ $judulBab }}
                                </h2>
                            </div>
                            <span class="inline-flex items-center gap-2 shrink-0">
                                <span class="bab-visible-count text-xs font-semibold text-[#374B58]">
                                    {{ $materiList->count() }} Bahan Ajar
                                </span>
                                <i id="chevron-{{ $babAnchorId }}" class="ri-arrow-up-s-line text-lg text-[#374B58] transition-transform duration-200" aria-hidden="true"></i>
                            </span>
                        </button>

                        <div id="content-{{ $babAnchorId }}">
                            @if (!empty($bab['deskripsi']))
                                <p class="text-sm text-[#374B58] mb-5 leading-relaxed max-w-3xl">
                                    {{ $bab['deskripsi'] }}
                                </p>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                                @foreach ($materiList as $item)
                                    @php
                                        $itemId = (string) ($item->id ?? ($loop->parent->iteration . '-' . $loop->iteration));
                                        $tipeRaw = strtoupper($item->jenis_file ?? ($item['tipe'] ?? 'PDF'));
                                        $tipeFilterKey = in_array($tipeRaw, ['DOC', 'DOCX', 'WORD']) ? 'WORD' : $tipeRaw;
                                        $judul = $item->judul ?? ($item['judul'] ?? 'Materi Pembelajaran');
                                        $deskripsi = $item->deskripsi ?? ($item['deskripsi'] ?? null);
                                        $urlEksternal = $item->url_eksternal ?? ($item['url'] ?? null);
                                        $pathFile = $item->path_file ?? null;
                                        $pertemuanKe = $item->pertemuan ? $item->pertemuan->pertemuan_ke : null;

                                        $badgeMap = [
                                            'VIDEO' => ['bg-rose-100 text-rose-900 border-rose-300', 'ri-play-circle-line', 'VIDEO', 'Video pembelajaran'],
                                            'PPT' => ['bg-amber-100 text-amber-900 border-amber-300', 'ri-slideshow-line', 'SLIDE', 'Slide presentasi'],
                                            'WORD' => ['bg-[#DDEAE6] text-[#17242C] border-[#9BB7B0]', 'ri-file-word-line', 'DOCX', 'Dokumen materi'],
                                            'DOC' => ['bg-[#DDEAE6] text-[#17242C] border-[#9BB7B0]', 'ri-file-word-line', 'DOCX', 'Dokumen materi'],
                                            'DOCX' => ['bg-[#DDEAE6] text-[#17242C] border-[#9BB7B0]', 'ri-file-word-line', 'DOCX', 'Dokumen materi'],
                                            'LINK' => ['bg-emerald-100 text-emerald-900 border-emerald-300', 'ri-links-line', 'TAUTAN', 'Tautan referensi'],
                                        ];
                                        $badge = $badgeMap[$tipeRaw] ?? ['bg-[#F0DEC4] text-[#9C3022] border-[#DFCEB2]', 'ri-file-pdf-2-line', $tipeRaw, 'Dokumen PDF'];
                                        $searchString = strtolower($kodeBab . ' ' . $judulBab . ' ' . $judul . ' ' . ($deskripsi ?? '') . ' ' . $tipeRaw);

                                        $fileHref = $urlEksternal ?: ($pathFile ? asset('storage/' . $pathFile) : null);
                                        $materiViewerMap[$itemId] = [
                                            'id'        => $itemId,
                                            'bab'       => $kodeBab . ' - ' . $judulBab,
                                            'judul'     => $judul,
                                            'tipe'      => $badge[2],
                                            'tipe_raw'  => $tipeRaw,
                                            'pertemuan' => $pertemuanKe ? 'Pertemuan ' . $pertemuanKe : 'Bahan Ajar',
                                            'deskripsi' => $deskripsi ?: 'Silakan buka atau unduh berkas untuk mempelajari materi ini secara mandiri.',
                                            'href'      => $fileHref,
                                            'is_file'   => !empty($pathFile) && empty($urlEksternal),
                                        ];
                                    @endphp

                                    <article
                                        data-materi-id="{{ $itemId }}"
                                        data-tipe="{{ $tipeFilterKey }}"
                                        data-search="{{ $searchString }}"
                                        class="materi-card bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-5 sm:p-6 flex flex-col justify-between shadow-sm hover:-translate-y-0.5 hover:shadow-md hover:border-[#B83B2A] transition-all duration-200">
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-4">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-xs font-bold tracking-wide uppercase {{ $badge[0] }}">
                                                    <i class="{{ $badge[1] }} text-sm" aria-hidden="true"></i>
                                                    <span>{{ $badge[2] }}</span>
                                                </span>

                                                @if ($pertemuanKe)
                                                    <span class="text-xs font-semibold text-[#374B58] bg-[#EFE1C9] px-2.5 py-1 rounded-md border border-[#DFCEB2]">
                                                        Pertemuan {{ $pertemuanKe }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h3 class="text-base sm:text-lg font-bold text-[#17242C] leading-snug mb-2">
                                                {{ $judul }}
                                            </h3>

                                            @if(!empty($deskripsi))
                                                <p class="text-xs sm:text-sm text-[#374B58] leading-relaxed line-clamp-3">
                                                    {{ $deskripsi }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="pt-4 mt-5 border-t border-[#DFCEB2] flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-1.5">
                                                <button type="button"
                                                        id="done-btn-{{ $itemId }}"
                                                        onclick="toggleMateriDone('{{ $itemId }}')"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#E4D1B1] text-[#374B58] transition cursor-pointer min-h-[36px]"
                                                        title="Tandai materi ini sudah dipelajari">
                                                    <i class="ri-checkbox-blank-circle-line text-sm" aria-hidden="true"></i>
                                                    <span>Tandai Selesai</span>
                                                </button>
                                                <button type="button"
                                                        onclick="openMateriViewer('{{ $itemId }}')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold border border-[#DFCEB2] bg-white/80 hover:bg-[#EFE1C9] text-[#243642] transition cursor-pointer min-h-[36px]"
                                                        title="Pratinjau dan detail materi">
                                                    <i class="ri-eye-line text-sm" aria-hidden="true"></i>
                                                    <span>Detail</span>
                                                </button>
                                            </div>

                                            @if ($tipeRaw === 'VIDEO')
                                                @if ($urlEksternal || $pathFile)
                                                    <button type="button" onclick="openMateriViewer('{{ $itemId }}')"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#B83B2A] hover:bg-[#9C3022] text-white transition cursor-pointer min-h-[38px]">
                                                        <span>Tonton</span>
                                                        <i class="ri-play-fill text-sm" aria-hidden="true"></i>
                                                    </button>
                                                @else
                                                    <button type="button" onclick="handleOpenMaterial('{{ addslashes($judul) }}', 'VIDEO')"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#B83B2A] hover:bg-[#9C3022] text-white transition cursor-pointer min-h-[38px]">
                                                        <span>Tonton</span>
                                                        <i class="ri-play-fill text-sm" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            @elseif ($tipeRaw === 'LINK')
                                                @if ($urlEksternal)
                                                    <a href="{{ $urlEksternal }}" target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#3F6769] hover:bg-[#2F5254] text-white transition min-h-[38px]">
                                                        <span>Buka Link</span>
                                                        <i class="ri-external-link-line text-sm" aria-hidden="true"></i>
                                                    </a>
                                                @else
                                                    <button type="button" onclick="handleOpenMaterial('{{ addslashes($judul) }}', 'LINK')"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#3F6769] hover:bg-[#2F5254] text-white transition cursor-pointer min-h-[38px]">
                                                        <span>Buka Link</span>
                                                        <i class="ri-external-link-line text-sm" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if ($pathFile)
                                                    <a href="{{ asset('storage/' . $pathFile) }}" target="_blank" download
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] transition min-h-[38px]">
                                                        <span>Unduh</span>
                                                        <i class="ri-download-2-line text-sm" aria-hidden="true"></i>
                                                    </a>
                                                @elseif ($urlEksternal)
                                                    <a href="{{ $urlEksternal }}" target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#3F6769] hover:bg-[#2F5254] text-white transition min-h-[38px]">
                                                        <span>Buka</span>
                                                        <i class="ri-external-link-line text-sm" aria-hidden="true"></i>
                                                    </a>
                                                @else
                                                    <button type="button" onclick="handleDownloadMaterial('{{ addslashes($judul) }}', '{{ $tipeRaw }}')"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] transition cursor-pointer min-h-[38px]">
                                                        <span>Unduh</span>
                                                        <i class="ri-download-2-line text-sm" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif
            @empty
                <div class="py-14 px-6 text-center bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] shadow-sm max-w-xl mx-auto my-8">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#EFE1C9] border border-[#DFCEB2] text-[#243642] flex items-center justify-center text-3xl">
                        <i class="ri-book-open-line" aria-hidden="true"></i>
                    </div>
                    <h2 class="font-display text-xl font-bold text-[#17242C] mb-2">Belum Ada Materi Pembelajaran</h2>
                    <p class="text-sm text-[#374B58] leading-relaxed">
                        Guru belum mengunggah bahan ajar ke portal ini. Silakan cek kembali nanti atau hubungi pengajar.
                    </p>
                </div>
            @endforelse
        </div>

        <div id="materi-empty-filter" class="hidden py-12 px-6 text-center bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] max-w-xl mx-auto mt-6">
            <i class="ri-search-eye-line text-3xl text-[#9C3022] mb-2 inline-block" aria-hidden="true"></i>
            <h3 class="font-display text-xl font-bold text-[#17242C]">Materi Tidak Ditemukan</h3>
            <p class="text-sm text-[#374B58] mt-1">Tidak ada materi yang sesuai dengan pencarian atau filter tipe saat ini.</p>
            <button type="button" onclick="resetMateriFilters()"
                    class="mt-4 px-5 py-2.5 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold cursor-pointer min-h-[42px]">
                Reset Pencarian &amp; Filter
            </button>
        </div>
    </div>

    {{-- Interactive Viewer & Detail Modal --}}
    <div id="viewerModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/70 backdrop-blur-xs hidden transition-opacity">
        <div class="bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl max-w-3xl w-full p-6 sm:p-7 animate-modal-pop max-h-[90vh] flex flex-col">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#DFCEB2]">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span id="vm-badge" class="px-2.5 py-0.5 rounded-md bg-[#243642] text-[#F5E7CC] text-[11px] font-bold uppercase">PDF</span>
                        <span id="vm-pertemuan" class="text-xs font-semibold text-[#9C3022]">Pertemuan</span>
                        <span id="vm-bab" class="text-xs text-[#374B58] truncate">BAB</span>
                    </div>
                    <h3 id="vm-title" class="font-display text-lg sm:text-xl font-bold text-[#17242C] leading-snug">Judul Materi</h3>
                </div>
                <button type="button" onclick="closeViewerModal()" aria-label="Tutup pratinjau materi" class="w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center cursor-pointer shrink-0 transition">
                    <i class="ri-close-line text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <div class="py-4 overflow-y-auto flex-1 space-y-4">
                <p id="vm-desc" class="text-sm text-[#374B58] leading-relaxed bg-[#EFE1C9] p-4 rounded-xl border border-[#DFCEB2]">-</p>
                <div id="vm-embed-wrap" class="hidden rounded-xl overflow-hidden border border-[#C9B38F] bg-[#17242C] aspect-video">
                </div>
            </div>

            <div class="pt-4 border-t border-[#DFCEB2] flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="vm-done-btn" onclick="toggleDoneFromViewer()" class="px-3.5 py-2 rounded-xl border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#DFCEB2] text-xs font-bold text-[#17242C] cursor-pointer min-h-[42px] inline-flex items-center gap-1.5">
                        <i class="ri-checkbox-blank-circle-line" aria-hidden="true"></i>
                        <span>Tandai Selesai</span>
                    </button>
                    <button type="button" id="vm-copy-btn" onclick="copyViewerLink()" class="hidden px-3.5 py-2 rounded-xl border border-[#DFCEB2] bg-white/80 hover:bg-[#EFE1C9] text-xs font-bold text-[#243642] cursor-pointer min-h-[42px] inline-flex items-center gap-1.5">
                        <i class="ri-link" aria-hidden="true"></i>
                        <span>Salin Tautan</span>
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeViewerModal()" class="px-4 py-2 rounded-xl bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] text-xs font-bold cursor-pointer min-h-[42px]">
                        Tutup
                    </button>
                    <a id="vm-action-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden px-4 py-2 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold min-h-[42px] inline-flex items-center gap-1.5">
                        <span id="vm-action-text">Buka Materi</span>
                        <i class="ri-external-link-line" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="actionModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/60 backdrop-blur-xs hidden transition-opacity">
        <div class="bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-xl max-w-md w-full p-6 text-center relative">
            <button type="button" onclick="closeModal()" aria-label="Tutup dialog" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center cursor-pointer transition">
                <i class="ri-close-line text-lg" aria-hidden="true"></i>
            </button>
            <div id="modalIconContainer" class="w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl">
            </div>
            <h3 id="modalTitle" class="font-display text-xl font-bold text-[#17242C] mb-2">Judul Materi</h3>
            <p id="modalDesc" class="text-sm text-[#374B58] mb-6 leading-relaxed">Materi sedang disiapkan untuk pembelajaran mandiri.</p>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="closeModal()" class="w-full px-4 py-2.5 rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] font-semibold text-sm hover:bg-[#E4D1B1] transition cursor-pointer min-h-[44px]">
                    Tutup
                </button>
                <button type="button" id="modalConfirmBtn" onclick="closeModal()" class="w-full px-4 py-2.5 rounded-xl bg-[#B83B2A] text-white font-semibold text-sm hover:bg-[#9C3022] transition shadow-sm cursor-pointer min-h-[44px]">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const viewerDataMap = @json($materiViewerMap);
        let currentMateriType = 'ALL';
        let onlyUncompleted = false;
        let activeViewerId = null;
        const DONE_KEY = 'cbt_materi_done_ids';

        function getDoneSet() {
            try {
                const raw = JSON.parse(localStorage.getItem(DONE_KEY) || '[]');
                return new Set(Array.isArray(raw) ? raw.map(String) : []);
            } catch {
                return new Set();
            }
        }

        function saveDoneSet(setObj) {
            localStorage.setItem(DONE_KEY, JSON.stringify(Array.from(setObj)));
        }

        function renderMateriDoneStates() {
            const done = getDoneSet();
            const cards = document.querySelectorAll('.materi-card');
            let doneCount = 0;

            cards.forEach(card => {
                const id = String(card.getAttribute('data-materi-id'));
                const btn = document.getElementById(`done-btn-${id}`);
                const isDone = done.has(id);
                if (isDone) doneCount++;
                card.setAttribute('data-done', isDone ? '1' : '0');
                if (btn) {
                    btn.className = isDone
                        ? 'inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold border border-emerald-300 bg-emerald-100 text-emerald-900 transition cursor-pointer min-h-[36px]'
                        : 'inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#E4D1B1] text-[#374B58] transition cursor-pointer min-h-[36px]';
                    btn.innerHTML = isDone
                        ? '<i class="ri-checkbox-circle-fill text-sm text-emerald-700" aria-hidden="true"></i><span>Selesai Dipelajari</span>'
                        : '<i class="ri-checkbox-blank-circle-line text-sm" aria-hidden="true"></i><span>Tandai Selesai</span>';
                }
            });

            const total = cards.length;
            const txtEl = document.getElementById('materi-progress-text');
            const barEl = document.getElementById('materi-progress-bar');
            const resetBtn = document.getElementById('materi-reset-progress-btn');
            if (txtEl) txtEl.textContent = `${doneCount} / ${total}`;
            if (barEl) {
                const pct = total > 0 ? Math.round((doneCount / total) * 100) : 0;
                barEl.style.width = pct + '%';
                barEl.className = pct === 100
                    ? 'h-full bg-[#3F6769] rounded-full transition-all duration-300'
                    : 'h-full bg-[#B83B2A] rounded-full transition-all duration-300';
            }
            if (resetBtn) resetBtn.classList.toggle('hidden', doneCount === 0);

            if (activeViewerId) syncViewerDoneBtn(activeViewerId);
            if (onlyUncompleted) applyMateriFilters();
        }

        function toggleMateriDone(id) {
            const done = getDoneSet();
            const key = String(id);
            const becomingDone = !done.has(key);
            if (becomingDone) done.add(key);
            else done.delete(key);
            saveDoneSet(done);
            renderMateriDoneStates();
            if (window.showPortalToast) {
                window.showPortalToast(becomingDone ? 'Materi ditandai selesai dipelajari' : 'Status selesai dibatalkan', becomingDone ? 'success' : 'info');
            }
        }

        function resetAllMateriDone() {
            saveDoneSet(new Set());
            onlyUncompleted = false;
            updateUncompletedBtnUI();
            renderMateriDoneStates();
            applyMateriFilters();
            if (window.showPortalToast) window.showPortalToast('Progres belajar lokal direset', 'info');
        }

        function toggleOnlyUncompleted() {
            onlyUncompleted = !onlyUncompleted;
            updateUncompletedBtnUI();
            applyMateriFilters();
        }

        function updateUncompletedBtnUI() {
            const btn = document.getElementById('btn-filter-uncompleted');
            if (!btn) return;
            btn.className = onlyUncompleted
                ? 'px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] bg-[#B83B2A] text-white inline-flex items-center gap-1.5'
                : 'px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] bg-[#EFE1C9] text-[#9C3022] border border-[#DFCEB2] hover:bg-[#E4D1B1] inline-flex items-center gap-1.5';
        }

        function setMateriTypeFilter(type) {
            currentMateriType = type;
            document.querySelectorAll('.materi-type-btn').forEach(btn => {
                const active = btn.getAttribute('data-materi-type') === type;
                btn.className = active
                    ? 'materi-type-btn px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] bg-[#243642] text-[#F5E7CC]'
                    : 'materi-type-btn px-3 py-2 rounded-xl text-xs font-bold transition cursor-pointer min-h-[38px] bg-[#EFE1C9] text-[#17242C] border border-[#DFCEB2] hover:bg-[#E4D1B1]';
            });
            applyMateriFilters();
        }

        function applyMateriFilters() {
            const query = (document.getElementById('materi-search-input')?.value || '').trim().toLowerCase();
            let totalVisible = 0;

            document.querySelectorAll('.bab-section').forEach(section => {
                let secVisible = 0;
                section.querySelectorAll('.materi-card').forEach(card => {
                    const cardType = card.getAttribute('data-tipe');
                    const cardSearch = card.getAttribute('data-search') || '';
                    const isDone = card.getAttribute('data-done') === '1';
                    const matchType = currentMateriType === 'ALL' || cardType === currentMateriType;
                    const matchQuery = !query || cardSearch.includes(query);
                    const matchDone = !onlyUncompleted || !isDone;
                    const show = matchType && matchQuery && matchDone;
                    card.classList.toggle('hidden', !show);
                    if (show) {
                        secVisible++;
                        totalVisible++;
                    }
                });
                section.classList.toggle('hidden', secVisible === 0);
                const badge = section.querySelector('.bab-visible-count');
                if (badge) badge.textContent = `${secVisible} Bahan Ajar`;
            });

            const countEl = document.getElementById('materi-result-count');
            if (countEl) countEl.textContent = `Menampilkan ${totalVisible} materi`;

            const emptyEl = document.getElementById('materi-empty-filter');
            if (emptyEl) emptyEl.classList.toggle('hidden', totalVisible > 0);
        }

        function resetMateriFilters() {
            const input = document.getElementById('materi-search-input');
            if (input) input.value = '';
            onlyUncompleted = false;
            updateUncompletedBtnUI();
            setMateriTypeFilter('ALL');
        }

        function toggleBabAccordion(babAnchorId) {
            const content = document.getElementById('content-' + babAnchorId);
            const chev = document.getElementById('chevron-' + babAnchorId);
            if (!content) return;
            const willHide = !content.classList.contains('hidden');
            content.classList.toggle('hidden', willHide);
            if (chev) chev.style.transform = willHide ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        function extractYoutubeEmbed(url) {
            if (!url) return null;
            const m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
            return m ? `https://www.youtube.com/embed/${m[1]}` : null;
        }

        function syncViewerDoneBtn(itemId) {
            const btn = document.getElementById('vm-done-btn');
            if (!btn) return;
            const isDone = getDoneSet().has(String(itemId));
            btn.className = isDone
                ? 'px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-100 text-xs font-bold text-emerald-900 cursor-pointer min-h-[42px] inline-flex items-center gap-1.5'
                : 'px-3.5 py-2 rounded-xl border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#DFCEB2] text-xs font-bold text-[#17242C] cursor-pointer min-h-[42px] inline-flex items-center gap-1.5';
            btn.innerHTML = isDone
                ? '<i class="ri-checkbox-circle-fill text-emerald-700" aria-hidden="true"></i><span>Selesai Dipelajari</span>'
                : '<i class="ri-checkbox-blank-circle-line" aria-hidden="true"></i><span>Tandai Selesai</span>';
        }

        function openMateriViewer(itemId) {
            const item = viewerDataMap[itemId];
            if (!item) return;
            activeViewerId = String(itemId);

            document.getElementById('vm-badge').textContent = item.tipe;
            document.getElementById('vm-pertemuan').textContent = item.pertemuan;
            document.getElementById('vm-bab').textContent = item.bab;
            document.getElementById('vm-title').textContent = item.judul;
            document.getElementById('vm-desc').textContent = item.deskripsi;

            const embedWrap = document.getElementById('vm-embed-wrap');
            embedWrap.innerHTML = '';
            embedWrap.classList.add('hidden');

            const yt = extractYoutubeEmbed(item.href);
            if (yt) {
                embedWrap.innerHTML = `<iframe src="${yt}" title="${item.judul}" class="w-full h-full" allowfullscreen></iframe>`;
                embedWrap.classList.remove('hidden');
            } else if (item.href && item.tipe_raw === 'PDF') {
                embedWrap.innerHTML = `<iframe src="${item.href}" title="${item.judul}" class="w-full h-full bg-white"></iframe>`;
                embedWrap.classList.remove('hidden');
            }

            const actionLink = document.getElementById('vm-action-link');
            const copyBtn = document.getElementById('vm-copy-btn');
            if (item.href) {
                actionLink.href = item.href;
                if (item.is_file) actionLink.setAttribute('download', '');
                else actionLink.removeAttribute('download');
                document.getElementById('vm-action-text').textContent = item.is_file ? 'Unduh Berkas' : (item.tipe_raw === 'VIDEO' ? 'Buka Video' : 'Buka Tautan');
                actionLink.classList.remove('hidden');
                copyBtn.classList.remove('hidden');
            } else {
                actionLink.classList.add('hidden');
                copyBtn.classList.add('hidden');
            }

            syncViewerDoneBtn(activeViewerId);
            document.getElementById('viewerModal').classList.remove('hidden');
        }

        function toggleDoneFromViewer() {
            if (activeViewerId) toggleMateriDone(activeViewerId);
        }

        async function copyViewerLink() {
            const item = viewerDataMap[activeViewerId];
            if (!item || !item.href) return;
            try {
                await navigator.clipboard.writeText(item.href);
                if (window.showPortalToast) window.showPortalToast('Tautan materi disalin ke clipboard');
            } catch {
                if (window.showPortalToast) window.showPortalToast('Gagal menyalin tautan secara otomatis', 'error');
            }
        }

        function closeViewerModal() {
            const modal = document.getElementById('viewerModal');
            const wrap = document.getElementById('vm-embed-wrap');
            if (wrap) wrap.innerHTML = '';
            if (modal) modal.classList.add('hidden');
        }

        function handleDownloadMaterial(title, type) {
            const modal = document.getElementById('actionModal');
            const iconContainer = document.getElementById('modalIconContainer');
            const titleEl = document.getElementById('modalTitle');
            const descEl = document.getElementById('modalDesc');
            const confirmBtn = document.getElementById('modalConfirmBtn');

            iconContainer.className = 'w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-[#243642] text-[#F5E7CC]';
            iconContainer.innerHTML = '<i class="ri-download-2-line" aria-hidden="true"></i>';
            titleEl.textContent = 'Unduh ' + type;
            descEl.textContent = 'Berkas dokumen "' + title + '" sedang disiapkan atau belum dilampirkan oleh pengajar.';
            confirmBtn.textContent = 'Mengerti';
            confirmBtn.className = 'w-full px-4 py-2.5 rounded-xl bg-[#243642] text-[#F5E7CC] font-semibold text-sm hover:bg-[#17242C] transition shadow-sm cursor-pointer min-h-[44px]';

            modal.classList.remove('hidden');
        }

        function handleOpenMaterial(title, type) {
            const modal = document.getElementById('actionModal');
            const iconContainer = document.getElementById('modalIconContainer');
            const titleEl = document.getElementById('modalTitle');
            const descEl = document.getElementById('modalDesc');
            const confirmBtn = document.getElementById('modalConfirmBtn');

            iconContainer.className = 'w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-[#3F6769] text-white';
            iconContainer.innerHTML = '<i class="ri-play-circle-line" aria-hidden="true"></i>';
            titleEl.textContent = 'Buka Materi ' + type;
            descEl.textContent = 'Materi "' + title + '" belum memiliki berkas atau tautan aktif saat ini.';
            confirmBtn.textContent = 'Mengerti';
            confirmBtn.className = 'w-full px-4 py-2.5 rounded-xl bg-[#3F6769] text-white font-semibold text-sm hover:bg-[#2F5254] transition shadow-sm cursor-pointer min-h-[44px]';

            modal.classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('actionModal').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', renderMateriDoneStates);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeViewerModal();
            }
        });
        document.getElementById('actionModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeModal();
        });
        document.getElementById('viewerModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeViewerModal();
        });
    </script>
@endpush
