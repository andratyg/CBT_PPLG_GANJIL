{{-- Pemilih identitas siswa: memilih nama langsung menyimpan siswa aktif di session --}}
<form action="{{ route('siswa.latihan.index') }}" method="GET" class="w-full md:w-80">
    <label for="pilih-siswa-latihan" class="block text-xs font-semibold text-[#CFE0DC] mb-1.5">Mengerjakan sebagai</label>
    <div class="flex items-center gap-2 bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl px-3 py-2 min-h-[52px]">
        <i class="ri-user-smile-line text-lg text-[#B83B2A] shrink-0" aria-hidden="true"></i>
        <select id="pilih-siswa-latihan" name="siswa_id" onchange="this.form.submit()"
                class="w-full bg-transparent text-sm font-bold text-[#17242C] focus:outline-none cursor-pointer">
            <option value="" disabled {{ $activeSiswa ? '' : 'selected' }}>Pilih namamu...</option>
            @foreach ($daftarSiswa->groupBy('rombel') as $rombel => $siswaRombel)
                <optgroup label="{{ $rombel ?: 'Tanpa rombel' }}">
                    @foreach ($siswaRombel as $siswa)
                        <option value="{{ $siswa->id }}" {{ $activeSiswa && $activeSiswa->id === $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <noscript>
        <button type="submit" class="mt-2 px-3 py-1.5 rounded-xl bg-[#B83B2A] text-white text-xs font-bold">Pilih</button>
    </noscript>
</form>
