<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak | Andara Motor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 py-12 text-ink antialiased">
    @php
        $user = auth()->user();
    @endphp

    <main class="w-full max-w-lg rounded-xl border border-line bg-white p-8 text-center">
        <p class="text-xs font-extrabold uppercase tracking-widest text-brand">403 Forbidden</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-ink">Akses Halaman Dibatasi</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki izin untuk membuka halaman yang diminta.' }}
        </p>

        @if ($user)
            <div class="mt-5 rounded-lg border border-line bg-surface p-4 text-xs text-muted">
                Masuk sebagai <span class="font-semibold text-ink">{{ $user->name }}</span>
                (<span class="font-bold text-ink">{{ $user->roleEnum()->label() }}</span>)
            </div>
        @endif

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            @if ($user)
                <a href="{{ $user->dashboardRoute() }}" class="btn-primary text-sm">
                    Kembali ke Dashboard {{ $user->roleEnum()->label() }}
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary text-sm">
                    Masuk ke Sistem
                </a>
            @endif
            <a href="{{ route('home') }}" class="btn-secondary text-sm">Beranda Publik</a>
        </div>
    </main>
</body>
</html>
