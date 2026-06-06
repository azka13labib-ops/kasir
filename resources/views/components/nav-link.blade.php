@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-4 py-2 border-2 border-black bg-neuyellow text-xs font-black uppercase tracking-wider shadow-brutal transition duration-150 ease-in-out self-center'
            : 'inline-flex items-center px-4 py-2 border-2 border-transparent text-xs font-black uppercase tracking-wider text-black hover:border-black hover:bg-neulavender hover:shadow-brutal focus:outline-none transition duration-150 ease-in-out self-center';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
