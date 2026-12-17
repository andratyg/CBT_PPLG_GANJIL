@extends('layouts.app')

@section('title', 'Ganti Kode Akses | Aksara Wikrama')
@section('active_nav', 'nilai')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            <a href="{{ route('siswa.nilai.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#CFE0DC] hover:text-white mb-4">
                <i class="ri-arrow-left-line" aria-hidden="true"></i>
                <span>Kembali ke Nilai Saya</span>
            </a>
            <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Ganti <span class="italic text-[#F2B5A7]">kode akses</span></h1>
            <p class="mt-2 text-sm text-[#DCE6EA]">{{ $activeSiswa->nama }} &bull; {{ $activeSiswa->rombel ?? '-' }}</p>
        </div>
    </section>

    <div class="max-w-xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        @if (session('success'))
            <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 text-sm font-semibold" role="status">
                <i class="ri-checkbox-circle-line text-lg shrink-0" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($activeSiswa->kodeAksesMasihNis())
            <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-[#FBE3DD] border border-[#F0B7AA] text-[#7A2418] px-4 py-3 text-sm">
                <i class="ri-error-warning-line text-lg shrink-0" aria-hidden="true"></i>
                <span>Kode aksesmu masih <strong>NIS</strong>. Teman yang tahu NIS-mu bisa masuk atas namamu, jadi sebaiknya ganti sekarang.</span>
            </div>
        @endif

        <form action="{{ route('siswa.kode-akses.update') }}" method="POST" class="rounded-2xl bg-[#F7EEDB] border border-[#DFCEB2] p-5 sm:p-7 space-y-4">
            @csrf
            @method('PUT')

            @foreach ([
                ['name' => 'kode_lama', 'label' => $activeSiswa->kodeAksesMasihNis() ? 'Kode akses sekarang (NIS)' : 'Kode akses sekarang', 'auto' => 'current-password'],
                ['name' => 'kode_baru', 'label' => 'Kode akses baru (minimal 6 karakter)', 'auto' => 'new-password'],
                ['name' => 'kode_baru_confirmation', 'label' => 'Ulangi kode akses baru', 'auto' => 'new-password'],
            ] as $field)
                <div>
                    <label for="{{ $field['name'] }}" class="block text-xs font-bold text-[#17242C] mb-1.5">{{ $field['label'] }}</label>
                    <input type="password" id="{{ $field['name'] }}" name="{{ $field['name'] }}" required autocomplete="{{ $field['auto'] }}"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has($field['name']) ? 'border-rose-600 bg-rose-50/70' : 'border-[#DFCEB2] bg-white/85' }} text-sm text-[#17242C] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/25 focus:border-[#B83B2A] min-h-[46px]">
                    @error($field['name'])
                        <p class="mt-1.5 text-xs font-semibold text-rose-700">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white font-bold text-sm transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5 min-h-[46px]">
                <i class="ri-key-2-line" aria-hidden="true"></i>
                <span>Simpan kode akses baru</span>
            </button>
            <p class="text-[11px] text-[#374B58] leading-relaxed">Lupa kode akses? Minta guru mereset kodemu. Setelah direset, kode akses kembali menjadi NIS.</p>
        </form>
    </div>
@endsection
