<!DOCTYPE html>
<html lang="id" data-world="guru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Latihan Bertahap — Aksara Wikrama SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex overflow-x-hidden w-full max-w-full">

    <x-sidebar active="latihan" />

    <main class="lg:ml-64 flex-1 min-w-0 max-w-full overflow-x-hidden min-h-screen p-4 pt-20 sm:p-8 sm:pt-24 lg:p-10">
        <div class="max-w-7xl mx-auto w-full min-w-0">

            {{-- HEADER --}}
            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Latihan Bertahap</h1>
                <p class="text-sm text-slate-500 mt-1">Susun tahap latihan pilihan ganda. Tahap berikutnya terbuka untuk siswa setelah semua soal wajib di tahap sebelumnya dijawab benar.</p>
            </div>

            {{-- FLASH --}}
            @if (session('success'))
                <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm font-medium" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 px-4 py-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-sm" role="alert">
                    <p class="font-bold mb-1">Periksa kembali formulir:</p>
                    <ul class="list-disc list-inside text-xs space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- KOLOM KIRI: DAFTAR TAHAP --}}
                <div class="space-y-4">
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-800">Daftar Tahap</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">{{ $daftarTahap->count() }} tahap</span>
                        </div>
                        @forelse ($daftarTahap as $tahap)
                            @php
                                $isDipilih = $selectedTahap && $selectedTahap->id === $tahap->id;
                            @endphp
                            <a href="{{ route('admin.latihan', ['tahap_id' => $tahap->id]) }}"
                               class="flex items-center gap-3 px-4 py-3 border-b border-slate-100 last:border-b-0 transition {{ $isDipilih ? 'bg-blue-50' : 'hover:bg-slate-50' }}">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-extrabold shrink-0 {{ $isDipilih ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $tahap->urutan }}</span>
                                <span class="flex-1 min-w-0">
                                    <span class="block text-sm font-semibold truncate {{ $isDipilih ? 'text-blue-800' : 'text-slate-800' }}">{{ $tahap->judul }}</span>
                                    <span class="block text-[11px] text-slate-500">{{ $tahap->soal_latihan_count }} soal</span>
                                </span>
                            </a>
                        @empty
                            <p class="px-4 py-6 text-sm text-slate-500 text-center">Belum ada tahap. Tambahkan tahap pertama di bawah.</p>
                        @endforelse
                    </div>

                    <details class="bg-white border border-slate-200 rounded-2xl shadow-xs" {{ $daftarTahap->isEmpty() ? 'open' : '' }}>
                        <summary class="px-4 py-3 text-sm font-bold text-blue-700 cursor-pointer select-none">+ Tambah Tahap</summary>
                        <form action="{{ route('admin.latihan.tahap.store') }}" method="POST" class="px-4 pb-4 space-y-4">
                            @csrf
                            @include('admin.latihan._form-tahap', ['tahap' => null, 'urutanBaru' => ($daftarTahap->max('urutan') ?? 0) + 1])
                            <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">Simpan Tahap</button>
                        </form>
                    </details>
                </div>

                {{-- KOLOM KANAN: SOAL DI TAHAP TERPILIH --}}
                <div class="lg:col-span-2 space-y-4">
                    @if ($selectedTahap)
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahap {{ $selectedTahap->urutan }}</span>
                                    <h2 class="text-xl font-bold text-slate-900">{{ $selectedTahap->judul }}</h2>
                                    @if ($selectedTahap->deskripsi)
                                        <p class="text-sm text-slate-500 mt-1">{{ $selectedTahap->deskripsi }}</p>
                                    @endif
                                    @if ($selectedTahap->bab)
                                        <p class="text-xs text-slate-500 mt-1">Materi: <span class="font-semibold text-slate-700">{{ $selectedTahap->bab->nama_bab }}</span></p>
                                    @endif
                                    <p class="text-xs text-slate-500 mt-2">
                                        {{ $daftarSoal->where('is_pengayaan', false)->count() }} soal wajib ·
                                        {{ $daftarSoal->where('is_pengayaan', true)->count() }} pengayaan ·
                                        {{ $daftarSoal->sum('xp') }} XP total
                                    </p>
                                </div>
                                <form action="{{ route('admin.latihan.tahap.destroy', $selectedTahap->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus tahap ini beserta semua soal dan jawaban siswanya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">Hapus Tahap</button>
                                </form>
                            </div>

                            <details class="mt-4 border-t border-slate-100 pt-3">
                                <summary class="text-sm font-semibold text-blue-700 cursor-pointer select-none">Edit tahap</summary>
                                <form action="{{ route('admin.latihan.tahap.update', $selectedTahap->id) }}" method="POST" class="mt-3 space-y-4">
                                    @csrf
                                    @method('PUT')
                                    @include('admin.latihan._form-tahap', ['tahap' => $selectedTahap, 'urutanBaru' => 1])
                                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">Simpan Perubahan</button>
                                </form>
                            </details>
                        </div>

                        @foreach ($daftarSoal as $nomor => $soal)
                            <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-5">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Soal {{ $nomor + 1 }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $soal->is_pengayaan ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }}">{{ $soal->is_pengayaan ? 'Pengayaan' : 'Wajib' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">+{{ $soal->xp }} XP</span>
                                    <span class="ml-auto text-[11px] font-semibold text-slate-500">{{ $soal->jumlah_benar }} siswa sudah benar</span>
                                </div>
                                <p class="text-sm font-semibold text-slate-900 whitespace-pre-line">{{ $soal->pertanyaan }}</p>
                                <ul class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-sm">
                                    @foreach (['A' => $soal->pilihan_a, 'B' => $soal->pilihan_b, 'C' => $soal->pilihan_c, 'D' => $soal->pilihan_d] as $huruf => $teks)
                                        <li class="px-3 py-1.5 rounded-lg {{ $huruf === $soal->kunci_jawaban ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-slate-600' }}">
                                            <span class="font-bold">{{ $huruf }}.</span> {{ $teks }}
                                        </li>
                                    @endforeach
                                </ul>
                                @if ($soal->hint)
                                    <p class="mt-2 text-xs text-slate-500"><span class="font-bold">Hint:</span> {{ $soal->hint }}</p>
                                @endif
                                @if ($soal->pembahasan)
                                    <p class="mt-1 text-xs text-slate-500"><span class="font-bold">Pembahasan:</span> {{ $soal->pembahasan }}</p>
                                @endif

                                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-start justify-between gap-3">
                                    <details class="flex-1 min-w-[16rem]">
                                        <summary class="text-sm font-semibold text-blue-700 cursor-pointer select-none">Edit soal</summary>
                                        <form action="{{ route('admin.latihan.soal.update', $soal->id) }}" method="POST" class="mt-3 space-y-4">
                                            @csrf
                                            @method('PUT')
                                            @include('admin.latihan._form-soal', ['soal' => $soal, 'urutanBaru' => 1])
                                            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">Simpan Perubahan</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('admin.latihan.soal.destroy', $soal->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus soal ini? Jawaban siswa untuk soal ini ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <details class="bg-white border border-slate-200 rounded-2xl shadow-xs" {{ $daftarSoal->isEmpty() ? 'open' : '' }}>
                            <summary class="px-5 py-4 text-sm font-bold text-blue-700 cursor-pointer select-none">+ Tambah Soal ke "{{ $selectedTahap->judul }}"</summary>
                            <form action="{{ route('admin.latihan.soal.store') }}" method="POST" class="px-5 pb-5 space-y-4">
                                @csrf
                                <input type="hidden" name="tahap_latihan_id" value="{{ $selectedTahap->id }}">
                                @include('admin.latihan._form-soal', ['soal' => null, 'urutanBaru' => ($daftarSoal->max('urutan') ?? 0) + 1])
                                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">Simpan Soal</button>
                            </form>
                        </details>
                    @else
                        <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center">
                            <p class="text-base font-bold text-slate-800">Belum ada tahap latihan</p>
                            <p class="text-sm text-slate-500 mt-1">Buat tahap pertama, lalu tambahkan soal pilihan ganda ke dalamnya.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- PERINGKAT XP --}}
            <section class="mt-10">
                <div class="flex flex-wrap items-end justify-between gap-3 mb-3">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Peringkat XP Siswa</h2>
                        <p class="text-xs text-slate-500">Total XP sepanjang masa dari soal yang sudah dijawab benar.</p>
                    </div>
                    <form action="{{ route('admin.latihan') }}" method="GET" class="flex items-center gap-2">
                        @if ($selectedTahap)
                            <input type="hidden" name="tahap_id" value="{{ $selectedTahap->id }}">
                        @endif
                        <label for="filter-rombel" class="text-xs font-semibold text-slate-600">Rombel</label>
                        <select id="filter-rombel" name="rombel" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm">
                            <option value="">Semua rombel</option>
                            @foreach ($daftarRombel as $rombel)
                                <option value="{{ $rombel }}" {{ $rombelDipilih === $rombel ? 'selected' : '' }}>{{ $rombel }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-100">
                                <th scope="col" class="px-4 py-3 w-14">#</th>
                                <th scope="col" class="px-4 py-3">Nama</th>
                                <th scope="col" class="px-4 py-3">Rombel</th>
                                <th scope="col" class="px-4 py-3">Rayon</th>
                                <th scope="col" class="px-4 py-3 text-right">Soal Benar</th>
                                <th scope="col" class="px-4 py-3 text-right">XP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peringkat as $baris)
                                <tr class="border-b border-slate-100 last:border-b-0">
                                    <td class="px-4 py-2.5 font-extrabold text-slate-700">{{ $baris->peringkat }}</td>
                                    <td class="px-4 py-2.5 font-semibold text-slate-900">{{ $baris->nama }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ $baris->rombel ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ $baris->rayon ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-right text-slate-600">{{ $baris->jumlah_selesai }}</td>
                                    <td class="px-4 py-2.5 text-right font-bold text-blue-700">{{ number_format($baris->total_xp, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada siswa yang mendapat XP.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
