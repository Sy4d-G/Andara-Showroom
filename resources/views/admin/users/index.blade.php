@extends('layouts.panel')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna Showroom')

@section('header_actions')
    <a href="{{ route('admin.users.create') }}" class="btn-primary text-sm">
        Tambah Pengguna
    </a>
@endsection

@section('content')
    <section aria-label="Filter pengguna" class="mb-6 rounded-lg border border-line bg-white p-4">
        <search>
            <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <label for="user-filter-search" class="block text-xs font-semibold text-muted">Cari Nama / Username / Email</label>
                    <input
                        id="user-filter-search"
                        name="search"
                        type="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Contoh: kasir, owner, admin@..."
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="user-filter-role" class="block text-xs font-semibold text-muted">Peran</label>
                    <select id="user-filter-role" name="role" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(($filters['role'] ?? '') === $role->value)>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="user-filter-status" class="block text-xs font-semibold text-muted">Status Akun</label>
                    <select id="user-filter-status" name="status" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-3">
                    <button type="submit" class="btn-dark flex-1 text-sm">Terapkan</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary flex-1 sm:flex-initial text-sm">Reset</a>
                </div>
            </form>
        </search>
    </section>

    <section aria-labelledby="users-table-heading" class="rounded-lg border border-line bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
            <div>
                <h2 id="users-table-heading" class="text-base font-bold text-ink">Daftar Akun Pengguna</h2>
                <p class="text-xs text-muted">Admin dapat menambah, mengubah peran, serta mengaktifkan atau menonaktifkan akun staf.</p>
            </div>
            <span class="text-xs font-semibold text-muted tabular-nums">{{ $users->total() }} akun</span>
        </div>

        @if ($users->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-base font-bold text-ink">Tidak ada akun pengguna ditemukan</p>
                <p class="mt-1 text-sm text-muted">Ubah filter pencarian atau tambahkan pengguna baru.</p>
                <div class="mt-5">
                    <a href="{{ route('admin.users.create') }}" class="btn-primary text-sm">Tambah Pengguna</a>
                </div>
            </div>
        @else
            <div tabindex="0" role="region" aria-labelledby="users-table-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Nama &amp; Email</th>
                            <th scope="col" class="px-4 py-3">Username</th>
                            <th scope="col" class="px-4 py-3">Peran</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($users as $item)
                            @php
                                $isSelf = auth()->id() === $item->id;
                            @endphp
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Nama & Email" class="px-5 py-3.5">
                                    <p class="font-bold text-ink">
                                        {{ $item->name }}
                                        @if ($isSelf)
                                            <span class="ml-1 rounded bg-surface px-1.5 py-0.5 text-[11px] font-semibold text-muted">Anda</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-muted">{{ $item->email }}</p>
                                </th>
                                <td data-label="Username" class="px-4 py-3.5 font-mono text-xs text-ink">
                                    {{ $item->username }}
                                </td>
                                <td data-label="Peran" class="px-4 py-3.5">
                                    <x-status-badge type="role" :value="$item->roleValue()" />
                                </td>
                                <td data-label="Status" class="px-4 py-3.5">
                                    <x-status-badge type="active" :value="$item->is_active ? 'aktif' : 'nonaktif'" />
                                </td>
                                <td data-label="Aksi" class="px-5 py-3.5 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $item) }}" class="rounded border border-line bg-white px-3 py-1.5 text-xs font-semibold text-ink hover:bg-surface">
                                            Edit
                                        </a>
                                        @if (! $isSelf)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.toggle-active', $item) }}"
                                                data-confirm="{{ $item->is_active ? 'Nonaktifkan akun '.$item->name.'? Pengguna ini tidak akan bisa login lagi.' : 'Aktifkan kembali akun '.$item->name.'?' }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded border px-3 py-1.5 text-xs font-semibold {{ $item->is_active ? 'border-red-200 bg-red-50 text-red-800 hover:bg-red-100' : 'border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}"
                                                >
                                                    {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$users" label="pengguna" />
        @endif
    </section>
@endsection
