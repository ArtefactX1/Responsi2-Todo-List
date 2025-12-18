@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full font-black text-center uppercase py-3 px-4 bg-neo-main border-2 border-black shadow-neo'
            : 'block w-full font-black text-center uppercase py-3 px-4 bg-white border-2 border-black hover:bg-neo-main hover:shadow-neo transition-all';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
