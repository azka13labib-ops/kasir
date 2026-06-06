<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-neupurple border-2 border-black rounded-none font-bold text-sm text-black uppercase tracking-wider hover:bg-neulavender focus:outline-none shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 select-none cursor-pointer']) }}>
    {{ $slot }}
</button>
