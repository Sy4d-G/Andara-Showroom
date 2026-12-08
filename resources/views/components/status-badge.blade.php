@props([
    'type' => 'status',
    'value',
])

@php
    $normalized = strtolower(trim((string) $value));

    [$label, $classes] = match ($type) {
        'role' => match ($normalized) {
            'admin' => ['Administrator', 'bg-indigo-50 text-indigo-800 border-indigo-200'],
            'kasir' => ['Kasir Penjualan', 'bg-amber-50 text-amber-900 border-amber-200'],
            'owner' => ['Owner Showroom', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            default => [ucfirst($normalized), 'bg-slate-100 text-slate-800 border-slate-200'],
        },
        'active' => $normalized === '1' || $normalized === 'true' || $normalized === 'aktif'
            ? ['Aktif', 'bg-emerald-50 text-emerald-800 border-emerald-200']
            : ['Nonaktif', 'bg-red-50 text-red-800 border-red-200'],
        'payment' => match (true) {
            str_contains($normalized, 'cash') || str_contains($normalized, 'tunai') => [$value, 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            str_contains($normalized, 'transfer') => [$value, 'bg-blue-50 text-blue-800 border-blue-200'],
            str_contains($normalized, 'kredit') => [$value, 'bg-amber-50 text-amber-900 border-amber-200'],
            default => [$value ?: 'Cash', 'bg-slate-100 text-slate-800 border-slate-200'],
        },
        default => match ($normalized) {
            'tersedia' => ['Tersedia', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            'booking' => ['Dipesan', 'bg-amber-50 text-amber-900 border-amber-200'],
            'terjual' => ['Terjual', 'bg-red-50 text-red-800 border-red-200'],
            default => [ucfirst((string) $value), 'bg-slate-100 text-slate-800 border-slate-200'],
        },
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-semibold tracking-tight {$classes}"]) }}>
    {{ $label }}
</span>
