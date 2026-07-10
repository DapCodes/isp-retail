@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-2 border-[var(--ink)] rounded-none text-sm px-3 py-2 focus:outline-none focus:ring-0 focus:border-[var(--signal)] disabled:bg-gray-100 disabled:opacity-70']) !!}>
