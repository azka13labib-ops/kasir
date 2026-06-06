@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-extrabold text-xs text-black uppercase tracking-wider mb-2']) }}>
    {{ $value ?? $slot }}
</label>
