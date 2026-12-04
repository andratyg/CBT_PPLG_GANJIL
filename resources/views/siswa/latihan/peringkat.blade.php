@extends('layouts.app')

@section('title', 'Peringkat Latihan | Aksara Wikrama')
@section('active_nav', 'latihan')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <a href="{{ route('siswa.latihan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#CFE0DC] hover:text-white mb-4">
                <i class="ri-arrow-left-line" aria-hidden="true"></i>
                <span>Kembali ke latihan</span>
            </a>
            <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Peringkat <span class="italic text-[#F2B5A7]">XP</span></h1>
            <p class="mt-2 text-sm text-[#DCE6EA]">Kumpulkan XP dari latihan dan jadilah yang teratas.</p>

            <div class="mt-5 inline-flex rounded-xl bg-[#1A2832] border border-[#3C5463] p-1 text-xs font-bold">
                @if ($activeSiswa && $activeSiswa->rombel)
                    <a href="{{ route('siswa.latihan.peringkat', ['lingkup' => 'rombel']) }}"
                       class="px-4 py-2 rounded-lg {{ $lingkup === 'rombel' ? 'bg-[#F5E7CC] text-[#17242C]' : 'text-[#CFE0DC] hover:text-white' }}">
                        Rombel saya ({{ $activeSiswa->rombel }})
                    </a>
                @endif
                <a href="{{ route('siswa.latihan.peringkat', ['lingkup' => 'semua']) }}"
                   class="px-4 py-2 rounded-lg {{ $lingkup === 'semua' ? 'bg-[#F5E7CC] text-[#17242C]' : 'text-[#CFE0DC] hover:text-white' }}">
                    Semua rombel
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10">
        @foreach ([
            ['judul' => 'Bulan ini', 'keterangan' => 'XP yang didapat bulan ' . now()->isoFormat('MMMM Y') . ' · direset tiap awal bulan', 'data' => $peringkatBulanIni],
            ['judul' => 'Sepanjang masa', 'keterangan' => 'Total XP sejak awal', 'data' => $peringkatSepanjangMasa],
        ] as $papan)
            <section>
                <h2 class="font-display text-2xl font-bold text-[#17242C]">{{ $papan['judul'] }}</h2>
                <p class="text-xs font-semibold text-[#374B58] mt-0.5 mb-3">{{ $papan['keterangan'] }}</p>

                <div class="rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2] overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[11px] uppercase tracking-wider text-[#374B58] border-b border-[#DFCEB2]">
                                <th scope="col" class="px-4 py-3 w-14">#</th>
                                <th scope="col" class="px-4 py-3">Nama</th>
                                <th scope="col" class="px-4 py-3 hidden sm:table-cell">Rombel</th>
                                <th scope="col" class="px-4 py-3 hidden sm:table-cell">Rayon</th>
                                <th scope="col" class="px-4 py-3 text-right">Soal</th>
                                <th scope="col" class="px-4 py-3 text-right">XP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($papan['data'] as $baris)
                                @php
                                    $isSaya = $activeSiswa && $baris->id === $activeSiswa->id;
                                @endphp
                                <tr class="border-b border-[#EADBC0] last:border-b-0 {{ $isSaya ? 'bg-[#F2B5A7]/30' : '' }}">
                                    <td class="px-4 py-2.5 font-extrabold {{ $baris->peringkat <= 3 ? 'text-[#B83B2A]' : 'text-[#374B58]' }}">{{ $baris->peringkat }}</td>
                                    <td class="px-4 py-2.5 font-semibold text-[#17242C]">{{ $baris->nama }}{{ $isSaya ? ' (kamu)' : '' }}</td>
                                    <td class="px-4 py-2.5 text-[#374B58] hidden sm:table-cell">{{ $baris->rombel ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-[#374B58] hidden sm:table-cell">{{ $baris->rayon ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-right text-[#374B58]">{{ $baris->jumlah_selesai }}</td>
                                    <td class="px-4 py-2.5 text-right font-bold text-[#3F6769]">{{ number_format($baris->total_xp, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-[#374B58]">Belum ada yang mendapat XP. Jadilah yang pertama!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>
@endsection
