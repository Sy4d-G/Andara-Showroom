@extends('layouts.panel')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan & Rekap Keuangan')

@section('header_actions')
    <button type="button" data-print-page class="btn-dark text-sm">
        Cetak / Simpan PDF
    </button>
@endsection

@section('content')
    @php
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $exportQuery = collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->all();
    @endphp

    <header class="mb-6 hidden border-b-2 border-ink pb-4 print:block">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-ink">{{ strtoupper($showroom->nama_showroom ?? 'ANDARA MOTOR') }}</h1>
                <p class="mt-0.5 text-xs text-muted">{{ $showroom->alamat }}</p>
                <p class="text-xs text-muted">WhatsApp: {{ $showroom->formattedWhatsapp() }}</p>
            </div>
            <div class="text-right">
                <p class="text-base font-extrabold uppercase tracking-tight text-ink">Laporan Rekap Penjualan</p>
                <p class="mt-0.5 text-xs font-semibold text-muted">Periode: {{ $periodLabel }}</p>
                <p class="text-xs text-muted">Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
            </div>
        </div>
    </header>

    <section aria-label="Filter dan ekspor laporan keuangan" class="mb-6 rounded-lg border border-line bg-white p-4 sm:p-5 print:hidden">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-muted">Preset Cepat:</span>
                <a href="{{ route('owner.reports.index', ['tanggal_mulai' => $monthStart, 'tanggal_selesai' => $monthEnd]) }}" class="rounded border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-ink hover:border-ink">
                    Bulan Ini
                </a>
                <a href="{{ route('owner.reports.index', ['tahun' => date('Y')]) }}" class="rounded border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-ink hover:border-ink">
                    Tahun Ini
                </a>
                <a href="{{ route('owner.reports.index') }}" class="rounded border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-ink hover:border-ink">
                    Semua Periode
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('owner.reports.export', $exportQuery) }}" class="btn-wa px-3.5 text-xs">
                    Unduh Excel (.xlsx)
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('owner.reports.index') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-2">
                <label for="report-start" class="block text-xs font-semibold text-muted">Tanggal Mulai</label>
                <input id="report-start" name="tanggal_mulai" type="date" value="{{ $filters['tanggal_mulai'] ?? '' }}" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
            </div>

            <div class="xl:col-span-2">
                <label for="report-end" class="block text-xs font-semibold text-muted">Tanggal Selesai</label>
                <input id="report-end" name="tanggal_selesai" type="date" value="{{ $filters['tanggal_selesai'] ?? '' }}" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
            </div>

            <div class="xl:col-span-2">
                <label for="report-year" class="block text-xs font-semibold text-muted">Tahun Rekap</label>
                <select id="report-year" name="tahun" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                    <option value="">Semua Tahun</option>
                    @for ($y = (int) date('Y') + 1; $y >= 2022; $y--)
                        <option value="{{ $y }}" @selected((string) ($filters['tahun'] ?? '') === (string) $y)>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="xl:col-span-2">
                <label for="report-method" class="block text-xs font-semibold text-muted">Metode Pembayaran</label>
                <select id="report-method" name="metode_pembayaran" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                    <option value="">Semua Metode</option>
                    <option value="Cash" @selected(($filters['metode_pembayaran'] ?? '') === 'Cash')>Cash (Tunai)</option>
                    <option value="Transfer Bank" @selected(($filters['metode_pembayaran'] ?? '') === 'Transfer Bank')>Transfer Bank</option>
                    <option value="Kredit" @selected(($filters['metode_pembayaran'] ?? '') === 'Kredit')>Kredit / Leasing</option>
                </select>
            </div>

            <div class="flex min-w-0 flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-4">
                <button type="submit" class="btn-primary flex-1 text-sm">Tampilkan</button>
                <a href="{{ route('owner.reports.index') }}" class="btn-secondary flex-1 sm:flex-initial text-sm">Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="report-kpi-heading">
        <h2 id="report-kpi-heading" class="text-base font-bold text-ink">Ringkasan Keuangan ({{ $periodLabel }})</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <x-stat-card label="Total Unit Terjual" :value="$recap['total_unit']" hint="Unit tercatat" />
            <x-stat-card label="Total Omset" :value="'Rp '.number_format((int) $recap['total_omset'], 0, ',', '.')" hint="Harga jual final" />
            <x-stat-card label="Total Modal Beli" :value="'Rp '.number_format((int) $recap['total_modal'], 0, ',', '.')" hint="Snapshot harga beli" />
            <x-stat-card
                label="Total Keuntungan Bersih"
                :value="'Rp '.number_format((int) $recap['total_keuntungan'], 0, ',', '.')"
                hint="Omset - Modal"
                tone="{{ (int) $recap['total_keuntungan'] < 0 ? 'red' : 'emerald' }}"
            />
            <x-stat-card label="Rata-rata Laba / Unit" :value="'Rp '.number_format((int) $recap['rata_rata_keuntungan'], 0, ',', '.')" hint="Margin per penjualan" />
        </div>
    </section>

    <section aria-labelledby="monthly-recap-heading" class="mt-8 rounded-lg border border-line bg-white">
        <div class="border-b border-line px-5 py-4">
            <h2 id="monthly-recap-heading" class="text-base font-bold text-ink">Rekap Penjualan Bulanan</h2>
            <p class="text-xs text-muted">Ringkasan jumlah unit, omset, modal, dan keuntungan tiap bulan.</p>
        </div>

        @if ($recap['monthly_breakdown']->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-muted">Belum ada data penjualan bulanan untuk periode ini.</p>
        @else
            <div tabindex="0" role="region" aria-labelledby="monthly-recap-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-4 py-3">Bulan</th>
                            <th scope="col" class="px-4 py-3 text-center">Unit</th>
                            <th scope="col" class="px-4 py-3 text-right">Omset</th>
                            <th scope="col" class="px-4 py-3 text-right">Modal</th>
                            <th scope="col" class="px-4 py-3 text-right">Keuntungan</th>
                            <th scope="col" class="hidden w-40 px-4 py-3 md:table-cell print:hidden">Proporsi Laba</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($recap['monthly_breakdown'] as $row)
                            @php
                                $pct = min(100, (int) round((abs((int) $row['total_keuntungan']) / $maxMonthlyProfit) * 100));
                                $isLoss = (int) $row['total_keuntungan'] < 0;
                            @endphp
                            <tr>
                                <th scope="row" data-label="Bulan" class="px-4 py-3 font-semibold text-ink">{{ $row['nama_bulan'] }}</th>
                                <td data-label="Unit" class="px-4 py-3 text-center font-semibold text-ink tabular-nums">{{ $row['total_unit'] }}</td>
                                <td data-label="Omset" class="px-4 py-3 text-right tabular-nums text-ink">Rp {{ number_format((int) $row['total_omset'], 0, ',', '.') }}</td>
                                <td data-label="Modal" class="px-4 py-3 text-right tabular-nums text-muted">Rp {{ number_format((int) $row['total_modal'], 0, ',', '.') }}</td>
                                <td data-label="Keuntungan" class="px-4 py-3 text-right font-bold tabular-nums {{ $isLoss ? 'text-brand' : 'text-emerald-700' }}">Rp {{ number_format((int) $row['total_keuntungan'], 0, ',', '.') }}</td>
                                <td class="hidden px-4 py-3 md:table-cell print:hidden">
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-surface">
                                        <div class="h-full rounded-full {{ $isLoss ? 'bg-brand' : 'bg-emerald-600' }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section aria-labelledby="detail-report-heading" class="mt-8 rounded-lg border border-line bg-white">
        <div class="border-b border-line px-5 py-4">
            <h2 id="detail-report-heading" class="text-base font-bold text-ink">Rincian Transaksi Penjualan</h2>
            <p class="text-xs text-muted">Menampilkan {{ $transactions->count() }} transaksi sesuai filter aktif.</p>
        </div>

        @if ($transactions->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-muted">Tidak ada transaksi penjualan pada periode yang dipilih.</p>
        @else
            <div tabindex="0" role="region" aria-labelledby="detail-report-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-4 py-3">Tanggal</th>
                            <th scope="col" class="px-4 py-3">Kode</th>
                            <th scope="col" class="px-4 py-3">Tipe Motor &amp; Tahun</th>
                            <th scope="col" class="px-4 py-3">Pembeli</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Beli</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-4 py-3 text-right">Keuntungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($transactions as $t)
                            <tr>
                                <td data-label="Tanggal" class="px-4 py-3 whitespace-nowrap text-muted tabular-nums">{{ $t->tanggal_transaksi?->format('Y-m-d') }}</td>
                                <th scope="row" data-label="Kode" class="px-4 py-3 font-mono text-xs font-semibold text-ink">
                                    <a href="{{ route('owner.transactions.show', $t) }}" class="hover:text-brand hover:underline">{{ $t->kode_transaksi }}</a>
                                </th>
                                <td data-label="Motor" class="px-4 py-3">
                                    <span class="font-semibold text-ink">{{ $t->motor?->nama_motor ?? '-' }}</span>
                                    <span class="block text-xs text-muted">{{ $t->motor?->tipe_motor ?? '-' }} &middot; {{ $t->motor?->tahun ?? '-' }}</span>
                                </td>
                                <td data-label="Pembeli" class="px-4 py-3 text-ink">{{ $t->nama_pembeli }}</td>
                                <td data-label="Harga Beli" class="px-4 py-3 text-right tabular-nums text-muted">Rp {{ number_format((int) $t->harga_beli, 0, ',', '.') }}</td>
                                <td data-label="Harga Jual" class="px-4 py-3 text-right font-semibold tabular-nums text-ink">Rp {{ number_format((int) $t->harga_jual, 0, ',', '.') }}</td>
                                <td data-label="Keuntungan" class="px-4 py-3 text-right font-bold tabular-nums {{ (int) $t->keuntungan < 0 ? 'text-brand' : 'text-emerald-700' }}">Rp {{ number_format((int) $t->keuntungan, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-line bg-surface font-bold">
                        <tr>
                            <th scope="row" colspan="4" class="px-4 py-3 text-right text-sm text-ink">TOTAL PERIODE INI</th>
                            <td data-label="Total Modal" class="px-4 py-3 text-right tabular-nums text-ink">Rp {{ number_format((int) $recap['total_modal'], 0, ',', '.') }}</td>
                            <td data-label="Total Omset" class="px-4 py-3 text-right tabular-nums text-ink">Rp {{ number_format((int) $recap['total_omset'], 0, ',', '.') }}</td>
                            <td data-label="Total Keuntungan" class="px-4 py-3 text-right tabular-nums {{ (int) $recap['total_keuntungan'] < 0 ? 'text-brand' : 'text-emerald-700' }}">Rp {{ number_format((int) $recap['total_keuntungan'], 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>
@endsection
