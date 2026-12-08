@extends('layouts.panel')

@section('title', 'Profil Saya')
@section('page_title', 'Profil & Keamanan Akun')

@section('content')
    <div class="grid gap-8 lg:grid-cols-2">
        <section aria-labelledby="profile-info-heading" class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="profile-info-heading" class="text-base font-bold text-ink">Informasi Profil Akun</h2>
                <x-status-badge type="role" :value="$user->roleValue()" />
            </div>
            <p class="mt-1 text-xs text-muted">Perbarui nama tampilan, username, dan email yang digunakan untuk masuk ke panel.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile-name" class="block text-sm font-semibold text-ink">
                        Nama Lengkap <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="profile-name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="100"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="profile-username" class="block text-sm font-semibold text-ink">Username Login</label>
                    <input
                        id="profile-username"
                        name="username"
                        type="text"
                        value="{{ old('username', $user->username) }}"
                        maxlength="50"
                        autocomplete="username"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <label for="profile-email" class="block text-sm font-semibold text-ink">
                        Alamat Email <span class="text-brand" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="profile-email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="150"
                        autocomplete="email"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary text-sm">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </section>

        <section aria-labelledby="password-update-heading" class="rounded-lg border border-line bg-white p-5 sm:p-6">
            <h2 id="password-update-heading" class="text-base font-bold text-ink">Ubah Password</h2>
            <p class="mt-1 text-xs text-muted">Gunakan password minimal 8 karakter dengan kombinasi huruf dan angka.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="current-password" class="block text-sm font-semibold text-ink">
                            Password Saat Ini <span class="text-brand" aria-hidden="true">*</span>
                        </label>
                        <button type="button" data-password-toggle="current-password" aria-pressed="false" class="text-xs font-semibold text-muted hover:text-ink">
                            Tampilkan
                        </button>
                    </div>
                    <input
                        id="current-password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="new-password" class="block text-sm font-semibold text-ink">
                            Password Baru <span class="text-brand" aria-hidden="true">*</span>
                        </label>
                        <button type="button" data-password-toggle="new-password" aria-pressed="false" class="text-xs font-semibold text-muted hover:text-ink">
                            Tampilkan
                        </button>
                    </div>
                    <input
                        id="new-password"
                        name="password"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="confirm-password" class="block text-sm font-semibold text-ink">
                            Konfirmasi Password Baru <span class="text-brand" aria-hidden="true">*</span>
                        </label>
                        <button type="button" data-password-toggle="confirm-password" aria-pressed="false" class="text-xs font-semibold text-muted hover:text-ink">
                            Tampilkan
                        </button>
                    </div>
                    <input
                        id="confirm-password"
                        name="password_confirmation"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-ink focus:border-brand"
                    >
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-dark text-sm">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
