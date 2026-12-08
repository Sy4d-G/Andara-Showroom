@extends('layouts.public')

@section('title', 'Kontak & Lokasi | '.($showroom->nama_showroom ?? 'Andara Motor'))
@section('meta_description', 'Hubungi showroom motor bekas Andara Motor melalui WhatsApp, media sosial, atau kunjungi lokasi showroom kami melalui Google Maps.')

@section('content')
    @php
        $waDigits = $showroom->formattedWhatsapp();
        $waDisplay = str_starts_with($waDigits, '62') ? '+'.$waDigits : $waDigits;
        $socials = $showroom->socialLinks();
    @endphp

    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-wider text-brand">Hubungi Kami</p>
            <h1 class="mt-1.5 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Kontak &amp; Lokasi {{ $showroom->nama_showroom ?? 'Andara Motor' }}
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">
                Silakan hubungi kami lewat WhatsApp untuk menanyakan ketersediaan unit, jadwal cek motor, atau kunjungi showroom secara langsung pada jam operasional.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-5 lg:col-span-5">
                <div class="rounded-xl border border-line bg-white p-6">
                    <h2 class="text-base font-bold text-ink">Informasi Showroom</h2>

                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Alamat Showroom</dt>
                            <dd class="mt-1 leading-relaxed font-medium text-ink">
                                {{ $showroom->alamat }}
                            </dd>
                        </div>

                        <div class="border-t border-line pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Jam Operasional</dt>
                            <dd class="mt-1 font-medium text-ink">
                                {{ $showroom->jam_operasional }}
                            </dd>
                        </div>

                        <div class="border-t border-line pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">WhatsApp Showroom</dt>
                            <dd class="mt-1 font-bold text-ink tabular-nums">{{ $waDisplay }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ $showroom->generalWhatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-wa w-full text-sm">
                            Chat WhatsApp Showroom
                        </a>
                    </div>
                </div>

                @if ($socials !== [])
                    <div class="rounded-xl border border-line bg-white p-6">
                        <h2 class="text-base font-bold text-ink">Media Sosial Resmi</h2>
                        <p class="mt-1 text-xs text-muted">Ikuti update stok terbaru dan video cek unit kami.</p>
                        <div class="mt-4 flex flex-wrap gap-2.5">
                            @foreach ($socials as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-10 px-4 py-2 text-xs">
                                    {{ $social['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-xl border border-line bg-white">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-3.5">
                        <div>
                            <h2 class="text-sm font-bold text-ink">Peta Lokasi Showroom</h2>
                            <p class="text-xs text-muted">Klik peta untuk membuka petunjuk arah di Google Maps.</p>
                        </div>
                        <a href="{{ $showroom->externalMapsUrl() }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand hover:underline">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                    <div class="aspect-[16/11] w-full bg-surface">
                        <iframe
                            title="Peta Lokasi {{ $showroom->nama_showroom ?? 'Andara Motor' }}"
                            src="{{ $showroom->safeMapsEmbedUrl() }}"
                            loading="lazy"
                            sandbox="allow-scripts allow-same-origin"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-full w-full border-0"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
