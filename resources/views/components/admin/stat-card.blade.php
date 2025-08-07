@props([
    'count' => 0,
    'label' => '',
    'color' => 'blue',
    'href'  => null,
])

@php
    $palette = [
        'blue'   => ['bg' => 'bg-blue-50',   'border' => 'border-blue-200',   'text' => 'text-blue-600'],
        'green'  => ['bg' => 'bg-green-50',  'border' => 'border-green-200',  'text' => 'text-green-600'],
        'yellow' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'text' => 'text-yellow-600'],
        'indigo' => ['bg' => 'bg-indigo-50', 'border' => 'border-indigo-200', 'text' => 'text-indigo-600'],
        'red'    => ['bg' => 'bg-red-50',    'border' => 'border-red-200',    'text' => 'text-red-600'],
    ];
    $c   = $palette[$color] ?? $palette['blue'];
    $tag = $href ? 'a' : 'div';
    $classes = "{$c['bg']} {$c['border']} shadow-sm rounded-lg p-6 text-center
                hover:shadow-md hover:-translate-y-1 transition transform
                cursor-pointer select-none";
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    <div class="text-4xl font-bold {{ $c['text'] }}">{{ $count }}</div>
    <p class="text-gray-600 font-medium">{{ $label }}</p>
</{{ $tag }}>
