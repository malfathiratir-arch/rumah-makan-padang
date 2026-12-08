@props(['compact' => false, 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex flex-col items-start']) }}>
    <span class="font-serif {{ $compact ? 'text-xl' : 'text-2xl sm:text-[1.7rem]' }} font-medium tracking-[0.22em] leading-none {{ $light ? 'text-gading' : 'text-kopi' }}">
        KAPAU 99
    </span>
    @unless($compact)
        <span class="text-[9px] uppercase tracking-[0.32em] mt-1.5 {{ $light ? 'text-gading/60' : 'text-kopi-dim' }}">
            Nagari Kapau · Cisarua, Puncak
        </span>
    @endunless
</div>
