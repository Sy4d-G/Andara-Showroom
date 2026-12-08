@extends('layouts.public')

@section('page_id', 'public-about')
@section('title', 'Tentang Kami | Andara Motor')
@section('meta_description', 'Mengenal Andara Motor, showroom motor bekas berkualitas dengan pengecekan unit, kelengkapan surat, pajak, dan kilometer transparan.')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand">Tentang Showroom</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                        Jual Beli Motor Bekas Transparan di {{ $showroom->nama_showroom ?? 'Andara Motor' }}
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-muted">
                        {{ $showroom->tagline ?: 'Kami menghadirkan katalog motor bekas yang selalu diperbarui secara real-time. Setiap unit dilengkapi informasi surat-surat, masa berlaku pajak, jarak tempuh, dan kondisi mesin secara jujur sebelum Anda datang langsung ke showroom.' }}
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index') }}" class="btn-primary text-sm">Lihat Katalog Unit</a>
                        <a href="{{ route('contact') }}" class="btn-secondary text-sm">Lokasi &amp; Kontak</a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-xl border border-line bg-white">
                        <img
                            src="{{ asset('images/motorcycles/showroom-andara-motor-hero.jpg') }}"
                            alt="Tampak depan Showroom Andara Motor beserta deretan unit motor bekas"
                            width="1024"
                            height="575"
                            class="aspect-[16/9] w-full object-cover object-center"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="about-stats-heading" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h2 id="about-stats-heading" class="sr-only">Keunggulan dan Statistik Andara Motor</h2>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-line bg-white p-5">
                <p class="text-xs font-semibold text-muted">Stok Aktif Saat Ini</p>
                <p class="mt-2 text-3xl font-extrabold text-ink tabular-nums">{{ $availableCount }} Unit</p>
                <p class="mt-1 text-xs text-emerald-700">Siap cek fisik &amp; test ride</p>
            </div>
            <div class="rounded-lg border border-line bg-white p-5">
                <p class="text-xs font-semibold text-muted">Transparansi Dokumen</p>
                <p class="mt-2 text-xl font-extrabold text-ink">BPKB &amp; STNK Jelas</p>
                <p class="mt-1 text-xs text-muted">Status pajak hidup/mati dicantumkan apa adanya</p>
            </div>
            <div class="rounded-lg border border-line bg-white p-5">
                <p class="text-xs font-semibold text-muted">Inspeksi Unit</p>
                <p class="mt-2 text-xl font-extrabold text-ink">Cek Mesin &amp; Bodi</p>
                <p class="mt-1 text-xs text-muted">Odometer, kondisi fisik, dan riwayat servis tercatat</p>
            </div>
            <div class="rounded-lg border border-line bg-white p-5">
                <p class="text-xs font-semibold text-muted">Layanan Cepat</p>
                <p class="mt-2 text-xl font-extrabold text-ink">Respon WhatsApp</p>
                <p class="mt-1 text-xs text-muted">Tanya stok dan negosiasi langsung dengan pemilik</p>
            </div>
        </div>
    </section>

    <section aria-labelledby="about-process-heading" class="border-t border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h2 id="about-process-heading" class="text-2xl font-extrabold tracking-tight text-ink">
                Kenapa Memilih <span data-store-name>Andara Motor</span>?
            </h2>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                <article class="rounded-lg border border-line bg-white p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-brand text-sm font-extrabold text-white">1</span>
                    <h3 class="mt-4 text-base font-bold text-ink">Katalog Real-Time, Anti Unit Terjual</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Setiap kali transaksi dicatat, status motor otomatis berubah menjadi terjual sehingga calon pembeli tidak membuang waktu menanyakan unit yang sudah laku.
                    </p>
                </article>

                <article class="rounded-lg border border-line bg-white p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-brand text-sm font-extrabold text-white">2</span>
                    <h3 class="mt-4 text-base font-bold text-ink">Informasi Spesifikasi Terstandar</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Harga, tahun pembuatan, jarak tempuh, kelengkapan surat, pajak, dan garansi showroom disajikan lengkap di setiap halaman detail unit.
                    </p>
                </article>

                <article class="rounded-lg border border-line bg-white p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-brand text-sm font-extrabold text-white">3</span>
                    <h3 class="mt-4 text-base font-bold text-ink">Cek Langsung &amp; Garansi Showroom</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Anda dapat datang langsung ke lokasi showroom kami untuk mengecek kondisi unit dan surat-surat sebelum memutuskan pembelian.
                    </p>
                </article>
            </div>

            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-ink px-6 py-7 text-white sm:px-8">
                <div>
                    <h3 class="text-lg font-extrabold">Ingin cek unit langsung ke showroom?</h3>
                    <p class="mt-1 text-sm text-slate-300" data-store-address>Andara Motor, RT 01/RW 04, Desa Pancawati, Kecamatan Klari, Kabupaten Karawang, Jawa Barat 41371</p>
                </div>
                <a data-store-wa-link href="https://wa.me/6282298213826" target="_blank" rel="noopener noreferrer" class="btn-wa text-sm">
                    Chat WhatsApp Sekarang
                </a>
            </div>
        </div>
    </section>
@endsection