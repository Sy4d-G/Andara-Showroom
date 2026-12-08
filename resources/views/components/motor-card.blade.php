@props([
    'motor',
    'showroom' => null,
])

@php
    $setting = $showroom ?? \App\Models\ShowroomSetting::current();
    $photoUrl = $motor->photoUrl();
    $fallbackUrl = $motor->standinPhotoUrl();
    $waUrl = $motor->whatsappUrl($setting);
    $detailUrl = route('catalog.show', $motor);

    $statusText = match ($motor->status) {
        'booking' => ['label' => 'Dipesan', 'class' => 'text-amber-800'],
        'terjual' => ['label' => 'Terjual', 'class' => 'text-red-700'],
        default => ['label' => 'Tersedia', 'class' => 'text-emerald-700'],
    };
@endphp

<article class="unit-card flex h-full flex-col overflow-hidden rounded-lg border border-line bg-white">
    <a href="{{ $detailUrl }}" class="block aspect-[4/3] w-full overflow-hidden bg-surface">
        <img
            src="{{ $photoUrl }}"
            alt="{{ $motor->nama_motor }} tahun {{ $motor->tahun }}"
            width="640"
            height="480"
            loading="lazy"
            decoding="async"
            data-fallback="{{ $fallbackUrl }}"
            class="unit-photo h-full w-full object-cover"
        >
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="mb-1 flex items-center justify-between gap-2 text-xs font-medium text-muted">
            <span>{{ $motor->merk }}</span>
            <span>{{ $motor->tipe_motor }}</span>
        </div>

        <h3 class="text-base font-bold leading-snug text-ink">
            <a href="{{ $detailUrl }}" class="hover:text-brand">
                {{ $motor->nama_motor }}
            </a>
        </h3>

        <p class="mt-1.5 mb-3 text-sm text-muted tabular-nums">
            {{ $motor->tahun }} &middot; {{ number_format((int) $motor->jarak_tempuh, 0, ',', '.') }} km
        </p>

        <div class="mt-auto flex flex-wrap items-baseline justify-between gap-2 border-t border-line pt-3">
            <p class="text-lg font-extrabold tracking-tight text-ink tabular-nums">
                Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
            </p>
            <span class="text-xs font-semibold tracking-tight {{ $statusText['class'] }}">
                {{ $statusText['label'] }}
            </span>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2 pt-1">
            <a href="{{ $detailUrl }}" class="btn-secondary px-3 text-sm">
                Lihat Detail
            </a>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary px-3 text-sm">
                Tanya WA
            </a>
        </div>
    </div>
</article>
