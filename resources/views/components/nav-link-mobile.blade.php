{{-- block rounded-md bg-yellow-800/70 px-3 py-2 text-base font-medium text-amber-100 --}}
{{-- block rounded-md px-3 py-2 text-base font-medium text-yellow-800/70 hover:bg-yellow-800/50 hover:text-amber-100 --}}

@props(['href', 'current' => false])

@php
    $classes = $current 
        ? ' bg-yellow-800/70 text-amber-100 ' 
        : ' text-yellow-800/70 hover:bg-yellow-800/50 hover:text-amber-100 ';
@endphp

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'block rounded-md px-3 py-2 text-base font-medium ' . $classes]) }}>
    {{ $slot }}
</a>
