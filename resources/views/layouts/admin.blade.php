<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Panel Admin') | Andara Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="@yield('page_id', 'admin-dashboard')" class="min-h-screen bg-surface text-ink antialiased lg:h-dvh lg:overflow-hidden print:h-auto print:overflow-visible">
    <a href="#admin-main" class="skip-link">Lewati ke konten utama</a>

    <div class="flex min-h-screen flex-col lg:h-full lg:flex-row lg:overflow-hidden print:block print:h-auto print:overflow-visible">
        <aside class="hidden w-64 shrink-0 flex-col bg-ink text-white lg:flex lg:h-full lg:overflow-hidden print:hidden">
            <div class="flex h-16 shrink-0 items-center border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                    <x-brand-mark theme="dark" />
                </a>
            </div>

            <nav aria-label="Navigasi Panel Admin" class="admin-sidebar-scroll min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-contain px-3 py-4">
                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Ringkasan</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a
                                href="{{ route('admin.dashboard') }}"
                                @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="9" rx="1" />
                                    <rect x="14" y="3" width="7" height="5" rx="1" />
                                    <rect x="14" y="12" width="7" height="9" rx="1" />
                                    <rect x="3" y="16" width="7" height="5" rx="1" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Inventori Showroom</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a
                                href="{{ route('admin.motors.index') }}"
                                @if (request()->routeIs('admin.motors.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="6.5" cy="16.5" r="3" />
                                    <circle cx="17.5" cy="16.5" r="3" />
                                    <path d="M9.5 16.5h5l2-6H12l-2-3H6" />
                                </svg>
                                <span>Unit Motor</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Penjualan &amp; Keuangan</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a
                                href="{{ route('admin.transactions.index') }}"
                                @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="1" />
                                    <path d="M9 12h6M9 16h4" />
                                </svg>
                                <span>Transaksi Penjualan</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('admin.reports.index') }}"
                                @if (request()->routeIs('admin.reports.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 3v18h18" />
                                    <path d="M7 15l4-4 3 3 5-6" />
                                </svg>
                                <span>Laporan Keuangan</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Pengaturan &amp; Akun</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a
                                href="{{ route('admin.settings.index') }}"
                                @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="3" />
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>
                                <span>Pengaturan Toko</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('admin.profile.index') }}"
                                @if (request()->routeIs('admin.profile.*')) aria-current="page" @endif
                                class="owner-nav-link flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-xs font-semibold text-slate-400">Situs Publik</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 10.5 12 3l9 7.5" />
                                    <path d="M5 9.5V20h14V9.5" />
                                </svg>
                                <span>Beranda Publik</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}" class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <path d="M3 10h18" />
                                </svg>
                                <span>Katalog Publik</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="shrink-0 border-t border-white/10 bg-ink p-4">
                <div class="mb-3">
                    <p data-admin-name class="truncate text-sm font-semibold text-white">Memeriksa sesi...</p>
                    <p data-admin-email class="truncate text-xs text-slate-400"></p>
                </div>
                <button
                    type="button"
                    data-admin-logout
                    class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/20 px-3 text-sm font-semibold text-white hover:bg-white/10"
                >
                    Keluar
                </button>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:h-full lg:min-h-0 lg:overflow-hidden print:block print:h-auto print:overflow-visible">
            <header class="sticky top-0 z-30 shrink-0 border-b border-line bg-white lg:static print:hidden">
                <div class="flex min-h-16 flex-wrap items-center justify-between gap-2 px-4 py-2.5 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-menu-toggle
                            aria-controls="admin-mobile-nav"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi panel"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-line bg-white text-ink hover:bg-surface lg:hidden"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-muted lg:hidden">Andara Motor</p>
                            <h1 class="truncate text-base font-bold text-ink sm:text-lg">@yield('page_title', 'Panel Admin')</h1>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        @yield('header_actions')
                        <a href="{{ route('catalog.index') }}" class="btn-secondary hidden text-sm sm:inline-flex">
                            Lihat Katalog
                        </a>
                    </div>
                </div>

                <nav id="admin-mobile-nav" aria-label="Navigasi Panel Admin Mobile" hidden class="border-t border-white/10 bg-ink px-4 py-4 text-white lg:hidden">
                    <ul class="space-y-1">
                        <li><a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Dashboard</a></li>
                        <li><a href="{{ route('admin.motors.index') }}" @if (request()->routeIs('admin.motors.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Unit Motor</a></li>
                        <li><a href="{{ route('admin.transactions.index') }}" @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Transaksi Penjualan</a></li>
                        <li><a href="{{ route('admin.reports.index') }}" @if (request()->routeIs('admin.reports.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Laporan Keuangan</a></li>
                        <li><a href="{{ route('admin.settings.index') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Pengaturan Toko</a></li>
                        <li><a href="{{ route('admin.profile.index') }}" @if (request()->routeIs('admin.profile.*')) aria-current="page" @endif class="owner-nav-link flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-200 hover:bg-white/10">Profil Saya</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10">Katalog Publik</a></li>
                    </ul>
                    <div class="mt-4 border-t border-white/10 pt-3">
                        <button type="button" data-admin-logout class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/20 px-3 text-sm font-semibold text-white hover:bg-white/10">
                            Keluar
                        </button>
                    </div>
                </nav>
            </header>

            <main id="admin-main" class="min-h-0 flex-1 px-4 py-6 sm:px-6 lg:overflow-y-auto lg:overscroll-contain lg:px-8 print:overflow-visible">
                <div class="mx-auto max-w-6xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>