@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-[#004592] focus:ring-[#004592]/30 rounded-lg shadow-sm text-slate-900 placeholder:text-slate-400']) }}>
