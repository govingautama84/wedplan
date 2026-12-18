@props(['route', 'icon', 'label'])

@php
    $active = request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route));
@endphp

<a href="{{ route($route) }}"
   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ $active ? 'bg-[#5C1E2B] text-[#E5D1B3] shadow-sm border border-[#E5D1B3]/25' : 'text-[#EFE7DC]/85 hover:bg-white/10 hover:text-white' }}">
    <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
    <span class="truncate">{{ $label }}</span>
</a>
