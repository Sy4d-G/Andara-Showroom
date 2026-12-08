@extends('layouts.public')

@section('page_id', 'public-home')
@section('title', 'Andara Motor | Katalog Motor Bekas Siap Pakai')
@section('meta_description', 'Showroom motor bekas Andara Motor. Cek stok tersedia, detail surat, pajak, dan kilometer secara transparan.')

@section('content')
    {{-- 1. Responsive Hero Showroom Banner (Editorial Split on Mobile -> Full-Bleed on Desktop) --}}
    <section class="relative overflow-hidden bg-[#0c0e13] text-white">
        <div class="relative aspect-[16/9] w-full overflow-hidden lg:static lg:aspect-auto">
            <img
                src="{{ asset('images/motorcycles/showroom-andara-motor-hero.jpg') }}"
                alt="Tampak depan Showroom Andara Motor beserta deretan unit motor bekas"
                width="1024"
                height="575"
                fetchpriority="high"
                decoding="async"
                class="h-full w-full object-cover object-center lg:absolute lg:inset-0 lg:object-[center_38%]"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#0c0e13] via-[#0c0e13]/55 to-transparent lg:hidden"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 hidden bg-gradient-to-r from-[#0c0e13]/95 via-[#0c0e13]/78 to-[#0c0e13]/30 lg:block"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 hidden bg-gradient-to-t from-[#0c0e13]/92 via-[#0c0e13]/20 to-transparent lg:block"
            ></div>
        </div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col justify-between px-4 pb-7 pt-1 sm:px-6 sm:pb-9 sm:pt-3 lg:min-h-[calc(100svh-112px)] lg:max-h-[720px] lg:px-8 lg:pb-9 lg:pt-16">
            <div class="hero-enter -mt-2 space-y-3.5 sm:mt-0 sm:space-y-4 lg:my-auto lg:max-w-xl lg:py-8">
                <h1 class="text-[1.75rem] font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl">
                    Motor Bekas Pilihan.
                    <span class="mt-0.5 block text-red-500">Surat Lengkap &amp; Jelas.</span>
                </h1>

                <p class="max-w-md text-sm leading-relaxed text-slate-300 sm:text-base sm:text-slate-200">
                    Cek tahun, kilometer, pajak, dan kondisi mesin sebelum datang ke showroom.
                </p>

                <div class="grid grid-cols-1 gap-2.5 pt-1 sm:flex sm:flex-wrap sm:items-center sm:gap-3 sm:pt-2">
                    <a href="{{ route('catalog.index') }}" class="btn-primary w-full sm:w-auto">
                        Lihat Katalog Motor
                    </a>
                    <a
                        data-store-wa-link
                        href="https://wa.me/6282298213826"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-white/35 bg-white/[0.06] px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/15 sm:w-auto"
                    >
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-2.5 border-t border-white/15 pt-4 sm:gap-4 sm:pt-5 lg:mt-0 lg:grid-cols-4">
                <div class="flex items-start gap-2.5 rounded-lg border border-white/10 bg-white/[0.03] p-3 lg:gap-3 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M9 12.75 11.25 15 15 9.75" />
                        <path d="M12 3 4 7v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V7l-8-4Z" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white sm:text-sm">Surat Terverifikasi</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-300 sm:text-xs">Status BPKB, STNK &amp; faktur tercatat per unit.</p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 rounded-lg border border-white/10 bg-white/[0.03] p-3 lg:gap-3 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white sm:text-sm">Stok Real-Time</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-300 sm:text-xs">Unit terjual langsung hilang dari katalog aktif.</p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 rounded-lg border border-white/10 bg-white/[0.03] p-3 lg:gap-3 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-5.3 5.3a1.5 1.5 0 0 0 2.1 2.1l5.3-5.3a4 4 0 0 0 5.4-5.4l-2.3 2.3-2.1-2.1 2.3-2.3Z" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white sm:text-sm">Info Mesin Terbuka</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-300 sm:text-xs">Kondisi fisik, kilometer &amp; garansi dicantumkan jelas.</p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 rounded-lg border border-white/10 bg-white/[0.03] p-3 lg:gap-3 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 11.5a8.4 8.4 0 0 1-12.5 7.3L3 20l1.2-5.1A8.4 8.4 0 1 1 21 11.5Z" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white sm:text-sm">Chat Showroom</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-300 sm:text-xs">Tanya unit &amp; jadwal cek langsung lewat WhatsApp.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Featured & Latest Motors Grid --}}
    <section aria-labelledby="unit-pilihan-heading" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <h2 id="unit-pilihan-heading" class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Unit Pilihan <span class="text-brand">{{ $showroom->nama_showroom ?? 'Andara Motor' }}</span>
            </h2>
            <a href="{{ route('catalog.index') }}" class="text-sm font-bold text-brand hover:underline">
                Lihat Semua Motor
            </a>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($motors as $motor)
                <x-motor-card :motor="$motor" :showroom="$showroom" />
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface px-6 py-12 text-center">
                    <p class="text-lg font-bold text-ink">Belum ada unit tersedia saat ini</p>
                    <p class="mt-1 text-sm text-muted">Hubungi WhatsApp showroom kami untuk menanyakan unit yang baru masuk hari ini.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 3. Why Choose Andara Motor (clean horizontal strip matching reference) --}}
    <section aria-labelledby="kenapa-andara-heading" class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
        <h2 id="kenapa-andara-heading" class="text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
            Kenapa harus <span class="text-brand">{{ $showroom->nama_showroom ?? 'Andara Motor' }}</span>?
        </h2>

        <div class="mt-5 grid grid-cols-1 divide-y divide-line rounded-lg border border-line bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-5 lg:divide-x lg:divide-line">
            <div class="flex items-center gap-3.5 px-5 py-5">
                <svg class="h-8 w-8 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 12.75 11.25 15 15 9.75" />
                    <path d="M12 3 4 7v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V7l-8-4Z" />
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-ink">Dokumen Lengkap</p>
                    <p class="mt-0.5 text-xs text-muted">BPKB, STNK &amp; faktur terverifikasi</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-5">
                <svg class="h-8 w-8 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="17" rx="2" />
                    <path d="M8 2v4M16 2v4M3 10h18" />
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-ink">Pajak Transparan</p>
                    <p class="mt-0.5 text-xs text-muted">Status pajak ditulis apa adanya</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-5">
                <svg class="h-8 w-8 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-ink">Harga Jelas</p>
                    <p class="mt-0.5 text-xs text-muted">Tanpa biaya tersembunyi, siap nego</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-5">
                <svg class="h-8 w-8 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-5.3 5.3a1.5 1.5 0 0 0 2.1 2.1l5.3-5.3a4 4 0 0 0 5.4-5.4l-2.3 2.3-2.1-2.1 2.3-2.3Z" />
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-ink">Garansi Mesin</p>
                    <p class="mt-0.5 text-xs text-muted">Jaminan mesin sesuai keterangan unit</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-5 sm:col-span-2 lg:col-span-1">
                <svg class="h-8 w-8 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-ink">Cek Fisik di Lokasi</p>
                    <p class="mt-0.5 text-xs text-muted">Inspeksi &amp; test ride di showroom</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Featured Brand Logos Continuous Left-to-Right Marquee (#merek) --}}
    @php
        $brandLogos = [
            ['name' => 'Honda', 'file' => 'honda-seeklogo.png', 'w' => 2000, 'h' => 1605, 'imgClass' => 'max-h-11 max-w-[110px]'],
            ['name' => 'Yamaha', 'file' => 'yamaha-seeklogo.png', 'w' => 2000, 'h' => 425, 'imgClass' => 'max-h-8 max-w-[140px]'],
            ['name' => 'Suzuki', 'file' => 'suzuki-seeklogo.png', 'w' => 2000, 'h' => 384, 'imgClass' => 'max-h-8 max-w-[140px]'],
            ['name' => 'Kawasaki', 'file' => 'kawasaki-seeklogo.png', 'w' => 2000, 'h' => 212, 'imgClass' => 'max-h-6 max-w-[148px]'],
            ['name' => 'TVS', 'file' => 'tvs-seeklogo.png', 'w' => 2000, 'h' => 389, 'imgClass' => 'max-h-8 max-w-[136px]'],
        ];
    @endphp
    <section id="merek" aria-labelledby="merek-heading" class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 id="merek-heading" class="text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
                Merek Unggulan
            </h2>
            <button
                type="button"
                id="brand-marquee-toggle"
                aria-pressed="false"
                aria-label="Jeda animasi logo merek"
                class="inline-flex min-h-9 items-center rounded border border-line bg-white px-3 text-xs font-semibold text-muted hover:border-ink hover:text-ink"
            >
                Jeda
            </button>
        </div>

        <div id="brand-marquee" class="brand-marquee">
            <div class="brand-marquee__track">
                {{-- Group 1 (interactive & accessible) --}}
                <div class="brand-marquee__group">
                    @foreach ($brandLogos as $brand)
                        <a
                            href="{{ route('catalog.index', ['merk' => $brand['name']]) }}"
                            aria-label="Lihat katalog motor {{ $brand['name'] }}"
                            class="brand-logo-card"
                        >
                            <img
                                src="{{ asset('images/logo-merek/'.$brand['file']) }}"
                                alt="{{ $brand['name'] }}"
                                width="{{ $brand['w'] }}"
                                height="{{ $brand['h'] }}"
                                decoding="async"
                                class="{{ $brand['imgClass'] }} h-auto w-auto object-contain"
                            >
                        </a>
                    @endforeach
                </div>

                {{-- Group 2 (seamless loop filler) --}}
                <div class="brand-marquee__group" aria-hidden="true">
                    @foreach ($brandLogos as $brand)
                        <a
                            href="{{ route('catalog.index', ['merk' => $brand['name']]) }}"
                            tabindex="-1"
                            class="brand-logo-card"
                        >
                            <img
                                src="{{ asset('images/logo-merek/'.$brand['file']) }}"
                                alt=""
                                width="{{ $brand['w'] }}"
                                height="{{ $brand['h'] }}"
                                decoding="async"
                                class="{{ $brand['imgClass'] }} h-auto w-auto object-contain"
                            >
                        </a>
                    @endforeach
                </div>

                {{-- Group 3 & 4 (ensures zero gap on wide displays for smooth left-to-right loop) --}}
                <div class="brand-marquee__group" aria-hidden="true">
                    @foreach ($brandLogos as $brand)
                        <a
                            href="{{ route('catalog.index', ['merk' => $brand['name']]) }}"
                            tabindex="-1"
                            class="brand-logo-card"
                        >
                            <img
                                src="{{ asset('images/logo-merek/'.$brand['file']) }}"
                                alt=""
                                width="{{ $brand['w'] }}"
                                height="{{ $brand['h'] }}"
                                decoding="async"
                                class="{{ $brand['imgClass'] }} h-auto w-auto object-contain"
                            >
                        </a>
                    @endforeach
                </div>

                <div class="brand-marquee__group" aria-hidden="true">
                    @foreach ($brandLogos as $brand)
                        <a
                            href="{{ route('catalog.index', ['merk' => $brand['name']]) }}"
                            tabindex="-1"
                            class="brand-logo-card"
                        >
                            <img
                                src="{{ asset('images/logo-merek/'.$brand['file']) }}"
                                alt=""
                                width="{{ $brand['w'] }}"
                                height="{{ $brand['h'] }}"
                                decoding="async"
                                class="{{ $brand['imgClass'] }} h-auto w-auto object-contain"
                            >
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
