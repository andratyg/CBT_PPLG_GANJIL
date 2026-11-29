@extends('layouts.app')

@section('title', 'Kuis & Ujian | Aksara Wikrama')
@section('active_nav', 'kuis')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#354E5D] border border-[#4E7B7D]/50 text-[#D4E6DF] text-xs font-semibold tracking-wide mb-3">
                        <i class="ri-shield-check-line text-sm" aria-hidden="true"></i>
                        <span>Ruang Evaluasi Terpantau</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#F5E7CC] tracking-tight">
                        Kuis &amp; <span class="italic text-[#F2B5A7]">Ujian Mandiri</span>
                    </h1>
                    <p class="mt-2 text-sm text-[#DCE6EA] max-w-2xl leading-relaxed">
                        Masukkan kode token dari guru pengampu untuk memverifikasi sesi evaluasi, menguji kesiapan perangkat, dan memilih namamu.
                    </p>
                </div>

                <div class="flex items-center gap-3 bg-[#1A2832] border border-[#354E5D] rounded-2xl p-3 max-w-xs">
                    <img src="{{ asset('images/guest/badge-3.jpg') }}" alt="Ikon evaluasi ujian" class="w-14 h-14 rounded-xl object-cover shrink-0 border border-[#4E7B7D]/40">
                    <div class="text-xs text-[#DCE6EA] leading-snug">
                        <p class="font-bold text-[#F5E7CC]">Mode Layar Penuh</p>
                        <p class="mt-0.5">Tetap berada di tab ujian selama pengerjaan berlangsung.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- KOLOM KIRI: KARTU TOKEN INTERAKTIF + 6 SLOT PREVIEW --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 sm:p-8 shadow-sm">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <div class="w-12 h-12 rounded-xl bg-[#243642] text-[#F5E7CC] flex items-center justify-center text-2xl">
                            <i class="ri-key-2-line" aria-hidden="true"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] text-xs font-bold text-[#9C3022]">
                            Verifikasi Token
                        </span>
                    </div>

                    <div class="mb-5">
                        <h2 class="font-display text-2xl font-bold text-[#17242C] tracking-tight">
                            Masukkan Token Ujian
                        </h2>
                        <p class="mt-1.5 text-sm text-[#374B58] leading-relaxed">
                            Gunakan token aktif yang dibagikan guru di kelas untuk membuka sesi pengerjaan.
                        </p>
                    </div>

                    {{-- Visual Token Tiles (Interactive mirror of typed token) --}}
                    <div id="token-visual-slots" class="grid grid-cols-6 gap-2 mb-5" aria-hidden="true">
                        @for($i = 0; $i < 6; $i++)
                            <div class="token-slot h-11 rounded-xl border border-[#DFCEB2] bg-[#EFE1C9]/70 flex items-center justify-center font-mono text-base font-extrabold text-[#17242C] transition-all">
                                &bull;
                            </div>
                        @endfor
                    </div>

                    <form id="token-form" onsubmit="handleTokenSubmit(event)" class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="token-input" class="block text-xs font-bold uppercase tracking-wider text-[#374B58]">
                                    Token Akses Kuis
                                </label>
                                <span id="last-student-chip" class="hidden text-[11px] font-bold text-[#3F6769]">
                                    Siswa aktif: <span id="last-student-name">-</span>
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <input
                                        type="text"
                                        id="token-input"
                                        name="token"
                                        maxlength="12"
                                        placeholder="Contoh: BIND01"
                                        autocomplete="off"
                                        oninput="onTokenTyping(event)"
                                        class="w-full px-4 py-3.5 pr-11 border border-[#DFCEB2] bg-white/85 rounded-xl text-base sm:text-lg font-bold text-[#17242C] uppercase tracking-widest placeholder-[#8C7F6B] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/25 focus:border-[#B83B2A] transition min-h-[48px]"
                                    />

                                    <span id="token-icon-normal" class="absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-[#374B58] text-lg">
                                        <i class="ri-key-line" aria-hidden="true"></i>
                                    </span>

                                    <span id="token-icon-error" class="hidden absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-rose-700 text-lg">
                                        <i class="ri-error-warning-fill" aria-hidden="true"></i>
                                    </span>
                                </div>

                                <button type="button" onclick="pasteTokenClipboard()" title="Tempel dari clipboard"
                                        class="px-3.5 min-h-[48px] rounded-xl border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer shrink-0 transition">
                                    <i class="ri-clipboard-line text-base" aria-hidden="true"></i>
                                    <span class="hidden sm:inline">Tempel</span>
                                </button>
                            </div>

                            <p id="token-helper-text" class="mt-2.5 text-xs text-[#374B58] leading-relaxed">
                                Token terdiri dari kombinasi huruf atau angka yang diberikan oleh pengajar.
                            </p>
                            <p id="token-error-text" class="hidden mt-2.5 text-xs text-rose-800 font-semibold leading-relaxed">
                                Token tidak valid atau kuis sudah berakhir
                            </p>
                        </div>

                        <button
                            type="submit"
                            id="submit-btn"
                            class="w-full py-3.5 px-6 bg-[#B83B2A] hover:bg-[#9C3022] active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-sm transition cursor-pointer flex items-center justify-center gap-2 min-h-[48px]"
                        >
                            <span>Masuk Sesi Evaluasi</span>
                            <i class="ri-arrow-right-line text-base" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>

                {{-- Panduan Interaktif Sebelum Ujian --}}
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] overflow-hidden shadow-xs">
                    <details class="group border-b border-[#DFCEB2]">
                        <summary class="px-5 py-4 flex items-center justify-between gap-3 cursor-pointer text-sm font-bold text-[#17242C] hover:bg-[#EFE1C9]/60 transition list-none">
                            <span class="flex items-center gap-2.5">
                                <i class="ri-shield-check-line text-[#9C3022] text-base" aria-hidden="true"></i>
                                <span>Aturan Mode Anti-Contek &amp; Layar Penuh</span>
                            </span>
                            <i class="ri-arrow-down-s-line text-lg text-[#374B58] inline-block shrink-0 transition-transform group-open:rotate-180" aria-hidden="true"></i>
                        </summary>
                        <div class="px-5 pb-4 text-xs text-[#374B58] leading-relaxed">
                            Saat evaluasi berlabel Anti-Contek dimulai, jendela akan masuk layar penuh otomatis. Hindari berpindah tab, split screen, atau menyalin teks karena sistem mencatat pelanggaran secara real-time.
                        </div>
                    </details>
                    <details class="group">
                        <summary class="px-5 py-4 flex items-center justify-between gap-3 cursor-pointer text-sm font-bold text-[#17242C] hover:bg-[#EFE1C9]/60 transition list-none">
                            <span class="flex items-center gap-2.5">
                                <i class="ri-bar-chart-2-line text-[#3F6769] text-base" aria-hidden="true"></i>
                                <span>Cara Melihat Nilai Setelah Selesai</span>
                            </span>
                            <i class="ri-arrow-down-s-line text-lg text-[#374B58] inline-block shrink-0 transition-transform group-open:rotate-180" aria-hidden="true"></i>
                        </summary>
                        <div class="px-5 pb-4 text-xs text-[#374B58] leading-relaxed">
                            Setelah menekan Submit Kuis, hasil evaluasi otomatis tersimpan. Buka menu <a href="{{ route('siswa.nilai.index') }}" class="font-bold text-[#9C3022] hover:underline">Nilai Saya</a> untuk melihat skor serta ketuntasan KKM.
                        </div>
                    </details>
                </div>
            </div>

            {{-- KOLOM KANAN: JADWAL SESI EVALUASI & UJI KESIAPAN PERANGKAT --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 sm:p-7 shadow-sm">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="font-display text-xl font-bold text-[#17242C]">
                                Jadwal &amp; Status Evaluasi
                            </h2>
                            <p class="text-xs text-[#374B58] mt-0.5">
                                Daftar sesi kuis dan ujian terbaru (klik sesi terbuka untuk langsung mengisi token).
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-[#243642] text-[#F5E7CC] text-xs font-bold shrink-0">
                            {{ isset($daftarKuisInfo) ? count($daftarKuisInfo) : 0 }} Sesi
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse(($daftarKuisInfo ?? []) as $kInfo)
                            <div onclick="{{ $kInfo['boleh_akses'] ? 'focusTokenForQuiz(\'' . addslashes($kInfo['judul']) . '\')' : '' }}"
                                 class="p-4 rounded-xl border {{ $kInfo['boleh_akses'] ? 'border-[#3F6769] bg-white/90 hover:bg-[#EFE1C9] cursor-pointer' : 'border-[#DFCEB2] bg-[#EFE1C9]/55' }} transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $kInfo['tipe'] === 'Ujian' ? 'bg-[#B83B2A] text-white' : 'bg-[#3F6769] text-white' }}">
                                            {{ $kInfo['tipe'] }}
                                        </span>
                                        <span class="text-xs font-bold text-[#374B58]">{{ $kInfo['rombel'] }}</span>
                                        @if($kInfo['anti_contek'])
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#9C3022] bg-[#F0DEC4] px-2 py-0.5 rounded">
                                                <i class="ri-shield-check-line" aria-hidden="true"></i>
                                                Anti-Contek
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-sm font-bold text-[#17242C] leading-snug">{{ $kInfo['judul'] }}</h3>
                                    <p class="text-xs text-[#374B58] mt-0.5">
                                        {{ $kInfo['durasi_menit'] }} Menit &bull; KKM {{ $kInfo['kkm'] }} &bull; {{ $kInfo['jadwal'] }}
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold shrink-0 self-start sm:self-center {{ $kInfo['boleh_akses'] ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-[#EFE1C9] text-[#374B58] border border-[#DFCEB2]' }}">
                                    {{ $kInfo['boleh_akses'] ? 'Dibuka' : 'Tertutup' }}
                                </span>
                            </div>
                        @empty
                            <div class="p-6 rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] text-center text-xs text-[#374B58]">
                                Belum ada sesi kuis atau ujian yang dijadwalkan saat ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Interactive Pre-Flight Readiness Check --}}
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 sm:p-7 shadow-sm">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h2 class="font-display text-xl font-bold text-[#17242C]">
                                Uji Kesiapan Perangkat
                            </h2>
                            <p class="text-xs text-[#374B58] mt-0.5">
                                Pastikan suara peringatan &amp; layar penuh berjalan lancar sebelum mulai ujian.
                            </p>
                        </div>
                        <i class="ri-computer-line text-2xl text-[#3F6769]" aria-hidden="true"></i>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" onclick="testExamAudio()"
                                class="p-3.5 rounded-xl bg-[#EFE1C9] hover:bg-[#E4D1B1] border border-[#DFCEB2] text-left transition cursor-pointer flex items-center justify-between gap-2 min-h-[52px]">
                            <div>
                                <span class="block text-xs font-bold text-[#17242C]">Tes Suara Alarm</span>
                                <span id="audio-check-status" class="block text-[11px] text-[#374B58]">Klik untuk membunyikan</span>
                            </div>
                            <i class="ri-volume-up-line text-xl text-[#9C3022]" aria-hidden="true"></i>
                        </button>

                        <button type="button" onclick="testExamFullscreen()"
                                class="p-3.5 rounded-xl bg-[#EFE1C9] hover:bg-[#E4D1B1] border border-[#DFCEB2] text-left transition cursor-pointer flex items-center justify-between gap-2 min-h-[52px]">
                            <div>
                                <span class="block text-xs font-bold text-[#17242C]">Tes Layar Penuh</span>
                                <span id="fullscreen-check-status" class="block text-[11px] text-[#374B58]">Uji izin fullscreen</span>
                            </div>
                            <i class="ri-fullscreen-line text-xl text-[#3F6769]" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="identitas-kuis-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-lg bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-8 animate-modal-pop">
            <button type="button" onclick="closeIdentitasModal()" aria-label="Tutup dialog" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center cursor-pointer transition">
                <i class="ri-close-line text-lg" aria-hidden="true"></i>
            </button>

            <div>
                <h2 class="font-display text-xl sm:text-2xl font-bold text-[#17242C] tracking-tight pr-8">
                    Konfirmasi Identitas Peserta
                </h2>
                <p class="text-xs sm:text-sm text-[#374B58] mt-1 leading-relaxed">
                    Cari dan pilih namamu dari daftar di bawah sebelum ujian dimulai.
                </p>
            </div>

            <div class="mt-4 p-3.5 bg-[#EFE1C9] border border-[#DFCEB2] rounded-xl flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-[#9C3022] uppercase tracking-wider block">SESI UJIAN TERVERIFIKASI</span>
                    <h3 id="modal-kuis-judul" class="text-sm font-bold text-[#17242C] leading-snug mt-0.5">Judul Kuis</h3>
                </div>
                <span id="modal-kuis-durasi" class="px-3 py-1 bg-[#F7EEDB] text-[#243642] text-xs font-bold rounded-lg border border-[#DFCEB2] shrink-0">30 Menit</span>
            </div>

            <div class="mt-4 flex items-center px-3.5 py-2.5 bg-white/80 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25 focus-within:border-[#B83B2A]">
                <i class="ri-search-line text-[#9C3022] mr-2.5 shrink-0" aria-hidden="true"></i>
                <label for="modal-student-search" class="sr-only">Cari nama siswa peserta kuis</label>
                <input type="text" id="modal-student-search" placeholder="Ketik nama untuk menyaring daftar..." oninput="filterQuizCandidates()" class="w-full bg-transparent text-xs sm:text-sm text-[#17242C] placeholder-[#7A6D5B] focus:outline-none" />
            </div>

            <div id="modal-student-list" class="mt-3 space-y-2.5 max-h-[250px] overflow-y-auto pr-1">
            </div>
            <p id="modal-student-empty" class="hidden mt-3 py-6 text-center text-xs font-semibold text-[#374B58] bg-[#EFE1C9]/60 rounded-xl border border-[#DFCEB2]">
                Tidak ada nama siswa yang cocok dengan pencarianmu.
            </p>

            <div class="mt-6 pt-5 border-t border-[#DFCEB2] flex items-center gap-3">
                <button
                    type="button"
                    onclick="closeIdentitasModal()"
                    class="w-1/2 py-3 px-4 rounded-xl border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#E4D1B1] text-[#17242C] font-semibold text-sm transition cursor-pointer min-h-[46px]"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="modal-lanjutkan-btn"
                    onclick="proceedToExam()"
                    disabled
                    class="w-1/2 py-3 px-4 rounded-xl bg-[#B83B2A] disabled:bg-[#DFCEB2] disabled:text-[#6B5D47] disabled:cursor-not-allowed hover:bg-[#9C3022] text-white font-semibold text-sm transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5 min-h-[46px]"
                >
                    <span>Mulai Kerjakan</span>
                    <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentKuisData = null;
        let selectedCandidateId = null;

        @if (session('error'))
            // Pesan dari server saat siswa dikembalikan ke halaman token (token belum dimasukkan, sesi aktif di perangkat lain, dll.)
            document.addEventListener('DOMContentLoaded', () => showErrorState(@json(session('error'))));
        @endif

        function updateVisualTokenSlots(val) {
            const slots = document.querySelectorAll('#token-visual-slots .token-slot');
            const chars = (val || '').toUpperCase().split('');
            slots.forEach((slot, i) => {
                if (chars[i]) {
                    slot.textContent = chars[i];
                    slot.className = 'token-slot h-11 rounded-xl border-2 border-[#B83B2A] bg-white flex items-center justify-center font-mono text-base font-extrabold text-[#9C3022] transition-all';
                } else {
                    slot.textContent = '\u2022';
                    slot.className = 'token-slot h-11 rounded-xl border border-[#DFCEB2] bg-[#EFE1C9]/70 flex items-center justify-center font-mono text-base font-extrabold text-[#6B5D47] transition-all';
                }
            });
        }

        function onTokenTyping(e) {
            e.target.value = e.target.value.toUpperCase();
            updateVisualTokenSlots(e.target.value);
            resetErrorState();
        }

        async function pasteTokenClipboard() {
            const input = document.getElementById('token-input');
            if (!input) return;
            try {
                const txt = await navigator.clipboard.readText();
                const cleaned = (txt || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 12);
                if (cleaned) {
                    input.value = cleaned;
                    updateVisualTokenSlots(cleaned);
                    resetErrorState();
                    if (window.showPortalToast) window.showPortalToast('Token ditempel dari clipboard');
                } else {
                    showErrorState('Clipboard tidak berisi kode token.');
                }
            } catch {
                showErrorState('Izin clipboard ditolak browser. Ketik token manual.');
            }
        }

        function focusTokenForQuiz(judul) {
            const input = document.getElementById('token-input');
            if (input) {
                input.focus();
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            if (window.showPortalToast) window.showPortalToast(`Masukkan token untuk sesi: ${judul}`, 'info');
        }

        function testExamAudio() {
            const status = document.getElementById('audio-check-status');
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;
                [523.25, 659.25].forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.14);
                    gain.gain.setValueAtTime(0.08, now + idx * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.18);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * 0.14);
                    osc.stop(now + idx * 0.14 + 0.19);
                });
                if (status) {
                    status.textContent = 'Suara berfungsi normal';
                    status.className = 'block text-[11px] font-bold text-emerald-800';
                }
                if (window.showPortalToast) window.showPortalToast('Audio peringatan perangkat siap digunakan');
            } catch {
                if (status) {
                    status.textContent = 'WebAudio diblokir browser';
                    status.className = 'block text-[11px] font-bold text-rose-800';
                }
            }
        }

        function testExamFullscreen() {
            const status = document.getElementById('fullscreen-check-status');
            const supported = !!(document.documentElement.requestFullscreen || document.documentElement.webkitRequestFullscreen);
            if (!supported) {
                if (status) {
                    status.textContent = 'Perangkat tidak mendukung';
                    status.className = 'block text-[11px] font-bold text-rose-800';
                }
                return;
            }
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().then(() => {
                    if (status) {
                        status.textContent = 'Fullscreen aktif (klik lagi keluar)';
                        status.className = 'block text-[11px] font-bold text-emerald-800';
                    }
                    setTimeout(() => {
                        if (document.fullscreenElement) document.exitFullscreen().catch(() => {});
                    }, 1200);
                }).catch(() => {
                    if (status) status.textContent = 'Izin fullscreen siap saat ujian';
                });
            } else {
                document.exitFullscreen().catch(() => {});
            }
        }

        function resetErrorState() {
            const input = document.getElementById('token-input');
            const iconNormal = document.getElementById('token-icon-normal');
            const iconError = document.getElementById('token-icon-error');
            const helperText = document.getElementById('token-helper-text');
            const errorText = document.getElementById('token-error-text');

            input.className = "w-full px-4 py-3.5 pr-11 border border-[#DFCEB2] bg-white/85 rounded-xl text-base sm:text-lg font-bold text-[#17242C] uppercase tracking-widest placeholder-[#8C7F6B] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/25 focus:border-[#B83B2A] transition min-h-[48px]";
            iconNormal.classList.remove('hidden');
            iconError.classList.add('hidden');
            helperText.classList.remove('hidden');
            errorText.classList.add('hidden');
        }

        function showErrorState(msg = 'Token tidak valid atau kuis sudah berakhir') {
            const input = document.getElementById('token-input');
            const iconNormal = document.getElementById('token-icon-normal');
            const iconError = document.getElementById('token-icon-error');
            const helperText = document.getElementById('token-helper-text');
            const errorText = document.getElementById('token-error-text');

            input.className = "w-full px-4 py-3.5 pr-11 border-2 border-rose-600 bg-rose-50/70 rounded-xl text-base sm:text-lg font-bold text-rose-800 uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-rose-500/25 transition min-h-[48px]";
            iconNormal.classList.add('hidden');
            iconError.classList.remove('hidden');
            helperText.classList.add('hidden');
            errorText.textContent = msg;
            errorText.classList.remove('hidden');
            input.focus();
        }

        function handleTokenSubmit(e) {
            if (e && e.preventDefault) e.preventDefault();
            const token = document.getElementById('token-input').value.trim();
            if (!token) {
                showErrorState('Silakan masukkan token kuis.');
                return;
            }
            verifyTokenValue(token);
        }

        function verifyTokenValue(token) {
            const btn = document.getElementById('submit-btn');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="ri-loader-4-line animate-spin text-base"></i><span>Memeriksa...</span>';

            fetch("{{ route('siswa.kuis.cekToken') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ token: token })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;

                if (data.success) {
                    currentKuisData = data.kuis;
                    openIdentitasModal(data.kuis, data.siswa);
                } else {
                    showErrorState(data.message || 'Token tidak valid atau kuis sudah berakhir');
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                showErrorState('Terjadi gangguan koneksi ke server.');
            });
        }

        function openIdentitasModal(kuis, siswaList) {
            document.getElementById('modal-kuis-judul').textContent = kuis.judul;
            const kkmVal = kuis.kkm ?? 75;
            const shieldText = kuis.wajib_fullscreen ? ' \u2022 Wajib Layar Penuh' : '';
            document.getElementById('modal-kuis-durasi').textContent = kuis.durasi_menit + ' Menit \u2022 KKM ' + kkmVal + shieldText;

            const searchEl = document.getElementById('modal-student-search');
            if (searchEl) searchEl.value = '';
            document.getElementById('modal-student-empty')?.classList.add('hidden');

            const container = document.getElementById('modal-student-list');
            selectedCandidateId = null;
            document.getElementById('modal-lanjutkan-btn').disabled = true;

            const savedStudentId = localStorage.getItem('cbt_student_id');

            container.innerHTML = siswaList.map(s => {
                const initials = s.nama.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
                const isPreselect = savedStudentId && savedStudentId == s.id;
                if (isPreselect) {
                    selectedCandidateId = s.id;
                }

                return `
                    <div
                        onclick="pickCandidate(${s.id})"
                        id="candidate-row-${s.id}"
                        data-candidate-name="${s.nama.toLowerCase()}"
                        class="candidate-row p-3 rounded-xl border transition-all cursor-pointer flex items-center justify-between ${isPreselect ? 'border-2 border-[#B83B2A] bg-[#F5E7CC]' : 'border-[#DFCEB2] hover:border-[#3F6769] bg-white/75'}"
                    >
                        <div class="flex items-center gap-3">
                            <div id="candidate-avatar-${s.id}" class="w-9 h-9 rounded-full ${isPreselect ? 'bg-[#B83B2A] text-white' : 'bg-[#243642] text-[#F5E7CC]'} flex items-center justify-center font-bold text-xs shrink-0 tracking-wider">
                                ${initials}
                            </div>
                            <span id="candidate-name-${s.id}" class="text-sm ${isPreselect ? 'font-bold text-[#9C3022]' : 'font-medium text-[#17242C]'}">
                                ${s.nama}
                            </span>
                        </div>
                        <div id="candidate-check-${s.id}" class="w-5 h-5 rounded-full border-2 flex items-center justify-center ${isPreselect ? 'border-[#B83B2A] bg-[#B83B2A] text-white' : 'border-[#C9B38F] text-transparent'}">
                            <i class="ri-check-line text-xs font-bold"></i>
                        </div>
                    </div>
                `;
            }).join('');

            if (selectedCandidateId) {
                document.getElementById('modal-lanjutkan-btn').disabled = false;
            }

            document.getElementById('identitas-kuis-modal').classList.remove('hidden');
        }

        function filterQuizCandidates() {
            const q = (document.getElementById('modal-student-search')?.value || '').trim().toLowerCase();
            let count = 0;
            document.querySelectorAll('#modal-student-list .candidate-row').forEach(row => {
                const name = row.getAttribute('data-candidate-name') || '';
                const show = !q || name.includes(q);
                row.classList.toggle('hidden', !show);
                if (show) count++;
            });
            document.getElementById('modal-student-empty')?.classList.toggle('hidden', count > 0);
        }

        function pickCandidate(id) {
            selectedCandidateId = id;
            document.querySelectorAll('.candidate-row').forEach(row => {
                row.classList.remove('border-2', 'border-[#B83B2A]', 'bg-[#F5E7CC]');
                row.classList.add('border-[#DFCEB2]', 'hover:border-[#3F6769]', 'bg-white/75');
            });
            document.querySelectorAll('[id^="candidate-avatar-"]').forEach(el => {
                el.className = 'w-9 h-9 rounded-full bg-[#243642] text-[#F5E7CC] flex items-center justify-center font-bold text-xs shrink-0 tracking-wider';
            });
            document.querySelectorAll('[id^="candidate-name-"]').forEach(el => {
                el.className = 'text-sm font-medium text-[#17242C]';
            });
            document.querySelectorAll('[id^="candidate-check-"]').forEach(el => {
                el.className = 'w-5 h-5 rounded-full border-2 border-[#C9B38F] text-transparent flex items-center justify-center';
            });

            const chosenRow = document.getElementById(`candidate-row-${id}`);
            const chosenAvatar = document.getElementById(`candidate-avatar-${id}`);
            const chosenName = document.getElementById(`candidate-name-${id}`);
            const chosenCheck = document.getElementById(`candidate-check-${id}`);

            if (chosenRow) {
                chosenRow.classList.remove('border-[#DFCEB2]', 'hover:border-[#3F6769]', 'bg-white/75');
                chosenRow.classList.add('border-2', 'border-[#B83B2A]', 'bg-[#F5E7CC]');
            }
            if (chosenAvatar) chosenAvatar.className = 'w-9 h-9 rounded-full bg-[#B83B2A] text-white flex items-center justify-center font-bold text-xs shrink-0 tracking-wider';
            if (chosenName) chosenName.className = 'text-sm font-bold text-[#9C3022]';
            if (chosenCheck) chosenCheck.className = 'w-5 h-5 rounded-full border-2 border-[#B83B2A] bg-[#B83B2A] text-white flex items-center justify-center';

            document.getElementById('modal-lanjutkan-btn').disabled = false;
        }

        function closeIdentitasModal() {
            document.getElementById('identitas-kuis-modal').classList.add('hidden');
        }

        function proceedToExam() {
            if (!currentKuisData || !selectedCandidateId) return;

            localStorage.setItem('cbt_student_id', selectedCandidateId);

            const token = document.getElementById('token-input').value.trim();
            window.location.href = `/kuis/${currentKuisData.id}/kerjakan?siswa_id=${selectedCandidateId}&token=${encodeURIComponent(token)}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedName = localStorage.getItem('cbt_student_name');
            const chip = document.getElementById('last-student-chip');
            const nameEl = document.getElementById('last-student-name');
            if (savedName && chip && nameEl) {
                nameEl.textContent = savedName.trim().split(/\s+/).slice(0, 2).join(' ');
                chip.classList.remove('hidden');
            }

            const urlToken = new URLSearchParams(window.location.search).get('token');
            if (urlToken) {
                const input = document.getElementById('token-input');
                if (input) {
                    input.value = urlToken.trim().toUpperCase();
                    updateVisualTokenSlots(input.value);
                    verifyTokenValue(input.value);
                }
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeIdentitasModal();
        });
        document.getElementById('identitas-kuis-modal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeIdentitasModal();
        });
    </script>
@endpush
