@extends('layouts.app')

@section('title', 'Soal ' . $nomorSoal . ' · Latihan | Aksara Wikrama')
@section('active_nav', 'latihan')

@section('content')
    @php
        $sudahBenar = $jawaban && $jawaban->is_benar;
        $percobaan = $jawaban ? $jawaban->jumlah_percobaan : 0;
        $pakaiHint = $jawaban && $jawaban->pakai_hint;
        $lihatSolusi = $jawaban && $jawaban->lihat_solusi;
        $xpSekarang = $soal->hitungXp($percobaan + 1, $pakaiHint, $lihatSolusi);
        $pilihan = ['A' => $soal->pilihan_a, 'B' => $soal->pilihan_b, 'C' => $soal->pilihan_c, 'D' => $soal->pilihan_d];
        $tampilkanKunci = $sudahBenar || $lihatSolusi;
        $hasil = session('hasil');
        $jumlahSelesai = $daftarTahap->sum(fn ($t) => $t->wajib_selesai + $t->pengayaan_selesai);
        $berikutnyaTerbuka = $soalBerikutnya && $daftarTahap->firstWhere('id', $soalBerikutnya->tahap_latihan_id)->terbuka;
    @endphp

    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <a href="{{ route('siswa.latihan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#CFE0DC] hover:text-white mb-2">
                    <i class="ri-arrow-left-line" aria-hidden="true"></i>
                    <span>Semua tahap</span>
                </a>
                <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Praktik</h1>
                <p class="text-sm text-[#DCE6EA] mt-1">Baca soalnya, pilih jawaban, lalu kumpulkan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-3 py-1.5 rounded-full bg-[#1A2832] border border-[#3C5463]">{{ $activeSiswa->nama }}</span>
                <span class="px-3 py-1.5 rounded-full bg-[#1A2832] border border-[#3C5463] text-[#F5C27A]">{{ number_format($totalXp, 0, ',', '.') }} XP</span>
                <span class="px-3 py-1.5 rounded-full bg-[#1A2832] border border-[#3C5463]">Selesai {{ $jumlahSelesai }}/{{ $jumlahSoal }}</span>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-[18rem_minmax(0,1fr)] gap-6 items-start">

            {{-- DAFTAR SOAL: layar kecil dilipat, layar besar menempel di samping --}}
            <details class="lg:hidden rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2]">
                <summary class="px-4 py-3 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#374B58] cursor-pointer">
                    <span>Daftar soal</span>
                    <span>{{ $jumlahSelesai }}/{{ $jumlahSoal }} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></span>
                </summary>
                <div class="px-3 pb-4 max-h-[60vh] overflow-y-auto">
                    @include('siswa.latihan._daftar-soal')
                </div>
            </details>
            <aside class="hidden lg:block sticky top-24 rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2] p-3 max-h-[calc(100vh-7rem)] overflow-y-auto">
                <div class="flex items-center justify-between px-1 pb-3 mb-3 border-b border-[#DFCEB2] text-xs font-bold uppercase tracking-wider text-[#374B58]">
                    <span>Daftar soal</span>
                    <span>{{ $jumlahSelesai }}/{{ $jumlahSoal }}</span>
                </div>
                @include('siswa.latihan._daftar-soal')
            </aside>

            {{-- SOAL AKTIF --}}
            <div class="space-y-4 min-w-0">
                <article class="rounded-2xl border p-5 sm:p-7 {{ $sudahBenar ? 'bg-[#EEF3EC] border-[#B9D0C3]' : 'bg-[#F7EEDB] border-[#DFCEB2]' }}">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#374B58]">Soal {{ $nomorSoal }} dari {{ $jumlahSoal }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $soal->is_pengayaan ? 'bg-[#E4D9F2] text-[#4B3A6B]' : 'bg-[#DCE8E3] text-[#2E5254]' }}">
                            {{ $soal->is_pengayaan ? 'Pengayaan' : 'Wajib' }} · +{{ $soal->xp }} XP
                        </span>
                        @if ($sudahBenar)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 border border-emerald-300 text-emerald-900">Selesai</span>
                        @endif
                    </div>

                    <p class="mt-4 text-base sm:text-lg font-semibold text-[#17242C] leading-relaxed whitespace-pre-line">{{ $soal->pertanyaan }}</p>

                    <p class="mt-3 text-xs text-[#374B58]">
                        Tahap: <span class="font-semibold">{{ $tahap->judul }}</span>
                        @if ($tahap->bab)
                            · <a href="{{ route('siswa.materi') }}#bab-{{ $tahap->bab->id }}" class="font-bold text-[#9C3022] underline underline-offset-2 hover:text-[#B83B2A]">Baca materi: {{ $tahap->bab->nama_bab }}</a>
                        @endif
                    </p>

                    {{-- ATURAN XP --}}
                    <div class="mt-4 rounded-xl bg-white/60 border border-[#DFCEB2] px-4 py-3 text-sm text-[#17242C]">
                        <span class="font-bold text-[#9C3022] uppercase text-xs tracking-wider mr-1">Aturan XP</span>
                        @if ($sudahBenar)
                            Kamu mendapat <strong>{{ $jawaban->xp_didapat }} dari {{ $soal->xp }} XP</strong> di soal ini.
                        @else
                            Kalau benar sekarang kamu mendapat <strong>{{ $xpSekarang }} dari {{ $soal->xp }} XP</strong>.
                            <span class="block text-xs text-[#374B58] mt-1">Salah sekali: XP jadi setengah; salah dua kali atau lebih: seperempat. Hint membagi XP dua lagi. Lihat solusi: 0 XP.</span>
                        @endif
                    </div>

                    @if ($hasil)
                        <div class="mt-4 px-4 py-2.5 rounded-xl text-sm font-bold flex items-center gap-2 {{ $hasil[0] ? 'bg-emerald-100 border border-emerald-300 text-emerald-900' : 'bg-rose-50 border border-rose-200 text-rose-900' }}" role="status">
                            <i class="{{ $hasil[0] ? 'ri-checkbox-circle-line' : 'ri-close-circle-line' }} text-lg shrink-0" aria-hidden="true"></i>
                            <span>{{ $hasil[1] }}</span>
                        </div>
                    @elseif (session('info'))
                        <div class="mt-4 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C]" role="status">{{ session('info') }}</div>
                    @endif
                    @error('jawaban')
                        <div class="mt-4 px-4 py-2.5 rounded-xl text-sm font-bold bg-rose-50 border border-rose-200 text-rose-900" role="alert">{{ $message }}</div>
                    @enderror

                    @if ($pakaiHint && $soal->hint)
                        <div class="mt-4 rounded-xl bg-[#FBF3DF] border border-[#E9CF8F] px-4 py-3 text-sm text-[#17242C]">
                            <span class="block text-xs font-bold uppercase tracking-wider text-[#9A6A12] mb-1"><i class="ri-lightbulb-line" aria-hidden="true"></i> Hint</span>
                            <p class="leading-relaxed whitespace-pre-line">{{ $soal->hint }}</p>
                        </div>
                    @endif

                    {{-- PILIHAN JAWABAN --}}
                    @if ($sudahBenar)
                        <ul class="mt-5 space-y-2">
                            @foreach ($pilihan as $huruf => $teks)
                                <li class="flex items-start gap-3 px-3.5 py-2.5 rounded-xl border text-sm {{ $huruf === $soal->kunci_jawaban ? 'bg-emerald-50 border-emerald-300 text-emerald-950 font-semibold' : 'bg-white/50 border-[#DFCEB2] text-[#374B58]' }}">
                                    <span class="font-extrabold w-5 shrink-0">{{ $huruf }}.</span>
                                    <span>{{ $teks }}</span>
                                    @if ($huruf === $soal->kunci_jawaban)
                                        <i class="ri-check-line ml-auto text-emerald-700" aria-label="Jawaban benar"></i>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <form id="form-jawab" action="{{ route('siswa.latihan.jawab', $soal->id) }}" method="POST" class="mt-5">
                            @csrf
                            <fieldset class="space-y-2">
                                <legend class="sr-only">Pilihan jawaban</legend>
                                @foreach ($pilihan as $huruf => $teks)
                                    <label class="flex items-start gap-3 px-3.5 py-2.5 rounded-xl border text-sm cursor-pointer transition has-[:checked]:border-[#B83B2A] has-[:checked]:bg-[#FBEDE8]
                                        {{ $lihatSolusi && $huruf === $soal->kunci_jawaban ? 'border-emerald-300 bg-emerald-50 text-emerald-950' : 'border-[#DFCEB2] bg-white/60 hover:bg-white text-[#17242C]' }}">
                                        <input type="radio" name="jawaban" value="{{ $huruf }}" required class="mt-0.5 accent-[#B83B2A]">
                                        <span class="font-extrabold w-5 shrink-0">{{ $huruf }}.</span>
                                        <span>{{ $teks }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        </form>
                        <form id="form-hint" action="{{ route('siswa.latihan.hint', $soal->id) }}" method="POST" class="hidden">@csrf</form>
                        <form id="form-solusi" action="{{ route('siswa.latihan.solusi', $soal->id) }}" method="POST" class="hidden">@csrf</form>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <button type="submit" form="form-jawab"
                                    class="inline-flex items-center gap-1.5 px-5 py-2.5 min-h-[44px] rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-sm font-bold transition cursor-pointer">
                                <i class="ri-send-plane-line" aria-hidden="true"></i>
                                Kumpulkan jawaban
                            </button>
                            @if ($soal->hint)
                                <button type="submit" form="form-hint" @disabled($pakaiHint)
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl border border-[#DFCEB2] bg-[#EFE1C9] hover:bg-[#E4D1B1] text-[#17242C] text-sm font-bold transition cursor-pointer disabled:opacity-60 disabled:cursor-default">
                                    <i class="ri-lightbulb-line" aria-hidden="true"></i>
                                    Minta hint ({{ $pakaiHint ? 1 : 0 }}/1)
                                </button>
                            @endif
                            @if (!$lihatSolusi)
                                <button type="submit" form="form-solusi" onclick="return confirm('Lihat solusi? XP soal ini jadi 0, tapi kamu tetap harus menjawab untuk menyelesaikannya.')"
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-[#9C3022] hover:bg-[#EFE1C9] text-sm font-bold transition cursor-pointer">
                                    <i class="ri-eye-line" aria-hidden="true"></i>
                                    Lihat solusi
                                </button>
                            @endif
                            @if ($percobaan > 0)
                                <span class="text-xs font-semibold text-[#374B58] ml-auto">Sudah {{ $percobaan }}x mencoba</span>
                            @endif
                        </div>
                    @endif

                    {{-- SOLUSI --}}
                    @if ($tampilkanKunci)
                        <div class="mt-5 rounded-xl bg-white/60 border border-[#B9D0C3] px-4 py-3 text-sm text-[#17242C]">
                            <span class="block text-xs font-bold uppercase tracking-wider text-[#2E5254] mb-1">Solusi</span>
                            <p>Jawaban benar: <strong>{{ $soal->kunci_jawaban }}. {{ $pilihan[$soal->kunci_jawaban] }}</strong></p>
                            @if ($soal->pembahasan)
                                <p class="mt-2 leading-relaxed whitespace-pre-line">{{ $soal->pembahasan }}</p>
                            @endif
                            @if (!$sudahBenar)
                                <p class="mt-2 text-xs text-[#374B58]">Pilih jawaban yang benar lalu kumpulkan untuk menyelesaikan soal ini (0 XP).</p>
                            @endif
                        </div>
                    @endif
                </article>

                {{-- NAVIGASI SOAL --}}
                <div class="flex items-center justify-between gap-3">
                    @if ($soalSebelumnya)
                        <a href="{{ route('siswa.latihan.soal', $soalSebelumnya->id) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] text-sm font-bold hover:bg-[#E4D1B1]">
                            <i class="ri-arrow-left-line" aria-hidden="true"></i> Sebelumnya
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if ($soalBerikutnya && $berikutnyaTerbuka)
                        <a href="{{ route('siswa.latihan.soal', $soalBerikutnya->id) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold {{ $sudahBenar ? 'bg-[#243642] text-[#F5E7CC] hover:bg-[#17242C]' : 'bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] hover:bg-[#E4D1B1]' }}">
                            Soal berikutnya <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </a>
                    @elseif ($soalBerikutnya)
                        <span class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold text-[#6B5D47]">
                            <i class="ri-lock-line" aria-hidden="true"></i> Selesaikan soal wajib tahap ini untuk lanjut
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
