{{-- Analisis butir soal untuk kuis terpilih. Data dari App\Services\Kuis\AnalisisButirSoal. --}}
@php
    $a = $analisisSoal;
    $angka = fn (?float $x) => $x === null ? '–' : number_format($x, 2, ',', '.');
    $persen = fn (?float $x) => $x === null ? '–' : number_format($x * 100, 0, ',', '.') . '%';
    $nadaPill = [
        'baik'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'sedang' => 'bg-amber-50 text-amber-800 border-amber-200',
        'buruk'  => 'bg-rose-50 text-rose-700 border-rose-200',
        'netral' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $nadaDaya = [
        'Sangat baik' => 'text-emerald-700', 'Baik' => 'text-emerald-700',
        'Cukup' => 'text-amber-700', 'Jelek' => 'text-rose-700', 'Negatif' => 'text-rose-700',
    ];
@endphp

<section class="mt-10 pt-8 border-t border-slate-100" aria-labelledby="judul-analisis-soal">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-5">
        <div>
            <h3 id="judul-analisis-soal" class="text-lg font-extrabold text-slate-900 tracking-tight">Analisis Butir Soal</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                @if($a['peserta'] === 0)
                    Muncul setelah ada siswa yang mengumpulkan kuis ini.
                @elseif($a['bisa_daya_pembeda'])
                    Dari {{ $a['peserta'] }} peserta. Kelompok atas dan bawah masing-masing {{ $a['ukuran_kelompok'] }} siswa
                    ({{ $a['metode_kelompok'] === '27%' ? '27% nilai tertinggi dan terendah' : 'kelas dibagi dua menurut nilai' }}).
                @else
                    Dari {{ $a['peserta'] }} peserta. Daya pembeda muncul setelah minimal {{ \App\Services\Kuis\AnalisisButirSoal::MIN_PESERTA_DAYA_PEMBEDA }} siswa mengumpulkan.
                @endif
            </p>
        </div>

        @if($a['peserta'] > 0 && count($a['butir']) > 0)
            @php $r = $a['ringkasan']; @endphp
            <dl class="flex flex-wrap gap-2 text-xs">
                <div class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200"><dt class="inline text-slate-500">Mudah</dt> <dd class="inline font-bold text-slate-800 tabular-nums">{{ $r['mudah'] }}</dd></div>
                <div class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200"><dt class="inline text-slate-500">Sedang</dt> <dd class="inline font-bold text-slate-800 tabular-nums">{{ $r['sedang'] }}</dd></div>
                <div class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200"><dt class="inline text-slate-500">Sukar</dt> <dd class="inline font-bold text-slate-800 tabular-nums">{{ $r['sukar'] }}</dd></div>
                @if($r['perlu_tindakan'] > 0)
                    <div class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700"><dt class="inline">Perlu direvisi</dt> <dd class="inline font-bold tabular-nums">{{ $r['perlu_tindakan'] }}</dd></div>
                @endif
                @if($r['perlu_perbaikan'] > 0)
                    <div class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800"><dt class="inline">Perlu diperbaiki</dt> <dd class="inline font-bold tabular-nums">{{ $r['perlu_perbaikan'] }}</dd></div>
                @endif
            </dl>
        @endif
    </div>

    @if(count($a['butir']) === 0)
        <p class="py-8 text-center text-sm text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">Kuis ini belum punya soal.</p>
    @elseif($a['peserta'] === 0)
        <p class="py-8 text-center text-sm text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">Belum ada jawaban siswa untuk dianalisis.</p>
    @else
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-left text-xs min-w-[800px]">
                <thead>
                    <tr class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 border-b border-slate-200">
                        <th scope="col" class="py-3 px-4 w-10 text-center">No</th>
                        <th scope="col" class="py-3 px-4">Soal</th>
                        <th scope="col" class="py-3 px-4 w-28">Kesukaran</th>
                        <th scope="col" class="py-3 px-4 w-24">Daya pembeda</th>
                        <th scope="col" class="py-3 px-4 w-48">Sebaran jawaban</th>
                        <th scope="col" class="py-3 px-4 w-52">Rekomendasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($a['butir'] as $b)
                        <tr class="align-top hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400 tabular-nums">{{ $b['nomor'] }}</td>

                            <td class="py-3.5 px-4">
                                <p class="text-slate-800 font-medium leading-snug line-clamp-3" title="{{ $b['pertanyaan'] }}">{{ $b['pertanyaan'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    {{ $b['jenis'] === 'esai' ? 'Esai' : 'Pilihan ganda · kunci ' . $b['kunci'] }}
                                    @if($b['kosong'] > 0) · {{ $b['kosong'] }} tidak menjawab @endif
                                    @if($b['belum_dinilai'] > 0) · <span class="text-amber-700 font-semibold">{{ $b['belum_dinilai'] }} belum dinilai</span> @endif
                                </p>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($b['p'] === null)
                                    <span class="text-slate-400">–</span>
                                @else
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="font-bold text-slate-800 tabular-nums">{{ $persen($b['p']) }}</span>
                                        <span class="text-[11px] font-semibold text-slate-500">{{ $b['kategori_p'] }}</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 rounded-full bg-slate-100 overflow-hidden" aria-hidden="true">
                                        <div class="h-full rounded-full bg-blue-500" style="width: {{ round($b['p'] * 100) }}%"></div>
                                    </div>
                                    <p class="mt-1 text-[10px] text-slate-400">{{ $b['jenis'] === 'esai' ? 'rata-rata skor' : 'menjawab benar' }}</p>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                @if($b['d'] === null)
                                    <span class="text-slate-400">–</span>
                                @else
                                    <span class="font-bold text-slate-800 tabular-nums">{{ $angka($b['d']) }}</span>
                                    <p class="text-[11px] font-semibold {{ $nadaDaya[$b['kategori_d']] ?? 'text-slate-500' }}">{{ $b['kategori_d'] }}</p>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                @if($b['jenis'] === 'esai')
                                    <span class="text-[11px] text-slate-400">Dinilai manual</span>
                                @else
                                    <ul class="grid grid-cols-4 gap-1.5" aria-label="Sebaran jawaban soal {{ $b['nomor'] }}">
                                        @foreach($b['sebaran'] as $huruf => $x)
                                            @php
                                                [$kelas, $keterangan] = match ($x['status']) {
                                                    'kunci'       => ['bg-emerald-50 border-emerald-300 text-emerald-800', 'Kunci jawaban'],
                                                    'lemah'       => ['bg-amber-50 border-amber-300 border-dashed text-amber-800', 'Hampir tidak dipilih: pengecoh kurang meyakinkan'],
                                                    'menyesatkan' => ['bg-rose-50 border-rose-300 text-rose-700', 'Lebih banyak dipilih kelompok atas: pengecoh mungkin ambigu'],
                                                    default       => ['bg-white border-slate-200 text-slate-700', 'Pengecoh berfungsi'],
                                                };
                                            @endphp
                                            <li class="rounded-lg border px-1.5 py-1 text-center {{ $kelas }}" title="{{ $huruf }}. {{ $x['isi'] }} — {{ $x['jumlah'] }} siswa. {{ $keterangan }}.">
                                                <span class="flex items-center justify-center gap-0.5 text-[10px] font-bold">
                                                    {{ $huruf }}
                                                    @if($x['status'] === 'kunci')
                                                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                                        <span class="sr-only">(kunci)</span>
                                                    @endif
                                                </span>
                                                <span class="block text-[11px] font-semibold tabular-nums">{{ number_format($x['persen'], 0) }}%</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="inline-flex px-2 py-0.5 rounded-md border text-[11px] font-bold {{ $nadaPill[$b['rekomendasi']['nada']] }}">{{ $b['rekomendasi']['label'] }}</span>
                                <p class="mt-1 text-[11px] text-slate-500 leading-snug">{{ $b['rekomendasi']['alasan'] }}</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] text-slate-500">
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded border border-emerald-300 bg-emerald-50" aria-hidden="true"></span>Kunci</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded border border-dashed border-amber-300 bg-amber-50" aria-hidden="true"></span>Pengecoh dipilih &lt; 5% siswa</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded border border-rose-300 bg-rose-50" aria-hidden="true"></span>Pengecoh lebih disukai kelompok atas</span>
        </div>

        <details class="mt-4 group rounded-2xl border border-slate-200 bg-slate-50/70">
            <summary class="cursor-pointer select-none px-4 py-3 text-xs font-bold text-slate-700 flex items-center justify-between">
                Cara membaca angka ini
                <svg class="w-4 h-4 text-slate-400 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
            </summary>
            <div class="px-4 pb-4 grid sm:grid-cols-2 gap-4 text-xs text-slate-600 leading-relaxed">
                <div>
                    <p class="font-bold text-slate-800 mb-1">Kesukaran</p>
                    <p>Persentase siswa yang menjawab benar. Untuk esai, rata-rata skor dibanding bobot soal. Sampai 30% tergolong sukar, 31–70% sedang, di atas 70% mudah.</p>
                </div>
                <div>
                    <p class="font-bold text-slate-800 mb-1">Daya pembeda</p>
                    <p>Selisih proporsi benar kelompok atas dan kelompok bawah, dari −1 sampai 1. Minimal 0,40 sangat baik, 0,30 baik, 0,20 cukup. Di bawah 0,20 soal perlu direvisi. Nilai negatif berarti siswa yang nilainya rendah justru lebih sering benar, biasanya karena kunci salah atau soal ambigu.</p>
                </div>
            </div>
        </details>
    @endif
</section>
