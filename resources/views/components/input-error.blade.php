@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'font-mono-tech text-[11px] text-red-600 space-y-0.5']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
