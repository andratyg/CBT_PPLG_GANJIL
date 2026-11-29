@extends('layouts.app')

@section('title', 'Beranda - Aksara Wikrama | Pembelajaran Bahasa Indonesia')
@section('active_nav', 'home')

@section('content')
    {{-- ===================================================================== --}}
    {{-- 1. HERO SECTION BERILUSTRASI + QUICK TOKEN + JUMP STATS INTERAKTIF --}}
    {{-- ===================================================================== --}}
    <section class="relative bg-[#B5CCB9] border-b border-[#A0BAA5] overflow-hidden">
        <div class="max-w-7xl mx-auto relative lg:min-h-[550px] flex flex-col lg:block">
            <img src="{{ asset('images/guest/hero-studio.jpg') }}"
                 alt="Ilustrasi lingkungan belajar Aksara Wikrama SMK Wikrama Bogor"
                 class="hidden lg:block absolute inset-0 w-full h-full object-cover object-right select-none aw-paint-reveal" />
            <div class="hidden lg:block absolute inset-0"
                 style="background: linear-gradient(90deg, rgba(184,207,187,0.98) 0%, rgba(184,207,187,0.92) 42%, rgba(184,207,187,0.34) 62%, rgba(184,207,187,0) 78%);"></div>

            <div class="relative z-10 px-4 sm:px-6 lg:px-8 pt-10 pb-8 lg:py-16 xl:py-20 max-w-xl aw-hero-copy">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F7EEDB]/85 border border-[#C9B38F] text-[#243642] text-xs font-bold mb-4 shadow-2xs">
                    <i class="ri-compass-3-line text-[#9C3022]" aria-hidden="true"></i>
                    <span>Aksara Wikrama &bull; Bahasa Indonesia</span>
                </span>

                <h1 class="font-display text-3xl sm:text-4xl xl:text-[52px] font-bold leading-[1.08] tracking-tight">
                    <span class="italic text-[#7E1F13] block aw-line">Belajar Terarah</span>
                    <span class="text-[#17242C] block mt-1 aw-line">di Aksara Wikrama</span>
                </h1>
                <p class="mt-4 text-sm sm:text-base text-[#17242C] font-medium leading-relaxed max-w-md">
                    Akses bahan ajar tiap BAB, kumpulkan tugas praktik tepat waktu, dan ikuti evaluasi kelas dengan tertib dalam satu portal terpadu.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('siswa.materi') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-full bg-[#243642] hover:bg-[#192730] hover:-translate-y-0.5 text-[#F5E7CC] text-sm font-bold shadow-sm transition focus-visible:outline-2 focus-visible:outline-[#17242C]">
                        <span>Jelajahi Materi</span>
                        <i class="ri-book-open-line text-base" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('siswa.kuis.index') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-full bg-[#F5E7CC] hover:bg-[#EAD8B5] hover:-translate-y-0.5 text-[#17242C] border border-[#243642]/25 text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-[#17242C]">
                        <i class="ri-key-2-line text-base text-[#9C3022]" aria-hidden="true"></i>
                        <span>Halaman Kuis</span>
                    </a>
                </div>

                {{-- Akses Cepat Token Ujian Langsung dari Beranda --}}
                <div class="mt-6 max-w-md">
                    <form onsubmit="handleHeroTokenCheck(event)"
                          class="bg-[#F7EEDB]/95 border border-[#C9B38F] rounded-2xl p-1.5 shadow-sm flex items-center gap-1.5 focus-within:ring-2 focus-within:ring-[#B83B2A]/35">
                        <label for="home-token-input" class="sr-only">Masukkan token kuis atau ujian</label>
                        <div class="flex items-center gap-2 pl-3 flex-1 min-w-0">
                            <i class="ri-shield-keyhole-line text-[#9C3022] text-lg shrink-0" aria-hidden="true"></i>
                            <input type="text"
                                   id="home-token-input"
                                   maxlength="12"
                                   autocomplete="off"
                                   placeholder="Ketik token ujian..."
                                   oninput="this.value = this.value.toUpperCase(); clearHeroTokenMsg();"
                                   class="w-full bg-transparent text-xs sm:text-sm font-bold text-[#17242C] uppercase tracking-wider placeholder-[#526673] placeholder:normal-case placeholder:tracking-normal focus:outline-none min-h-[38px]" />
                        </div>
                        <button type="button"
                                onclick="pasteHeroToken()"
                                title="Tempel token dari clipboard"
                                aria-label="Tempel token dari clipboard"
                                class="w-9 h-9 rounded-xl bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#243642] inline-flex items-center justify-center transition cursor-pointer shrink-0">
                            <i class="ri-clipboard-line text-base" aria-hidden="true"></i>
                        </button>
                        <button type="submit"
                                id="home-token-btn"
                                class="px-3.5 sm:px-4 py-2 min-h-[40px] rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs sm:text-sm font-bold transition cursor-pointer shrink-0 inline-flex items-center gap-1.5">
                            <span>Cek Token</span>
                            <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </button>
                    </form>
                    <p id="home-token-msg" class="hidden mt-2 text-xs font-bold px-3 py-1.5 rounded-lg inline-block" role="status"></p>
                </div>

                {{-- Interactive Quick Stats Strip --}}
                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <a href="#daftar-bab-terbaru" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7EEDB]/85 hover:bg-[#F7EEDB] border border-[#C9B38F] text-xs font-bold text-[#17242C] transition">
                        <i class="ri-book-2-line text-[#9C3022]" aria-hidden="true"></i>
                        <span>{{ $totalMateri }} Modul Ajar</span>
                    </a>
                    <a href="#aktivitas-terbaru" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7EEDB]/85 hover:bg-[#F7EEDB] border border-[#C9B38F] text-xs font-bold text-[#17242C] transition">
                        <i class="ri-task-line text-[#3F6769]" aria-hidden="true"></i>
                        <span>{{ $totalTugas }} Tugas Aktif</span>
                    </a>
                    <a href="#portal-siswa-cepat" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7EEDB]/85 hover:bg-[#F7EEDB] border border-[#C9B38F] text-xs font-bold text-[#17242C] transition">
                        <i class="ri-bar-chart-box-line text-[#9C3022]" aria-hidden="true"></i>
                        <span>{{ $totalKuisAktif }} Kuis Dibuka</span>
                    </a>
                </div>
            </div>

            <div class="lg:hidden w-full h-64 sm:h-72 overflow-hidden border-t border-[#A0BAA5]">
                <img src="{{ asset('images/guest/hero-studio.jpg') }}"
                     alt="Ilustrasi lingkungan belajar Aksara Wikrama SMK Wikrama Bogor"
                     class="w-full h-full object-cover object-[78%_center] aw-paint-reveal" />
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 2. BAND GELAP: DAFTAR BAB TERBARU INTERAKTIF (FILTER + PRATINJAU MODAL) --}}
    {{-- ===================================================================== --}}
    @php
        $cardImages = [
            'images/guest/card-materi-1.jpg',
            'images/guest/card-materi-2.jpg',
            'images/guest/card-materi-3.jpg',
        ];
        $babJsonMap = [];
    @endphp
    <section id="daftar-bab-terbaru" class="bg-[#243642] text-[#F5E7CC] py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#9BB7B0] mb-1.5">
                        <i class="ri-bookmark-3-line" aria-hidden="true"></i>
                        <span>Kurikulum &amp; Bahan Ajar</span>
                    </span>
                    <h2 class="font-display italic text-3xl sm:text-4xl font-bold text-[#F5E7CC] tracking-tight">
                        Daftar BAB Terbaru
                    </h2>
                    <p class="mt-2 text-sm text-[#D1E0DC] leading-relaxed max-w-xl">
                        Total {{ $daftarBabTerbaru->count() }} BAB dengan {{ $totalMateri }} materi terpublikasi. Klik kartu atau gambar untuk pratinjau isi materi serta menandai progres belajarmu.
                    </p>
                </div>

                @if($daftarBabTerbaru->isNotEmpty())
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <div class="flex items-center bg-[#1A2832] border border-[#354E5D] rounded-xl px-3 py-1.5 focus-within:ring-2 focus-within:ring-[#F39682]/50">
                            <i class="ri-search-line text-[#9BB7B0] mr-2 shrink-0" aria-hidden="true"></i>
                            <label for="bab-search-input" class="sr-only">Cari BAB atau materi</label>
                            <input type="text"
                                   id="bab-search-input"
                                   placeholder="Cari BAB atau materi..."
                                   oninput="filterBabCards()"
                                   class="bg-transparent text-xs sm:text-sm text-[#F5E7CC] placeholder-[#9BB7B0] focus:outline-none w-full sm:w-48 min-h-[34px]" />
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 bg-[#1A2832] p-1 rounded-xl border border-[#354E5D]">
                            <button type="button" onclick="setBabTypeFilter('all')" data-bab-filter="all"
                                    class="bab-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#B83B2A] text-white transition cursor-pointer min-h-[34px]">
                                Semua
                            </button>
                            <button type="button" onclick="setBabTypeFilter('dokumen')" data-bab-filter="dokumen"
                                    class="bab-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-[#D1E0DC] hover:text-white transition cursor-pointer min-h-[34px]">
                                Dokumen
                            </button>
                            <button type="button" onclick="setBabTypeFilter('media')" data-bab-filter="media"
                                    class="bab-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-[#D1E0DC] hover:text-white transition cursor-pointer min-h-[34px]">
                                Video &amp; Link
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            @if($daftarBabTerbaru->isNotEmpty())
                <div id="bab-cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                    @foreach($daftarBabTerbaru as $idx => $bab)
                        @php
                            $rawTitle = $bab->nama_bab ?? 'BAB Pembelajaran';
                            if (preg_match('/^(BAB\s+[IVXLCDM\d]+)\s*[:—–\-]\s*(.*)$/iu', $rawTitle, $matches)) {
                                $kodeBab = strtoupper($matches[1]);
                                $judulBab = trim($matches[2]);
                            } else {
                                $kodeBab = 'BAB ' . ($idx + 1);
                                $judulBab = $rawTitle;
                            }
                            $materiItems = $bab->materi ?? collect();
                            $materiCount = (int) ($bab->materi_count ?? $materiItems->count());
                            $imgPath = $cardImages[$idx % count($cardImages)];

                            $hasDokumen = $materiItems->contains(fn($m) => in_array(strtoupper($m->jenis_file ?? 'PDF'), ['PDF', 'DOC', 'DOCX', 'WORD', 'PPT', 'PPTX']));
                            $hasMedia = $materiItems->contains(fn($m) => in_array(strtoupper($m->jenis_file ?? ''), ['VIDEO', 'LINK']));
                            $searchKeywords = strtolower($kodeBab . ' ' . $judulBab . ' ' . $materiItems->pluck('judul')->implode(' '));

                            $babMateriIds = $materiItems->pluck('id')->map(fn($v) => (string)$v)->values()->all();

                            $babJsonMap[$bab->id] = [
                                'id' => $bab->id,
                                'kode' => $kodeBab,
                                'judul' => $judulBab,
                                'image' => asset($imgPath),
                                'url_halaman' => route('siswa.materi') . '#bab-' . $bab->id,
                                'materi' => $materiItems->map(function ($m) {
                                    $tipe = strtoupper($m->jenis_file ?? 'PDF');
                                    $href = null;
                                    if ($m->url_eksternal) {
                                        $href = $m->url_eksternal;
                                    } elseif ($m->path_file) {
                                        $href = asset('storage/' . $m->path_file);
                                    }
                                    return [
                                        'id' => (string) $m->id,
                                        'judul' => $m->judul,
                                        'tipe' => $tipe,
                                        'pertemuan' => $m->pertemuan ? 'Pertemuan ' . $m->pertemuan->pertemuan_ke : 'Materi Pokok',
                                        'deskripsi' => $m->deskripsi ?? '',
                                        'href' => $href,
                                        'is_download' => empty($m->url_eksternal) && !empty($m->path_file),
                                    ];
                                })->values()->all(),
                            ];
                        @endphp
                        <article
                            data-bab-id="{{ $bab->id }}"
                            data-materi-ids='@json($babMateriIds)'
                            data-search="{{ $searchKeywords }}"
                            data-dokumen="{{ $hasDokumen ? '1' : '0' }}"
                            data-media="{{ $hasMedia ? '1' : '0' }}"
                            class="bab-card {{ $idx >= 3 ? 'hidden' : '' }} group bg-[#F7EEDB] text-[#1E293B] rounded-2xl p-3 border border-[#DFCEB2] shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-200 flex flex-col">
                            <button type="button"
                                    onclick="openBabPreview({{ $bab->id }})"
                                    aria-label="Pratinjau isi {{ $judulBab }}"
                                    class="aspect-[4/3] rounded-xl overflow-hidden bg-[#94AEA3] relative block w-full text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-[#B83B2A]">
                                <img src="{{ asset($imgPath) }}"
                                     alt="Ilustrasi {{ $judulBab }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-300" />
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-[#243642]/95 text-[#F5E7CC] text-[11px] font-bold tracking-wider uppercase">
                                    {{ $kodeBab }}
                                </span>
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-[#F7EEDB]/95 text-[#17242C] text-[11px] font-bold border border-[#DFCEB2]">
                                    {{ $materiCount }} Materi
                                </span>
                                <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-[#17242C]/85 text-[#F5E7CC] text-[11px] font-semibold inline-flex items-center gap-1">
                                    <i class="ri-eye-line" aria-hidden="true"></i>
                                    <span>Pratinjau Cepat</span>
                                </span>
                            </button>

                            <div class="pt-4 pb-1 px-1 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-display text-lg font-bold text-[#17242C] group-hover:text-[#9C3022] transition-colors leading-snug line-clamp-2">
                                        {{ $judulBab }}
                                    </h3>

                                    @if($materiItems->isNotEmpty())
                                        <ul class="mt-2.5 space-y-1.5">
                                            @foreach($materiItems->take(2) as $mItem)
                                                <li class="flex items-center gap-2 text-xs text-[#374B58]">
                                                    <span class="px-1.5 py-0.5 rounded bg-[#EFE1C9] border border-[#DFCEB2] text-[#9C3022] text-[10px] font-bold shrink-0">
                                                        {{ strtoupper($mItem->jenis_file ?? 'PDF') }}
                                                    </span>
                                                    <span class="truncate font-medium">{{ $mItem->judul }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="mt-3 pt-2 border-t border-[#E9DCC5] flex items-center justify-between text-[11px] font-semibold text-[#374B58]">
                                            <span>Progres BAB</span>
                                            <span class="bab-card-progress-text font-bold text-[#243642]">0/{{ $materiCount }} selesai</span>
                                        </div>
                                        <div class="mt-1 h-1.5 rounded-full bg-[#E4D5BC] overflow-hidden">
                                            <div class="bab-card-progress-bar h-full bg-[#3F6769] rounded-full transition-all duration-300" style="width: 0%;"></div>
                                        </div>
                                    @else
                                        <p class="mt-2 text-xs text-[#374B58] leading-relaxed">
                                            Belum ada berkas materi yang diunggah pada BAB ini.
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-4 pt-3 border-t border-[#E4D5BC] flex items-center justify-between gap-2">
                                    <button type="button"
                                            onclick="openBabPreview({{ $bab->id }})"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] text-xs font-bold transition cursor-pointer min-h-[38px]">
                                        <i class="ri-eye-line" aria-hidden="true"></i>
                                        <span>Pratinjau ({{ $materiCount }})</span>
                                    </button>
                                    <a href="{{ route('siswa.materi') }}#bab-{{ $bab->id }}"
                                       class="inline-flex items-center gap-1 text-xs font-bold text-[#9C3022] hover:text-[#7E1F13] px-2.5 py-1.5 rounded-xl hover:bg-[#EFE1C9] transition min-h-[38px]">
                                        <span>Buka</span>
                                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="bab-empty-filter" class="hidden bg-[#1B2A34] border border-[#344A58] rounded-2xl p-8 text-center max-w-xl mx-auto">
                    <i class="ri-search-eye-line text-3xl text-[#9BB7B0] mb-2 inline-block" aria-hidden="true"></i>
                    <p class="font-display text-lg font-bold text-[#F5E7CC]">BAB atau Materi Tidak Ditemukan</p>
                    <p class="mt-1.5 text-sm text-[#D1E0DC]">Tidak ada modul yang cocok dengan kata kunci atau filter tipe saat ini.</p>
                    <button type="button" onclick="resetBabFilters()"
                            class="mt-4 px-4 py-2 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold cursor-pointer min-h-[40px]">
                        Reset Filter
                    </button>
                </div>

                <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                    @if($daftarBabTerbaru->count() > 3)
                        <button type="button"
                                id="btn-toggle-all-babs"
                                onclick="toggleShowAllBabs()"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-full bg-[#314755] hover:bg-[#3B5566] border border-[#4E7B7D]/60 text-[#F5E7CC] text-xs sm:text-sm font-bold transition cursor-pointer">
                            <i class="ri-layout-grid-line" aria-hidden="true"></i>
                            <span>Tampilkan Semua ({{ $daftarBabTerbaru->count() }} BAB)</span>
                        </button>
                    @endif
                    <a href="{{ route('siswa.materi') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-full border border-[#9BB7B0]/60 text-[#F5E7CC] hover:bg-[#314755] text-xs sm:text-sm font-bold transition">
                        <span>Lihat Seluruh Daftar Materi</span>
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <div class="bg-[#1B2A34] border border-[#344A58] rounded-2xl p-8 text-center max-w-xl mx-auto">
                    <p class="font-display text-lg font-bold text-[#F5E7CC]">Belum Ada BAB Pembelajaran</p>
                    <p class="mt-2 text-sm text-[#D1E0DC]">Guru belum menerbitkan BAB atau materi ajar ke sistem.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 3. BAND KREM (#F5E7CC): TUGAS & EVALUASI AKTIF (FILTER TAB + MODAL)   --}}
    {{-- ===================================================================== --}}
    @php
        $badgeImages = [
            'images/guest/badge-1.jpg',
            'images/guest/badge-2.jpg',
            'images/guest/badge-3.jpg',
            'images/guest/badge-4.jpg',
        ];
        $aktivitasJson = [];
    @endphp
    <section id="aktivitas-terbaru" class="bg-[#F5E7CC] text-[#1E293B] py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 sm:mb-12">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#9C3022] mb-1.5">
                        <i class="ri-calendar-todo-line" aria-hidden="true"></i>
                        <span>Agenda Kelas Terkini</span>
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#17242C]">
                        Tugas &amp; Evaluasi Aktif
                    </h2>
                    <p class="mt-1.5 text-sm text-[#374B58]">
                        Saring kategori di sebelah kanan atau klik salah satu lencana untuk melihat detail, status pengumpulan, dan instruksi singkat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="filterAktivitas('all')" data-akt-filter="all"
                            class="akt-filter-btn inline-flex items-center justify-center gap-1.5 min-h-[40px] px-4 py-2 rounded-xl bg-[#243642] text-[#F5E7CC] text-xs font-bold transition cursor-pointer">
                        <i class="ri-apps-line" aria-hidden="true"></i>
                        <span>Semua ({{ $aktivitasTerbaru->count() }})</span>
                    </button>
                    <button type="button" onclick="filterAktivitas('tugas')" data-akt-filter="tugas"
                            class="akt-filter-btn inline-flex items-center justify-center gap-1.5 min-h-[40px] px-4 py-2 rounded-xl bg-[#F7EEDB] hover:bg-[#EFE1C9] text-[#17242C] text-xs font-bold border border-[#DFCEB2] transition cursor-pointer">
                        <i class="ri-edit-box-line" aria-hidden="true"></i>
                        <span>Tugas ({{ $totalTugas }})</span>
                    </button>
                    <button type="button" onclick="filterAktivitas('evaluasi')" data-akt-filter="evaluasi"
                            class="akt-filter-btn inline-flex items-center justify-center gap-1.5 min-h-[40px] px-4 py-2 rounded-xl bg-[#F7EEDB] hover:bg-[#EFE1C9] text-[#17242C] text-xs font-bold border border-[#DFCEB2] transition cursor-pointer">
                        <i class="ri-file-list-3-line" aria-hidden="true"></i>
                        <span>Kuis &amp; Ujian ({{ $totalKuisAktif }})</span>
                    </button>
                </div>
            </div>

            @if($aktivitasTerbaru->isNotEmpty())
                <div id="aktivitas-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                    @foreach($aktivitasTerbaru as $idx => $item)
                        @php
                            $badgeImg = $badgeImages[$idx % count($badgeImages)];
                            $isUjianOrKuis = ($item['kategori_key'] === 'evaluasi');
                            $aktKey = $item['kategori_key'] . '-' . $item['id'];
                            $aktivitasJson[$aktKey] = array_merge($item, [
                                'image' => asset($badgeImg),
                            ]);
                        @endphp
                        <button type="button"
                                onclick="openAktivitasPreview('{{ $aktKey }}')"
                                data-kategori="{{ $item['kategori_key'] }}"
                                class="akt-card {{ $idx >= 4 ? 'hidden' : '' }} group flex flex-col items-center text-center p-5 rounded-2xl bg-[#F7EEDB]/80 hover:bg-[#EFE1C9] border border-[#DFCEB2]/80 hover:border-[#B83B2A]/45 hover:-translate-y-1.5 hover:shadow-md transition-all duration-200 cursor-pointer focus-visible:outline-2 focus-visible:outline-[#B83B2A]">
                            <div class="w-40 h-40 sm:w-44 sm:h-44 rounded-full overflow-hidden ring-4 ring-[#DFCEB2] group-hover:ring-[#B83B2A]/70 ring-offset-4 ring-offset-[#F5E7CC] bg-[#F5E7CC] group-hover:scale-[1.04] transition-all duration-200">
                                <img src="{{ asset($badgeImg) }}"
                                     alt="{{ $item['jenis'] }}: {{ $item['judul'] }}"
                                     class="w-full h-full object-cover scale-[1.03]" />
                            </div>
                            <span class="mt-4 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $isUjianOrKuis ? 'bg-[#3F6769] text-white' : 'bg-[#B83B2A] text-white' }}">
                                {{ $item['jenis'] }}
                            </span>
                            <h3 class="mt-2 font-display text-base font-bold text-[#17242C] group-hover:text-[#9C3022] transition line-clamp-2">
                                {{ $item['judul'] }}
                            </h3>
                            <p class="mt-1 text-xs font-medium text-[#374B58]">
                                {{ $item['meta'] }} &bull; {{ $item['submeta'] }}
                            </p>
                            <span class="mt-3 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#EFE1C9] group-hover:bg-[#243642] text-[#9C3022] group-hover:text-[#F5E7CC] text-[11px] font-bold transition">
                                <i class="ri-information-line" aria-hidden="true"></i>
                                <span>Lihat Detail</span>
                            </span>
                        </button>
                    @endforeach
                </div>

                @if($aktivitasTerbaru->count() > 4)
                    <div class="mt-8 text-center">
                        <button type="button" id="btn-toggle-all-akt" onclick="toggleShowAllAktivitas()"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] border border-[#C9B38F] text-xs font-bold text-[#17242C] transition cursor-pointer min-h-[42px]">
                            <i class="ri-add-circle-line text-sm text-[#9C3022]" aria-hidden="true"></i>
                            <span>Tampilkan Semua ({{ $aktivitasTerbaru->count() }} Item)</span>
                        </button>
                    </div>
                @endif

                <div id="aktivitas-empty-filter" class="hidden bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-[#EFE1C9] border border-[#DFCEB2] text-[#243642] flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="ri-calendar-check-line" aria-hidden="true"></i>
                    </div>
                    <p class="font-display text-lg font-bold text-[#17242C]">Belum Ada Sesi Kuis atau Ujian Terbuka</p>
                    <p class="mt-1 text-sm text-[#374B58] max-w-md mx-auto">Guru belum membuka sesi kuis baru di jadwal saat ini. Jika sudah menerima token kelas, kamu bisa langsung masuk lewat halaman Kuis &amp; Ujian.</p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2.5">
                        <button type="button" onclick="filterAktivitas('all')"
                                class="px-4 py-2 rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] text-xs font-bold cursor-pointer min-h-[40px]">
                            Tampilkan Semua Aktivitas
                        </button>
                        <a href="{{ route('siswa.kuis.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold min-h-[40px]">
                            <i class="ri-key-2-line" aria-hidden="true"></i>
                            <span>Masukkan Token Kuis</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl p-8 text-center">
                    <p class="font-display text-lg font-bold text-[#17242C]">Belum Ada Tugas atau Evaluasi Aktif</p>
                    <p class="mt-1.5 text-sm text-[#374B58]">Tugas maupun kuis terbaru dari guru akan muncul di sini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 4. BAND BAWAH SPLIT: AKSES CEPAT SISWA + LIVE RINGKASAN PROGRES DB    --}}
    {{-- ===================================================================== --}}
    <section id="portal-siswa-cepat" class="bg-[#F5E7CC] border-t border-[#E0CCA9] py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-4 space-y-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#3F6769]">
                        <i class="ri-user-search-line" aria-hidden="true"></i>
                        <span>Cek Rapor Cepat</span>
                    </span>
                    <h2 class="font-display italic text-3xl sm:text-4xl font-bold text-[#9C3022] leading-tight">
                        Pantau Progres &amp; Nilai Kamu
                    </h2>
                    <p class="text-sm text-[#374B58] leading-relaxed">
                        Ketik namamu atau pilih rombel untuk melihat ringkasan nilai serta status tugas secara langsung di beranda sebelum membuka halaman rapor lengkap.
                    </p>
                </div>

                <div class="lg:col-span-3 flex justify-center">
                    <img src="{{ asset('images/guest/duo-belajar.jpg') }}"
                         alt="Dua siswa berdiskusi menggunakan buku catatan"
                         class="w-60 sm:w-64 h-60 sm:h-64 object-contain"
                         style="-webkit-mask-image: radial-gradient(ellipse 68% 68% at 50% 50%, black 56%, transparent 98%); mask-image: radial-gradient(ellipse 68% 68% at 50% 50%, black 56%, transparent 98%);" />
                </div>

                <div class="lg:col-span-5">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="px-2.5 py-1 rounded-md bg-[#243642] text-[#F5E7CC] text-xs font-bold">
                            {{ $totalMateri }} Materi
                        </span>
                        <span class="px-2.5 py-1 rounded-md bg-[#3F6769] text-white text-xs font-bold">
                            {{ $totalTugas }} Tugas
                        </span>
                        <span class="px-2.5 py-1 rounded-md bg-[#9BB7B0] text-[#17242C] text-xs font-bold">
                            {{ $totalKuisAktif }} Evaluasi Dibuka
                        </span>
                    </div>

                    <div class="mb-2.5">
                        <label for="guest-siswa-search" class="sr-only">Cari nama siswa cepat</label>
                        <div class="flex items-center gap-2 px-3 py-2 bg-[#F7EEDB] border border-[#CBB99B] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/30">
                            <i class="ri-search-line text-[#9C3022] shrink-0" aria-hidden="true"></i>
                            <input type="text" id="guest-siswa-search" placeholder="Ketik cepat nama siswa atau NIS..." oninput="filterGuestSiswa()"
                                   class="w-full bg-transparent text-xs sm:text-sm font-medium text-[#17242C] placeholder-[#6B5D47] focus:outline-none min-h-[28px]" />
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-2.5">
                        <div class="flex-1 min-w-0">
                            <label for="guest-rombel" class="block text-[11px] font-bold text-[#243642] uppercase tracking-wider mb-1">
                                Rombel
                            </label>
                            <select id="guest-rombel" onchange="filterGuestSiswa()"
                                    class="w-full min-h-[44px] px-3 py-2 bg-[#F7EEDB] border border-[#CBB99B] rounded-xl text-sm font-medium text-[#17242C] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/30">
                                <option value="">Semua Rombel</option>
                                @foreach($daftarRombel as $r)
                                    <option value="{{ $r }}" {{ ($activeSiswa && $activeSiswa->rombel === $r) ? 'selected' : '' }}>
                                        {{ $r }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1 min-w-0">
                            <label for="guest-siswa" class="block text-[11px] font-bold text-[#243642] uppercase tracking-wider mb-1">
                                Nama Siswa
                            </label>
                            <select id="guest-siswa" onchange="loadGuestStudentSummary()"
                                    class="w-full min-h-[44px] px-3 py-2 bg-[#F7EEDB] border border-[#CBB99B] rounded-xl text-sm font-medium text-[#17242C] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/30">
                                <option value="">Pilih nama siswa...</option>
                                @foreach($daftarSiswa as $s)
                                    <option value="{{ $s->id }}"
                                            data-rombel="{{ $s->rombel }}"
                                            {{ ($activeSiswa && (int) $activeSiswa->id === (int) $s->id) ? 'selected' : '' }}>
                                        {{ $s->nama }} ({{ $s->rombel ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Live Preview Ringkasan Siswa dari DB --}}
                    <div id="guest-mini-summary" class="mt-3 p-3.5 rounded-xl bg-[#F7EEDB] border border-[#DFCEB2]">
                        <p id="guest-summary-placeholder" class="text-xs text-[#374B58] flex items-center gap-2">
                            <i class="ri-user-smile-line text-base text-[#9C3022] shrink-0" aria-hidden="true"></i>
                            <span>Pilih namamu di atas untuk menampilkan pratinjau nilai dan tugas secara langsung.</span>
                        </p>
                        <div id="guest-summary-loading" class="hidden text-xs font-semibold text-[#374B58] flex items-center gap-2">
                            <i class="ri-loader-4-line animate-spin text-base text-[#9C3022]" aria-hidden="true"></i>
                            <span>Memuat data progres siswa...</span>
                        </div>
                        <div id="guest-summary-data" class="hidden space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span id="gs-nama-badge" class="font-bold text-[#17242C] truncate">Siswa</span>
                                <span id="gs-hadir-badge" class="px-2 py-0.5 rounded-full bg-[#DDEAE6] text-[#17242C] border border-[#9BB7B0] font-bold text-[11px] shrink-0">Hadir 100%</span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                                <button type="button" onclick="bukaPortalSiswa('nilai', 'tugas')" class="bg-[#EFE1C9] hover:bg-[#E4D1B1] rounded-lg p-2 border border-[#DFCEB2] transition cursor-pointer">
                                    <span class="block text-[10px] font-bold text-[#374B58] uppercase">Rata Tugas</span>
                                    <strong id="gs-rata-tugas" class="font-display text-base text-[#17242C]">0</strong>
                                </button>
                                <button type="button" onclick="bukaPortalSiswa('nilai', 'kuis')" class="bg-[#EFE1C9] hover:bg-[#E4D1B1] rounded-lg p-2 border border-[#DFCEB2] transition cursor-pointer">
                                    <span class="block text-[10px] font-bold text-[#374B58] uppercase">Rata Kuis</span>
                                    <strong id="gs-rata-kuis" class="font-display text-base text-[#17242C]">0</strong>
                                </button>
                                <button type="button" onclick="bukaPortalSiswa('tugas')" class="bg-[#EFE1C9] hover:bg-[#E4D1B1] rounded-lg p-2 border border-[#DFCEB2] transition cursor-pointer">
                                    <span class="block text-[10px] font-bold text-[#374B58] uppercase">Tugas</span>
                                    <strong id="gs-tugas-progress" class="font-display text-base text-[#9C3022]">0/0</strong>
                                </button>
                                <button type="button" onclick="bukaPortalSiswa('nilai', 'excel')" class="bg-[#EFE1C9] hover:bg-[#E4D1B1] rounded-lg p-2 border border-[#DFCEB2] transition cursor-pointer">
                                    <span class="block text-[10px] font-bold text-[#374B58] uppercase">Keaktifan</span>
                                    <strong id="gs-keaktifan" class="font-display text-base text-[#3F6769]">0</strong>
                                </button>
                            </div>
                            <div class="pt-1">
                                <div class="w-full h-1.5 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] overflow-hidden">
                                    <div id="gs-progress-bar" class="h-full bg-[#3F6769] rounded-full transition-all duration-300" style="width: 0%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p id="guest-portal-error" class="hidden mt-2 text-xs font-semibold text-rose-800" role="alert">
                        Silakan pilih nama siswa terlebih dahulu.
                    </p>

                    <div class="mt-3 flex flex-col sm:flex-row gap-2.5">
                        <button type="button" onclick="bukaPortalSiswa('nilai')"
                                class="flex-1 min-h-[44px] px-4 py-2.5 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs sm:text-sm font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <i class="ri-bar-chart-box-line text-base" aria-hidden="true"></i>
                            <span>Lihat Nilai Saya</span>
                        </button>
                        <button type="button" onclick="bukaPortalSiswa('tugas')"
                                class="flex-1 min-h-[44px] px-4 py-2.5 rounded-xl bg-[#243642] hover:bg-[#192730] text-[#F5E7CC] text-xs sm:text-sm font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <i class="ri-edit-box-line text-base" aria-hidden="true"></i>
                            <span>Cek Tugas Saya</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- MODAL: PRATINJAU DAFTAR MATERI BAB (SYNCED WITH LOCAL DONE STATE)     --}}
    {{-- ===================================================================== --}}
    <div id="bab-preview-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-xl bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop max-h-[88vh] flex flex-col">
            <button type="button" onclick="closeBabPreview()" aria-label="Tutup pratinjau BAB"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center transition cursor-pointer">
                <i class="ri-close-line text-lg"></i>
            </button>

            <div class="flex items-center gap-4 pr-8">
                <img id="bpm-image" src="" alt="" class="w-16 h-16 rounded-xl object-cover border border-[#DFCEB2] shrink-0">
                <div class="min-w-0">
                    <span id="bpm-kode" class="inline-block px-2.5 py-0.5 rounded-md bg-[#243642] text-[#F5E7CC] text-[11px] font-bold uppercase tracking-wider">BAB</span>
                    <h3 id="bpm-judul" class="font-display text-lg sm:text-xl font-bold text-[#17242C] leading-snug mt-1">Judul BAB</h3>
                </div>
            </div>

            <div id="bpm-list" class="mt-5 space-y-2.5 overflow-y-auto pr-1 flex-1">
            </div>

            <div class="mt-5 pt-4 border-t border-[#DFCEB2] flex items-center justify-between gap-3">
                <button type="button" onclick="closeBabPreview()"
                        class="px-4 py-2.5 rounded-xl bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] text-xs font-bold cursor-pointer min-h-[44px]">
                    Tutup
                </button>
                <a id="bpm-link" href="{{ route('siswa.materi') }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs sm:text-sm font-bold min-h-[44px]">
                    <span>Buka di Halaman Materi</span>
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL: DETAIL TUGAS / EVALUASI                                        --}}
    {{-- ===================================================================== --}}
    <div id="aktivitas-preview-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-md bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop">
            <button type="button" onclick="closeAktivitasPreview()" aria-label="Tutup detail aktivitas"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center transition cursor-pointer">
                <i class="ri-close-line text-lg"></i>
            </button>

            <div class="flex items-center gap-3.5 pr-8">
                <img id="apm-image" src="" alt="" class="w-16 h-16 rounded-full object-cover ring-2 ring-[#DFCEB2] shrink-0">
                <div class="min-w-0">
                    <span id="apm-jenis" class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#B83B2A] text-white">Tugas</span>
                    <h3 id="apm-judul" class="font-display text-lg font-bold text-[#17242C] leading-snug mt-1">Judul Aktivitas</h3>
                </div>
            </div>

            <div class="mt-4 p-4 rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] space-y-2 text-xs">
                <div class="flex justify-between gap-2">
                    <span class="text-[#374B58]">Jadwal / Batas:</span>
                    <strong id="apm-deadline" class="text-[#17242C]">-</strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#374B58]">Status / Cakupan:</span>
                    <strong id="apm-submeta" class="text-[#9C3022]">-</strong>
                </div>
                <div id="apm-student-status-row" class="hidden flex justify-between gap-2 pt-1.5 border-t border-[#DFCEB2]">
                    <span class="text-[#374B58]">Status Anda:</span>
                    <strong id="apm-student-status-val" class="text-[#3F6769]">-</strong>
                </div>
                <div class="pt-2 border-t border-[#DFCEB2]">
                    <span class="text-[#374B58] block mb-1">Instruksi Singkat:</span>
                    <p id="apm-instruksi" class="text-[#17242C] leading-relaxed font-medium">-</p>
                </div>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <button type="button" onclick="closeAktivitasPreview()"
                        class="w-1/2 py-2.5 px-4 rounded-xl bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] text-xs font-bold cursor-pointer min-h-[44px]">
                    Tutup
                </button>
                <a id="apm-action-url" href="{{ route('siswa.tugas') }}"
                   class="w-1/2 py-2.5 px-4 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold text-center inline-flex items-center justify-center gap-1.5 min-h-[44px]">
                    <span id="apm-action-label">Kerjakan</span>
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const guestStudents = @json($daftarSiswa);
    const initialActiveSiswaId = @json(optional($activeSiswa)->id);
    const babMapData = @json($babJsonMap);
    const aktivitasMapData = @json($aktivitasJson);
    const HOME_DONE_KEY = 'cbt_materi_done_ids';
    let currentBabTypeFilter = 'all';
    let showAllBabs = false;
    let showAllAktivitas = false;
    let activePreviewBabId = null;

    function getHomeDoneSet() {
        try {
            const raw = JSON.parse(localStorage.getItem(HOME_DONE_KEY) || '[]');
            return new Set(Array.isArray(raw) ? raw.map(String) : []);
        } catch {
            return new Set();
        }
    }

    function updateAllBabCardProgress() {
        const done = getHomeDoneSet();
        document.querySelectorAll('#bab-cards-grid .bab-card').forEach(card => {
            let ids = [];
            try { ids = JSON.parse(card.getAttribute('data-materi-ids') || '[]'); } catch {}
            if (!ids.length) return;
            const completed = ids.filter(id => done.has(String(id))).length;
            const txtEl = card.querySelector('.bab-card-progress-text');
            const barEl = card.querySelector('.bab-card-progress-bar');
            if (txtEl) txtEl.textContent = `${completed}/${ids.length} selesai`;
            if (barEl) barEl.style.width = `${Math.round((completed / ids.length) * 100)}%`;
        });
    }

    function toggleHomeMateriDone(materiId) {
        const done = getHomeDoneSet();
        const key = String(materiId);
        if (done.has(key)) done.delete(key);
        else done.add(key);
        localStorage.setItem(HOME_DONE_KEY, JSON.stringify(Array.from(done)));
        updateAllBabCardProgress();
        if (activePreviewBabId) openBabPreview(activePreviewBabId);
        if (window.showPortalToast) {
            window.showPortalToast(done.has(key) ? 'Materi ditandai selesai dipelajari' : 'Tanda selesai dibatalkan', done.has(key) ? 'success' : 'info');
        }
    }

    // -------------------------------------------------------------------------
    // HERO QUICK TOKEN VERIFICATION + PASTE
    // -------------------------------------------------------------------------
    function clearHeroTokenMsg() {
        const msg = document.getElementById('home-token-msg');
        if (msg) msg.classList.add('hidden');
    }

    async function pasteHeroToken() {
        const input = document.getElementById('home-token-input');
        if (!input) return;
        try {
            const txt = await navigator.clipboard.readText();
            const cleaned = (txt || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 12);
            if (cleaned) {
                input.value = cleaned;
                clearHeroTokenMsg();
                input.focus();
                if (window.showPortalToast) window.showPortalToast('Token ditempel dari clipboard');
            } else {
                showHeroTokenMsg('Clipboard kosong atau tidak berisi kode token.', true);
            }
        } catch {
            showHeroTokenMsg('Browser membatasi akses clipboard. Ketik token secara langsung.', true);
            input.focus();
        }
    }

    function showHeroTokenMsg(text, isError) {
        const msg = document.getElementById('home-token-msg');
        if (!msg) return;
        msg.textContent = text;
        msg.className = isError
            ? 'mt-2 text-xs font-bold px-3 py-1.5 rounded-lg bg-rose-100 text-rose-900 border border-rose-300 inline-block'
            : 'mt-2 text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-900 border border-emerald-300 inline-block';
    }

    function handleHeroTokenCheck(e) {
        e.preventDefault();
        const input = document.getElementById('home-token-input');
        const btn = document.getElementById('home-token-btn');
        if (!input || !btn) return;

        const token = input.value.trim().toUpperCase();
        if (!token) {
            showHeroTokenMsg('Ketik token ujian terlebih dahulu.', true);
            input.focus();
            return;
        }

        const orig = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="ri-loader-4-line animate-spin"></i><span>Cek...</span>';

        fetch("{{ route('siswa.kuis.cekToken') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ token: token })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showHeroTokenMsg('Token valid! Membuka konfirmasi peserta...', false);
                window.location.href = "{{ route('siswa.kuis.index') }}?token=" + encodeURIComponent(token);
            } else {
                showHeroTokenMsg(data.message || 'Token tidak valid atau ujian ditutup.', true);
                btn.disabled = false;
                btn.innerHTML = orig;
            }
        })
        .catch(() => {
            showHeroTokenMsg('Gangguan koneksi saat memeriksa token.', true);
            btn.disabled = false;
            btn.innerHTML = orig;
        });
    }

    // -------------------------------------------------------------------------
    // DAFTAR BAB: SEARCH, FILTER & PREVIEW MODAL
    // -------------------------------------------------------------------------
    function setBabTypeFilter(type) {
        currentBabTypeFilter = type;
        document.querySelectorAll('.bab-filter-btn').forEach(btn => {
            const active = btn.getAttribute('data-bab-filter') === type;
            btn.className = active
                ? 'bab-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#B83B2A] text-white transition cursor-pointer min-h-[34px]'
                : 'bab-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-[#D1E0DC] hover:text-white transition cursor-pointer min-h-[34px]';
        });
        filterBabCards();
    }

    function toggleShowAllBabs() {
        showAllBabs = !showAllBabs;
        const btn = document.getElementById('btn-toggle-all-babs');
        if (btn) {
            const total = document.querySelectorAll('#bab-cards-grid .bab-card').length;
            btn.innerHTML = showAllBabs
                ? '<i class="ri-contract-up-down-line" aria-hidden="true"></i><span>Ringkas ke 3 BAB</span>'
                : `<i class="ri-layout-grid-line" aria-hidden="true"></i><span>Tampilkan Semua (${total} BAB)</span>`;
        }
        filterBabCards();
    }

    function filterBabCards() {
        const query = (document.getElementById('bab-search-input')?.value || '').trim().toLowerCase();
        const cards = document.querySelectorAll('#bab-cards-grid .bab-card');
        const isFiltered = query !== '' || currentBabTypeFilter !== 'all';
        let visible = 0;

        cards.forEach((card, idx) => {
            const matchesText = !query || (card.getAttribute('data-search') || '').includes(query);
            const isDok = card.getAttribute('data-dokumen') === '1';
            const isMed = card.getAttribute('data-media') === '1';
            const matchesType = currentBabTypeFilter === 'all'
                || (currentBabTypeFilter === 'dokumen' && isDok)
                || (currentBabTypeFilter === 'media' && isMed);

            const withinLimit = isFiltered || showAllBabs || idx < 3;
            const show = matchesText && matchesType && withinLimit;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        const emptyEl = document.getElementById('bab-empty-filter');
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    function resetBabFilters() {
        const input = document.getElementById('bab-search-input');
        if (input) input.value = '';
        setBabTypeFilter('all');
    }

    function openBabPreview(babId) {
        const bab = babMapData[babId];
        if (!bab) return;
        activePreviewBabId = babId;

        document.getElementById('bpm-image').src = bab.image;
        document.getElementById('bpm-kode').textContent = bab.kode;
        document.getElementById('bpm-judul').textContent = bab.judul;
        document.getElementById('bpm-link').href = bab.url_halaman;

        const done = getHomeDoneSet();
        const listEl = document.getElementById('bpm-list');
        if (!bab.materi || bab.materi.length === 0) {
            listEl.innerHTML = '<div class="p-4 rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] text-xs text-[#374B58] text-center">Belum ada berkas materi pada BAB ini.</div>';
        } else {
            listEl.innerHTML = bab.materi.map(m => {
                const isDone = done.has(String(m.id));
                const actionHtml = m.href
                    ? `<a href="${m.href}" target="_blank" ${m.is_download ? 'download' : 'rel="noopener noreferrer"'} class="px-3 py-1.5 rounded-lg bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] text-xs font-bold shrink-0 inline-flex items-center gap-1">${m.tipe === 'VIDEO' ? 'Tonton' : (m.is_download ? 'Unduh' : 'Buka')} <i class="ri-external-link-line"></i></a>`
                    : `<a href="${bab.url_halaman}" class="px-2.5 py-1.5 rounded-lg bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] text-[11px] font-bold shrink-0">Halaman Materi</a>`;
                return `
                    <div class="p-3.5 rounded-xl bg-white/85 border ${isDone ? 'border-emerald-400' : 'border-[#DFCEB2]'} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded bg-[#EFE1C9] border border-[#DFCEB2] text-[#9C3022] text-[10px] font-bold">${m.tipe}</span>
                                <span class="text-[11px] font-semibold text-[#374B58]">${m.pertemuan}</span>
                            </div>
                            <p class="text-xs sm:text-sm font-bold text-[#17242C] leading-snug">${m.judul}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" onclick="toggleHomeMateriDone('${m.id}')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold border transition cursor-pointer inline-flex items-center gap-1 ${isDone ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : 'bg-[#EFE1C9] text-[#374B58] border-[#DFCEB2] hover:bg-[#DFCEB2]'}">
                                <i class="${isDone ? 'ri-checkbox-circle-fill text-emerald-700' : 'ri-checkbox-blank-circle-line'}"></i>
                                <span>${isDone ? 'Selesai' : 'Tandai'}</span>
                            </button>
                            ${actionHtml}
                        </div>
                    </div>
                `;
            }).join('');
        }

        document.getElementById('bab-preview-modal').classList.remove('hidden');
    }

    function closeBabPreview() {
        document.getElementById('bab-preview-modal')?.classList.add('hidden');
    }

    // -------------------------------------------------------------------------
    // AKTIVITAS TERBARU: FILTER + DETAIL MODAL
    // -------------------------------------------------------------------------
    let currentAktFilter = 'all';

    function toggleShowAllAktivitas() {
        showAllAktivitas = !showAllAktivitas;
        const btn = document.getElementById('btn-toggle-all-akt');
        if (btn) {
            const total = document.querySelectorAll('#aktivitas-grid .akt-card').length;
            btn.innerHTML = showAllAktivitas
                ? '<i class="ri-subtract-line text-sm text-[#9C3022]" aria-hidden="true"></i><span>Ringkas ke 4 Item</span>'
                : `<i class="ri-add-circle-line text-sm text-[#9C3022]" aria-hidden="true"></i><span>Tampilkan Semua (${total} Item)</span>`;
        }
        filterAktivitas(currentAktFilter);
    }

    function filterAktivitas(kat) {
        currentAktFilter = kat;
        document.querySelectorAll('.akt-filter-btn').forEach(btn => {
            const active = btn.getAttribute('data-akt-filter') === kat;
            btn.className = active
                ? 'akt-filter-btn inline-flex items-center justify-center gap-1.5 min-h-[40px] px-4 py-2 rounded-xl bg-[#243642] text-[#F5E7CC] text-xs font-bold transition cursor-pointer'
                : 'akt-filter-btn inline-flex items-center justify-center gap-1.5 min-h-[40px] px-4 py-2 rounded-xl bg-[#F7EEDB] hover:bg-[#EFE1C9] text-[#17242C] text-xs font-bold border border-[#DFCEB2] transition cursor-pointer';
        });

        const cards = document.querySelectorAll('#aktivitas-grid .akt-card');
        let shown = 0;
        cards.forEach((card, idx) => {
            const cardKat = card.getAttribute('data-kategori');
            const withinLimit = (kat !== 'all') || showAllAktivitas || idx < 4;
            const match = (kat === 'all' || cardKat === kat) && withinLimit;
            card.classList.toggle('hidden', !match);
            if (match) shown++;
        });

        const emptyEl = document.getElementById('aktivitas-empty-filter');
        if (emptyEl) emptyEl.classList.toggle('hidden', shown > 0);
    }

    function openAktivitasPreview(key) {
        const item = aktivitasMapData[key];
        if (!item) return;

        const isEval = item.kategori_key === 'evaluasi';
        document.getElementById('apm-image').src = item.image;
        const badge = document.getElementById('apm-jenis');
        badge.textContent = item.jenis;
        badge.className = `inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider text-white ${isEval ? 'bg-[#3F6769]' : 'bg-[#B83B2A]'}`;
        document.getElementById('apm-judul').textContent = item.judul;
        document.getElementById('apm-deadline').textContent = item.deadline_full || item.meta;
        document.getElementById('apm-submeta').textContent = item.submeta;
        document.getElementById('apm-instruksi').textContent = item.instruksi;
        document.getElementById('apm-action-url').href = item.url;
        document.getElementById('apm-action-label').textContent = isEval ? 'Buka Halaman Kuis' : 'Kumpulkan Tugas';

        const statusRow = document.getElementById('apm-student-status-row');
        const statusVal = document.getElementById('apm-student-status-val');
        const siswaId = document.getElementById('guest-siswa')?.value;
        if (statusRow) statusRow.classList.add('hidden');

        if (!isEval && siswaId && statusRow && statusVal) {
            fetch(`/tugas/status?siswa_id=${encodeURIComponent(siswaId)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                const subs = data.submissions || {};
                const sub = subs[item.id];
                if (sub && (sub.status === 'Sudah' || sub.status === 'Terlambat' || sub.path_file)) {
                    statusVal.textContent = sub.skor !== null && sub.skor !== undefined
                        ? `Sudah Dikumpulkan (Skor: ${sub.skor})`
                        : 'Sudah Dikumpulkan';
                    statusVal.className = 'text-emerald-800 font-bold';
                } else {
                    statusVal.textContent = 'Belum Dikumpulkan';
                    statusVal.className = 'text-[#9C3022] font-bold';
                }
                statusRow.classList.remove('hidden');
            })
            .catch(() => {});
        }

        document.getElementById('aktivitas-preview-modal').classList.remove('hidden');
    }

    function closeAktivitasPreview() {
        document.getElementById('aktivitas-preview-modal')?.classList.add('hidden');
    }

    // -------------------------------------------------------------------------
    // PORTAL SISWA: FILTER + SEARCH + LIVE RINGKASAN PROGRES
    // -------------------------------------------------------------------------
    function filterGuestSiswa() {
        const rombelSelect = document.getElementById('guest-rombel');
        const siswaSelect = document.getElementById('guest-siswa');
        const searchInput = document.getElementById('guest-siswa-search');
        if (!rombelSelect || !siswaSelect) return;

        const selectedRombel = rombelSelect.value;
        const query = (searchInput?.value || '').trim().toLowerCase();
        const savedLsId = localStorage.getItem('cbt_student_id');
        const previousValue = siswaSelect.value || (initialActiveSiswaId ? String(initialActiveSiswaId) : (savedLsId || ''));

        siswaSelect.innerHTML = '';
        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Pilih nama siswa...';
        siswaSelect.appendChild(defaultOpt);

        let restored = false;
        let firstMatchId = '';
        guestStudents.forEach(function (s) {
            if (selectedRombel && s.rombel !== selectedRombel) return;
            if (query) {
                const hay = ((s.nama || '') + ' ' + (s.nis || '') + ' ' + (s.rombel || '')).toLowerCase();
                if (!hay.includes(query)) return;
            }
            const opt = document.createElement('option');
            opt.value = String(s.id);
            opt.textContent = s.nama + ' (' + (s.rombel || '-') + ')';
            if (!firstMatchId) firstMatchId = String(s.id);
            if (previousValue && String(s.id) === String(previousValue)) {
                opt.selected = true;
                restored = true;
            }
            siswaSelect.appendChild(opt);
        });

        if (!restored) {
            siswaSelect.value = query && firstMatchId ? firstMatchId : '';
        }
        loadGuestStudentSummary();
    }

    function loadGuestStudentSummary() {
        const siswaSelect = document.getElementById('guest-siswa');
        const errEl = document.getElementById('guest-portal-error');
        const phEl = document.getElementById('guest-summary-placeholder');
        const ldEl = document.getElementById('guest-summary-loading');
        const dtEl = document.getElementById('guest-summary-data');
        if (!siswaSelect) return;

        if (errEl) errEl.classList.add('hidden');
        const siswaId = siswaSelect.value;

        if (!siswaId) {
            phEl?.classList.remove('hidden');
            ldEl?.classList.add('hidden');
            dtEl?.classList.add('hidden');
            return;
        }

        localStorage.setItem('cbt_student_id', siswaId);
        const foundStudent = guestStudents.find(s => String(s.id) === String(siswaId));
        if (foundStudent) {
            localStorage.setItem('cbt_student_name', foundStudent.nama || '');
            localStorage.setItem('cbt_student_rombel', foundStudent.rombel || '');
            const navText = document.getElementById('nav-active-student-text');
            const navPill = document.getElementById('nav-active-student-pill');
            if (navText && navPill) {
                navText.textContent = (foundStudent.nama || '').trim().split(/\s+/).slice(0, 2).join(' ');
                navPill.classList.remove('hidden');
            }
        }

        phEl?.classList.add('hidden');
        dtEl?.classList.add('hidden');
        ldEl?.classList.remove('hidden');

        fetch("{{ route('guest.siswa.ringkasan') }}?siswa_id=" + encodeURIComponent(siswaId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            ldEl?.classList.add('hidden');
            if (!data.success) {
                phEl?.classList.remove('hidden');
                return;
            }
            document.getElementById('gs-nama-badge').textContent = data.siswa.nama + ' (' + (data.siswa.rombel || '-') + ')';
            document.getElementById('gs-hadir-badge').textContent = data.presensi_count > 0 ? ('Hadir ' + data.persentase_hadir + '%') : 'Belum Presensi';
            document.getElementById('gs-rata-tugas').textContent = Number(data.rata_tugas).toFixed(1);
            document.getElementById('gs-rata-kuis').textContent = Number(data.rata_kuis).toFixed(1);
            document.getElementById('gs-tugas-progress').textContent = data.tugas_selesai + '/' + data.tugas_total;
            document.getElementById('gs-keaktifan').textContent = (data.poin_keaktifan > 0 ? '+' : '') + data.poin_keaktifan;
            const progBar = document.getElementById('gs-progress-bar');
            if (progBar) {
                const pct = data.tugas_total > 0 ? Math.round((data.tugas_selesai / data.tugas_total) * 100) : 0;
                progBar.style.width = pct + '%';
            }
            dtEl?.classList.remove('hidden');
        })
        .catch(() => {
            ldEl?.classList.add('hidden');
            phEl?.classList.remove('hidden');
        });
    }

    function bukaPortalSiswa(target, tabName = null) {
        const siswaSelect = document.getElementById('guest-siswa');
        const errorEl = document.getElementById('guest-portal-error');
        if (!siswaSelect) return;

        const siswaId = siswaSelect.value;
        if (!siswaId) {
            if (errorEl) errorEl.classList.remove('hidden');
            siswaSelect.focus();
            return;
        }
        if (errorEl) errorEl.classList.add('hidden');

        const baseTarget = (target === 'tugas')
            ? "{{ route('siswa.tugas') }}"
            : "{{ route('siswa.nilai.index') }}";

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch("{{ route('siswa.session.setActiveSiswa') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ siswa_id: parseInt(siswaId, 10) })
        })
        .catch(function () {})
        .finally(function () {
            const tabQuery = tabName ? ('&tab=' + encodeURIComponent(tabName)) : '';
            window.location.href = baseTarget + '?siswa_id=' + encodeURIComponent(siswaId) + tabQuery;
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        filterGuestSiswa();
        updateAllBabCardProgress();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeBabPreview();
            closeAktivitasPreview();
        }
    });
    document.getElementById('bab-preview-modal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeBabPreview();
    });
    document.getElementById('aktivitas-preview-modal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeAktivitasPreview();
    });
</script>
@endpush
