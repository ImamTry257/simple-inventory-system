<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 bg-[#004592] border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-[#2f6fed] focus:bg-[#004592] active:bg-[#003a7a] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
