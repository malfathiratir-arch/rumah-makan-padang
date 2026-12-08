@props(['label' => null])

<div {{ $attributes->merge(['class' => 'flex items-center gap-4 my-2']) }} aria-hidden="true">
    <div class="h-px flex-1 bg-champagne/35"></div>
    <div class="flex items-center gap-3">
        <svg class="w-9 h-3.5 text-champagne" viewBox="0 0 64 20" fill="none">
            <path d="M2 14C12 12.5 21 9 32 3C43 9 52 12.5 62 14" stroke="currentColor" stroke-width="1.1"/>
            <path d="M20 15L32 9.5L44 15" stroke="#6E1F1F" stroke-opacity="0.65" stroke-width="1"/>
            <circle cx="32" cy="14.5" r="1.4" fill="currentColor"/>
        </svg>
        @if($label)
            <span class="text-[11px] font-semibold uppercase tracking-[0.28em] text-champagne">{{ $label }}</span>
        @endif
    </div>
    <div class="h-px flex-1 bg-champagne/35"></div>
</div>
