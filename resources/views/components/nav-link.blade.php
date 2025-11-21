@props(['href', 'current' => false])

@php
    $classes = $current 
        ? ' bg-yellow-800/70 text-amber-100 ' 
        : ' text-yellow-800/70 bg-transparent hover:bg-yellow-800/50 hover:text-amber-100 ';
@endphp

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'rounded-md px-3 py-2 text-sm font-medium ' . $classes]) }}>
    {{ $slot }}
</a>
