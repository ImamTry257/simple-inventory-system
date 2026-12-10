@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold bg-[#004592]/10 text-[#004592] border-l-4 border-[#004592] transition duration-150 ease-in-out'
            : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 border-l-4 border-transparent hover:bg-[#e3ebf9] hover:text-[#004592] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
