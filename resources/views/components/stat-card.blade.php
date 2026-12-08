@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'neutral',
])

@php
    $cardClasses = match ($tone) {
        'emerald' => 'border-emerald-200 bg-emerald-50/70',
        'amber' => 'border-amber-200 bg-amber-50/70',
        'red' => 'border-red-200 bg-red-50/70',
        default => 'border-line bg-white',
    };

    $labelClasses = match ($tone) {
        'emerald' => 'text-emerald-900',
        'amber' => 'text-amber-900',
        'red' => 'text-red-900',
        default => 'text-muted',
    };

    $valueClasses = match ($tone) {
        'emerald' => 'text-emerald-800',
        'amber' => 'text-amber-900',
        'red' => 'text-brand',
        default => 'text-ink',
    };

    $hintClasses = match ($tone) {
        'emerald' => 'text-emerald-800',
        'amber' => 'text-amber-800',
        'red' => 'text-red-800',
        default => 'text-muted',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-lg border p-5 {$cardClasses}"]) }}>
    <p class="text-xs font-semibold {{ $labelClasses }}">{{ $label }}</p>
    <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums {{ $valueClasses }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs {{ $hintClasses }}">{{ $hint }}</p>
    @endif
</div>
