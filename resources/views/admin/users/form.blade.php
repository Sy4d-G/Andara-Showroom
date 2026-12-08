@extends('layouts.panel')

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $isEdit ? 'Edit Akun: '.$managedUser->name : 'Tambah Pengguna Baru')

@section('header_actions')
    <a href="{{ route('admin.users.index') }}" class="btn-secondary text-sm">Kembali</a>
@endsection

@section('content')
    @php
        $isSelf = $isEdit && auth()->id() === $managedUser->id;
        $selectedRole = old('role', $managedUser->roleValue());
        $isActive = (bool) old('is_active', $managedUser->is_active ?? true);
    @endphp

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.users.update', $managedUser) : route('admin.users.store') }}"
        class="max-w-3xl space-y-6"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">1. Identitas &amp; Peran Akun</legend>
            <p class="mt-1 text-xs text-muted">Tentukan kredensial login dan peran akses pengguna pada panel showroom.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="user-name" class="block text-sm font-semibold text-ink">
                        Nama Lengkap <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="user-name"
                        name="name"
                        type="text"
                        value="{{ old('name', $managedUser->name) }}"
                        required
                        maxlength="100"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="user-username" class="block text-sm font-semibold text-ink">
                        Username Login <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="user-username"
                        name="username"
                        type="text"
                        value="{{ old('username', $managedUser->username) }}"
                        required
                        maxlength="50"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="user-email" class="block text-sm font-semibold text-ink">
                        Alamat Email <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="user-email"
                        name="email"
                        type="email"
                        value="{{ old('email', $managedUser->email) }}"
                        required
                        maxlength="150"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="user-role" class="block text-sm font-semibold text-ink">
                        Peran Pengguna <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    @if ($isSelf)
                        <input type="hidden" name="role" value="{{ \App\Enums\UserRole::Admin->value }}">
                        <input
                            id="user-role"
                            type="text"
                            value="Administrator (Peran Anda sendiri)"
                            disabled
                            class="mt-1.5 w-full rounded-md border border-line bg-surface px-3.5 py-2.5 text-sm text-muted"
                        >
                    @else
                        <select id="user-role" name="role" required class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected($selectedRole === $role->value)>
                                    {{ $role->label() }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="flex items-end pb-1">
                    @if ($isSelf)
                        <input type="hidden" name="is_active" value="1">
                        <p class="text-xs font-medium text-muted">Akun yang sedang Anda gunakan selalu berstatus Aktif.</p>
                    @else
                        <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-ink">
                            <input type="hidden" name="is_active" value="0">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                @checked($isActive)
                                class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand"
                            >
                            <span>Akun aktif (izinkan login ke panel)</span>
                        </label>
                    @endif
                </div>
            </div>
        </fieldset>

        <fieldset class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <legend class="px-1 text-base font-bold text-ink">2. Kata Sandi Akun</legend>
            <p class="mt-1 text-xs text-muted">
                {{ $isEdit ? 'Kosongkan kolom kata sandi jika tidak ingin mengganti kata sandi saat ini.' : 'Minimal 8 karakter.' }}
            </p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="user-password" class="block text-sm font-semibold text-ink">
                        Kata Sandi @if (! $isEdit)<span class="text-brand" aria-hidden="true">*</span>@endif
                    </label>
                    <input
                        id="user-password"
                        name="password"
                        type="password"
                        @if (! $isEdit) required @endif
                        minlength="8"
                        autocomplete="new-password"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="user-password-confirm" class="block text-sm font-semibold text-ink">
                        Konfirmasi Kata Sandi @if (! $isEdit)<span class="text-brand" aria-hidden="true">*</span>@endif
                    </label>
                    <input
                        id="user-password-confirm"
                        name="password_confirmation"
                        type="password"
                        @if (! $isEdit) required @endif
                        minlength="8"
                        autocomplete="new-password"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>
            </div>
        </fieldset>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-primary text-sm">
                {{ $isEdit ? 'Simpan Perubahan Akun' : 'Buat Akun Pengguna' }}
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary text-sm">Batal</a>
        </div>
    </form>
@endsection
