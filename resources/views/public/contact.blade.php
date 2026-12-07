@extends('layouts.public')

@section('page_id', 'public-contact')
@section('title', 'Kontak & Lokasi | Andara Motor')
@section('meta_description', 'Hubungi showroom motor bekas Andara Motor melalui WhatsApp, media sosial, atau kunjungi lokasi showroom kami melalui Google Maps.')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-wider text-brand">Hubungi Kami</p>
            <h1 class="mt-1.5 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Kontak &amp; Lokasi <span data-store-name>Andara Motor</span>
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
                            <dd data-store-address class="mt-1 leading-relaxed font-medium text-ink">
                                Andara Motor, RT 01/RW 04, Desa Pancawati, Kecamatan Klari, Kabupaten Karawang, Jawa Barat 41371 (seberang pintu masuk Puri Kosambi)
                            </dd>
                        </div>

                        <div class="border-t border-line pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Jam Operasional</dt>
                            <dd data-store-hours class="mt-1 font-medium text-ink">
                                Buka Setiap Hari: 08:00-18:00 WIB, Kecuali Hari Libur Nasional
                            </dd>
                        </div>

                        <div class="border-t border-line pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">WhatsApp Showroom</dt>
                            <dd id="contact-wa-number" class="mt-1 font-bold text-ink tabular-nums">+62 822-9821-3826</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a data-store-wa-link href="https://wa.me/6282298213826" target="_blank" rel="noopener noreferrer" class="btn-wa w-full text-sm">
                            Chat WhatsApp Showroom
                        </a>
                    </div>
                </div>

                <div id="contact-socials-card" hidden class="rounded-xl border border-line bg-white p-6">
                    <h2 class="text-base font-bold text-ink">Media Sosial Resmi</h2>
                    <p class="mt-1 text-xs text-muted">Ikuti update stok terbaru dan video cek unit kami.</p>
                    <div id="contact-socials-list" class="mt-4 flex flex-wrap gap-2.5"></div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-xl border border-line bg-white">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-3.5">
                        <div>
                            <h2 class="text-sm font-bold text-ink">Peta Lokasi Showroom</h2>
                            <p class="text-xs text-muted">Klik peta untuk membuka petunjuk arah di Google Maps.</p>
                        </div>
                        <a id="contact-maps-external" href="https://maps.google.com/?q=Andara+Motor+Pancawati+Klari+Karawang" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand hover:underline">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                    <div class="aspect-[16/11] w-full bg-surface">
                        <iframe
                            id="contact-maps-iframe"
                            title="Peta Lokasi Andara Motor"
                            src="https://maps.google.com/maps?q=Desa+Pancawati,+Kecamatan+Klari,+Kabupaten+Karawang,+Jawa+Barat+41371&t=&z=15&ie=UTF8&iwloc=&output=embed"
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