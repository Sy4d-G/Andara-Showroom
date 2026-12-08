@extends('layouts.panel')

@section('title', 'Pengaturan Toko')
@section('page_title', 'Pengaturan Showroom')

@section('header_actions')
    <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary text-sm">
        Lihat Halaman Kontak
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-8">
        @csrf
        @method('PUT')

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">1. Identitas &amp; Operasional Showroom</legend>
            <p class="mt-1 text-xs text-muted">Informasi ini tampil di header, footer, halaman Tentang Kami, halaman Kontak, dan kop nota penjualan.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="setting-nama" class="block text-sm font-semibold text-ink">
                        Nama Showroom <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="setting-nama"
                        name="nama_showroom"
                        type="text"
                        value="{{ old('nama_showroom', $setting->nama_showroom) }}"
                        required
                        maxlength="255"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="setting-tagline" class="block text-sm font-semibold text-ink">Tagline Showroom</label>
                    <input
                        id="setting-tagline"
                        name="tagline"
                        type="text"
                        value="{{ old('tagline', $setting->tagline) }}"
                        maxlength="255"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="setting-alamat" class="block text-sm font-semibold text-ink">Alamat Lengkap Showroom</label>
                    <textarea
                        id="setting-alamat"
                        name="alamat"
                        rows="2"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >{{ old('alamat', $setting->alamat) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="setting-jam" class="block text-sm font-semibold text-ink">Jam Operasional</label>
                    <input
                        id="setting-jam"
                        name="jam_operasional"
                        type="text"
                        value="{{ old('jam_operasional', $setting->jam_operasional) }}"
                        maxlength="150"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>
            </div>
        </fieldset>

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">2. WhatsApp &amp; Template Pesan Otomatis</legend>
            <p class="mt-1 text-xs text-muted">Nomor tujuan dan format teks otomatis ketika calon pembeli menekan tombol "Tanya via WhatsApp".</p>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="setting-wa" class="block text-sm font-semibold text-ink">
                        Nomor WhatsApp Showroom <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="setting-wa"
                        name="no_whatsapp"
                        type="tel"
                        value="{{ old('no_whatsapp', $setting->no_whatsapp) }}"
                        required
                        maxlength="50"
                        class="mt-1.5 w-full max-w-md rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink tabular-nums focus:border-brand"
                    >
                    <p class="mt-1 text-xs text-muted">Gunakan awalan kode negara tanpa tanda + atau spasi (contoh: 6282298213826).</p>
                </div>

                <div>
                    <label for="setting-template" class="block text-sm font-semibold text-ink">Template Pesan WhatsApp Unit</label>
                    <textarea
                        id="setting-template"
                        name="template_pesan_wa"
                        rows="3"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >{{ old('template_pesan_wa', $setting->template_pesan_wa) }}</textarea>
                    <p class="mt-1 text-xs text-muted">
                        Variabel yang didukung: <code class="rounded bg-surface px-1 py-0.5 font-mono text-ink">:nama</code>,
                        <code class="rounded bg-surface px-1 py-0.5 font-mono text-ink">:tahun</code>, dan
                        <code class="rounded bg-surface px-1 py-0.5 font-mono text-ink">:harga</code>.
                    </p>
                </div>

                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-xs font-bold text-emerald-900">Pratinjau Pesan WhatsApp</p>
                    <p id="setting-wa-preview" class="mt-1 text-sm leading-relaxed text-emerald-950">-</p>
                </div>
            </div>
        </fieldset>

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">3. Lokasi Google Maps &amp; Media Sosial</legend>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="setting-maps" class="block text-sm font-semibold text-ink">URL Embed Google Maps</label>
                    <input
                        id="setting-maps"
                        name="maps_embed_url"
                        type="url"
                        value="{{ old('maps_embed_url', $setting->maps_embed_url) }}"
                        maxlength="1000"
                        placeholder="https://www.google.com/maps/embed?pb=..."
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="setting-ig" class="block text-sm font-semibold text-ink">Instagram URL (Opsional)</label>
                    <input
                        id="setting-ig"
                        name="instagram_url"
                        type="url"
                        value="{{ old('instagram_url', $setting->instagram_url) }}"
                        maxlength="255"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="setting-fb" class="block text-sm font-semibold text-ink">Facebook URL (Opsional)</label>
                    <input
                        id="setting-fb"
                        name="facebook_url"
                        type="url"
                        value="{{ old('facebook_url', $setting->facebook_url) }}"
                        maxlength="255"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="setting-tiktok" class="block text-sm font-semibold text-ink">TikTok URL (Opsional)</label>
                    <input
                        id="setting-tiktok"
                        name="tiktok_url"
                        type="url"
                        value="{{ old('tiktok_url', $setting->tiktok_url) }}"
                        maxlength="255"
                        class="mt-1.5 w-full max-w-md rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-brand"
                    >
                </div>
            </div>
        </fieldset>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary text-sm">
                Simpan Pengaturan Showroom
            </button>
        </div>
    </form>
@endsection
