@extends('layouts.panel')

@section('title', 'Catat Transaksi Penjualan')
@section('page_title', 'Catat Transaksi Penjualan')

@section('header_actions')
    <a href="{{ route('kasir.transactions.index') }}" class="btn-secondary text-sm">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    @php
        $chosenMotorId = old('motor_id', $selectedMotorId);
    @endphp

    <form method="POST" action="{{ route('kasir.transactions.store') }}" class="space-y-8">
        @csrf

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">1. Pilih Unit Motor yang Terjual</legend>
            <p class="mt-1 text-xs text-muted">Hanya unit berstatus Tersedia atau Booking (DP) yang dapat dipilih. Setelah disimpan, status unit otomatis berubah menjadi Terjual.</p>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="tx-motor-id" class="block text-sm font-semibold text-ink">
                        Unit Motor <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="tx-motor-id"
                        name="motor_id"
                        required
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                        @if ($sellableMotors->isEmpty())
                            <option value="">Tidak ada unit tersedia atau booking saat ini</option>
                        @else
                            <option value="">-- Pilih unit motor --</option>
                            @foreach ($sellableMotors as $motor)
                                <option
                                    value="{{ $motor->id }}"
                                    data-merk="{{ $motor->merk }} / {{ $motor->tipe_motor }}"
                                    data-tahun="{{ $motor->tahun }}"
                                    data-status="{{ $motor->status === 'booking' ? 'Booking / DP' : 'Tersedia' }}"
                                    data-harga-jual="{{ $motor->harga_jual }}"
                                    @selected((string) $chosenMotorId === (string) $motor->id)
                                >
                                    {{ $motor->nama_motor }} ({{ $motor->tahun }}) &mdash; {{ $motor->status === 'booking' ? 'Booking/DP' : 'Tersedia' }} &mdash; Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div id="tx-motor-preview" hidden class="rounded-lg border border-line bg-surface p-4">
                    <div class="grid gap-3 text-sm sm:grid-cols-3">
                        <div>
                            <p class="text-xs font-medium text-muted">Merk / Tipe</p>
                            <p id="tx-preview-merk" class="mt-0.5 font-semibold text-ink">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-muted">Tahun &amp; Status</p>
                            <p id="tx-preview-status" class="mt-0.5 font-semibold text-ink">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-muted">Harga Katalog</p>
                            <p id="tx-preview-jual" class="mt-0.5 font-bold text-ink tabular-nums">-</p>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">2. Rincian Harga Deal &amp; Pembayaran</legend>
            <p class="mt-1 text-xs text-muted">Masukkan tanggal transaksi, metode pembayaran, dan harga jual final yang disepakati dengan pembeli.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="tx-tanggal" class="block text-sm font-semibold text-ink">
                        Tanggal Transaksi <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="tx-tanggal"
                        name="tanggal_transaksi"
                        type="date"
                        value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                        max="{{ date('Y-m-d') }}"
                        required
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink tabular-nums focus:border-brand"
                    >
                </div>

                <div>
                    <label for="tx-metode" class="block text-sm font-semibold text-ink">
                        Metode Pembayaran <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    @php
                        $selectedMethod = old('metode_pembayaran', 'Cash');
                    @endphp
                    <select
                        id="tx-metode"
                        name="metode_pembayaran"
                        required
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                        <option value="Cash" @selected($selectedMethod === 'Cash')>Cash (Tunai)</option>
                        <option value="Transfer Bank" @selected($selectedMethod === 'Transfer Bank')>Transfer Bank</option>
                        <option value="Kredit" @selected($selectedMethod === 'Kredit')>Kredit / Leasing</option>
                    </select>
                </div>

                <div>
                    <label for="tx-harga-jual" class="block text-sm font-semibold text-ink">
                        Harga Jual Deal (Rp) <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="tx-harga-jual"
                        name="harga_jual"
                        type="number"
                        inputmode="numeric"
                        min="0"
                        step="50000"
                        value="{{ old('harga_jual') }}"
                        required
                        placeholder="22000000"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 font-semibold text-ink tabular-nums focus:border-brand"
                    >
                </div>
            </div>
        </fieldset>

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">3. Data Pembeli &amp; Catatan</legend>
            <p class="mt-1 text-xs text-muted">Data pembeli dicatat sebagai arsip showroom dan tercantum pada nota penjualan.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tx-nama-pembeli" class="block text-sm font-semibold text-ink">
                        Nama Lengkap Pembeli <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="tx-nama-pembeli"
                        name="nama_pembeli"
                        type="text"
                        value="{{ old('nama_pembeli') }}"
                        required
                        maxlength="255"
                        placeholder="Contoh: Dimas Prasetyo"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="tx-telepon-pembeli" class="block text-sm font-semibold text-ink">
                        No. Telepon / WhatsApp <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="tx-telepon-pembeli"
                        name="no_telepon_pembeli"
                        type="tel"
                        value="{{ old('no_telepon_pembeli') }}"
                        required
                        maxlength="50"
                        placeholder="Contoh: 081288776655"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink tabular-nums focus:border-brand"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="tx-alamat-pembeli" class="block text-sm font-semibold text-ink">Alamat Pembeli (Opsional)</label>
                    <textarea
                        id="tx-alamat-pembeli"
                        name="alamat_pembeli"
                        rows="2"
                        placeholder="Contoh: Jl. Margonda Raya No. 45, Depok"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >{{ old('alamat_pembeli') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="tx-catatan" class="block text-sm font-semibold text-ink">Catatan Transaksi (Opsional)</label>
                    <textarea
                        id="tx-catatan"
                        name="catatan"
                        rows="2"
                        placeholder="Contoh: Transfer lunas BCA, bonus helm standar, surat diserahkan lengkap."
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >{{ old('catatan') }}</textarea>
                </div>
            </div>
        </fieldset>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" @if ($sellableMotors->isEmpty()) disabled @endif class="btn-primary text-sm">
                Simpan Transaksi &amp; Tandai Terjual
            </button>
            <a href="{{ route('kasir.transactions.index') }}" class="btn-secondary text-sm">Batal</a>
        </div>
    </form>
@endsection
