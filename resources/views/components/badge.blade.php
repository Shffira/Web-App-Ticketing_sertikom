@props(['label', 'tone' => 'navy'])
@php
    $map = [
        'sun'  => 'bg-sun-soft text-yellow-900',
        'leaf' => 'bg-leaf-soft text-leaf',
        'red'  => 'bg-red-100 text-red-800',
        'navy' => 'bg-navy-soft text-navy',
    ];
@endphp
<span class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $map[$tone] ?? $map['navy'] }}">{{ $label }}</span>
