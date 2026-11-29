<!DOCTYPE html>
<html lang="id" data-world="guru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Materi &amp; BAB — Aksara Wikrama SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }</style>
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex overflow-x-hidden w-full max-w-full">

    <x-sidebar active="materi" />

    <main class="lg:ml-64 flex-1 min-w-0 max-w-full overflow-x-hidden min-h-screen p-4 pt-20 sm:p-8 sm:pt-24 lg:p-10">
        <div class="max-w-7xl mx-auto w-full min-w-0">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Materi &amp; BAB Pembelajaran</h1>
                    <p class="text-sm text-slate-500 mt-1">Kelola topik BAB kurikulum dan unggah bahan ajar siswa secara langsung.</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="openModalTambahBab()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah BAB
                    </button>
                    <button type="button" onclick="openModalTambahMateri()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Materi
                    </button>
                </div>
            </div>

            {{-- FLASH --}}
            @if(session('success'))
                <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 p-1 rounded-lg hover:bg-emerald-100/50 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 px-4 py-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-sm shadow-xs">
                    <p class="font-bold mb-1">Periksa kembali formulir:</p>
                    <ul class="list-disc list-inside text-xs space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- STATS CARDS --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Materi</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $materiList->count() }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total BAB</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $daftarBab->count() }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pertemuan</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $daftarPertemuan->count() }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Tipe File</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $materiList->pluck('jenis_file')->unique()->count() }}</p>
                </div>
            </div>

            {{-- TAB SELECTOR --}}
            <div class="flex items-center gap-3 border-b border-slate-200 pb-4 mb-6">
                <!-- Tab Materi -->
                <a href="{{ route('admin.materi', ['tab' => 'materi']) }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'materi' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span>Daftar Materi</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $tab === 'materi' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $materiList->count() }}</span>
                </a>

                <!-- Tab BAB -->
                <a href="{{ route('admin.materi', ['tab' => 'bab']) }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2.5 transition {{ $tab === 'bab' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Daftar BAB / Elemen</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $tab === 'bab' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $daftarBab->count() }}</span>
                </a>
            </div>

            {{-- CONTENT TAB 1: MATERI --}}
            @if($tab === 'materi')
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">Daftar Bahan Ajar</h2>
                        <span class="text-xs text-slate-400">{{ $materiList->count() }} total materi</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-6 w-12 text-center">No</th>
                                    <th class="py-3.5 px-6">BAB / Elemen</th>
                                    <th class="py-3.5 px-6">Pertemuan</th>
                                    <th class="py-3.5 px-6">Judul Materi</th>
                                    <th class="py-3.5 px-6 text-center">Tipe</th>
                                    <th class="py-3.5 px-6 text-center">Berkas</th>
                                    <th class="py-3.5 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($materiList as $i => $item)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-4 px-6 text-center text-slate-400 font-medium text-xs">{{ $i + 1 }}</td>
                                        <td class="py-4 px-6">
                                            <span class="font-semibold text-slate-800 text-sm">{{ $item->bab->nama_bab ?? '—' }}</span>
                                        </td>
                                        <td class="py-4 px-6 text-slate-500 text-xs">
                                            @if($item->pertemuan)
                                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-full font-semibold">
                                                    Pertemuan {{ $item->pertemuan->pertemuan_ke }}
                                                </span>
                                            @else
                                                <span class="text-slate-400">Umum</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6">
                                            <p class="font-bold text-slate-900 text-sm leading-snug">{{ $item->judul }}</p>
                                            @if(!empty($item->deskripsi))
                                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed max-w-md">{{ $item->deskripsi }}</p>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            @php
                                                $j = strtoupper($item->jenis_file ?? 'PDF');
                                                $badge = match($j) {
                                                    'PDF'   => 'bg-red-50 text-red-700 border-red-200',
                                                    'VIDEO' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                                    'PPT'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                                    'WORD'  => 'bg-sky-50 text-sky-700 border-sky-200',
                                                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badge }}">{{ $item->jenis_file }}</span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            @if($item->url_eksternal)
                                                <a href="{{ $item->url_eksternal }}" target="_blank"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                                    Buka Link
                                                </a>
                                            @elseif($item->path_file)
                                                <a href="{{ asset('storage/' . $item->path_file) }}" target="_blank"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                                    Unduh
                                                </a>
                                            @else
                                                <span class="text-slate-300 text-xs">—</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <button type="button" 
                                                    onclick="openModalEditMateri({{ json_encode($item) }})"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold rounded-lg transition cursor-pointer"
                                                    title="Edit Materi">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                    <span>Edit</span>
                                                </button>
                                                <form action="{{ route('admin.materi.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus materi {{ addslashes($item->judul) }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-lg transition cursor-pointer"
                                                        title="Hapus Materi">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-16 text-center">
                                            <div class="flex flex-col items-center gap-3">
                                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-700">Belum Ada Materi</p>
                                                    <p class="text-sm text-slate-400 mt-0.5">Klik "Tambah Materi" untuk mulai mengunggah bahan ajar.</p>
                                                </div>
                                                <button type="button" onclick="openModalTambahMateri()"
                                                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                                                    + Tambah Materi Pertama
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- CONTENT TAB 2: DAFTAR BAB --}}
            @if($tab === 'bab')
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar BAB &amp; Elemen Kurikulum</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Kelola topik/bab utama untuk mengelompokkan bahan ajar siswa</p>
                        </div>
                        <button type="button" onclick="openModalTambahBab()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tambah BAB Baru
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-6 w-16 text-center">No</th>
                                    <th class="py-3.5 px-6">Nama / Judul BAB</th>
                                    <th class="py-3.5 px-6 text-center">Jumlah Materi</th>
                                    <th class="py-3.5 px-6 text-center w-36">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($daftarBab as $idx => $bab)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-4 px-6 text-center text-slate-400 font-medium text-xs">{{ $idx + 1 }}</td>
                                        <td class="py-4 px-6">
                                            <span class="font-bold text-slate-800 text-sm">{{ $bab->nama_bab }}</span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $bab->materi_count > 0 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $bab->materi_count }} Materi
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" onclick="openModalEditBab({{ $bab->id }}, '{{ addslashes($bab->nama_bab) }}')"
                                                    class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition cursor-pointer" title="Edit BAB">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                </button>
                                                <form action="{{ route('admin.materi.bab.destroy', $bab->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus BAB {{ addslashes($bab->nama_bab) }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus BAB">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400">
                                            <p class="font-medium text-slate-600">Belum ada BAB yang dibuat.</p>
                                            <button type="button" onclick="openModalTambahBab()" class="mt-2 text-xs font-semibold text-blue-600 hover:underline cursor-pointer">+ Buat BAB Pertama</button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </main>

    {{-- MODAL TAMBAH MATERI --}}
    <div id="modal-tambah-materi" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModalTambahMateri()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tambah Materi Baru</h3>
                    <p class="text-xs text-slate-500">Upload bahan ajar untuk siswa</p>
                </div>
            </div>

            <form action="{{ route('admin.materi.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                {{-- BAB --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            BAB / Elemen <span class="text-rose-500">*</span>
                        </label>
                        <button type="button" onclick="openModalTambahBab()" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            + Tambah BAB Baru
                        </button>
                    </div>
                    <select name="bab_id" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                        <option value="" disabled selected>-- Pilih BAB atau Elemen --</option>
                        @foreach($daftarBab as $bab)
                            <option value="{{ $bab->id }}">{{ $bab->nama_bab }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- PERTEMUAN --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sesi / Pertemuan</label>
                    <select name="pertemuan_id"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                        <option value="">-- Tanpa Pertemuan Spesifik (Umum) --</option>
                        @foreach($daftarPertemuan as $pert)
                            <option value="{{ $pert->id }}">Pertemuan {{ $pert->pertemuan_ke }}{{ $pert->topik ? ' — ' . $pert->topik : '' }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- JUDUL --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Materi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" required placeholder="Masukkan judul materi pembelajaran..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                </div>

                {{-- DESKRIPSI MATERI --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi Materi <span class="text-xs font-normal text-slate-400 lowercase">(opsional)</span>
                    </label>
                    <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi materi, ringkasan, atau instruksi belajar untuk siswa..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 resize-none"></textarea>
                </div>

                {{-- JENIS FILE --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Berkas <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach(['PDF', 'Video', 'PPT', 'Word', 'Link'] as $jenis)
                            @php
                                $icon = match($jenis) {
                                    'PDF'   => 'bg-red-50 border-red-200 text-red-700',
                                    'Video' => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                                    'PPT'   => 'bg-amber-50 border-amber-200 text-amber-700',
                                    'Word'  => 'bg-sky-50 border-sky-200 text-sky-700',
                                    'Link'  => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                };
                            @endphp
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_file" value="{{ $jenis }}" required class="hidden peer" onchange="toggleUploadField('{{ $jenis }}')">
                                <div class="peer-checked:ring-2 peer-checked:ring-emerald-500 text-center py-2.5 px-1 rounded-xl border text-xs font-bold {{ $icon }} transition cursor-pointer">
                                    {{ $jenis }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Pilih salah satu jenis berkas materi</p>
                </div>

                {{-- DROPZONE --}}
                <div id="dropzone_container" class="hidden">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Unggah Berkas</label>
                    <label for="berkas_input"
                        class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-200 hover:border-emerald-400 rounded-2xl bg-slate-50/60 hover:bg-emerald-50/30 cursor-pointer transition">
                        <svg class="w-10 h-10 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                        </svg>
                        <span class="text-sm font-semibold text-slate-600" id="file_name_display">Klik atau seret file ke sini</span>
                        <span class="text-xs text-slate-400 mt-1">Format: PDF, PPT, DOCX, MP4 (Maks. 50MB)</span>
                        <input type="file" id="berkas_input" name="berkas" class="hidden" onchange="displaySelectedFile(this)" />
                    </label>
                </div>

                {{-- URL LINK --}}
                <div id="link_container" class="hidden">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL / Tautan Eksternal</label>
                    <input type="url" name="url_eksternal" placeholder="https://youtube.com/... atau https://drive.google.com/..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                    <p class="text-[10px] text-slate-400 mt-1">Masukkan URL YouTube, Google Drive, atau sumber belajar lainnya.</p>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalTambahMateri()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-sm transition cursor-pointer">
                        Simpan Materi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT MATERI --}}
    <div id="modal-edit-materi" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center p-4 overflow-y-auto">
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-slate-100 my-8">
            <button type="button" onclick="closeModalEditMateri()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Perbarui Materi Pembelajaran</h3>
                    <p class="text-xs text-slate-500">Ubah judul, deskripsi, bab, atau tautan berkas</p>
                </div>
            </div>

            <form id="form-edit-materi" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                {{-- BAB --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        BAB / Elemen <span class="text-rose-500">*</span>
                    </label>
                    <select name="bab_id" id="edit_materi_bab_id" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="" disabled>-- Pilih BAB atau Elemen --</option>
                        @foreach($daftarBab as $bab)
                            <option value="{{ $bab->id }}">{{ $bab->nama_bab }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- PERTEMUAN --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sesi / Pertemuan</label>
                    <select name="pertemuan_id" id="edit_materi_pertemuan_id"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="">-- Tanpa Pertemuan Spesifik (Umum) --</option>
                        @foreach($daftarPertemuan as $pert)
                            <option value="{{ $pert->id }}">Pertemuan {{ $pert->pertemuan_ke }}{{ $pert->topik ? ' — ' . $pert->topik : '' }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- JUDUL --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Materi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" id="edit_materi_judul" required placeholder="Masukkan judul materi pembelajaran..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                {{-- DESKRIPSI MATERI --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi Materi <span class="text-xs font-normal text-slate-400 lowercase">(opsional)</span>
                    </label>
                    <textarea name="deskripsi" id="edit_materi_deskripsi" rows="3" placeholder="Tuliskan deskripsi materi, ringkasan, atau instruksi belajar untuk siswa..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 resize-none"></textarea>
                </div>

                {{-- JENIS FILE --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Berkas <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach(['PDF', 'Video', 'PPT', 'Word', 'Link'] as $jenis)
                            @php
                                $icon = match($jenis) {
                                    'PDF'   => 'bg-red-50 border-red-200 text-red-700',
                                    'Video' => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                                    'PPT'   => 'bg-amber-50 border-amber-200 text-amber-700',
                                    'Word'  => 'bg-sky-50 border-sky-200 text-sky-700',
                                    'Link'  => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                };
                            @endphp
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_file" id="edit_jenis_{{ $jenis }}" value="{{ $jenis }}" required class="hidden peer" onchange="toggleEditUploadField('{{ $jenis }}')">
                                <div class="peer-checked:ring-2 peer-checked:ring-blue-500 text-center py-2.5 px-1 rounded-xl border text-xs font-bold {{ $icon }} transition cursor-pointer">
                                    {{ $jenis }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- DROPZONE EDIT --}}
                <div id="edit_dropzone_container" class="hidden">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti Berkas (Opsional)</label>
                    <label for="edit_berkas_input"
                        class="flex flex-col items-center justify-center p-5 border-2 border-dashed border-slate-200 hover:border-blue-400 rounded-2xl bg-slate-50/60 hover:bg-blue-50/30 cursor-pointer transition">
                        <svg class="w-8 h-8 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-600" id="edit_file_name_display">Klik untuk memilih file baru (opsional)</span>
                        <input type="file" id="edit_berkas_input" name="berkas" class="hidden" onchange="displaySelectedEditFile(this)" />
                    </label>
                </div>

                {{-- URL LINK EDIT --}}
                <div id="edit_link_container" class="hidden">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL / Tautan Eksternal</label>
                    <input type="url" name="url_eksternal" id="edit_materi_url_eksternal" placeholder="https://youtube.com/... atau https://drive.google.com/..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalEditMateri()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH BAB --}}
    <div id="modal-tambah-bab" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModalTambahBab()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tambah BAB / Elemen</h3>
                    <p class="text-xs text-slate-500">Buat bab materi pembelajaran baru.</p>
                </div>
            </div>

            <form action="{{ route('admin.materi.bab.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama / Judul BAB <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_bab" required placeholder="Contoh: BAB VI — Menulis Cerita Pendek" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModalTambahBab()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs cursor-pointer">Simpan BAB</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT BAB --}}
    <div id="modal-edit-bab" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100">
            <button type="button" onclick="closeModalEditBab()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Perbarui BAB</h3>
                    <p class="text-xs text-slate-500">Ubah nama atau judul bab kurikulum.</p>
                </div>
            </div>

            <form id="form-edit-bab" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama / Judul BAB <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit-bab-nama" name="nama_bab" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>
                <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                    <button type="button" onclick="closeModalEditBab()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalTambahMateri() {
            document.getElementById('modal-tambah-materi').classList.remove('hidden');
        }
        function closeModalTambahMateri() {
            document.getElementById('modal-tambah-materi').classList.add('hidden');
        }
        function openModalTambahBab() {
            document.getElementById('modal-tambah-bab').classList.remove('hidden');
        }
        function closeModalTambahBab() {
            document.getElementById('modal-tambah-bab').classList.add('hidden');
        }
        function openModalEditBab(id, nama) {
            document.getElementById('edit-bab-nama').value = nama;
            document.getElementById('form-edit-bab').action = '{{ url("/admin/materi/bab") }}/' + id;
            document.getElementById('modal-edit-bab').classList.remove('hidden');
        }
        function closeModalEditBab() {
            document.getElementById('modal-edit-bab').classList.add('hidden');
        }

        function openModalEditMateri(item) {
            document.getElementById('form-edit-materi').action = '{{ url("/admin/materi") }}/' + item.id;
            document.getElementById('edit_materi_bab_id').value = item.bab_id || '';
            document.getElementById('edit_materi_pertemuan_id').value = item.pertemuan_id || '';
            document.getElementById('edit_materi_judul').value = item.judul || '';
            document.getElementById('edit_materi_deskripsi').value = item.deskripsi || '';
            document.getElementById('edit_materi_url_eksternal').value = item.url_eksternal || '';

            var display = document.getElementById('edit_file_name_display');
            if (item.path_file) {
                var fileName = item.path_file.split('/').pop();
                display.textContent = 'Berkas saat ini: ' + fileName + ' (Klik untuk ganti)';
            } else {
                display.textContent = 'Klik untuk memilih file baru (opsional)';
            }

            var jenisRadio = document.getElementById('edit_jenis_' + item.jenis_file);
            if (jenisRadio) {
                jenisRadio.checked = true;
                toggleEditUploadField(item.jenis_file);
            } else {
                toggleEditUploadField('PDF');
            }

            document.getElementById('modal-edit-materi').classList.remove('hidden');
        }
        function closeModalEditMateri() {
            document.getElementById('modal-edit-materi').classList.add('hidden');
        }
        function toggleEditUploadField(val) {
            var dz = document.getElementById('edit_dropzone_container');
            var lk = document.getElementById('edit_link_container');
            if (val === 'Link') {
                dz.classList.add('hidden');
                lk.classList.remove('hidden');
            } else {
                dz.classList.remove('hidden');
                lk.classList.add('hidden');
            }
        }
        function displaySelectedEditFile(input) {
            if (input.files && input.files[0]) {
                document.getElementById('edit_file_name_display').textContent = 'Terpilih baru: ' + input.files[0].name;
            }
        }

        function toggleUploadField(val) {
            var dz = document.getElementById('dropzone_container');
            var lk = document.getElementById('link_container');
            if (val === 'Link') {
                dz.classList.add('hidden');
                lk.classList.remove('hidden');
            } else {
                dz.classList.remove('hidden');
                lk.classList.add('hidden');
            }
        }
        function displaySelectedFile(input) {
            if (input.files && input.files[0]) {
                document.getElementById('file_name_display').textContent = 'Terpilih: ' + input.files[0].name;
            }
        }

        document.getElementById('modal-tambah-materi').addEventListener('click', function(e) {
            if (e.target === this) closeModalTambahMateri();
        });
        document.getElementById('modal-edit-materi').addEventListener('click', function(e) {
            if (e.target === this) closeModalEditMateri();
        });
        document.getElementById('modal-tambah-bab').addEventListener('click', function(e) {
            if (e.target === this) closeModalTambahBab();
        });
        document.getElementById('modal-edit-bab').addEventListener('click', function(e) {
            if (e.target === this) closeModalEditBab();
        });

        // Auto buka modal jika ada error validasi
        @if($errors->any())
            openModalTambahMateri();
        @endif
    </script>
</body>
</html>
