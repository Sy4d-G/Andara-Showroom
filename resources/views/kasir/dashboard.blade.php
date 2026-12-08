@extends('layouts.panel')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir Penjualan')

@section('header_actions')
    <a href="{{ route('kasir.transactions.create') }}" class="btn-primary text-sm">
        Catat Transaksi
    </a>
@endsection

@section('content')
    <section aria-labelledby="kasir-kpi-heading">
        <h2 id="kasir-kpi-heading" class="text-base font-bold text-ink">Ringkasan Operasional Hari Ini</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                label="Transaksi Hari Ini"
                :value="$todayTransactionsCount.' Transaksi'"
                hint="Penjualan tercatat hari ini"
                tone="emerald"
            />
            <x-stat-card
                label="Nilai Penjualan Hari Ini"
                :value="'Rp '.number_format($todaySalesTotal, 0, ',', '.')"
                hint="Total harga jual deal hari ini"
            />
            <x-stat-card
                label="Transaksi Bulan Ini"
                :value="$monthTransactionsCount.' Transaksi'"
                hint="Akumulasi bulan berjalan"
            />
            <x-stat-card
                label="Stok Siap Jual"
                :value="$readyUnitsCount.' Unit'"
                :hint="$bookingUnitsCount.' unit berstatus Booking (DP)'"
                tone="amber"
            />
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <section aria-labelledby="kasir-sellable-heading" class="rounded-lg border border-line bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 id="kasir-sellable-heading" class="text-base font-bold text-ink">Unit Siap Jual / Booking</h2>
                    <p class="text-xs text-muted">Pilih unit untuk segera diproses menjadi transaksi penjualan.</p>
                </div>
                <a href="{{ route('kasir.motors.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat semua stok</a>
            </div>

            <div tabindex="0" role="region" aria-labelledby="kasir-sellable-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Unit Motor</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Katalog</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($sellableMotors as $motor)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Unit Motor" class="px-5 py-3">
                                    <p class="font-semibold text-ink">{{ $motor->nama_motor }}</p>
                                    <p class="text-xs text-muted">{{ $motor->merk }} &middot; {{ $motor->tahun }}</p>
                                </th>
                                <td data-label="Harga Katalog" class="px-4 py-3 text-right font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Status" class="px-4 py-3">
                                    <x-status-badge :value="$motor->status" />
                                </td>
                                <td data-label="Aksi" class="px-5 py-3 text-right">
                                    <a href="{{ route('kasir.transactions.create', ['motor_id' => $motor->id]) }}" class="rounded border border-brand bg-brand px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                                        Proses Terjual
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-muted">Belum ada unit siap jual.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="kasir-recent-tx-heading" class="rounded-lg border border-line bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 id="kasir-recent-tx-heading" class="text-base font-bold text-ink">Transaksi Terakhir</h2>
                    <p class="text-xs text-muted">Klik kode transaksi untuk membuka nota pembeli.</p>
                </div>
                <a href="{{ route('kasir.transactions.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat semua</a>
            </div>

            <div tabindex="0" role="region" aria-labelledby="kasir-recent-tx-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Kode</th>
                            <th scope="col" class="px-4 py-3">Unit &amp; Pembeli</th>
                            <th scope="col" class="px-5 py-3 text-right">Harga Jual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentTransactions as $tx)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Kode" class="px-5 py-3 font-mono text-xs font-semibold text-ink">
                                    <a href="{{ route('kasir.transactions.show', $tx) }}" class="hover:text-brand hover:underline">
                                        {{ $tx->kode_transaksi }}
                                    </a>
                                    <span class="block font-sans font-normal text-muted">{{ $tx->tanggal_transaksi?->format('d M Y') }}</span>
                                </th>
                                <td data-label="Unit & Pembeli" class="px-4 py-3">
                                    <p class="font-semibold text-ink">{{ $tx->motor?->nama_motor ?? '-' }}</p>
                                    <p class="text-xs text-muted">{{ $tx->nama_pembeli }}</p>
                                </td>
                                <td data-label="Harga Jual" class="px-5 py-3 text-right font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((int) $tx->harga_jual, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-sm text-muted">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
