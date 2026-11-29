<!DOCTYPE html>
<html lang="id" data-world="siswa">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $kuis->judul }} | Aksara Wikrama</title>

    <!-- Google Fonts & Remix Icon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Fraunces"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #F5E7CC;
        }

        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.95) translateY(12px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal-pop {
            animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        @php
            $isWajibFullscreen = $wajibFullscreen ?? ($kuis->tipe === 'ujian' || (bool) $kuis->anti_contek);
        @endphp
        @if($isWajibFullscreen)
        .exam-blurred {
            filter: blur(14px);
            pointer-events: none;
            transition: filter 0.15s ease;
        }
        @endif
        @if($kuis->anti_contek)
        .anti-contek-protected {
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }
        .anti-contek-protected textarea,
        .anti-contek-protected input {
            -webkit-user-select: text;
            -moz-user-select: text;
            user-select: text;
        }
        @media print {
            body {
                display: none !important;
            }
        }
        @endif
    </style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="min-h-screen flex flex-col bg-[#F5E7CC] text-[#17242C] antialiased selection:bg-[#B83B2A]/15 selection:text-[#9C3022] {{ $kuis->anti_contek ? 'anti-contek-protected' : '' }}">

    @if($kuis->anti_contek)
        <!-- Subtle Student Identity Watermark -->
        <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-10 overflow-hidden opacity-[0.04] select-none flex flex-wrap items-center justify-around gap-16 p-8">
            @for($w = 0; $w < 12; $w++)
                <span class="text-sm font-extrabold uppercase tracking-widest text-slate-900 -rotate-12 whitespace-nowrap">
                    {{ $siswa->nama }} ({{ $siswa->nis ?? $siswa->id }})
                </span>
            @endfor
        </div>

        <!-- Anti-Contek Toast Notification -->
        <div id="anti-contek-toast" class="hidden fixed bottom-6 right-6 z-[70] bg-rose-900 text-white px-4 py-3 rounded-2xl text-xs font-bold shadow-xl border border-rose-700 max-w-xs"></div>
    @endif

    <!-- TOP TOAST / TIME OUT BANNER -->
    <div id="timeout-banner" class="hidden w-full bg-emerald-800 text-white text-xs sm:text-sm font-semibold py-2.5 px-4 text-center items-center justify-center gap-2 shadow-sm transition-all z-50">
        <i class="ri-information-line text-base"></i>
        <span>Waktu habis, jawaban otomatis dikumpulkan</span>
    </div>

    <!-- EXAM TOP NAVBAR -->
    <header class="w-full bg-[#243642] text-[#F5E7CC] border-b border-[#17242C] sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-3">
            <!-- Brand Logo & Name -->
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#B83B2A] text-white flex items-center justify-center shrink-0 text-lg shadow-xs">
                    <i class="ri-book-open-fill"></i>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-display text-sm sm:text-base font-bold text-[#F5E7CC] leading-tight">Aksara Wikrama</span>
                    <span class="text-[11px] font-semibold text-[#D4E6DF] truncate">{{ $siswa->nama }} ({{ $siswa->rombel }})</span>
                </div>
            </div>

            <!-- Right Status Pills: Anti-Contek Counter & Countdown Timer -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if($kuis->anti_contek)
                    @php
                        $maksPel = $kuis->maks_pelanggaran ?? 3;
                        $jmlPel = $jumlahPelanggaran ?? 0;
                    @endphp
                    <div id="violation-badge" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border {{ $jmlPel > 0 ? 'bg-rose-100 border-rose-300 text-rose-900' : 'bg-[#354E5D] border-[#4E7B7D]/50 text-[#F5E7CC]' }}" title="Status Mode Anti-Contek">
                        <i class="ri-shield-check-line text-sm shrink-0 {{ $jmlPel > 0 ? 'text-rose-700' : 'text-[#9BB7B0]' }}"></i>
                        <span class="hidden sm:inline">Pelanggaran:</span>
                        <strong id="violation-counter" class="font-mono">{{ $jmlPel }}</strong>@if($maksPel > 0)<span class="opacity-75">/{{ $maksPel }}</span>@endif
                    </div>
                @endif

                <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F7EEDB] border border-[#DFCEB2] text-[#17242C] text-xs sm:text-sm font-bold shadow-xs">
                    <i class="ri-time-line text-base text-[#9C3022]"></i>
                    <span><span class="hidden sm:inline">Sisa Waktu: </span><strong id="timer-display" class="font-mono">--:--</strong></span>
                </div>
            </div>
        </div>

        <!-- NUMBER BUBBLE NAVIGATOR BAR -->
        <div class="border-t border-[#DFCEB2] bg-[#F7EEDB] py-3 overflow-x-auto">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center gap-2 sm:gap-2.5 min-w-max">
                @foreach ($soalList as $idx => $s)
                    <button 
                        type="button" 
                        id="bubble-btn-{{ $idx }}" 
                        onclick="jumpToQuestion({{ $idx }})"
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full font-bold text-xs sm:text-sm flex items-center justify-center transition cursor-pointer {{ $idx === 0 ? 'bg-[#B83B2A] text-white shadow-xs' : 'border border-[#DFCEB2] text-[#17242C] hover:border-[#B83B2A] bg-white/80' }}"
                    >
                        {{ $idx + 1 }}
                    </button>
                @endforeach
            </div>
        </div>
    </header>

    <!-- ESSAY NOTICE BANNER (Shown conditionally if current question is essay) -->
    <div id="essay-notice-bar" class="hidden bg-[#EFE1C9] border-b border-[#DFCEB2] py-2 px-4 text-center text-xs font-semibold text-[#9C3022] flex items-center justify-center gap-2">
        <i class="ri-information-line text-sm shrink-0"></i>
        <span>Catatan: Soal esai akan dinilai manual oleh guru</span>
    </div>

    <!-- MAIN EXAM WORKSPACE -->
    <main id="exam-main-workspace" class="flex-grow w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 {{ $isWajibFullscreen ? 'exam-blurred' : '' }}">
        
        <!-- Question Container -->
        @foreach ($soalList as $idx => $s)
            @php
                $isEssay = $s->jenis_soal === 'esai';
                $bobot = !empty($s->bobot) ? $s->bobot : (count($soalList) > 0 ? round(100 / count($soalList)) : 10);
                $savedAnswer = $riwayatJawaban[$s->id] ?? '';
            @endphp

            <div 
                id="question-section-{{ $idx }}" 
                data-soal-id="{{ $s->id }}" 
                data-is-essay="{{ $isEssay ? '1' : '0' }}"
                class="question-section {{ $idx === 0 ? '' : 'hidden' }} space-y-6"
            >
                <!-- Question Card -->
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 sm:p-8 shadow-sm">
                    <!-- Meta Row -->
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-extrabold uppercase tracking-wide bg-[#EFE1C9] text-[#9C3022] border border-[#DFCEB2]">
                            {{ $isEssay ? 'SOAL NOMOR ' . ($idx + 1) . ' (ESAI)' : 'SOAL NOMOR ' . ($idx + 1) }}
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-[#374B58]">
                            Bobot: {{ $bobot }} Poin
                        </span>
                    </div>

                    <!-- Question Text -->
                    <h2 class="text-base sm:text-lg font-bold text-[#17242C] leading-snug">
                        {{ $s->pertanyaan }}
                    </h2>
                </div>

                <!-- Answer Card Container -->
                @if ($isEssay)
                    <!-- Essay Answer Box -->
                    <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-5 sm:p-6 shadow-sm">
                        <textarea 
                            id="essay-input-{{ $s->id }}" 
                            oninput="saveEssayAnswer({{ $idx }}, {{ $s->id }}, event)"
                            placeholder="Tulis jawaban kamu di sini..." 
                            rows="7"
                            class="w-full p-4 border border-[#DFCEB2] bg-white/80 rounded-xl text-sm sm:text-base text-[#17242C] placeholder-[#7A6D5B] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/25 focus:border-[#B83B2A] transition leading-relaxed resize-y"
                        >{{ $savedAnswer }}</textarea>
                    </div>
                @else
                    <!-- Multiple Choice Options -->
                    <div class="space-y-3.5">
                        @php
                            $opsiUrut = $urutanOpsi[$s->id] ?? ['A', 'B', 'C', 'D'];
                            $displayLabels = ['A', 'B', 'C', 'D'];
                            $visIdx = 0;
                        @endphp
                        @foreach ($opsiUrut as $opt)
                            @php
                                $colName = 'pilihan_' . strtolower($opt);
                                $optText = $s->$colName;
                            @endphp
                            @if (!empty($optText))
                                @php
                                    $displayLetter = $displayLabels[$visIdx] ?? $opt;
                                    $visIdx++;
                                @endphp
                                <div 
                                    id="option-box-{{ $s->id }}-{{ $opt }}" 
                                    onclick="selectOption({{ $idx }}, {{ $s->id }}, '{{ $opt }}')"
                                    class="option-card p-4 sm:p-5 rounded-2xl border transition-all cursor-pointer flex items-start gap-4 {{ $savedAnswer === $opt ? 'border-2 border-[#B83B2A] bg-[#EFE1C9] text-[#9C3022] font-bold' : 'border-[#DFCEB2] hover:border-[#3F6769] bg-[#F7EEDB] text-[#17242C] font-medium' }}"
                                >
                                    <!-- Radio Circle -->
                                    <div class="w-5 h-5 rounded-full border-2 mt-0.5 shrink-0 flex items-center justify-center {{ $savedAnswer === $opt ? 'border-[#B83B2A] bg-[#B83B2A] text-white' : 'border-[#C9B38F] bg-white' }}">
                                        @if ($savedAnswer === $opt)
                                            <div class="w-2 h-2 rounded-full bg-white"></div>
                                        @endif
                                    </div>
                                    <div class="text-sm sm:text-base leading-relaxed">
                                        <strong class="font-bold mr-1">{{ $displayLetter }}.</strong> {{ $optText }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        <!-- BOTTOM CONTROLS & SUBMIT BUTTON -->
        <div class="mt-10 pt-6 border-t border-[#DFCEB2] flex items-center justify-between gap-4">
            <!-- Navigation Buttons -->
            <div class="flex items-center gap-2.5">
                <button 
                    type="button" 
                    id="prev-btn" 
                    onclick="navigateQuestion(-1)" 
                    class="px-5 py-2.5 border border-[#DFCEB2] bg-[#F7EEDB] hover:bg-[#EFE1C9] text-[#17242C] font-semibold text-xs sm:text-sm rounded-xl transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed min-h-[44px]"
                >
                    &larr; Sebelumnya
                </button>
                <button 
                    type="button" 
                    id="next-btn" 
                    onclick="navigateQuestion(1)" 
                    class="px-5 py-2.5 border border-[#DFCEB2] bg-[#F7EEDB] hover:bg-[#EFE1C9] text-[#17242C] font-semibold text-xs sm:text-sm rounded-xl transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed min-h-[44px]"
                >
                    Selanjutnya &rarr;
                </button>
            </div>

            <!-- Submit Button -->
            <button 
                type="button" 
                id="submit-kuis-btn" 
                onclick="confirmSubmitKuis()" 
                class="px-6 py-2.5 bg-[#3F6769] hover:bg-[#2F5254] text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition flex items-center gap-2 cursor-pointer min-h-[44px]"
            >
                <span>Submit Kuis</span>
                <i class="ri-check-line text-base"></i>
            </button>
        </div>
    </main>

    <!-- MODAL: KONFIRMASI SUBMIT KUIS -->
    <div id="submit-confirm-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-md bg-[#F7EEDB] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop border border-[#DFCEB2] text-center">
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="ri-checkbox-circle-line"></i>
            </div>
            <h3 class="font-display text-xl font-bold text-[#17242C]">Selesaikan Ujian?</h3>
            <p class="text-xs sm:text-sm text-[#374B58] mt-2 leading-relaxed">
                Pastikan seluruh butir soal telah kamu jawab. Jawaban yang sudah dikumpulkan akan disimpan secara permanen.
            </p>
            <div class="mt-4 p-3 bg-[#EFE1C9] border border-[#DFCEB2] rounded-xl text-xs text-[#17242C] flex items-center justify-around font-medium">
                <span>Terjawab: <strong id="modal-answered-count" class="text-[#3F6769] font-bold">0</strong></span>
                <span>Belum: <strong id="modal-unanswered-count" class="text-rose-800 font-bold">0</strong></span>
            </div>
            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" onclick="closeSubmitConfirmModal()" class="w-full py-2.5 px-4 border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#E4D1B1] text-[#17242C] font-semibold text-xs sm:text-sm rounded-xl transition cursor-pointer min-h-[44px]">
                    Periksa Lagi
                </button>
                <button type="button" id="modal-final-submit-btn" onclick="executeFinalSubmit()" class="w-full py-2.5 px-4 bg-[#B83B2A] hover:bg-[#9C3022] text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition cursor-pointer min-h-[44px]">
                    Ya, Kumpulkan
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: UJIAN DIHENTIKAN PAKSA OLEH GURU PENGAWAS -->
    <div id="force-submit-modal" class="hidden fixed inset-0 z-[75] flex items-center justify-center p-4 bg-rose-950/90 backdrop-blur-sm">
        <div class="relative w-full max-w-md bg-[#F7EEDB] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop border-2 border-rose-400 text-center">
            <div class="w-14 h-14 rounded-2xl bg-rose-100 border border-rose-300 text-rose-700 flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="ri-alarm-warning-line"></i>
            </div>
            <h3 id="force-submit-title" class="font-display text-xl font-bold text-rose-950">Ujian Dihentikan Pengawas</h3>
            <p id="force-submit-reason" class="text-xs sm:text-sm text-[#374B58] mt-2 leading-relaxed">
                Guru pengawas telah menghentikan sesi ujian kamu. Jawaban kamu sedang dikumpulkan secara otomatis.
            </p>
            <div id="force-submit-status" class="mt-5 py-2.5 px-4 bg-rose-100 border border-rose-300 text-rose-900 font-bold text-xs rounded-xl">
                Mengumpulkan jawaban secara otomatis...
            </div>
        </div>
    </div>

    @if($isWajibFullscreen)
        <!-- MODAL: GERBANG WAJIB FULLSCREEN & MODE ANTI-CONTEK -->
        <div id="anti-contek-gate-modal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#17242C]/90 backdrop-blur-sm">
            <div class="relative w-full max-w-lg bg-[#F7EEDB] rounded-2xl shadow-2xl p-6 sm:p-8 animate-modal-pop border border-[#DFCEB2] text-left">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#B83B2A] text-white flex items-center justify-center shrink-0 text-xl">
                        <i class="ri-fullscreen-line"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#9C3022] block">WAJIB LAYAR PENUH (FULLSCREEN)</span>
                        <h3 class="font-display text-lg sm:text-xl font-bold text-[#17242C]">{{ $kuis->anti_contek ? 'Peraturan Ujian & Mode Anti-Contek' : 'Ujian Wajib Layar Penuh' }}</h3>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-[#374B58] leading-relaxed mb-4">
                    Ujian <strong>{{ $kuis->judul }}</strong> mewajibkan mode <strong>Layar Penuh (Fullscreen)</strong>. Soal tidak dapat dibuka sebelum kamu masuk ke mode layar penuh:
                </p>

                <ul class="space-y-2.5 text-xs sm:text-sm text-[#17242C] bg-[#EFE1C9] border border-[#DFCEB2] rounded-2xl p-4 mb-5">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <span>Ujian <strong>wajib berjalan dalam mode Layar Penuh (Fullscreen)</strong> hingga tombol Submit diklik.</span>
                    </li>
                    @if($kuis->anti_contek)
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Dilarang berpindah tab, membuka aplikasi lain, atau keluar dari layar penuh.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <span>Fitur salin/tempel (copy/paste), klik kanan, cetak PDF, dan tombol inspect dinonaktifkan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">4</span>
                        <span>Dilarang menggunakan monitor kedua (multi-monitor), ekstensi <strong>Always Active Window</strong>, split-screen, screenshot, atau Inspect/DevTools.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">5</span>
                        @if(($kuis->maks_pelanggaran ?? 3) > 0)
                            <span>Setiap pelanggaran akan <strong>membunyikan alarm peringatan</strong> di perangkat dan tercatat real-time ke guru. Batas maksimal <strong>{{ $kuis->maks_pelanggaran ?? 3 }} kali</strong> (otomatis dikumpulkan jika tercapai).</span>
                        @else
                            <span>Setiap pelanggaran akan <strong>membunyikan alarm peringatan</strong> dan langsung tercatat real-time di laporan guru pengawas.</span>
                        @endif
                    </li>
                    @else
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#B83B2A] text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Jika keluar dari mode Layar Penuh, layar soal akan langsung diburamkan hingga kamu kembali ke mode Layar Penuh.</span>
                    </li>
                    @endif
                </ul>

                <!-- Alert jika ekstensi Always Active Window / spoofing terdeteksi -->
                <div id="extension-blocked-alert" class="hidden mb-4 p-4 rounded-2xl bg-rose-100 border-2 border-rose-300 text-rose-950 text-xs leading-relaxed">
                    <p id="extension-blocked-title" class="font-extrabold text-rose-900 mb-1">Pelanggaran Lingkungan Browser Terdeteksi!</p>
                    <p id="extension-blocked-detail" class="text-rose-800">Sistem mendeteksi ekstensi manipulasi status tab (seperti Always Active Window atau Disable Page Visibility). Nonaktifkan ekstensi tersebut di menu Ekstensi browser lalu muat ulang halaman ini untuk memulai ujian.</p>
                </div>

                <!-- Alert jika browser gagal masuk Fullscreen -->
                <div id="fullscreen-required-error" class="hidden mb-4 p-3.5 rounded-2xl bg-amber-100 border border-amber-300 text-amber-950 text-xs font-semibold leading-relaxed">
                    Mode Layar Penuh (Fullscreen) wajib diaktifkan untuk mengerjakan ujian ini. Izinkan permintaan layar penuh di browser lalu klik tombol Mulai Ujian kembali.
                </div>

                <div class="space-y-2.5">
                    <button type="button" id="btn-mulai-anti-contek" onclick="startAntiContekExam()" class="w-full py-3.5 px-5 bg-[#B83B2A] hover:bg-[#9C3022] text-white font-bold text-sm rounded-xl shadow-xs transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed min-h-[48px]">
                        Masuk Layar Penuh &amp; Mulai Ujian
                    </button>
                    <button type="button" id="btn-reload-check" onclick="window.location.reload()" class="hidden w-full py-3 px-5 bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition cursor-pointer min-h-[46px]">
                        Saya Sudah Mematikan Ekstensi, Periksa Ulang
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL: PERINGATAN PELANGGARAN / KUNCI WAJIB FULLSCREEN -->
        <div id="violation-warning-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-rose-950/85 backdrop-blur-sm">
            <div class="relative w-full max-w-md bg-[#F7EEDB] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop border-2 border-rose-300 text-center">
                <div class="w-14 h-14 rounded-2xl bg-rose-100 border border-rose-300 text-rose-700 flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="ri-alarm-warning-line"></i>
                </div>
                <h3 id="violation-modal-title" class="text-xl font-extrabold text-rose-900">Peringatan Pelanggaran</h3>
                <p id="violation-modal-reason" class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Sistem mendeteksi aktivitas yang tidak diizinkan selama ujian berlangsung.
                </p>
                @if($kuis->anti_contek)
                <div id="violation-count-box" class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-800">
                    Total Pelanggaran Tercatat: <span id="violation-modal-count" class="font-mono text-sm">0</span>
                </div>
                @endif
                <p id="violation-fullscreen-error" class="hidden mt-3 text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-2.5">
                    Mode Layar Penuh belum aktif. Klik tombol di bawah sekali lagi untuk masuk ke Layar Penuh.
                </p>
                <button type="button" id="btn-resume-exam" onclick="resumeExamFullscreen()" class="w-full mt-5 py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition cursor-pointer">
                    Kembali ke Layar Penuh &amp; Lanjutkan
                </button>
            </div>
        </div>
    @endif

    <!-- JavaScript Interactive Logic -->
    <script>
        const totalQuestions = {{ count($soalList) }};
        const kuisId = {{ $kuis->id }};
        const siswaId = {{ $siswa->id }};
        // sisa waktu dihitung oleh server (lihat KuisController@kerjakan)
        const initialDurationSeconds = {{ $sisaDetik }};
        const antiContekEnabled = {{ $kuis->anti_contek ? 'true' : 'false' }};
        const wajibFullscreen = {{ $isWajibFullscreen ? 'true' : 'false' }};
        const fullscreenSupported = !!(document.documentElement.requestFullscreen || document.documentElement.webkitRequestFullscreen || document.documentElement.msRequestFullscreen);
        const maksPelanggaran = {{ (int) ($kuis->maks_pelanggaran ?? 3) }};
        const pelanggaranUrl = "{{ route('siswa.kuis.pelanggaran', $kuis->id) }}";
        const heartbeatUrl = "{{ route('siswa.kuis.heartbeat', $kuis->id) }}";
        
        let currentIndex = 0;
        let userAnswers = @json((object) $riwayatJawaban);
        let remainingSeconds = initialDurationSeconds;
        let timerInterval = null;
        let heartbeatInterval = null;
        let violationCount = {{ (int) ($jumlahPelanggaran ?? 0) }};
        let examArmed = false;
        let isSubmitting = false;
        let lastMajorViolationAt = 0;
        let lastMinorActionAt = 0;
        let lastAlarmPlayedAt = 0;
        let fullscreenEnteredOnce = false;
        let armGraceUntil = 0;
        let rafWorker = null;
        let pollerInterval = null;
        let cleanRealmIframe = null;
        let lastRafTimestamp = performance.now();
        let lastWorkerTick = performance.now();
        let extensionBlocked = false;
        let examAudioCtx = null;
        let essayPrevLengths = {};
        // true jika ada jawaban yang berubah dan belum dikirim ke server lewat heartbeat
        let adaJawabanBaru = false;

        document.addEventListener('DOMContentLoaded', () => {
            updateQuestionUI();
            updateAllBubbles();

            // Simpan panjang awal setiap jawaban esai untuk deteksi injeksi teks cepat
            document.querySelectorAll('textarea[id^="essay-input-"]').forEach((ta) => {
                essayPrevLengths[ta.id] = (ta.value || '').length;
            });

            // Buka AudioContext pada interaksi pengguna pertama agar suara alarm tidak diblokir browser
            ['click', 'keydown', 'touchstart'].forEach((ev) => {
                document.addEventListener(ev, unlockExamAudio, { once: true, passive: true });
            });

            if (!wajibFullscreen) {
                initTimer();
                startExamHeartbeat();
            } else {
                renderTimerDisplay();
                if (antiContekEnabled) {
                    // Periksa ekstensi Always Active Window & monitor kedua sebelum mulai
                    const extAudit = detectAlwaysActiveExtension();
                    if (extAudit.tampered) {
                        showBlockedGate('Ekstensi Anti-Deteksi Terdeteksi di Browser Kamu!', extAudit.reasons, 'ekstensi_terdeteksi');
                    } else {
                        const mmAudit = detectMultiMonitor();
                        if (mmAudit.detected) {
                            showBlockedGate('Monitor Kedua (Multi-Monitor) Terdeteksi!', mmAudit.reasons, 'multi_monitor');
                        }
                    }
                    // Jika siswa refresh setelah batas pelanggaran tercapai, langsung submit
                    if (maksPelanggaran > 0 && violationCount >= maksPelanggaran) {
                        triggerAutoSubmitViolation();
                    }
                }
            }
        });

        // =========================================================================
        // SISTEM SUARA PERINGATAN / ALARM LAPTOP (WEB AUDIO API + VOICE ALERT)
        // =========================================================================
        function unlockExamAudio() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                if (!examAudioCtx) {
                    examAudioCtx = new AudioCtx();
                }
                if (examAudioCtx.state === 'suspended') {
                    examAudioCtx.resume().catch(() => {});
                }
            } catch (e) {}
        }

        function playViolationAlarm(mode = 'warning', spokenText = '') {
            const now = Date.now();
            if (mode === 'warning' && now - lastAlarmPlayedAt < 1800) {
                return;
            }
            lastAlarmPlayedAt = now;

            // 1. Bunyikan alarm sirine/beep nyaring via Web Audio API (100% offline)
            try {
                unlockExamAudio();
                if (examAudioCtx) {
                    const ctx = examAudioCtx;
                    const start = ctx.currentTime + 0.02;
                    const pattern = mode === 'fatal'
                        ? [
                            { freq: 1040, dur: 0.22, offset: 0.00 },
                            { freq: 720,  dur: 0.22, offset: 0.25 },
                            { freq: 1040, dur: 0.22, offset: 0.50 },
                            { freq: 720,  dur: 0.22, offset: 0.75 },
                            { freq: 1040, dur: 0.35, offset: 1.00 },
                        ]
                        : [
                            { freq: 920, dur: 0.16, offset: 0.00 },
                            { freq: 680, dur: 0.16, offset: 0.20 },
                            { freq: 920, dur: 0.24, offset: 0.40 },
                        ];

                    pattern.forEach((step) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = mode === 'fatal' ? 'sawtooth' : 'square';
                        osc.frequency.setValueAtTime(step.freq, start + step.offset);

                        gain.gain.setValueAtTime(0.001, start + step.offset);
                        gain.gain.exponentialRampToValueAtTime(0.38, start + step.offset + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.001, start + step.offset + step.dur);

                        osc.connect(gain);
                        gain.connect(ctx.destination);

                        osc.start(start + step.offset);
                        osc.stop(start + step.offset + step.dur + 0.02);
                    });
                }
            } catch (e) {}

            // 2. Suara peringatan verbal bahasa Indonesia (SpeechSynthesis) jika didukung perangkat
            try {
                if ('speechSynthesis' in window) {
                    const msgText = spokenText || (mode === 'fatal'
                        ? 'Peringatan! Ujian dihentikan dan jawaban dikumpulkan otomatis.'
                        : 'Peringatan! Pelanggaran ujian terdeteksi.');
                    window.speechSynthesis.cancel();
                    const utter = new SpeechSynthesisUtterance(msgText);
                    utter.lang = 'id-ID';
                    utter.rate = 1.05;
                    utter.volume = 1.0;
                    window.speechSynthesis.speak(utter);
                }
            } catch (e) {}
        }

        // =========================================================================
        // HEARTBEAT LIVE MONITORING & FORCE SUBMIT DARI GURU PENGAWAS
        // =========================================================================
        // dikirim setiap 5 detik ke server
        async function sendExamHeartbeat() {
            if (isSubmitting) return;

            const dataDikirim = {
                siswa_id: siswaId,
                fokus_aktif: document.hasFocus() && !document.hidden
            };

            // draf jawaban hanya ikut dikirim jika ada jawaban yang berubah
            if (adaJawabanBaru) {
                dataDikirim.jawaban = userAnswers;
                adaJawabanBaru = false;
            }

            try {
                const response = await fetch(heartbeatUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(dataDikirim)
                });
                const data = await response.json();

                // 409 = sesi ujian ini sudah tidak berlaku (misalnya dipakai perangkat lain)
                if (response.status === 409) {
                    hentikanSesiTidakValid(data.message, data.redirect_url);
                    return;
                }

                // error lain dari server: anggap gagal, coba lagi di heartbeat berikutnya
                if (!response.ok) {
                    throw new Error('Heartbeat gagal: ' + response.status);
                }

                // guru pengawas menekan tombol paksa kumpul
                if (data.force_submit) {
                    triggerForceSubmitByTeacher(data.force_submit_alasan);
                    return;
                }

                // samakan timer di layar dengan sisa waktu dari server
                sinkronkanSisaWaktu(data.sisa_detik);
            } catch (error) {
                // internet terputus / server error: kirim ulang draf jawaban di heartbeat berikutnya
                if (dataDikirim.jawaban) {
                    adaJawabanBaru = true;
                }
            }
        }

        // jam server adalah acuan, timer di layar hanya dikoreksi jika selisihnya lebih dari 2 detik
        function sinkronkanSisaWaktu(sisaDetikServer) {
            if (Math.abs(sisaDetikServer - remainingSeconds) <= 2) return;

            remainingSeconds = Math.max(0, sisaDetikServer);
            renderTimerDisplay();

            // waktu dari server sudah habis: kumpulkan jawaban otomatis
            if (remainingSeconds === 0 && timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
                handleTimeExpired();
            }
        }

        // menghentikan ujian di browser ini karena sesinya sudah tidak berlaku
        function hentikanSesiTidakValid(pesan, redirectUrl) {
            if (isSubmitting) return;
            isSubmitting = true;
            examArmed = false;

            // matikan semua timer dan pemantau di halaman ini
            if (timerInterval) clearInterval(timerInterval);
            if (heartbeatInterval) clearInterval(heartbeatInterval);
            if (pollerInterval) clearInterval(pollerInterval);
            if (rafWorker) rafWorker.terminate();
            setExamBlurred(true);

            const modal = document.getElementById('force-submit-modal');
            const titleEl = document.getElementById('force-submit-title');
            const reasonEl = document.getElementById('force-submit-reason');
            const statusEl = document.getElementById('force-submit-status');
            if (titleEl) titleEl.textContent = 'Sesi Ujian Tidak Berlaku';
            if (reasonEl) reasonEl.textContent = pesan || 'Sesi ujian di browser ini tidak berlaku lagi. Masuk ulang lewat token ujian.';
            if (statusEl) statusEl.textContent = 'Mengalihkan ke halaman token ujian...';
            if (modal) modal.classList.remove('hidden');

            setTimeout(() => {
                window.location.href = redirectUrl || "{{ route('siswa.kuis.index') }}";
            }, 4000);
        }

        function startExamHeartbeat() {
            if (heartbeatInterval) clearInterval(heartbeatInterval);
            sendExamHeartbeat();
            heartbeatInterval = setInterval(sendExamHeartbeat, 5000);
        }

        function triggerForceSubmitByTeacher(alasan) {
            if (isSubmitting) return;
            isSubmitting = true;
            examArmed = false;
            setExamBlurred(true);
            playViolationAlarm('fatal', 'Perhatian! Ujian kamu dihentikan oleh guru pengawas. Jawaban dikumpulkan otomatis.');

            if (rafWorker) { try { rafWorker.terminate(); } catch (e) {} }
            if (heartbeatInterval) { clearInterval(heartbeatInterval); }

            const modal = document.getElementById('force-submit-modal');
            const reasonEl = document.getElementById('force-submit-reason');
            if (reasonEl && alasan) {
                reasonEl.textContent = alasan + ' Jawaban kamu sedang dikumpulkan secara otomatis.';
            }
            if (modal) modal.classList.remove('hidden');

            setTimeout(() => {
                executeFinalSubmit(true, true);
            }, 1500);
        }

        // =========================================================================
        // ANTI-CONTEK & ANTI "ALWAYS ACTIVE WINDOW" ENGINE (7 LAPISAN)
        // =========================================================================
        function setExamBlurred(blurred) {
            const ws = document.getElementById('exam-main-workspace');
            if (!ws) return;
            ws.classList.toggle('exam-blurred', !!blurred);
        }

        function getCleanFunctionToString() {
            try {
                if (!cleanRealmIframe) {
                    cleanRealmIframe = document.createElement('iframe');
                    cleanRealmIframe.style.display = 'none';
                    cleanRealmIframe.setAttribute('aria-hidden', 'true');
                    document.body.appendChild(cleanRealmIframe);
                }
                if (cleanRealmIframe.contentWindow && cleanRealmIframe.contentWindow.Function) {
                    return cleanRealmIframe.contentWindow.Function.prototype.toString;
                }
            } catch (e) {}
            return Function.prototype.toString;
        }

        function isNativeFunction(fn, cleanToString) {
            if (typeof fn !== 'function') return false;
            try {
                const src = cleanToString.call(fn);
                return /\{\s*\[native code\]\s*\}/.test(src);
            } catch (e) {
                return false;
            }
        }

        /**
         * Lapisan 1: Audit Integritas Prototype & Own-Property
         * Mendeteksi ekstensi seperti "Always Active Window", "Disable Page Visibility API", dll.
         */
        function detectAlwaysActiveExtension() {
            const reasons = [];
            const cleanToString = getCleanFunctionToString();

            // 1a. Cek apakah properti visibility/focus ditimpa langsung di instance `document`
            ['hidden', 'visibilityState', 'webkitHidden', 'webkitVisibilityState', 'hasFocus'].forEach((prop) => {
                const ownDesc = Object.getOwnPropertyDescriptor(document, prop);
                if (ownDesc) {
                    reasons.push(`document.${prop} ditimpa oleh ekstensi`);
                }
            });

            // 1b. Cek apakah getter Document.prototype.hidden / visibilityState bukan native code
            ['hidden', 'visibilityState'].forEach((prop) => {
                const protoDesc = Object.getOwnPropertyDescriptor(Document.prototype, prop);
                if (!protoDesc || typeof protoDesc.get !== 'function' || !isNativeFunction(protoDesc.get, cleanToString)) {
                    reasons.push(`Document.prototype.${prop} dimodifikasi`);
                }
            });

            // 1c. Cek apakah Document.prototype.hasFocus bukan native code
            if (!isNativeFunction(Document.prototype.hasFocus, cleanToString)) {
                reasons.push('Document.prototype.hasFocus dimodifikasi');
            }

            // 1d. Cek apakah document.onvisibilitychange / window.onblur diblokir descriptor non-configurable
            const visDesc = Object.getOwnPropertyDescriptor(document, 'onvisibilitychange');
            if (visDesc && visDesc.configurable === false) {
                reasons.push('document.onvisibilitychange dikunci ekstensi');
            }

            // 1e. Cek cross-realm dengan iframe kosong (jika top-frame di-spoof tapi iframe tidak)
            try {
                if (cleanRealmIframe && cleanRealmIframe.contentDocument) {
                    const topHidden = document.hidden;
                    const frameHidden = cleanRealmIframe.contentDocument.hidden;
                    if (topHidden !== frameHidden) {
                        reasons.push('Status visibilitas tab tidak sinkron');
                    }
                }
            } catch (e) {}

            return {
                tampered: reasons.length > 0,
                reasons: [...new Set(reasons)]
            };
        }

        /**
         * Deteksi Multi-Monitor (Layar Kedua / Extended Display)
         */
        function detectMultiMonitor() {
            const reasons = [];
            try {
                if (window.screen && window.screen.isExtended === true) {
                    reasons.push('Perangkat terhubung ke monitor kedua (Extended Display)');
                }
                const sx = typeof window.screenLeft === 'number' ? window.screenLeft : (window.screenX || 0);
                const sw = (window.screen && (window.screen.availWidth || window.screen.width)) || 1920;
                if (sx < -60 || sx >= sw - 60) {
                    reasons.push('Jendela browser berada di luar layar utama');
                }
            } catch (e) {}

            return {
                detected: reasons.length > 0,
                reasons: reasons
            };
        }

        /**
         * Deteksi DevTools Undocked (jendela inspect terpisah) khusus desktop
         */
        function detectUndockedDevTools() {
            let opened = false;
            try {
                const probe = new Image();
                Object.defineProperty(probe, 'id', {
                    get: function () {
                        opened = true;
                        return 'devtools-probe';
                    }
                });
                console.debug(probe);
            } catch (e) {}
            return opened;
        }

        function showBlockedGate(titleText, reasons, violationJenis = 'ekstensi_terdeteksi') {
            extensionBlocked = true;
            const alertBox = document.getElementById('extension-blocked-alert');
            const titleEl = document.getElementById('extension-blocked-title');
            const detailEl = document.getElementById('extension-blocked-detail');
            const startBtn = document.getElementById('btn-mulai-anti-contek');
            const reloadBtn = document.getElementById('btn-reload-check');

            if (alertBox) alertBox.classList.remove('hidden');
            if (titleEl && titleText) titleEl.textContent = titleText;
            if (detailEl && reasons.length > 0) {
                if (violationJenis === 'multi_monitor') {
                    detailEl.textContent = `Sistem mendeteksi ${reasons.join(', ')}. Lepaskan kabel monitor eksternal atau ubah pengaturan tampilan ke 1 layar saja (PC screen only), lalu klik tombol di bawah untuk memeriksa ulang.`;
                } else {
                    detailEl.textContent = `Sistem mendeteksi manipulasi browser (${reasons.join(', ')}). Matikan ekstensi seperti Always Active Window atau Disable Page Visibility di pengaturan browser, lalu klik tombol di bawah untuk memuat ulang.`;
                }
            }
            if (startBtn) {
                startBtn.disabled = true;
                startBtn.classList.add('hidden');
            }
            if (reloadBtn) {
                reloadBtn.textContent = violationJenis === 'multi_monitor'
                    ? 'Saya Sudah Memakai 1 Layar, Periksa Ulang'
                    : 'Saya Sudah Mematikan Ekstensi, Periksa Ulang';
                reloadBtn.classList.remove('hidden');
            }

            playViolationAlarm('warning', violationJenis === 'multi_monitor'
                ? 'Peringatan! Monitor kedua terdeteksi. Gunakan satu layar saja.'
                : 'Peringatan! Ekstensi terlarang terdeteksi di browser kamu.');

            // Catat percobaan ke server (1x per sesi per jenis)
            const logKey = `cbt_gate_logged_${violationJenis}_${kuisId}_${siswaId}`;
            if (!sessionStorage.getItem(logKey)) {
                sessionStorage.setItem(logKey, '1');
                fetch(pelanggaranUrl, {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        siswa_id: siswaId,
                        jenis: violationJenis,
                        keterangan: `${titleText}: ${reasons.join(', ')}`
                    })
                }).catch(() => {});
            }
        }

        /**
         * Lapisan 2: Web Worker vs requestAnimationFrame (rAF) Physics Guard
         * Chrome/Edge/Firefox pada level C++ engine SELALU menghentikan rAF saat tab pindah ke latar belakang,
         * sementara Web Worker tetap berdetak. Ekstensi Always Active Window TIDAK bisa memalsukan ini!
         */
        function startRafWorkerGuard() {
            lastRafTimestamp = performance.now();
            lastWorkerTick = performance.now();

            // Loop rAF terus mencatat timestamp frame terakhir
            function rafLoop(ts) {
                lastRafTimestamp = ts || performance.now();
                if (examArmed && !isSubmitting) {
                    requestAnimationFrame(rafLoop);
                }
            }
            requestAnimationFrame(rafLoop);

            // Inline Blob Web Worker berdetak setiap 500ms
            try {
                const workerSrc = 'setInterval(function(){ postMessage(Date.now()); }, 500);';
                const blob = new Blob([workerSrc], { type: 'application/javascript' });
                const workerUrl = URL.createObjectURL(blob);
                rafWorker = new Worker(workerUrl);
                URL.revokeObjectURL(workerUrl);

                rafWorker.onmessage = function () {
                    const now = performance.now();
                    const workerDelta = now - lastWorkerTick;
                    lastWorkerTick = now;

                    if (!examArmed || isSubmitting || now < armGraceUntil) {
                        lastRafTimestamp = now;
                        return;
                    }

                    const rafGap = now - lastRafTimestamp;
                    // Jika Worker berdetak normal (< 1400ms, CPU tidak sleep/freeze) tetapi rAF mati >= 2200ms -> tab PASTI di background!
                    if (workerDelta < 1400 && rafGap >= 2200) {
                        lastRafTimestamp = now;
                        recordViolation(
                            'tab_background_raf',
                            'Tab ujian terdeteksi disembunyikan di latar belakang (termasuk jika menggunakan ekstensi Always Active Window).',
                            true
                        );
                    }
                };
            } catch (err) {
                // Fallback jika Blob Worker diblokir CSP: pakai setInterval + rAF delta
                pollerInterval = setInterval(() => {
                    const now = performance.now();
                    if (examArmed && !isSubmitting && now >= armGraceUntil && (now - lastRafTimestamp) >= 2500) {
                        lastRafTimestamp = now;
                        recordViolation('tab_background_raf', 'Tab ujian terdeteksi tidak aktif di layar utama.', true);
                    }
                }, 1000);
            }
        }

        /**
         * Lapisan 3: Polling Fullscreen, Split-Screen, DevTools & Focus tiap 1 detik
         * Tetap bekerja meski ekstensi memblokir event fullscreenchange atau blur.
         */
        function startGeometryAndFocusPoller() {
            const isDesktop = (window.screen && window.screen.width >= 900);
            let lostFocusStreak = 0;

            setInterval(() => {
                if (!examArmed || isSubmitting || performance.now() < armGraceUntil) {
                    lostFocusStreak = 0;
                    return;
                }

                // 3a. Re-audit ekstensi & multi-monitor jika diaktifkan di tengah jalan
                const midAudit = detectAlwaysActiveExtension();
                if (midAudit.tampered) {
                    recordViolation('ekstensi_terdeteksi', 'Ekstensi manipulasi tab terdeteksi aktif: ' + midAudit.reasons.join(', '), true);
                    return;
                }

                const mmMidAudit = detectMultiMonitor();
                if (mmMidAudit.detected) {
                    recordViolation('multi_monitor', 'Monitor kedua (Multi-Monitor) terdeteksi aktif selama ujian berlangsung.', true);
                    return;
                }

                // 3b. Cek wajib fullscreen (menangkap kasus keluar fullscreen meski event fullscreenchange diblokir)
                if (wajibFullscreen && fullscreenSupported && !isInFullscreen()) {
                    enforceFullscreenLock('Mode Layar Penuh (Fullscreen) wajib aktif selama ujian berlangsung.');
                    return;
                }

                // 3c. Cek split-screen / jendela diperkecil & DevTools (docked + undocked) khusus layar desktop
                if (isDesktop) {
                    const availW = window.screen.availWidth || window.screen.width;
                    const availH = window.screen.availHeight || window.screen.height;
                    const widthRatio = window.innerWidth / availW;
                    const heightRatio = window.innerHeight / availH;

                    const widthDiff = Math.abs((window.outerWidth || window.innerWidth) - window.innerWidth);
                    const heightDiff = Math.abs((window.outerHeight || window.innerHeight) - window.innerHeight);

                    if ((isInFullscreen() && (widthDiff > 180 || heightDiff > 220)) || detectUndockedDevTools()) {
                        recordViolation('devtools_terbuka', 'Panel Inspect / DevTools terdeteksi terbuka di jendela ujian.', true);
                        return;
                    }

                    if (!isInFullscreen() && (widthRatio < 0.84 || heightRatio < 0.76)) {
                        recordViolation('layar_diperkecil', 'Jendela ujian diperkecil atau dalam mode split-screen. Harap gunakan layar penuh.', true);
                        return;
                    }
                }

                // 3d. Polling document.hasFocus() (menangkap kasus event blur diblokir)
                let focused = true;
                try {
                    focused = document.hasFocus();
                    if (cleanRealmIframe && cleanRealmIframe.contentDocument && !cleanRealmIframe.contentDocument.hasFocus()) {
                        // Normal jika top frame punya fokus; hanya curiga jika top juga false
                    }
                } catch (e) {}

                if (!focused) {
                    lostFocusStreak++;
                    setExamBlurred(true);
                    if (lostFocusStreak >= 2) {
                        lostFocusStreak = 0;
                        recordViolation('blur_jendela', 'Fokus layar terdeteksi berpindah ke jendela atau aplikasi lain.', true);
                    }
                } else {
                    lostFocusStreak = 0;
                    const warnModal = document.getElementById('violation-warning-modal');
                    if (!warnModal || warnModal.classList.contains('hidden')) {
                        setExamBlurred(false);
                    }
                }
            }, 1000);
        }

        function requestExamFullscreen() {
            const el = document.documentElement;
            try {
                if (el.requestFullscreen) {
                    return el.requestFullscreen({ navigationUI: 'hide' }).then(() => true).catch(() => false);
                } else if (el.webkitRequestFullscreen) {
                    el.webkitRequestFullscreen();
                    return Promise.resolve(true);
                } else if (el.msRequestFullscreen) {
                    el.msRequestFullscreen();
                    return Promise.resolve(true);
                }
            } catch (err) {
                console.warn('Fullscreen tidak didukung browser:', err);
            }
            return Promise.resolve(false);
        }

        function lockEscapeKeyIfSupported() {
            try {
                if (navigator.keyboard && typeof navigator.keyboard.lock === 'function') {
                    navigator.keyboard.lock(['Escape']).catch(() => {});
                }
            } catch (e) {}
        }

        function unlockEscapeKeyIfSupported() {
            try {
                if (navigator.keyboard && typeof navigator.keyboard.unlock === 'function') {
                    navigator.keyboard.unlock();
                }
            } catch (e) {}
        }

        function isInFullscreen() {
            return !!(document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement);
        }

        function enforceFullscreenLock(reasonText) {
            if (!wajibFullscreen || !examArmed || isSubmitting) return;
            setExamBlurred(true);

            if (antiContekEnabled) {
                recordViolation('keluar_fullscreen', reasonText, true);
                return;
            }

            playViolationAlarm('warning', 'Peringatan! Mode layar penuh wajib aktif selama ujian berlangsung.');

            // Jika hanya wajib fullscreen (tanpa anti-contek penuh), tetap kunci layar soal sampai fullscreen aktif lagi
            const modal = document.getElementById('violation-warning-modal');
            const titleEl = document.getElementById('violation-modal-title');
            const reasonEl = document.getElementById('violation-modal-reason');
            if (titleEl) titleEl.textContent = 'Wajib Mode Layar Penuh';
            if (reasonEl) reasonEl.textContent = reasonText;
            if (modal) modal.classList.remove('hidden');
        }

        async function startAntiContekExam() {
            unlockExamAudio();

            if (antiContekEnabled) {
                // Re-check ekstensi & multi-monitor tepat sebelum memulai
                const extAudit = detectAlwaysActiveExtension();
                if (extAudit.tampered) {
                    showBlockedGate('Ekstensi Anti-Deteksi Terdeteksi di Browser Kamu!', extAudit.reasons, 'ekstensi_terdeteksi');
                    return;
                }
                const mmAudit = detectMultiMonitor();
                if (mmAudit.detected) {
                    showBlockedGate('Monitor Kedua (Multi-Monitor) Terdeteksi!', mmAudit.reasons, 'multi_monitor');
                    return;
                }
            }

            const gate = document.getElementById('anti-contek-gate-modal');
            const fsErr = document.getElementById('fullscreen-required-error');
            if (fsErr) fsErr.classList.add('hidden');

            armGraceUntil = performance.now() + 2500;
            await requestExamFullscreen();
            await new Promise(resolve => setTimeout(resolve, 120));

            // Wajib Fullscreen: jika browser mendukung Fullscreen API tetapi belum masuk fullscreen, TOLAK masuk ujian!
            if (wajibFullscreen && fullscreenSupported && !isInFullscreen()) {
                if (fsErr) fsErr.classList.remove('hidden');
                return;
            }

            if (isInFullscreen()) {
                fullscreenEnteredOnce = true;
                lockEscapeKeyIfSupported();
            }

            if (gate) gate.classList.add('hidden');
            setExamBlurred(false);

            if (!examArmed) {
                examArmed = true;
                armFullscreenMonitor();
                if (antiContekEnabled) {
                    armAntiContekListeners();
                    startRafWorkerGuard();
                    startGeometryAndFocusPoller();
                } else {
                    // Tetap polling fullscreen tiap 1 detik meski hanya mode wajib fullscreen
                    setInterval(() => {
                        if (wajibFullscreen && fullscreenSupported && examArmed && !isSubmitting && performance.now() >= armGraceUntil && !isInFullscreen()) {
                            enforceFullscreenLock('Mode Layar Penuh (Fullscreen) wajib aktif selama ujian berlangsung.');
                        }
                    }, 1000);
                }
                initTimer();
                startExamHeartbeat();
            }
        }

        function armFullscreenMonitor() {
            const handleFsChange = () => {
                if (isInFullscreen()) {
                    fullscreenEnteredOnce = true;
                    lockEscapeKeyIfSupported();
                } else if (wajibFullscreen && fullscreenSupported && examArmed && !isSubmitting) {
                    enforceFullscreenLock('Kamu keluar dari mode Layar Penuh (Fullscreen) sebelum ujian selesai.');
                }
            };
            document.addEventListener('fullscreenchange', handleFsChange);
            document.addEventListener('webkitfullscreenchange', handleFsChange);

            document.addEventListener('keydown', (e) => {
                if (wajibFullscreen && examArmed && !isSubmitting && e.key === 'Escape') {
                    e.preventDefault();
                }
            });
        }

        async function resumeExamFullscreen() {
            const modal = document.getElementById('violation-warning-modal');
            const fsErr = document.getElementById('violation-fullscreen-error');
            if (fsErr) fsErr.classList.add('hidden');

            armGraceUntil = performance.now() + 2500;
            lastRafTimestamp = performance.now();
            await requestExamFullscreen();
            await new Promise(resolve => setTimeout(resolve, 120));

            // Wajib Fullscreen: jangan tutup modal peringatan & jangan hilangkan blur jika belum benar-benar fullscreen!
            if (wajibFullscreen && fullscreenSupported && !isInFullscreen()) {
                if (fsErr) fsErr.classList.remove('hidden');
                return;
            }

            if (isInFullscreen()) {
                fullscreenEnteredOnce = true;
                lockEscapeKeyIfSupported();
            }

            if (modal && !(antiContekEnabled && maksPelanggaran > 0 && violationCount >= maksPelanggaran)) {
                modal.classList.add('hidden');
                setExamBlurred(false);
            }
        }

        function showAntiContekToast(message) {
            const toast = document.getElementById('anti-contek-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(window._antiContekToastTimer);
            window._antiContekToastTimer = setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        function updateViolationBadgeUI() {
            const counter = document.getElementById('violation-counter');
            const badge = document.getElementById('violation-badge');
            if (counter) counter.textContent = violationCount;
            if (badge && violationCount > 0) {
                badge.className = 'flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border bg-rose-50 border-rose-200 text-rose-700';
            }
        }

        function recordViolation(jenis, keterangan, showModal = true) {
            if (!antiContekEnabled || !examArmed || isSubmitting) return;

            const now = Date.now();
            // Cooldown 2 detik agar blur + visibilitychange + rAF tidak dihitung ganda untuk 1 aksi
            if (showModal && now - lastMajorViolationAt < 2000) {
                return;
            }
            if (!showModal && now - lastMinorActionAt < 3000) {
                return;
            }

            if (showModal) {
                lastMajorViolationAt = now;
                setExamBlurred(true);
            } else {
                lastMinorActionAt = now;
            }

            violationCount++;
            updateViolationBadgeUI();

            // Bunyikan alarm peringatan di perangkat siswa
            const isReachingLimit = (maksPelanggaran > 0 && violationCount >= maksPelanggaran);
            playViolationAlarm(isReachingLimit ? 'fatal' : 'warning');

            // Kirim log pelanggaran ke server Laravel secara real-time
            fetch(pelanggaranUrl, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    siswa_id: siswaId,
                    jenis: jenis,
                    keterangan: keterangan
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data && typeof data.total_pelanggaran === 'number') {
                    violationCount = data.total_pelanggaran;
                    updateViolationBadgeUI();
                }
                if (data && data.harus_submit) {
                    triggerAutoSubmitViolation();
                }
            })
            .catch(() => {});

            if (maksPelanggaran > 0 && violationCount >= maksPelanggaran) {
                triggerAutoSubmitViolation();
                return;
            }

            if (showModal) {
                const modal = document.getElementById('violation-warning-modal');
                const reasonEl = document.getElementById('violation-modal-reason');
                const countEl = document.getElementById('violation-modal-count');
                if (reasonEl) reasonEl.textContent = keterangan;
                if (countEl) {
                    countEl.textContent = maksPelanggaran > 0
                        ? `${violationCount} / ${maksPelanggaran}`
                        : `${violationCount}`;
                }
                if (modal) modal.classList.remove('hidden');
            } else {
                showAntiContekToast(keterangan + (maksPelanggaran > 0 ? ` (${violationCount}/${maksPelanggaran})` : ''));
            }
        }

        function triggerAutoSubmitViolation() {
            if (isSubmitting) return;
            isSubmitting = true;
            examArmed = false;
            setExamBlurred(true);
            playViolationAlarm('fatal', 'Batas pelanggaran tercapai. Jawaban ujian dikumpulkan secara otomatis.');

            if (rafWorker) {
                try { rafWorker.terminate(); } catch (e) {}
            }
            if (heartbeatInterval) {
                clearInterval(heartbeatInterval);
            }

            const modal = document.getElementById('violation-warning-modal');
            const titleEl = document.getElementById('violation-modal-title');
            const reasonEl = document.getElementById('violation-modal-reason');
            const countEl = document.getElementById('violation-modal-count');
            const btn = document.getElementById('btn-resume-exam');

            if (titleEl) titleEl.textContent = 'Batas Pelanggaran Tercapai';
            if (reasonEl) reasonEl.textContent = 'Batas maksimal pelanggaran ujian telah tercapai. Jawaban kamu sedang dikumpulkan secara otomatis dan dilaporkan ke guru pengawas.';
            if (countEl) countEl.textContent = `${violationCount} / ${maksPelanggaran}`;
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengumpulkan Jawaban Otomatis...';
            }
            if (modal) modal.classList.remove('hidden');

            setTimeout(() => {
                executeFinalSubmit(true, true);
            }, 1200);
        }

        function armAntiContekListeners() {
            // 1. Deteksi pindah tab / minimize browser
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    recordViolation('pindah_tab', 'Kamu terdeteksi berpindah tab atau meminimalkan jendela browser saat ujian berlangsung.', true);
                }
            });

            // 2. Deteksi pindah aplikasi / split-screen (blur jendela)
            window.addEventListener('blur', () => {
                if (examArmed && !isSubmitting) {
                    setExamBlurred(true);
                }
                setTimeout(() => {
                    if (!document.hasFocus()) {
                        recordViolation('blur_jendela', 'Jendela ujian kehilangan fokus (berpindah ke aplikasi atau jendela lain).', true);
                    }
                }, 150);
            });

            window.addEventListener('focus', () => {
                const warnModal = document.getElementById('violation-warning-modal');
                if (examArmed && (!warnModal || warnModal.classList.contains('hidden'))) {
                    setExamBlurred(false);
                }
            });

            // 3. Blokir klik kanan & seleksi teks di luar kotak esai
            document.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                showAntiContekToast('Klik kanan dinonaktifkan selama mode Anti-Contek.');
            });
            document.addEventListener('selectstart', (e) => {
                const tag = e.target && e.target.tagName ? e.target.tagName.toUpperCase() : '';
                if (tag !== 'TEXTAREA' && tag !== 'INPUT') {
                    e.preventDefault();
                }
            });

            // 5. Blokir copy, cut, paste, dan drag teks
            ['copy', 'cut', 'paste'].forEach(evtName => {
                document.addEventListener(evtName, (e) => {
                    e.preventDefault();
                    recordViolation('salin_teks', `Aktivitas ${evtName.toUpperCase()} diblokir selama ujian berlangsung.`, false);
                });
            });
            document.addEventListener('dragstart', (e) => e.preventDefault());

            // 6. Blokir cetak / simpan ke PDF
            window.addEventListener('beforeprint', (e) => {
                e.preventDefault();
                recordViolation('cetak_halaman', 'Percobaan mencetak atau menyimpan soal ke PDF diblokir.', true);
            });

            // 7. Blokir shortcut terlarang (DevTools, View Source, Copy/Paste, PrintScreen, Win+Shift+S)
            document.addEventListener('keydown', (e) => {
                const key = (e.key || '').toLowerCase();
                const ctrlOrCmd = e.ctrlKey || e.metaKey;

                const isDevTools = (e.key === 'F12') || (ctrlOrCmd && e.shiftKey && ['i', 'j', 'c'].includes(key));
                const isViewSource = ctrlOrCmd && (key === 'u' || key === 'p' || key === 's');
                const isClipboard = ctrlOrCmd && ['c', 'v', 'x'].includes(key);
                const isScreenshot = (e.key === 'PrintScreen') || (e.metaKey && e.shiftKey && key === 's');

                if (isDevTools || isViewSource) {
                    e.preventDefault();
                    recordViolation('shortcut_terlarang', 'Percobaan membuka Inspect / DevTools atau menyimpan halaman diblokir.', false);
                } else if (isScreenshot) {
                    e.preventDefault();
                    setExamBlurred(true);
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText('').catch(() => {});
                    }
                    recordViolation('percobaan_screenshot', 'Percobaan tangkapan layar (PrintScreen / Snipping Tool) terdeteksi.', true);
                } else if (isClipboard) {
                    e.preventDefault();
                    showAntiContekToast('Pintasan keyboard tersebut dinonaktifkan selama ujian.');
                }
            });

            document.addEventListener('keyup', (e) => {
                if (e.key === 'PrintScreen' && examArmed && !isSubmitting) {
                    setExamBlurred(true);
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText('').catch(() => {});
                    }
                    recordViolation('percobaan_screenshot', 'Tombol PrintScreen terdeteksi ditekan selama ujian.', true);
                }
            });

            // 8. Auto-blur layar soal saat kursor keluar dari area viewport (mencegah Snipping Tool / overlay eksternal)
            document.documentElement.addEventListener('mouseleave', () => {
                if (examArmed && !isSubmitting && performance.now() >= armGraceUntil) {
                    setExamBlurred(true);
                }
            });
            document.documentElement.addEventListener('mouseenter', () => {
                const warnModal = document.getElementById('violation-warning-modal');
                if (examArmed && !isSubmitting && document.hasFocus() && (!warnModal || warnModal.classList.contains('hidden'))) {
                    setExamBlurred(false);
                }
            });

            // 9. Peringatan jika mencoba menutup/refresh tab saat ujian berjalan
            window.addEventListener('beforeunload', (e) => {
                if (examArmed && !isSubmitting) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        }

        // =========================================================================
        // TIMER COUNTDOWN LOGIC
        // =========================================================================
        function initTimer() {
            // Sisa waktu datang dari server dan disinkronkan lewat heartbeat, jadi tidak disimpan di browser.
            // Hapus kunci lama dari versi sebelumnya yang masih menyimpan timer di localStorage.
            localStorage.removeItem(`cbt_timer_${kuisId}_${siswaId}`);

            renderTimerDisplay();

            timerInterval = setInterval(() => {
                remainingSeconds = Math.max(0, remainingSeconds - 1);
                renderTimerDisplay();

                if (remainingSeconds <= 0) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    handleTimeExpired();
                }
            }, 1000);
        }

        function renderTimerDisplay() {
            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;
            const formatted = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            document.getElementById('timer-display').textContent = formatted;
        }

        function handleTimeExpired() {
            document.getElementById('timeout-banner').classList.remove('hidden');
            document.getElementById('timeout-banner').classList.add('flex');
            // Auto execute submit
            setTimeout(() => {
                executeFinalSubmit(true);
            }, 1500);
        }

        // =========================================================================
        // QUESTION NAVIGATION & DISPLAY
        // =========================================================================
        function jumpToQuestion(targetIndex) {
            if (targetIndex < 0 || targetIndex >= totalQuestions) return;
            currentIndex = targetIndex;
            updateQuestionUI();
        }

        function navigateQuestion(delta) {
            jumpToQuestion(currentIndex + delta);
        }

        function updateQuestionUI() {
            // Hide all, show current
            document.querySelectorAll('.question-section').forEach((el, idx) => {
                el.classList.toggle('hidden', idx !== currentIndex);
            });

            // Update button states
            document.getElementById('prev-btn').disabled = (currentIndex === 0);
            document.getElementById('next-btn').disabled = (currentIndex === totalQuestions - 1);

            // Toggle essay notice banner
            const currentSection = document.getElementById(`question-section-${currentIndex}`);
            const isEssay = currentSection && currentSection.getAttribute('data-is-essay') === '1';
            const noticeBar = document.getElementById('essay-notice-bar');
            if (noticeBar) {
                noticeBar.classList.toggle('hidden', !isEssay);
                if (isEssay) noticeBar.classList.add('flex');
            }

            updateAllBubbles();
        }

        function updateAllBubbles() {
            for (let i = 0; i < totalQuestions; i++) {
                const bubble = document.getElementById(`bubble-btn-${i}`);
                if (!bubble) continue;

                const qSection = document.getElementById(`question-section-${i}`);
                const soalId = qSection ? qSection.getAttribute('data-soal-id') : null;
                const hasAnswer = soalId && userAnswers[soalId] && String(userAnswers[soalId]).trim() !== '';

                if (i === currentIndex) {
                    bubble.className = "w-9 h-9 sm:w-10 sm:h-10 rounded-full font-bold text-xs sm:text-sm flex items-center justify-center transition cursor-pointer bg-[#B83B2A] text-white shadow-xs";
                } else if (hasAnswer) {
                    bubble.className = "w-9 h-9 sm:w-10 sm:h-10 rounded-full font-bold text-xs sm:text-sm flex items-center justify-center transition cursor-pointer border-2 border-[#3F6769] text-[#2F5254] bg-[#DDEAE6]";
                } else {
                    bubble.className = "w-9 h-9 sm:w-10 sm:h-10 rounded-full font-medium text-xs sm:text-sm flex items-center justify-center transition cursor-pointer border border-[#DFCEB2] text-[#17242C] hover:border-[#B83B2A] bg-white/80";
                }
            }
        }

        // =========================================================================
        // ANSWER SELECTION & INPUT
        // =========================================================================
        function selectOption(qIndex, soalId, optLetter) {
            userAnswers[soalId] = optLetter;
            adaJawabanBaru = true;

            // Highlight chosen option card
            const qSection = document.getElementById(`question-section-${qIndex}`);
            qSection.querySelectorAll('.option-card').forEach(card => {
                card.className = 'option-card p-4 sm:p-5 rounded-2xl border border-[#DFCEB2] hover:border-[#3F6769] bg-[#F7EEDB] text-[#17242C] font-medium transition-all cursor-pointer flex items-start gap-4';
                const radioCircle = card.querySelector('div.w-5');
                if (radioCircle) {
                    radioCircle.className = 'w-5 h-5 rounded-full border-2 border-[#C9B38F] bg-white mt-0.5 shrink-0 flex items-center justify-center';
                    radioCircle.innerHTML = '';
                }
            });

            const chosen = document.getElementById(`option-box-${soalId}-${optLetter}`);
            if (chosen) {
                chosen.className = 'option-card p-4 sm:p-5 rounded-2xl border-2 border-[#B83B2A] bg-[#EFE1C9] text-[#9C3022] font-bold transition-all cursor-pointer flex items-start gap-4';
                const radioCircle = chosen.querySelector('div.w-5');
                if (radioCircle) {
                    radioCircle.className = 'w-5 h-5 rounded-full border-2 border-[#B83B2A] bg-[#B83B2A] text-white mt-0.5 shrink-0 flex items-center justify-center';
                    radioCircle.innerHTML = '<div class="w-2 h-2 rounded-full bg-white"></div>';
                }
            }

            updateAllBubbles();
        }

        function saveEssayAnswer(qIndex, soalId, evt) {
            const ta = document.getElementById(`essay-input-${soalId}`);
            if (!ta) return;
            const val = ta.value;
            const prevLen = essayPrevLengths[ta.id] ?? 0;
            const delta = val.length - prevLen;
            const inputType = evt && evt.inputType ? evt.inputType : '';

            // Deteksi injeksi teks / tempel massal lewat ekstensi atau auto-typer di kolom esai
            if (antiContekEnabled && examArmed && !isSubmitting) {
                const isInjected = (inputType === 'insertFromPaste' || inputType === 'insertFromDrop' || delta >= 30);
                if (isInjected) {
                    ta.value = userAnswers[soalId] || '';
                    essayPrevLengths[ta.id] = ta.value.length;
                    recordViolation(
                        'input_tidak_wajar',
                        `Terdeteksi penempelan atau injeksi teks tidak wajar (+${Math.max(delta, 0)} karakter sekaligus) pada soal esai.`,
                        false
                    );
                    return;
                }
            }

            essayPrevLengths[ta.id] = val.length;
            userAnswers[soalId] = val;
            adaJawabanBaru = true;
            updateAllBubbles();
        }

        // =========================================================================
        // SUBMIT & FINAL EVALUATION
        // =========================================================================
        function confirmSubmitKuis() {
            let answered = 0;
            document.querySelectorAll('.question-section').forEach(sec => {
                const sid = sec.getAttribute('data-soal-id');
                if (userAnswers[sid] && String(userAnswers[sid]).trim() !== '') {
                    answered++;
                }
            });
            const unanswered = totalQuestions - answered;

            document.getElementById('modal-answered-count').textContent = answered;
            document.getElementById('modal-unanswered-count').textContent = unanswered;

            document.getElementById('submit-confirm-modal').classList.remove('hidden');
        }

        function closeSubmitConfirmModal() {
            document.getElementById('submit-confirm-modal').classList.add('hidden');
        }

        function executeFinalSubmit(isAuto = false, forceFromViolation = false) {
            if (isSubmitting && !forceFromViolation) return;
            isSubmitting = true;
            examArmed = false;

            if (timerInterval) {
                clearInterval(timerInterval);
            }
            if (heartbeatInterval) {
                clearInterval(heartbeatInterval);
            }
            if (rafWorker) {
                try { rafWorker.terminate(); } catch (e) {}
            }
            if (pollerInterval) {
                clearInterval(pollerInterval);
            }

            unlockEscapeKeyIfSupported();

            if (isInFullscreen()) {
                try {
                    if (document.exitFullscreen) document.exitFullscreen().catch(() => {});
                } catch (e) {}
            }

            const btn = document.getElementById('modal-final-submit-btn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }

            fetch("{{ route('siswa.kuis.submit', $kuis->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    siswa_id: siswaId,
                    jawaban: userAnswers
                })
            })
            .then(res => res.json())
            .then(data => {
                localStorage.removeItem(`cbt_timer_${kuisId}_${siswaId}`);
                if (data.success && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else if (data.sesi_tidak_valid) {
                    alert(data.message);
                    window.location.href = data.redirect_url || "{{ route('siswa.kuis.index') }}";
                } else {
                    window.location.href = `/nilai?siswa_id=${siswaId}`;
                }
            })
            .catch(err => {
                console.error(err);
                // Fallback to standard form redirect
                window.location.href = `/nilai?siswa_id=${siswaId}`;
            });
        }
    </script>
</body>
</html>
