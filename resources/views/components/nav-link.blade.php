@props(['active'])

@php
$classes = ($active ?? false)
            // INI KELAS UNTUK LINK AKTIF
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-primary text-lg font-semibold leading-5 text-primary focus:outline-none focus:border-primary transition duration-150 ease-in-out'
            // INI KELAS UNTUK LINK TIDAK AKTIF
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-lg font-medium leading-5 text-text-secondary hover:text-text-primary hover:border-secondary focus:outline-none focus:text-text-primary focus:border-secondary transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
