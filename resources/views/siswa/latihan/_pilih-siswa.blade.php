{{-- Identitas siswa: latihan dikerjakan atas nama siswa yang sudah masuk dengan kode akses --}}
<div class="w-full md:w-80">
    <span class="block text-xs font-semibold text-[#CFE0DC] mb-1.5">Mengerjakan sebagai</span>
    <button type="button" onclick="bukaMasukSiswa('{{ route('siswa.latihan.index', [], false) }}')"
            class="w-full flex items-center gap-2 bg-[#F7EEDB] hover:bg-[#EFE1C9] border border-[#DFCEB2] rounded-2xl px-3 py-2 min-h-[52px] text-left transition cursor-pointer">
        <i class="ri-user-smile-line text-lg text-[#B83B2A] shrink-0" aria-hidden="true"></i>
        <span class="w-full min-w-0 truncate text-sm font-bold text-[#17242C]">
            {{ $activeSiswa ? $activeSiswa->nama : 'Masuk dengan nama & kode akses' }}
        </span>
        <span class="shrink-0 text-xs font-bold text-[#9C3022]">{{ $activeSiswa ? 'Ganti' : 'Masuk' }}</span>
    </button>
</div>
