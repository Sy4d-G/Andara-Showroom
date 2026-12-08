@extends('layouts.panel')

@section('title', 'Daftar Transaksi Penjualan')
@section('page_title', 'Transaksi Penjualan (Kasir)')

@section('header_actions')
    <a href="{{ route('kasir.transactions.create') }}" class="btn-primary text-sm">
        Catat Transaksi
    </a>
@endsection

@section('content')
    <section aria-label="Filter riwayat transaksi" class="mb-6 rounded-lg border border-line bg-white p-4">
        <search>
            <form method="GET" action="{{ route('kasir.transactions.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label for="tx-filter-search" class="block text-xs font-semibold text-muted">Cari Kode / Pembeli / Unit Motor</label>
                    <input
                        id="tx-filter-search"
                        name="search"
                        type="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="TRX-..., nama pembeli, atau Vario"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink"
                    >
                </div>

                <div>
                    <label for="tx-filter-start" class="block text-xs font-semibold text-muted">Tanggal Mulai</label>
                    <input
                        id="tx-filter-start"
                        name="tanggal_mulai"
                        type="date"
                        value="{{ $filters['tanggal_mulai'] ?? '' }}"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums"
                    >
                </div>

                <div>
                    <label for="tx-filter-end" class="block text-xs font-semibold text-muted">Tanggal Selesai</label>
                    <input
                        id="tx-filter-end"
                        name="tanggal_selesai"
                        type="date"
                        value="{{ $filters['tanggal_selesai'] ?? '' }}"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums"
                    >
                </div>

                <div>
                    <label for="tx-filter-method" class="block text-xs font-semibold text-muted">Metode Pembayaran</label>
                    <select id="tx-filter-method" name="metode_pembayaran" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Metode</option>
                        <option value="Cash" @selected(($filters['metode_pembayaran'] ?? '') === 'Cash')>Cash (Tunai)</option>
                        <option value="Transfer Bank" @selected(($filters['metode_pembayaran'] ?? '') === 'Transfer Bank')>Transfer Bank</option>
                        <option value="Kredit" @selected(($filters['metode_pembayaran'] ?? '') === 'Kredit')>Kredit / Leasing</option>
                    </select>
                </div>

                <div>
                    <label for="tx-filter-per-page" class="block text-xs font-semibold text-muted">Per Halaman</label>
                    <select id="tx-filter-per-page" name="per_page" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                        <option value="5" @selected($perPage === 5)>5 baris</option>
                        <option value="10" @selected($perPage === 10)>10 baris</option>
                        <option value="25" @selected($perPage === 25)>25 baris</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-6">
                    <button type="submit" class="btn-dark text-sm">Terapkan Filter</button>
                    <a href="{{ route('kasir.transactions.index') }}" class="btn-secondary text-sm">Reset</a>
                </div>
            </form>
        </search>
    </section>

    <section aria-labelledby="tx-list-heading" class="rounded-lg border border-line bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
            <div>
                <h2 id="tx-list-heading" class="text-base font-bold text-ink">Riwayat Transaksi Penjualan</h2>
                <p class="text-xs text-muted">Setiap transaksi otomatis mengubah status unit menjadi terjual dan menghasilkan nota pembeli.</p>
            </div>
            <span class="text-xs font-semibold text-muted tabular-nums">{{ $transactions->total() }} transaksi ditemukan</span>
        </div>

        @if ($transactions->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-base font-bold text-ink">Belum ada transaksi sesuai filter</p>
                <p class="mt-1 text-sm text-muted">Catat transaksi penjualan baru atau ubah kriteria pencarian.</p>
                <div class="mt-5">
                    <a href="{{ route('kasir.transactions.create') }}" class="btn-primary text-sm">Catat Transaksi Baru</a>
                </div>
            </div>
        @else
            <div tabindex="0" role="region" aria-labelledby="tx-list-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Kode &amp; Tanggal</th>
                            <th scope="col" class="px-4 py-3">Unit Motor</th>
                            <th scope="col" class="px-4 py-3">Pembeli</th>
                            <th scope="col" class="px-4 py-3">Metode</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($transactions as $tx)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Kode & Tanggal" class="px-5 py-3.5 font-semibold text-ink">
                                    <span class="block font-mono text-xs text-ink">{{ $tx->kode_transaksi }}</span>
                                    <span class="block text-xs font-normal text-muted">{{ $tx->tanggal_transaksi?->translatedFormat('d F Y') }}</span>
                                </th>
                                <td data-label="Unit Motor" class="px-4 py-3.5">
                                    <p class="font-semibold text-ink">{{ $tx->motor?->nama_motor ?? '-' }}</p>
                                    <p class="text-xs text-muted">{{ $tx->motor?->merk ?? '-' }} &middot; {{ $tx->motor?->tahun ?? '-' }}</p>
                                </td>
                                <td data-label="Pembeli" class="px-4 py-3.5">
                                    <p class="font-medium text-ink">{{ $tx->nama_pembeli }}</p>
                                    <p class="text-xs text-muted tabular-nums">{{ $tx->no_telepon_pembeli }}</p>
                                </td>
                                <td data-label="Metode" class="px-4 py-3.5">
                                    <x-status-badge type="payment" :value="$tx->metode_pembayaran" />
                                </td>
                                <td data-label="Harga Jual" class="px-4 py-3.5 text-right font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((int) $tx->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Aksi" class="px-5 py-3.5 text-right">
                                    <a href="{{ route('kasir.transactions.show', $tx) }}" class="inline-flex min-h-9 items-center rounded border border-line bg-white px-3 text-xs font-semibold text-ink hover:border-ink">
                                        Detail &amp; Nota
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$transactions" label="transaksi" />
        @endif
    </section>
@endsection
