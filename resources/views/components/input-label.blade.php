@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono-tech text-[11px] uppercase tracking-wide text-gray-500 mb-1']) }}>
    {{ $value ?? $slot }}
</label>
