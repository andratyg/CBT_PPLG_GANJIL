@php
    $active = $active ?? 'home';
@endphp

<nav id="siswa-navbar" class="w-full bg-[#243642] text-[#F5E7CC] border-b border-[#344A58] sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
            <!-- Brand Wordmark -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group focus-visible:outline-2 focus-visible:outline-[#F39682] rounded-lg px-1 py-1 shrink-0">
                <span class="font-display italic text-xl sm:text-2xl font-bold tracking-tight text-[#F39682] group-hover:text-[#F8B4A6] transition">
                    Aksara Wikrama
                </span>
                <span class="hidden lg:inline-block text-[11px] font-semibold uppercase tracking-widest text-[#CFE0DC] border-l border-[#3C5463] pl-2.5">
                    Bahasa Indonesia
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-5 lg:gap-7 h-full">
                <a href="{{ route('home') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'home' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Beranda
                </a>
                <a href="{{ route('siswa.materi') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'materi' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Materi
                </a>
                <a href="{{ route('siswa.latihan.index') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'latihan' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Latihan
                </a>
                <a href="{{ route('siswa.tugas') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'tugas' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Tugas
                </a>
                <a href="{{ route('siswa.kuis.index') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'kuis' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Kuis &amp; Ujian
                </a>
                <a href="{{ route('siswa.nilai.index') }}"
                   class="h-full inline-flex items-center text-sm transition border-b-2 {{ $active === 'nilai' ? 'font-bold text-[#F5E7CC] border-[#F39682]' : 'font-medium text-[#CFE0DC] hover:text-white border-transparent' }}">
                    Nilai Saya
                </a>
            </div>

            <!-- Right Action Pills & Active Student Indicator -->
            <div class="hidden md:flex items-center gap-2">
                @if ($siswaMasuk ?? null)
                    <a id="nav-active-student-pill" href="{{ route('siswa.nilai.index') }}" title="Masuk sebagai {{ $siswaMasuk->nama }}"
                       class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1A2832] hover:bg-[#314755] border border-[#3C5463] text-[#F5E7CC] text-xs font-semibold transition max-w-[165px]">
                        <i class="ri-user-smile-line text-[#F39682] shrink-0" aria-hidden="true"></i>
                        <span id="nav-active-student-text" class="truncate">{{ \Illuminate\Support\Str::words($siswaMasuk->nama, 2, '') }}</span>
                    </a>
                    <form action="{{ route('siswa.keluar') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar dari akun siswa" aria-label="Keluar dari akun siswa"
                                class="w-9 h-9 rounded-full bg-[#1A2832] hover:bg-[#314755] border border-[#3C5463] text-[#F5E7CC] inline-flex items-center justify-center transition cursor-pointer focus-visible:outline-2 focus-visible:outline-white text-base">
                            <i class="ri-logout-box-r-line" aria-hidden="true"></i>
                        </button>
                    </form>
                @else
                    <button type="button" onclick="bukaMasukSiswa()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#F39682] hover:bg-[#F8B4A6] hover:-translate-y-0.5 text-[#17242C] text-xs font-bold transition shadow-xs cursor-pointer focus-visible:outline-2 focus-visible:outline-white">
                        <i class="ri-login-circle-line text-sm" aria-hidden="true"></i>
                        <span>Masuk Siswa</span>
                    </button>
                @endif
                <a href="{{ route('siswa.materi') }}" title="Buka Materi Belajar" aria-label="Buka Materi Belajar"
                   class="w-9 h-9 rounded-full bg-[#C94A38] hover:bg-[#B23D2D] hover:-translate-y-0.5 text-white inline-flex items-center justify-center transition shadow-xs focus-visible:outline-2 focus-visible:outline-white text-base">
                    <i class="ri-book-open-line" aria-hidden="true"></i>
                </a>
                <a href="{{ route('siswa.kuis.index') }}" title="Buka Kuis dan Ujian" aria-label="Buka Kuis dan Ujian"
                   class="w-9 h-9 rounded-full bg-[#4E7B7D] hover:bg-[#3F686A] hover:-translate-y-0.5 text-white inline-flex items-center justify-center transition shadow-xs focus-visible:outline-2 focus-visible:outline-white text-base">
                    <i class="ri-file-list-3-line" aria-hidden="true"></i>
                </a>
                <a href="{{ url('/login') }}" title="Masuk Portal Guru"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#9BB7B0] hover:bg-[#89A8A0] hover:-translate-y-0.5 text-[#17242C] text-xs font-bold transition shadow-xs focus-visible:outline-2 focus-visible:outline-white">
                    <i class="ri-lock-2-line text-sm" aria-hidden="true"></i>
                    <span>Login Guru</span>
                </a>
            </div>

            <!-- Mobile Action & Toggle -->
            <div class="flex items-center md:hidden gap-2">
                <a href="{{ url('/login') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-xl bg-[#9BB7B0] text-[#17242C] text-xs font-bold">
                    <i class="ri-lock-2-line text-sm" aria-hidden="true"></i>
                    <span>Guru</span>
                </a>
                <button type="button" id="mobile-menu-toggle" onclick="toggleMobileNavMenu()"
                        aria-label="Buka menu navigasi" aria-expanded="false"
                        class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-[#F5E7CC] hover:bg-[#324957] transition cursor-pointer text-xl">
                    <i id="mobile-menu-icon" class="ri-menu-line" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-[#344A58] py-3 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'home' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-home-4-line" aria-hidden="true"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('siswa.materi') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'materi' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-book-open-line" aria-hidden="true"></i>
                <span>Materi</span>
            </a>
            <a href="{{ route('siswa.latihan.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'latihan' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-stairs-line" aria-hidden="true"></i>
                <span>Latihan</span>
            </a>
            <a href="{{ route('siswa.tugas') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'tugas' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-edit-box-line" aria-hidden="true"></i>
                <span>Tugas</span>
            </a>
            <a href="{{ route('siswa.kuis.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'kuis' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-file-list-3-line" aria-hidden="true"></i>
                <span>Kuis &amp; Ujian</span>
            </a>
            <a href="{{ route('siswa.nilai.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] {{ $active === 'nilai' ? 'font-bold text-[#F39682] bg-[#1C2B35]' : 'font-medium text-[#E5E7EB] hover:bg-[#2C404E]' }}">
                <i class="ri-bar-chart-2-line" aria-hidden="true"></i>
                <span>Nilai Saya</span>
            </a>

            <div class="pt-2 mt-2 border-t border-[#344A58]">
                @if ($siswaMasuk ?? null)
                    <p class="px-3 py-1.5 text-xs text-[#CFE0DC]">Masuk sebagai <strong class="text-[#F5E7CC]">{{ $siswaMasuk->nama }}</strong></p>
                    <a href="{{ route('siswa.kode-akses') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] font-medium text-[#E5E7EB] hover:bg-[#2C404E]">
                        <i class="ri-key-2-line" aria-hidden="true"></i>
                        <span>Ganti kode akses</span>
                    </a>
                    <form action="{{ route('siswa.keluar') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] font-medium text-[#F39682] hover:bg-[#2C404E] cursor-pointer">
                            <i class="ri-logout-box-r-line" aria-hidden="true"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <button type="button" onclick="toggleMobileNavMenu(); bukaMasukSiswa()" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm min-h-[44px] font-bold text-[#F39682] hover:bg-[#2C404E] cursor-pointer">
                        <i class="ri-login-circle-line" aria-hidden="true"></i>
                        <span>Masuk Siswa</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</nav>

<script>
    function toggleMobileNavMenu() {
        const menu = document.getElementById('mobile-menu');
        const btn = document.getElementById('mobile-menu-toggle');
        const icon = document.getElementById('mobile-menu-icon');
        if (!menu) return;
        const willOpen = menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (icon) icon.className = willOpen ? 'ri-close-line' : 'ri-menu-line';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const menu = document.getElementById('mobile-menu');
            const btn = document.getElementById('mobile-menu-toggle');
            const icon = document.getElementById('mobile-menu-icon');
            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                if (icon) icon.className = 'ri-menu-line';
            }
        }
    });
</script>
