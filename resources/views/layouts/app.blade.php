<!DOCTYPE html>
<html lang="id" data-world="siswa" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aksara Wikrama - Web Pembelajaran Bahasa Indonesia')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fonts: Fraunces (Editorial Display) & Plus Jakarta Sans (UI Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Remix Icon Font (Menghindari inline SVG di tampilan guest/siswa) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Fraunces"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        html, body {
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .font-display {
            font-family: 'Fraunces', Georgia, serif;
        }
        [x-cloak] { display: none !important; }
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.96) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal-pop {
            animation: modalPop 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes subtleFadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: subtleFadeUp 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBB99B; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #A58E6D; }
    </style>
    @stack('style')
    <link rel="stylesheet" href="{{ asset('css/aksara-motion.css') }}?v={{ filemtime(public_path('css/aksara-motion.css')) }}">
</head>
<body class="@yield('body-class', 'min-h-screen flex flex-col bg-[#F5E7CC] text-[#1E293B] antialiased selection:bg-[#B83B2A]/15 selection:text-[#B83B2A]')">

    <x-navbar :active="trim($__env->yieldContent('active_nav', 'home'))" variant="editorial" />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer variant="editorial" />

    <div id="portal-global-toast" class="fixed bottom-5 right-5 z-[80] hidden max-w-sm rounded-2xl bg-[#243642] text-[#F5E7CC] border border-[#354E5D] px-4 py-3 shadow-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 pointer-events-none transition-all duration-200" role="status" aria-live="polite">
        <i id="portal-global-toast-icon" class="ri-checkbox-circle-line text-lg text-[#9BB7B0] shrink-0" aria-hidden="true"></i>
        <span id="portal-global-toast-text">Pemberitahuan</span>
    </div>

    <script>
        window.__portalToastTimer = null;
        window.showPortalToast = function (message, tone = 'success') {
            const box = document.getElementById('portal-global-toast');
            const text = document.getElementById('portal-global-toast-text');
            const icon = document.getElementById('portal-global-toast-icon');
            if (!box || !text) return;

            text.textContent = message;
            if (icon) {
                icon.className = tone === 'error'
                    ? 'ri-error-warning-line text-lg text-[#F39682] shrink-0'
                    : (tone === 'info'
                        ? 'ri-information-line text-lg text-[#F5E7CC] shrink-0'
                        : 'ri-checkbox-circle-line text-lg text-[#9BB7B0] shrink-0');
            }
            box.classList.remove('hidden', 'aw-toast-out');
            // Paksa reflow agar animasi masuk diputar ulang saat toast muncul beruntun.
            box.style.animation = 'none';
            void box.offsetWidth;
            box.style.animation = '';
            clearTimeout(window.__portalToastTimer);
            window.__portalToastTimer = setTimeout(() => {
                box.classList.add('aw-toast-out');
                window.__portalToastTimer = setTimeout(() => {
                    box.classList.add('hidden');
                    box.classList.remove('aw-toast-out');
                }, 180);
            }, 3000);
        };
    </script>

    @include('siswa._masuk-modal')

    @if (session('pesan_akses'))
        <script>
            document.addEventListener('DOMContentLoaded', () => window.showPortalToast(@json(session('pesan_akses'))));
        </script>
    @endif

    @stack('scripts')
</body>
</html>
