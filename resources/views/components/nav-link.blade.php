@props(['active'])

@php
$classes = $active
    ? 'text-[#8B5E3C] font-semibold border-b-2 border-[#8B5E3C]'
    : 'text-gray-600 hover:text-[#8B5E3C]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>