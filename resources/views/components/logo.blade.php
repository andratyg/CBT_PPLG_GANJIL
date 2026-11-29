@props([
    'size' => 'md',
    'variant' => 'full',
    'theme' => 'light',
    'title' => 'Aksara Wikrama',
    'subtitle' => 'SMK WIKRAMA BOGOR',
    'badge' => 'PORTAL',
    'href' => null,
])

@php
    // Dimensi SVG Mark berdasarkan size
    $svgSizes = [
        'xs' => 'w-7 h-7',
        'sm' => 'w-9 h-9',
        'md' => 'w-11 h-11',
        'lg' => 'w-14 h-14',
        'xl' => 'w-16 h-16',
    ];
    $svgClass = $svgSizes[$size] ?? $svgSizes['md'];

    // Ukuran tipografi
    $titleSizes = [
        'xs' => 'text-xs',
        'sm' => 'text-sm',
        'md' => 'text-base sm:text-lg',
        'lg' => 'text-lg sm:text-xl',
        'xl' => 'text-xl sm:text-2xl',
    ];
    $titleClass = $titleSizes[$size] ?? $titleSizes['md'];

    $subSizes = [
        'xs' => 'text-[9px]',
        'sm' => 'text-[10px]',
        'md' => 'text-[11px]',
        'lg' => 'text-xs',
        'xl' => 'text-xs sm:text-sm',
    ];
    $subClass = $subSizes[$size] ?? $subSizes['md'];

    // Skema warna berdasarkan tema
    $isDark = ($theme === 'dark');
    $titleColor = $isDark ? 'text-white' : 'text-slate-900';
    $subColor = $isDark ? 'text-sky-400' : 'text-blue-600';
    $badgeClass = $isDark 
        ? 'bg-sky-500/20 text-sky-300 border-sky-400/30' 
        : 'bg-blue-100 text-blue-700 border-blue-200';
@endphp

@php
    $idSuffix = uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none group']) }}>
    <!-- MARK SVG (THE PRISM CODE-BOOK) -->
    <svg class="{{ $svgClass }} shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Aksara Wikrama">
        <!-- Background Shield Container -->
        @if ($isDark)
            <rect width="48" height="48" rx="13" fill="#131F3F" stroke="#25355E" stroke-width="1.5" />
        @else
            <rect width="48" height="48" rx="13" fill="url(#pinnacleBgLight_{{ $idSuffix }})" />
            <rect x="0.75" y="0.75" width="46.5" height="46.5" rx="12.25" stroke="#E2E8F0" />
        @endif
        
        <!-- Left Book Page (Deep Navy / Royal Gradient) -->
        <path d="M10 33.5C15 32 20.5 33.5 22.8 36.5V17.5C20.5 14.5 15 13 10 14.5V33.5Z" 
              fill="{{ $isDark ? 'url(#pinnacleLeftPageDark_' . $idSuffix . ')' : 'url(#pinnacleLeftPageLight_' . $idSuffix . ')' }}"/>
        
        <!-- Right Book Page (Electric Blue Gradient) -->
        <path d="M38 33.5C33 32 27.5 33.5 25.2 36.5V17.5C27.5 14.5 33 13 38 14.5V33.5Z" 
              fill="{{ $isDark ? 'url(#pinnacleRightPageDark_' . $idSuffix . ')' : 'url(#pinnacleRightPageLight_' . $idSuffix . ')' }}"/>
        
        <!-- Base Page Spread Depth -->
        <path d="M10 33.5C15 35 20.5 33.5 22.8 36.5H25.2C27.5 33.5 33 35 38 33.5C33 36.5 27.5 35 25.2 38H22.8C20.5 35 15 36.5 10 33.5Z" 
              fill="{{ $isDark ? '#38BDF8' : '#93C5FD' }}" 
              fill-opacity="{{ $isDark ? '0.3' : '0.45' }}"/>

        <!-- Center Tech Spine / Slash -->
        <path d="M25.5 15.5L22.5 33.5" stroke="#38BDF8" stroke-width="2.4" stroke-linecap="round"/>
        
        <!-- Left Code Tag < -->
        <path d="M18.5 21L14.5 25L18.5 29" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        
        <!-- Right Code Tag > -->
        <path d="M29.5 21L33.5 25L29.5 29" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>

        <!-- Top Star Beacon of Knowledge & Excellence -->
        <circle cx="24" cy="11.5" r="1.75" fill="#38BDF8"/>

        <!-- Gradient Definitions -->
        <defs>
            <linearGradient id="pinnacleBgLight_{{ $idSuffix }}" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                <stop stop-color="#FFFFFF"/>
                <stop offset="1" stop-color="#F1F5F9"/>
            </linearGradient>

            <linearGradient id="pinnacleLeftPageLight_{{ $idSuffix }}" x1="10" y1="13" x2="22.8" y2="36.5" gradientUnits="userSpaceOnUse">
                <stop stop-color="#1D4ED8"/>
                <stop offset="1" stop-color="#0B132B"/>
            </linearGradient>
            <linearGradient id="pinnacleRightPageLight_{{ $idSuffix }}" x1="25.2" y1="13" x2="38" y2="36.5" gradientUnits="userSpaceOnUse">
                <stop stop-color="#2563EB"/>
                <stop offset="1" stop-color="#1E40AF"/>
            </linearGradient>

            <linearGradient id="pinnacleLeftPageDark_{{ $idSuffix }}" x1="10" y1="13" x2="22.8" y2="36.5" gradientUnits="userSpaceOnUse">
                <stop stop-color="#3B82F6"/>
                <stop offset="1" stop-color="#1D4ED8"/>
            </linearGradient>
            <linearGradient id="pinnacleRightPageDark_{{ $idSuffix }}" x1="25.2" y1="13" x2="38" y2="36.5" gradientUnits="userSpaceOnUse">
                <stop stop-color="#60A5FA"/>
                <stop offset="1" stop-color="#2563EB"/>
            </linearGradient>
        </defs>
    </svg>

    <!-- TYPOGRAPHY BRANDING (Jika variant === 'full') -->
    @if ($variant === 'full')
        <div class="flex flex-col text-left">
            <div class="{{ $titleClass }} font-extrabold {{ $titleColor }} tracking-tight leading-none flex items-center gap-1.5">
                <span>{{ $title }}</span>
                @if (!empty($badge))
                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full {{ $badgeClass }} tracking-widest uppercase border">
                        {{ $badge }}
                    </span>
                @endif
            </div>
            @if (!empty($subtitle))
                <span class="{{ $subClass }} font-bold {{ $subColor }} tracking-wider uppercase mt-1 leading-none">
                    {{ $subtitle }}
                </span>
            @endif
        </div>
    @endif
</div>
