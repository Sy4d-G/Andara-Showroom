@extends('layouts.panel')

@section('title', 'Dashboard Owner')
@section('page_title', 'Dashboard Finansial Owner')

@section('header_actions')
    <a href="{{ route('owner.reports.index') }}" class="btn-primary text-sm">
        Buka Laporan Keuangan
    </a>
@endsection

@section('content')
    <section aria-labelledby="owner-kpi-heading">
        <h2 id="owner-kpi-heading" class="text-base font-bold text-ink">Ringkasan Kinerja Keuangan Showroom</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                label="Total Keuntungan Bersih"
                :value="'Rp '.number_format((int) $recap['total_keuntungan'], 0, ',', '.')"
                :hint="'Laba bulan ini: Rp '.number_format($monthProfit, 0, ',', '.')"
                tone="emerald"
            />
            <x-stat-card
                label="Total Omset Penjualan"
                :value="'Rp '.number_format((int) $recap['total_omset'], 0, ',', '.')"
                :hint="$recap['total_unit'].' unit terjual (Modal Rp '.number_format((int) $recap['total_modal'], 0, ',', '.').')'"
            />
            <x-stat-card
                label="Nilai Modal Stok Aktif"
                :value="'Rp '.number_format($activeCapitalValue, 0, ',', '.')"
                :hint="$activeStockCount.' unit tersedia/booking (Est. jual Rp '.number_format($activeSellingValue, 0, ',', '.').')'"
                tone="amber"
            />
            <x-stat-card
                label="Rata-rata Laba / Unit"
                :value="'Rp '.number_format((int) $recap['rata_rata_keuntungan'], 0, ',', '.')"
                hint="Margin bersih per penjualan"
            />
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <section aria-labelledby="owner-monthly-chart-heading" class="rounded-lg border border-line bg-white lg:col-span-5">
            <div class="border-b border-line px-5 py-4">
                <h2 id="owner-monthly-chart-heading" class="text-base font-bold text-ink">Tren Laba Tahun {{ date('Y') }}</h2>
                <p class="text-xs text-muted">Proporsi keuntungan bersih bulanan showroom.</p>
            </div>

            @if ($recap['monthly_breakdown']->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-muted">Belum ada transaksi penjualan pada tahun {{ date('Y') }}.</div>
            @else
                <div class="divide-y divide-line px-5 py-2">
                    @foreach ($recap['monthly_breakdown'] as $row)
                        @php
                            $pct = min(100, (int) round((abs((int) $row['total_keuntungan']) / $maxMonthlyProfit) * 100));
                            $isLoss = (int) $row['total_keuntungan'] < 0;
                        @endphp
                        <div class="py-3">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-ink">{{ $row['nama_bulan'] }} ({{ $row['total_unit'] }} unit)</span>
                                <span class="font-bold tabular-nums {{ $isLoss ? 'text-brand' : 'text-emerald-700' }}">
                                    Rp {{ number_format((int) $row['total_keuntungan'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-surface">
                                <div class="h-full rounded-full {{ $isLoss ? 'bg-brand' : 'bg-emerald-600' }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="owner-recent-tx-heading" class="rounded-lg border border-line bg-white lg:col-span-7">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 id="owner-recent-tx-heading" class="text-base font-bold text-ink">Transaksi &amp; Margin Terbaru</h2>
                    <p class="text-xs text-muted">Pemantauan modal dan keuntungan tiap unit yang keluar.</p>
                </div>
                <a href="{{ route('owner.transactions.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat semua</a>
            </div>

            <div tabindex="0" role="region" aria-labelledby="owner-recent-tx-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Kode &amp; Unit</th>
                            <th scope="col" class="px-4 py-3 text-right">Modal</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-5 py-3 text-right">Laba Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentTransactions as $tx)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Kode & Unit" class="px-5 py-3">
                                    <a href="{{ route('owner.transactions.show', $tx) }}" class="font-mono text-xs font-semibold text-ink hover:text-brand hover:underline">
                                        {{ $tx->kode_transaksi }}
                                    </a>
                                    <p class="text-xs font-medium text-muted">{{ $tx->motor?->nama_motor ?? '-' }}</p>
                                </th>
                                <td data-label="Modal" class="px-4 py-3 text-right text-muted tabular-nums">
                                    Rp {{ number_format((int) $tx->harga_beli, 0, ',', '.') }}
                                </td>
                                <td data-label="Harga Jual" class="px-4 py-3 text-right font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((int) $tx->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Laba Bersih" class="px-5 py-3 text-right font-bold tabular-nums {{ (int) $tx->keuntungan < 0 ? 'text-brand' : 'text-emerald-700' }}">
                                    Rp {{ number_format((int) $tx->keuntungan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-muted">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
