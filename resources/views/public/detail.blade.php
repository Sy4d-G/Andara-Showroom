@extends('layouts.public')

@section('title', $motor->nama_motor.' '.$motor->tahun.' | '.($showroom->nama_showroom ?? 'Andara Motor'))
@section('body_class', 'pb-20 md:pb-0')

@section('content')
    @php
        $isSold = $motor->status === 'terjual';
        $waUrl = $motor->whatsappUrl($showroom);
        $mainPhoto = $motor->photoUrl();
        $fallbackUrl = $motor->standinPhotoUrl();
        $galleryPhotos = collect([
            ['url' => $mainPhoto, 'label' => $motor->nama_motor.' tampak utama'],
        ])->merge(
            $motor->photos->values()->map(fn ($photo, int $idx): array => [
                'url' => asset('storage/'.ltrim((string) $photo->foto_path, '/')),
                'label' => $photo->caption ?: ($motor->nama_motor.' foto '.($idx + 2)),
            ])
        )->values();
        $taxIsDead = str_contains(strtolower((string) $motor->pajak), 'mati');
        $shareUrl = route('catalog.show', $motor);
        $shareText = "{$motor->nama_motor} ({$motor->tahun}) - Rp ".number_format((int) $motor->harga_jual, 0, ',', '.').' di '.($showroom->nama_showroom ?? 'Andara Motor');
        $waShareUrl = 'https://wa.me/?text='.urlencode($shareText."\n".$shareUrl);
        $fbShareUrl = 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($shareUrl);
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-muted">
            <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-ink">Katalog</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-ink">{{ $motor->nama_motor }}</span>
        </nav>

        @if ($isSold)
            <div role="status" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-red-950">
                <p class="text-base font-extrabold tracking-tight text-red-800">UNIT INI SUDAH TERJUAL</p>
                <p class="mt-1 text-sm text-red-900">Unit {{ $motor->nama_motor }} sudah laku terjual. Lihat rekomendasi unit lain yang masih tersedia di bawah halaman ini.</p>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="group relative cursor-zoom-in overflow-hidden rounded-xl border border-line bg-surface">
                    <img
                        id="detail-main-photo"
                        src="{{ $mainPhoto }}"
                        alt="{{ $motor->nama_motor }} tahun {{ $motor->tahun }}"
                        width="960"
                        height="720"
                        fetchpriority="high"
                        decoding="async"
                        data-fallback="{{ $fallbackUrl }}"
                        data-lightbox-trigger
                        class="aspect-[4/3] w-full object-cover"
                    >
                    <span class="pointer-events-none absolute right-3 bottom-3 rounded bg-ink/80 px-2.5 py-1 text-xs font-semibold text-white">
                        Klik foto untuk perbesar
                    </span>
                </div>

                @if ($galleryPhotos->count() > 1)
                    <div class="mt-3 grid grid-cols-4 gap-2.5 sm:grid-cols-5">
                        @foreach ($galleryPhotos as $idx => $photo)
                            <button
                                type="button"
                                data-gallery-thumb="{{ $photo['url'] }}"
                                data-gallery-label="{{ $photo['label'] }}"
                                data-gallery-index="{{ $idx }}"
                                aria-label="Tampilkan {{ $photo['label'] }}"
                                aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="overflow-hidden rounded-md border {{ $idx === 0 ? 'border-brand ring-2 ring-brand/20' : 'border-line' }} bg-surface"
                            >
                                <img
                                    src="{{ $photo['url'] }}"
                                    alt="{{ $photo['label'] }}"
                                    width="160"
                                    height="120"
                                    loading="lazy"
                                    data-fallback="{{ $fallbackUrl }}"
                                    class="aspect-[4/3] w-full object-cover"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif

                <section aria-labelledby="catatan-unit-heading" class="mt-6 rounded-xl border border-line bg-white p-5 sm:p-6">
                    <h2 id="catatan-unit-heading" class="text-base font-bold text-ink">Kondisi &amp; Deskripsi Unit</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-ink">{{ $motor->kondisi }}</p>
                    @if ($motor->deskripsi)
                        <p class="mt-3 border-t border-line pt-3 text-sm leading-relaxed text-muted">{{ $motor->deskripsi }}</p>
                    @endif
                </section>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-xl border border-line bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            {{ $motor->nama_motor }}
                        </h1>
                        <x-status-badge :value="$motor->status" />
                    </div>

                    <div class="mt-4 border-y border-line py-4">
                        <p class="text-xs font-semibold text-muted">Harga Jual</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-ink tabular-nums">
                            Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                        </p>
                    </div>

                    @if (! $isSold)
                        <div class="mt-5">
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-wa w-full text-base">
                                Tanya via WhatsApp
                            </a>
                        </div>
                    @endif

                    <h2 class="mt-6 text-sm font-bold text-ink">Spesifikasi &amp; Kelengkapan</h2>
                    <dl class="mt-3 divide-y divide-line text-sm">
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Merk</dt>
                            <dd class="text-right font-semibold text-ink">{{ $motor->merk }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Tipe Motor</dt>
                            <dd class="text-right font-semibold text-ink">{{ $motor->tipe_motor }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Tahun</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ $motor->tahun }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Jarak Tempuh (Odometer)</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ number_format((int) $motor->jarak_tempuh, 0, ',', '.') }} km</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Kelengkapan Surat</dt>
                            <dd class="text-right font-semibold text-ink">{{ $motor->surat_surat }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Status Pajak</dt>
                            <dd class="text-right font-semibold {{ $taxIsDead ? 'text-brand' : 'text-ink' }}">{{ $motor->pajak }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-muted">Garansi</dt>
                            <dd class="text-right font-semibold text-ink">{{ $motor->garansi ?: 'Tidak ada garansi khusus' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 border-t border-line pt-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-muted">Bagikan Unit Ini</p>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                                WhatsApp
                            </a>
                            <a href="{{ $fbShareUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                                Facebook
                            </a>
                            <button type="button" data-copy-url="{{ $shareUrl }}" data-copy-feedback="copy-link-feedback" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                                Salin Link
                            </button>
                        </div>
                        <p id="copy-link-feedback" role="status" class="mt-2 text-xs font-semibold text-emerald-700" hidden>
                            Link unit berhasil disalin ke clipboard.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($relatedMotors->isNotEmpty())
            <section aria-labelledby="related-heading" class="mt-14 border-t border-line pt-10">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <h2 id="related-heading" class="text-xl font-extrabold tracking-tight text-ink">
                        {{ $isSold ? 'Rekomendasi Unit Lain yang Tersedia' : 'Unit Lain yang Mungkin Cocok' }}
                    </h2>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-brand hover:underline">Lihat Semua</a>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedMotors as $related)
                        <x-motor-card :motor="$related" :showroom="$showroom" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <dialog id="gallery-lightbox-dialog" aria-label="Pratinjau foto unit diperbesar" class="m-auto max-h-[92vh] w-[94vw] max-w-4xl overflow-hidden rounded-xl border border-white/15 bg-ink p-0 text-white backdrop:bg-black/80">
        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3">
            <p id="lightbox-caption" class="truncate text-xs font-semibold text-slate-200">{{ $motor->nama_motor }}</p>
            <div class="flex items-center gap-2">
                <span id="lightbox-counter" class="text-xs text-slate-400 tabular-nums">1 / {{ $galleryPhotos->count() }}</span>
                <button type="button" id="lightbox-close-btn" aria-label="Tutup tampilan perbesar" class="rounded border border-white/20 px-3 py-1 text-xs font-semibold text-white hover:bg-white/10">
                    Tutup
                </button>
            </div>
        </div>
        <div class="relative flex items-center justify-center bg-black p-2 sm:p-4">
            <button type="button" id="lightbox-prev-btn" aria-label="Foto sebelumnya" @if ($galleryPhotos->count() <= 1) hidden @endif class="absolute left-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink/80 text-white hover:bg-brand">
                &lsaquo;
            </button>
            <img id="lightbox-img" src="{{ $mainPhoto }}" alt="{{ $motor->nama_motor }}" class="max-h-[75vh] w-auto max-w-full rounded object-contain">
            <button type="button" id="lightbox-next-btn" aria-label="Foto berikutnya" @if ($galleryPhotos->count() <= 1) hidden @endif class="absolute right-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink/80 text-white hover:bg-brand">
                &rsaquo;
            </button>
        </div>
    </dialog>

    @if (! $isSold)
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white px-4 py-3 md:hidden">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-muted">Harga Jual</p>
                    <p class="text-base font-extrabold text-ink tabular-nums">Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}</p>
                </div>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-wa flex-1 text-sm">
                    Tanya via WhatsApp
                </a>
            </div>
        </div>
    @endif
@endsection
