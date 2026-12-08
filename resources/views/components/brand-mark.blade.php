@props(['compact' => false, 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 group']) }}>
    <svg class="{{ $compact ? 'w-8 h-8' : 'w-10 h-10' }} shrink-0 transition-transform duration-500 group-hover:scale-[1.03]" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <rect x="1.5" y="1.5" width="45" height="45" rx="6" stroke="#B8955A" stroke-opacity="{{ $light ? '0.68' : '0.78' }}" stroke-width="1"/>
        <!-- Siluet tipis atap gonjong -->
        <path d="M8 20C13.5 18.2 18 15.6 24 10.5C30 15.6 34.5 18.2 40 20C34.2 20.2 29.2 19.2 24 16.5C18.8 19.2 13.8 20.2 8 20Z" fill="#B8955A"/>
        <line x1="14" y1="24" x2="34" y2="24" stroke="{{ $light ? '#FAF7F2' : '#6E1F1F' }}" stroke-opacity="0.7" stroke-width="1.1"/>
        <text x="24" y="36.5" text-anchor="middle" fill="{{ $light ? '#FAF7F2' : '#2B2118' }}" font-family="Cormorant Garamond, Georgia, serif" font-size="14" font-weight="600" letter-spacing="1.2">99</text>
    </svg>
    <div class="leading-none">
        <span class="block font-serif {{ $compact ? 'text-lg' : 'text-xl' }} font-semibold tracking-[0.16em] {{ $light ? 'text-gading' : 'text-kopi' }} transition-colors duration-300">
            KAPAU 99
        </span>
        @unless($compact)
            <span class="block text-[10px] uppercase tracking-[0.26em] {{ $light ? 'text-gading/75' : 'text-kopi-dim' }} mt-1 transition-colors duration-300">
                Bukittinggi · Dapur Kapau
            </span>
        @endunless
    </div>
</div>
