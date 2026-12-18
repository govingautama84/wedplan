@props(['light' => false, 'compact' => false])

<div class="inline-flex items-center gap-3 select-none">
    <div class="relative flex h-10 w-10 items-center justify-center rounded-xl {{ $light ? 'bg-white/15 border border-[#E5D1B3]/40 text-[#E5D1B3]' : 'bg-[#5C1E2B] text-[#E5D1B3] shadow-sm' }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="9.5" cy="12" r="5" />
            <circle cx="14.5" cy="12" r="5" />
        </svg>
    </div>
    <div class="leading-tight">
        <div class="font-display text-2xl font-bold tracking-wide {{ $light ? 'text-[#FAF7F2]' : 'text-[#5C1E2B]' }}">
            WedPlan
        </div>
        @unless($compact)
            <div class="text-[10px] font-medium uppercase tracking-[0.18em] {{ $light ? 'text-[#E5D1B3]' : 'text-[#766963]' }}">
                Wedding Organizer Management System
            </div>
        @endunless
    </div>
</div>
