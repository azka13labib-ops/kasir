@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-xs font-black text-red-500 mt-1 uppercase tracking-wide list-none space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>⚠️ {{ $message }}</li>
        @endforeach
    </ul>
@endif
