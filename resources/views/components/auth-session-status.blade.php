@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-bold text-sm text-black bg-neugreen border-2 border-black p-4 mb-6 shadow-brutal rounded-none']) }}>
        {{ $status }}
    </div>
@endif
