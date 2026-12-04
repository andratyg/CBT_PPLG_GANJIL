{{-- Daftar semua soal per tahap: ✓ selesai, 🔒 terkunci, angka = belum dikerjakan --}}
@php
    $nomorUrut = 0;
@endphp
<div class="space-y-4">
    @foreach ($daftarTahap as $tahapDaftar)
        <div>
            <div class="flex items-center justify-between gap-2 px-1 mb-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider {{ $tahapDaftar->terbuka ? 'text-[#374B58]' : 'text-[#8A7A60]' }} truncate">
                    @if (!$tahapDaftar->terbuka)
                        <i class="ri-lock-line" aria-hidden="true"></i>
                    @endif
                    {{ $tahapDaftar->judul }}
                </span>
                <span class="text-[11px] font-bold text-[#374B58] shrink-0">{{ $tahapDaftar->wajib_selesai + $tahapDaftar->pengayaan_selesai }}/{{ $tahapDaftar->soalLatihan->count() }}</span>
            </div>
            <ul class="space-y-0.5">
                @foreach ($tahapDaftar->soalLatihan as $soalDaftar)
                    @php
                        $nomorUrut++;
                        $isAktif = $soalDaftar->id === $soal->id;
                    @endphp
                    <li>
                        @if ($tahapDaftar->terbuka)
                            <a href="{{ route('siswa.latihan.soal', $soalDaftar->id) }}" @if ($isAktif) aria-current="page" @endif
                               class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg text-[13px] transition {{ $isAktif ? 'bg-[#243642] text-[#F5E7CC]' : 'text-[#17242C] hover:bg-[#EFE1C9]' }}">
                                @if ($soalDaftar->selesai)
                                    <span class="w-5 h-5 rounded-full bg-[#3F6769] text-white flex items-center justify-center shrink-0 text-xs"><i class="ri-check-line" aria-label="Selesai"></i></span>
                                @else
                                    <span class="w-5 h-5 rounded-full border text-[10px] font-bold flex items-center justify-center shrink-0 {{ $isAktif ? 'border-[#F5E7CC]' : 'border-[#C9B38F]' }}">{{ $nomorUrut }}</span>
                                @endif
                                <span class="flex-1 min-w-0 truncate">{{ \Illuminate\Support\Str::limit($soalDaftar->pertanyaan, 60) }}</span>
                                @if ($soalDaftar->is_pengayaan)
                                    <span class="text-[10px] font-semibold {{ $isAktif ? 'text-[#F2B5A7]' : 'text-[#6B4E8A]' }} shrink-0">pengayaan</span>
                                @endif
                                <span class="text-[11px] font-bold {{ $isAktif ? 'text-[#F5C27A]' : 'text-[#9A6A12]' }} shrink-0">+{{ $soalDaftar->xp }}</span>
                            </a>
                        @else
                            <span title="Selesaikan dulu soal wajib di tahap sebelumnya"
                                  class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg text-[13px] text-[#8A7A60] cursor-not-allowed">
                                <i class="ri-lock-line w-5 text-center shrink-0" aria-label="Terkunci"></i>
                                <span class="flex-1 min-w-0 truncate">{{ \Illuminate\Support\Str::limit($soalDaftar->pertanyaan, 60) }}</span>
                                <span class="text-[11px] font-bold shrink-0">+{{ $soalDaftar->xp }}</span>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
