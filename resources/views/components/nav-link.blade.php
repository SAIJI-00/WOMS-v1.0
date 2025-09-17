@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-x-3.5 py-2 px-2.5 bg-nav-hovered text-base text-white rounded-lg transition duration-150 ease-in-out'
            : 'flex items-center gap-x-3.5 py-2 px-2.5 bg-nav-normal text-base text-white rounded-lg hover:bg-nav-hovered transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
