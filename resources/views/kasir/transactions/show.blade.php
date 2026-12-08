@extends('layouts.panel')

@section('title', 'Nota '.$transaction->kode_transaksi)
@section('page_title', 'Detail & Nota Transaksi')

@section('header_actions')
    <button type="button" data-print-page class="btn-primary text-sm">
        Cetak Nota / PDF
    </button>
    <a href="{{ route('kasir.transactions.index') }}" class="btn-secondary text-sm">
        Kembali
    </a>
@endsection

@section('content')
    <article id="printable-invoice" class="rounded-lg border border-line bg-white p-6 sm:p-8 print:border-0 print:p-0">
        <header class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-ink pb-5">
            <div>
                <p class="text-xl font-extrabold tracking-tight text-ink">{{ $showroom->nama_showroom ?? 'Andara Motor' }}</p>
                <p class="mt-1 max-w-md text-xs leading-relaxed text-muted">{{ $showroom->alamat }}</p>
                <p class="mt-0.5 text-xs text-muted">WhatsApp: {{ $showroom->formattedWhatsapp() }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-block rounded bg-ink px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-white">Nota Penjualan</span>
                <p class="mt-2 font-mono text-sm font-bold text-ink">{{ $transaction->kode_transaksi }}</p>
                <p class="text-xs text-muted">Tanggal: {{ $transaction->tanggal_transaksi?->translatedFormat('d F Y') }}</p>
            </div>
        </header>

        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-muted">Data Pembeli</h2>
                <dl class="mt-2 space-y-1 text-sm">
                    <div>
                        <dt class="sr-only">Nama</dt>
                        <dd class="font-bold text-ink">{{ $transaction->nama_pembeli }}</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Telepon</dt>
                        <dd class="text-muted tabular-nums">{{ $transaction->no_telepon_pembeli }}</dd>
                    </div>
                    @if ($transaction->alamat_pembeli)
                        <div>
                            <dt class="sr-only">Alamat</dt>
                            <dd class="text-muted">{{ $transaction->alamat_pembeli }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="sm:text-right">
                <h2 class="text-xs font-bold uppercase tracking-wider text-muted">Informasi Pembayaran</h2>
                <p class="mt-2">
                    <x-status-badge type="payment" :value="$transaction->metode_pembayaran" />
                </p>
                <p class="mt-2 text-xs text-muted">
                    Status Pembayaran: <span class="font-semibold text-emerald-700">Lunas / Tercatat</span>
                </p>
                @if ($transaction->recorder)
                    <p class="mt-1 text-xs text-muted">Kasir: {{ $transaction->recorder->name }}</p>
                @endif
            </div>
        </div>

        <div class="mt-6 overflow-x-auto rounded-lg border border-line">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-semibold text-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">Deskripsi Unit Motor</th>
                        <th scope="col" class="px-4 py-3">Merk / Tipe</th>
                        <th scope="col" class="px-4 py-3 text-center">Tahun</th>
                        <th scope="col" class="px-4 py-3 text-right">Harga Deal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-4 font-bold text-ink">{{ $transaction->motor?->nama_motor ?? '-' }}</td>
                        <td class="px-4 py-4 text-muted">{{ $transaction->motor?->merk ?? '-' }} / {{ $transaction->motor?->tipe_motor ?? '-' }}</td>
                        <td class="px-4 py-4 text-center tabular-nums text-ink">{{ $transaction->motor?->tahun ?? '-' }}</td>
                        <td class="px-4 py-4 text-right font-extrabold text-ink tabular-nums">Rp {{ number_format((int) $transaction->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot class="border-t border-line bg-surface">
                    <tr>
                        <th scope="row" colspan="3" class="px-4 py-3 text-right text-sm font-bold text-ink">Total Dibayarkan</th>
                        <td class="px-4 py-3 text-right text-base font-extrabold text-ink tabular-nums">Rp {{ number_format((int) $transaction->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($transaction->catatan)
            <div class="mt-5 rounded-md border border-line bg-surface px-4 py-3 text-xs text-ink">
                <span class="font-bold">Catatan:</span> {{ $transaction->catatan }}
            </div>
        @endif

        <footer class="mt-10 grid grid-cols-2 gap-8 pt-6 text-center text-xs text-muted">
            <div>
                <p>Pembeli,</p>
                <p class="mt-14 border-t border-line pt-2 font-semibold text-ink">{{ $transaction->nama_pembeli }}</p>
            </div>
            <div>
                <p>Hormat Kami,</p>
                <p class="mt-14 border-t border-line pt-2 font-semibold text-ink">{{ $showroom->nama_showroom ?? 'Andara Motor' }}</p>
            </div>
        </footer>
    </article>
@endsection
