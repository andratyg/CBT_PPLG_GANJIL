@extends('layouts.app')

@section('title', 'Latihan | Aksara Wikrama')
@section('active_nav', 'latihan')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#354E5D] border border-[#4E7B7D]/50 text-[#D4E6DF] text-xs font-semibold tracking-wide mb-3">
                        <i class="ri-stairs-line text-sm" aria-hidden="true"></i>
                        <span>Latihan Bertahap</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#F5E7CC] tracking-tight">
                        Latihan <span class="italic text-[#F2B5A7]">Soal</span>
                    </h1>
                    <p class="mt-2 text-sm text-[#DCE6EA] max-w-2xl leading-relaxed">
                        Selesaikan soal wajib di setiap tahap untuk membuka tahap berikutnya. Soal pengayaan boleh dilewati, tapi XP-nya tetap dihitung di peringkat.
                    </p>
                </div>

                @include('siswa.latihan._pilih-siswa')
            </div>

            @if ($activeSiswa)
                <div class="mt-8 grid grid-cols-3 gap-3 max-w-xl">
                    <div class="rounded-2xl bg-[#1A2832] border border-[#3C5463] px-4 py-3">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#CFE0DC]">Total XP</span>
                        <span class="block text-xl font-extrabold text-[#F5C27A] mt-0.5">{{ number_format($totalXp, 0, ',', '.') }}</span>
                    </div>
                    <div class="rounded-2xl bg-[#1A2832] border border-[#3C5463] px-4 py-3">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#CFE0DC]">Tahap selesai</span>
                        <span class="block text-xl font-extrabold text-[#F5E7CC] mt-0.5">{{ $daftarTahap->where('selesai', true)->count() }}/{{ $daftarTahap->count() }}</span>
                    </div>
                    <div class="rounded-2xl bg-[#1A2832] border border-[#3C5463] px-4 py-3">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#CFE0DC]">Peringkat rombel</span>
                        <span class="block text-xl font-extrabold text-[#F5E7CC] mt-0.5">{{ $peringkatSaya ? '#' . $peringkatSaya->peringkat : '–' }}</span>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        @if (session('error'))
            <div class="mb-6 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-semibold flex items-center gap-2" role="alert">
                <i class="ri-lock-line text-lg shrink-0" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (!$activeSiswa)
            <div class="mb-6 px-4 py-3 rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2] text-[#17242C] text-sm font-semibold flex items-center gap-2">
                <i class="ri-information-line text-lg text-[#B83B2A] shrink-0" aria-hidden="true"></i>
                <span>Pilih namamu di atas dulu supaya progres dan XP-mu tersimpan.</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- DAFTAR TAHAP --}}
            <div class="lg:col-span-2 space-y-4">
                <h2 class="font-display text-2xl font-bold text-[#17242C]">Tahap Latihan</h2>

                @forelse ($daftarTahap as $nomor => $tahap)
                    @php
                        $bisaDibuka = $activeSiswa && $tahap->terbuka;
                    @endphp
                    <div class="rounded-2xl border p-5 sm:p-6 transition {{ $tahap->terbuka ? 'bg-[#F7EEDB] border-[#DFCEB2]' : 'bg-[#EFE1C9]/60 border-[#DFCEB2]/70' }}">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 font-extrabold text-sm
                                {{ $tahap->selesai ? 'bg-[#3F6769] text-white' : ($tahap->terbuka ? 'bg-[#B83B2A] text-white' : 'bg-[#DFCEB2] text-[#6B5D47]') }}">
                                @if ($tahap->selesai)
                                    <i class="ri-check-line text-xl" aria-hidden="true"></i>
                                @elseif (!$tahap->terbuka)
                                    <i class="ri-lock-line text-lg" aria-hidden="true"></i>
                                @else
                                    {{ $nomor + 1 }}
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base sm:text-lg font-bold {{ $tahap->terbuka ? 'text-[#17242C]' : 'text-[#6B5D47]' }}">{{ $tahap->judul }}</h3>
                                    @if ($tahap->selesai)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 border border-emerald-300 text-emerald-900">Selesai</span>
                                    @elseif (!$tahap->terbuka)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#DFCEB2] text-[#4A3F2F]">Terkunci</span>
                                    @endif
                                </div>

                                @if ($tahap->deskripsi)
                                    <p class="text-sm text-[#374B58] mt-1 leading-relaxed">{{ $tahap->deskripsi }}</p>
                                @endif

                                @if ($tahap->terbuka)
                                    <p class="text-xs font-semibold text-[#374B58] mt-2">
                                        {{ $tahap->wajib_selesai }}/{{ $tahap->jumlah_wajib }} soal wajib
                                        @if ($tahap->jumlah_pengayaan > 0)
                                            · {{ $tahap->pengayaan_selesai }}/{{ $tahap->jumlah_pengayaan }} pengayaan
                                        @endif
                                    </p>
                                    @if ($tahap->jumlah_wajib > 0)
                                        <div class="mt-2 w-full max-w-xs h-2 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] overflow-hidden">
                                            <div class="h-full bg-[#3F6769] rounded-full" style="width: {{ round($tahap->wajib_selesai / $tahap->jumlah_wajib * 100) }}%;"></div>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-xs font-semibold text-[#6B5D47] mt-2">
                                        Terbuka setelah semua soal wajib di "{{ $tahap->judul_sebelumnya }}" selesai.
                                    </p>
                                @endif
                            </div>

                            @if ($bisaDibuka)
                                <a href="{{ route('siswa.latihan.tahap', $tahap->id) }}"
                                   class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-xs font-bold transition
                                   {{ $tahap->selesai ? 'bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] hover:bg-[#E4D1B1]' : 'bg-[#B83B2A] hover:bg-[#9C3022] text-white' }}">
                                    {{ $tahap->selesai ? 'Lihat' : 'Kerjakan' }}
                                    <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#C9B38F] bg-[#F7EEDB] p-10 text-center">
                        <i class="ri-stairs-line text-3xl text-[#B83B2A]" aria-hidden="true"></i>
                        <p class="text-base font-bold text-[#17242C] mt-2">Belum ada tahap latihan</p>
                        <p class="text-sm text-[#374B58] mt-1">Latihan dari gurumu akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- PERINGKAT RINGKAS --}}
            <aside class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-[#17242C]">Peringkat</h2>
                    <a href="{{ route('siswa.latihan.peringkat') }}" class="text-xs font-bold text-[#9C3022] hover:underline">Lihat lengkap →</a>
                </div>

                <div class="rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2] overflow-hidden">
                    <div class="px-4 py-3 border-b border-[#DFCEB2] text-[11px] font-bold uppercase tracking-wider text-[#374B58]">
                        {{ $activeSiswa ? 'Rombel ' . ($activeSiswa->rombel ?? '-') . ' · sepanjang masa' : 'Pilih nama untuk melihat rombelmu' }}
                    </div>
                    @forelse ($peringkatRombel as $baris)
                        @php
                            $isSaya = $activeSiswa && $baris->id === $activeSiswa->id;
                        @endphp
                        <div class="flex items-center gap-3 px-4 py-2.5 border-b border-[#EADBC0] last:border-b-0 {{ $isSaya ? 'bg-[#F2B5A7]/30' : '' }}">
                            <span class="w-6 text-center text-sm font-extrabold {{ $baris->peringkat <= 3 ? 'text-[#B83B2A]' : 'text-[#374B58]' }}">{{ $baris->peringkat }}</span>
                            <span class="flex-1 min-w-0 text-sm font-semibold text-[#17242C] truncate">
                                {{ $baris->nama }}{{ $isSaya ? ' (kamu)' : '' }}
                            </span>
                            <span class="text-xs font-bold text-[#3F6769] shrink-0">{{ number_format($baris->total_xp, 0, ',', '.') }} XP</span>
                        </div>
                    @empty
                        <p class="px-4 py-6 text-sm text-[#374B58] text-center">Belum ada yang mendapat XP. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($activeSiswa)
        <script>
            // samakan nama siswa aktif dengan halaman lain yang membaca localStorage (navbar, tugas, nilai)
            try {
                localStorage.setItem('cbt_student_id', @json($activeSiswa->id));
                localStorage.setItem('cbt_student_name', @json($activeSiswa->nama));
                localStorage.setItem('cbt_student_rombel', @json($activeSiswa->rombel ?? ''));
            } catch (e) {}
        </script>
    @endif
@endpush
