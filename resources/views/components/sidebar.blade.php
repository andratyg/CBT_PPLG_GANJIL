@props(['active' => ''])

<!-- MOBILE TOP BAR (Hanya tampil di layar kecil < lg) -->
<header id="admin-topbar" class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-[#0B132B] text-white border-b border-slate-800 px-4 flex items-center justify-between z-30 select-none">
    <a href="{{ url('/admin') }}" class="flex items-center">
        <x-logo size="sm" variant="full" theme="dark" title="Aksara Wikrama" subtitle="PORTAL GURU" />
    </a>
    <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka menu navigasi"
        class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>
</header>

<!-- MOBILE BACKDROP OVERLAY -->
<div id="admin-sidebar-backdrop" onclick="closeAdminSidebar()" class="hidden lg:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30"></div>

<!-- LEFT SIDEBAR COMPONENT -->
<aside id="admin-sidebar" class="w-64 bg-[#0B132B] text-slate-300 min-h-screen flex flex-col justify-between py-6 px-4 shrink-0 fixed left-0 top-0 bottom-0 z-40 select-none transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
    <div>
        <!-- Top Branding -->
        <div class="px-1 mb-8 flex items-center justify-between gap-2">
            <a href="{{ url('/admin') }}" class="block">
                <x-logo size="md" variant="full" theme="dark" title="Aksara Wikrama" subtitle="BAHASA INDONESIA" badge="GURU" />
            </a>
            <button type="button" onclick="closeAdminSidebar()" aria-label="Tutup menu navigasi"
                class="lg:hidden w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-1.5">
            <!-- Presensi -->
            @php
                $isPresensiActive = ($active === 'presensi');
            @endphp
            <a href="{{ url('/admin/presensi') }}" class="{{ $isPresensiActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors shadow-xs">
                <svg class="w-5 h-5 {{ $isPresensiActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">Presensi</span>
            </a>

            <!-- Materi -->
            @php
                $isMateriActive = ($active === 'materi');
            @endphp
            <a href="{{ route('admin.materi') }}" class="{{ $isMateriActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors">
                <svg class="w-5 h-5 {{ $isMateriActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span class="text-sm">Materi</span>
            </a>

            <!-- Latihan Bertahap -->
            @php
                $isLatihanActive = ($active === 'latihan');
            @endphp
            <a href="{{ route('admin.latihan') }}" class="{{ $isLatihanActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors">
                <svg class="w-5 h-5 {{ $isLatihanActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20.25h4.5v-4.5H12v-4.5h4.5V6.75H21" />
                </svg>
                <span class="text-sm">Latihan</span>
            </a>

            <!-- Tugas -->
            @php
                $isTugasActive = ($active === 'tugas');
            @endphp
            <a href="{{ route('admin.tugas') }}" class="{{ $isTugasActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors">
                <svg class="w-5 h-5 {{ $isTugasActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                <span class="text-sm">Tugas</span>
            </a>

            <!-- Kuis & Ujian -->
            @php
                $isKuisActive = ($active === 'kuis');
            @endphp
            <a href="{{ route('admin.kuis') }}" class="{{ $isKuisActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors">
                <svg class="w-5 h-5 {{ $isKuisActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-sm">Kuis &amp; Ujian</span>
            </a>

            <!-- Administrasi & Data -->
            @php
                $isAdminActive = in_array($active, ['administrasi', 'master']);
            @endphp
            <a href="{{ route('admin.administrasi') }}" class="{{ $isAdminActive ? 'bg-[#1E293B] text-sky-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium' }} px-4 py-3 rounded-xl flex items-center gap-3.5 transition-colors">
                <svg class="w-5 h-5 {{ $isAdminActive ? 'text-sky-400' : 'text-slate-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                </svg>
                <span class="text-sm">Administrasi &amp; Data</span>
            </a>
        </nav>
    </div>

    <!-- Bottom Sidebar Actions (Logout) -->
    <div class="pt-4 border-t border-slate-800/80 px-2">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-slate-400 hover:text-rose-400 hover:bg-slate-800/60 px-3 py-2.5 rounded-xl flex items-center gap-3 text-xs font-semibold transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>
</aside>

<script>
    function toggleAdminSidebar() {
        var sidebar = document.getElementById('admin-sidebar');
        var backdrop = document.getElementById('admin-sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        var isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            closeAdminSidebar();
        }
    }

    function closeAdminSidebar() {
        var sidebar = document.getElementById('admin-sidebar');
        var backdrop = document.getElementById('admin-sidebar-backdrop');
        if (sidebar) sidebar.classList.add('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAdminSidebar();
        }
    });
</script>
