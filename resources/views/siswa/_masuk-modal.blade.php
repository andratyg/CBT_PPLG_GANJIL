{{-- Jendela masuk siswa: pilih rombel, pilih nama, lalu ketik kode akses (awalnya NIS). Dibuka lewat bukaMasukSiswa() --}}
@php
    $gagalMasuk = $errors->has('kode_akses') || $errors->has('siswa_id');
@endphp

<div id="masuk-siswa-modal" class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs {{ $gagalMasuk ? '' : 'hidden' }}"
     role="dialog" aria-modal="true" aria-labelledby="masuk-siswa-judul">
    <form action="{{ route('siswa.masuk') }}" method="POST"
          class="relative w-full max-w-md bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop">
        @csrf
        <input type="hidden" name="kembali" id="masuk-siswa-kembali" value="{{ old('kembali', request()->getRequestUri()) }}">

        <button type="button" onclick="tutupMasukSiswa()" aria-label="Tutup jendela masuk"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center cursor-pointer transition">
            <i class="ri-close-line text-lg" aria-hidden="true"></i>
        </button>

        <h2 id="masuk-siswa-judul" class="font-display text-xl sm:text-2xl font-bold text-[#17242C] tracking-tight pr-10">Masuk Siswa</h2>
        <p class="text-xs sm:text-sm text-[#374B58] mt-1 leading-relaxed">
            Pilih namamu, lalu ketik kode akses. Kode akses awal adalah <strong>NIS</strong>-mu.
        </p>

        <div class="mt-5 space-y-3.5">
            <div>
                <label for="masuk-siswa-rombel" class="block text-[11px] font-bold text-[#243642] uppercase tracking-wider mb-1">Rombel</label>
                <select id="masuk-siswa-rombel" onchange="saringNamaMasuk()"
                        class="w-full min-h-[44px] px-3 py-2 bg-white/85 border border-[#CBB99B] rounded-xl text-sm font-medium text-[#17242C] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/30">
                    <option value="">Semua rombel</option>
                    @foreach ($daftarRombelMasuk as $rombel)
                        <option value="{{ $rombel }}">{{ $rombel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="masuk-siswa-nama" class="block text-[11px] font-bold text-[#243642] uppercase tracking-wider mb-1">Nama</label>
                <select id="masuk-siswa-nama" name="siswa_id" required
                        class="w-full min-h-[44px] px-3 py-2 bg-white/85 border {{ $errors->has('siswa_id') ? 'border-rose-600' : 'border-[#CBB99B]' }} rounded-xl text-sm font-medium text-[#17242C] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/30">
                </select>
                @error('siswa_id')
                    <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="masuk-siswa-kode" class="block text-[11px] font-bold text-[#243642] uppercase tracking-wider mb-1">Kode akses</label>
                <input type="password" id="masuk-siswa-kode" name="kode_akses" required autocomplete="current-password" placeholder="Awalnya NIS kamu"
                       class="w-full min-h-[44px] px-3 py-2 border {{ $errors->has('kode_akses') ? 'border-rose-600 bg-rose-50/70' : 'border-[#CBB99B] bg-white/85' }} rounded-xl text-sm font-medium text-[#17242C] placeholder-[#8C7F6B] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/30">
                @error('kode_akses')
                    <p class="mt-1.5 text-xs font-semibold text-rose-700" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit"
                class="mt-6 w-full py-3 px-4 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white font-bold text-sm transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5 min-h-[46px]">
            <i class="ri-login-circle-line" aria-hidden="true"></i>
            <span>Masuk</span>
        </button>
        <p class="mt-3 text-[11px] text-[#374B58] leading-relaxed text-center">Lupa kode akses? Minta guru mereset kodemu supaya kembali menjadi NIS.</p>
    </form>
</div>

<script>
    const daftarSiswaMasuk = @json($daftarSiswaMasuk);
    const siswaTerpilihMasuk = @json(old('siswa_id'));

    // isi pilihan nama sesuai rombel yang dipilih
    function saringNamaMasuk() {
        const rombel = document.getElementById('masuk-siswa-rombel').value;
        const pilihNama = document.getElementById('masuk-siswa-nama');
        const nilaiSebelumnya = pilihNama.value || (siswaTerpilihMasuk ? String(siswaTerpilihMasuk) : '');

        pilihNama.innerHTML = '<option value="">Pilih namamu...</option>';
        daftarSiswaMasuk
            .filter(s => !rombel || s.rombel === rombel)
            .forEach(s => {
                const opsi = document.createElement('option');
                opsi.value = String(s.id);
                opsi.textContent = rombel ? s.nama : s.nama + ' (' + (s.rombel || '-') + ')';
                opsi.selected = opsi.value === nilaiSebelumnya;
                pilihNama.appendChild(opsi);
            });
    }

    // buka jendela masuk; "kembali" = halaman tujuan setelah berhasil masuk
    function bukaMasukSiswa(kembali) {
        if (kembali) {
            document.getElementById('masuk-siswa-kembali').value = kembali;
        }
        document.getElementById('masuk-siswa-modal').classList.remove('hidden');
        document.getElementById('masuk-siswa-rombel').focus();
    }

    function tutupMasukSiswa() {
        document.getElementById('masuk-siswa-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        // setelah gagal masuk, rombel siswa yang tadi dipilih ikut dipilih lagi
        const siswaLama = daftarSiswaMasuk.find(s => String(s.id) === String(siswaTerpilihMasuk));
        if (siswaLama && siswaLama.rombel) {
            document.getElementById('masuk-siswa-rombel').value = siswaLama.rombel;
        }
        saringNamaMasuk();
        @if ($gagalMasuk)
            document.getElementById('masuk-siswa-kode').focus();
        @endif
    });

    document.getElementById('masuk-siswa-modal').addEventListener('click', (e) => {
        if (e.target === e.currentTarget) tutupMasukSiswa();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupMasukSiswa();
    });
</script>
