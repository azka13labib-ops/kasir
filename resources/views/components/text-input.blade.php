@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-2 border-black focus:border-black focus:ring-0 focus:ring-offset-0 shadow-brutal focus:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] rounded-none py-2.5 px-4 transition-all text-black font-medium']) }}>
