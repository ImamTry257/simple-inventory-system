@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#004592] text-start text-base font-medium text-[#004592] bg-[#eef4fb] focus:outline-none focus:text-[#004592] focus:bg-[#e3ebf9] focus:border-[#004592] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-[#004592] hover:bg-[#eef4fb] hover:border-slate-300 focus:outline-none focus:text-[#004592] focus:bg-[#eef4fb] focus:border-slate-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
