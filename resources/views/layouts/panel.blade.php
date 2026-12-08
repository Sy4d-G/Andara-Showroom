<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Panel Sistem') | {{ $showroom->nama_showroom ?? 'Andara Motor' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-ink antialiased lg:h-dvh lg:overflow-hidden print:h-auto print:overflow-visible">
    <a href="#panel-main" class="skip-link">Lewati ke konten utama</a>

    @php
        $currentUser = auth()->user();
        $roleEnum = $currentUser->roleEnum();

        if ($currentUser->isAdmin()) {
            $menuGroups = [
                [
                    'heading' => 'Ringkasan',
                    'items' => [
                        ['label' => 'Dashboard Admin', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                    ],
                ],
                [
                    'heading' => 'Kelola Sistem',
                    'items' => [
                        ['label' => 'Kelola Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                        ['label' => 'Master Unit Motor', 'route' => 'admin.motors.index', 'active' => 'admin.motors.*'],
                        ['label' => 'Pengaturan Toko', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
                    ],
                ],
            ];
        } elseif ($currentUser->isKasir()) {
            $menuGroups = [
                [
                    'heading' => 'Ringkasan',
                    'items' => [
                        ['label' => 'Dashboard Kasir', 'route' => 'kasir.dashboard', 'active' => 'kasir.dashboard'],
                    ],
                ],
                [
                    'heading' => 'Operasional Penjualan',
                    'items' => [
                        ['label' => 'Catat Transaksi', 'route' => 'kasir.transactions.create', 'active' => 'kasir.transactions.create'],
                        ['label' => 'Daftar Transaksi', 'route' => 'kasir.transactions.index', 'active' => 'kasir.transactions.index'],
                        ['label' => 'Stok Unit Showroom', 'route' => 'kasir.motors.index', 'active' => 'kasir.motors.*'],
                    ],
                ],
            ];
        } else {
            $menuGroups = [
                [
                    'heading' => 'Ringkasan Eksekutif',
                    'items' => [
                        ['label' => 'Dashboard Owner', 'route' => 'owner.dashboard', 'active' => 'owner.dashboard'],
                    ],
                ],
                [
                    'heading' => 'Finansial & Monitoring',
                    'items' => [
                        ['label' => 'Laporan Keuangan', 'route' => 'owner.reports.index', 'active' => 'owner.reports.*'],
                        ['label' => 'Riwayat Transaksi', 'route' => 'owner.transactions.index', 'active' => 'owner.transactions.*'],
                        ['label' => 'Valuasi Stok Motor', 'route' => 'owner.motors.index', 'active' => 'owner.motors.*'],
                    ],
                ],
            ];
        }
    @endphp

    <div class="flex min-h-screen flex-col lg:h-full lg:flex-row lg:overflow-hidden print:block print:h-auto print:overflow-visible">
        <aside class="hidden w-64 shrink-0 flex-col bg-ink text-white lg:flex lg:h-full lg:overflow-hidden print:hidden">
            <div class="flex h-16 shrink-0 items-center border-b border-white/10 px-5">
                <a href="{{ route($roleEnum->dashboardRouteName()) }}" class="inline-flex items-center">
                    <x-brand-mark theme="dark" />
                </a>
            </div>

            <nav aria-label="Navigasi Panel" class="admin-sidebar-scroll min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-contain px-3 py-4">
                @foreach ($menuGroups as $group)
                    <div>
                        <p class="px-3 text-xs font-semibold text-slate-400">{{ $group['heading'] }}</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = request()->routeIs($item['active']) || ($item['active'] === 'kasir.transactions.index' && request()->routeIs('kasir.transactions.show'));
                                @endphp
                                <li>
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($isActive) aria-current="page" @endif
                                        class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                                    >
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Akun &amp; Publik</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a
                                href="{{ route('profile.edit') }}"
                                @if (request()->routeIs('profile.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <span>Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                                <span>Beranda Publik</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}" class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                                <span>Katalog Publik</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="shrink-0 border-t border-white/10 bg-ink p-4">
                <div class="mb-3 space-y-1">
                    <span class="inline-flex items-center rounded border border-white/15 bg-white/10 px-2 py-0.5 text-[11px] font-bold tracking-wide text-slate-200">
                        {{ $roleEnum->label() }}
                    </span>
                    <p class="truncate text-sm font-semibold text-white">{{ $currentUser->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $currentUser->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/20 px-3 text-sm font-semibold text-white hover:bg-white/10"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:h-full lg:min-h-0 lg:overflow-hidden print:block print:h-auto print:overflow-visible">
            <header class="sticky top-0 z-30 shrink-0 border-b border-line bg-white lg:static print:hidden">
                <div class="flex min-h-16 flex-wrap items-center justify-between gap-2 px-4 py-2.5 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-menu-toggle
                            aria-controls="panel-mobile-nav"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi panel"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-line bg-white text-ink hover:bg-surface lg:hidden"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-muted lg:hidden">{{ $showroom->nama_showroom ?? 'Andara Motor' }} &middot; {{ $roleEnum->label() }}</p>
                            <h1 class="truncate text-base font-bold text-ink sm:text-lg">@yield('page_title', 'Panel Sistem')</h1>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        @yield('header_actions')
                        <a href="{{ route('catalog.index') }}" class="btn-secondary hidden text-sm sm:inline-flex">
                            Lihat Katalog
                        </a>
                    </div>
                </div>

                <nav id="panel-mobile-nav" aria-label="Navigasi Panel Mobile" hidden class="border-t border-white/10 bg-ink px-4 py-4 text-white lg:hidden">
                    <ul class="space-y-1">
                        @foreach ($menuGroups as $group)
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                                        class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        @endforeach
                        <li>
                            <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">
                                Profil Saya
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10">
                                Katalog Publik
                            </a>
                        </li>
                    </ul>
                    <div class="mt-4 border-t border-white/10 pt-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/20 px-3 text-sm font-semibold text-white hover:bg-white/10">
                                Keluar ({{ $roleEnum->label() }})
                            </button>
                        </form>
                    </div>
                </nav>
            </header>

            <main id="panel-main" class="min-h-0 flex-1 px-4 py-6 sm:px-6 lg:overflow-y-auto lg:overscroll-contain lg:px-8 print:overflow-visible">
                <div class="mx-auto max-w-6xl">
                    <x-flash-alert />
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
