<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Grobook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-ink antialiased">
    <div id="sidebar-overlay" class="sidebar-overlay"></div>

    <aside id="sidebar" class="sidebar text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-5">
            <div class="flex shrink-0 items-center gap-2.5 rounded-xl bg-white/95 p-2 shadow-lift">
                <img src="{{ asset('img/logo_grobook.png') }}" alt="Logo Grobook" class="size-7 object-contain">
                <div class="h-5 w-px bg-line"></div>
                <img src="{{ asset('img/logo_bps.svg') }}" alt="Logo BPS" class="size-6 object-contain">
            </div>
            <div class="min-w-0">
                <p class="font-display text-lg font-bold leading-tight tracking-tight">Grobook</p>
                <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#7d92b3]">BPS Prov. Sumsel</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 pb-4">
            @php
                $role = auth()->user()->role->value;
                $nav = [
                    ['group' => 'Ruang Kerja', 'items' => [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'roles' => null, 'icon' => 'home'],
                    ]],
                    ['group' => 'Tugas Saya', 'items' => [
                        ['route' => 'publications.create', 'label' => 'Ajukan Publikasi', 'roles' => ['tim_naskah'], 'icon' => 'plus'],
                        ['route' => 'reviews.content.index', 'label' => 'Review Konten', 'roles' => ['ketua_tim'], 'icon' => 'clipboard'],
                        ['route' => 'team-members.index', 'label' => 'Anggota Tim', 'roles' => ['ketua_tim'], 'icon' => 'users'],
                        ['route' => 'reviews.dls.index', 'label' => 'Review Layout & Non-Konten', 'roles' => ['petugas_dls'], 'icon' => 'layout'],
                        ['route' => 'documents.index', 'label' => 'Unduh Dokumen', 'roles' => ['petugas_dls'], 'icon' => 'download'],
                        ['route' => 'reviews.final.index', 'label' => 'Pengecekan Akhir', 'roles' => ['ketua_dls'], 'icon' => 'badge-check'],
                    ]],
                    ['group' => 'Kelola', 'items' => [
                        ['route' => 'checklist-items.index', 'label' => 'Butir Kartu Kendali', 'roles' => ['petugas_dls'], 'icon' => 'check-circle'],
                        ['route' => 'arc-publications.index', 'label' => 'Daftar Publikasi ARC', 'roles' => ['petugas_dls'], 'icon' => 'books'],
                        ['route' => 'teams.index', 'label' => 'Ketua Tim & Tim', 'roles' => ['petugas_dls'], 'icon' => 'users'],
                        ['route' => 'users.index', 'label' => 'Kelola User', 'roles' => ['ketua_dls'], 'icon' => 'user'],
                        ['route' => 'google-drive.settings', 'label' => 'Penyimpanan Google Drive', 'roles' => ['ketua_dls'], 'icon' => 'drive'],
                    ]],
                    ['group' => 'Arsip', 'items' => [
                        ['route' => 'publications.index', 'label' => 'Daftar Publikasi', 'roles' => null, 'icon' => 'book'],
                        ['route' => 'history.index', 'label' => 'Histori Publikasi', 'roles' => null, 'icon' => 'history'],
                    ]],
                ];
            @endphp
            @foreach ($nav as $section)
                @php($visible = array_filter($section['items'], fn ($item) => $item['roles'] === null || in_array($role, $item['roles'], true)))
                @if (count($visible) > 0)
                    <p class="nav-group">{{ $section['group'] }}</p>
                    <div class="space-y-0.5">
                        @foreach ($visible as $item)
                            @php($active = request()->routeIs($item['route']) || request()->routeIs($item['route'].'*'))
                            <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'nav-active' : '' }}">
                                <x-icon :name="$item['icon']" />
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="border-t border-white/10 px-4 py-4">
            <div class="flex items-center gap-3">
                @if (auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" alt="" class="size-9 shrink-0 rounded-full ring-2 ring-cyan/60" referrerpolicy="no-referrer">
                @else
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-cyan/20 font-display text-sm font-bold text-cyan ring-2 ring-cyan/60">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate font-mono text-[10px] uppercase tracking-[0.14em] text-[#7d92b3]">{{ auth()->user()->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-2 text-[#7d92b3] transition hover:bg-white/10 hover:text-white" aria-label="Keluar" title="Keluar">
                        <x-icon name="logout" class="size-4.5" />
                    </button>
                </form>
            </div>
            <div class="barcode mt-4 h-4 text-white/25" aria-hidden="true"></div>
            <p class="mt-2 font-mono text-[10px] tracking-[0.14em] text-[#66799a]">PROSES PUBLIKASI INTERNAL &middot; ARC &amp; NON ARC</p>
        </div>
    </aside>

    <div class="flex min-h-screen min-w-0 flex-col lg:pl-[280px]">
        <header class="sticky top-0 z-20 border-b border-line bg-surface/85 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="sidebar-toggle" class="rounded-lg p-2 text-muted transition hover:bg-line/60 hover:text-ink lg:hidden" aria-label="Buka menu">
                        <x-icon name="menu" class="size-5" />
                    </button>
                    <div class="flex items-center gap-2 lg:hidden">
                        <span class="flex items-center gap-1.5 rounded-lg bg-white/95 px-1.5 py-1 shadow-card">
                            <img src="{{ asset('img/logo_grobook.png') }}" alt="Logo Grobook" class="size-5 object-contain">
                            <span class="h-4 w-px bg-line"></span>
                            <img src="{{ asset('img/logo_bps.svg') }}" alt="Logo BPS" class="size-5 object-contain">
                        </span>
                        <p class="font-display text-base font-bold">Grobook</p>
                    </div>
                    <p class="hidden truncate font-mono text-[11px] uppercase tracking-[0.18em] text-faint lg:block">
                        Grobook <span class="mx-1 text-line-strong">/</span> <span class="text-muted">@yield('title', 'Dashboard')</span>
                    </p>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <p class="hidden font-mono text-xs text-muted md:block">{{ now()->translatedFormat('d F Y') }}</p>
                    <span class="hidden h-4 w-px bg-line-strong md:block"></span>
                    <button type="button" data-push-toggle
                        data-key-url="{{ route('push.key') }}"
                        data-store-url="{{ route('push.store') }}"
                        data-destroy-url="{{ route('push.destroy') }}"
                        class="rounded-lg border border-line-strong px-3 py-2 text-xs font-semibold text-ink transition hover:border-brand hover:text-brand"
                        aria-label="Aktifkan notifikasi push">
                        Aktifkan notifikasi
                    </button>
                    @php($availableRoles = auth()->user()->assignedRoles())
                    @if (count($availableRoles) > 1)
                        <form method="POST" action="{{ route('role.switch') }}" class="inline-block">
                            @csrf
                            <select name="role"
                                    aria-label="Ganti Role Aktif"
                                    onchange="this.form.submit()"
                                    class="cursor-pointer rounded-full border border-brand/25 bg-blue-soft px-3 py-1 text-xs font-semibold text-brand-deep transition hover:border-brand focus:border-brand focus:outline-none">
                                @foreach ($availableRoles as $roleOption)
                                    <option value="{{ $roleOption->value }}" @selected(auth()->user()->role === $roleOption)>
                                        {{ $roleOption->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @else
                        <span class="chip bg-blue-soft text-brand-deep ring-1 ring-inset ring-brand/25">{{ auth()->user()->role->label() }}</span>
                    @endif
                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="" class="size-8 rounded-full ring-1 ring-line-strong" referrerpolicy="no-referrer">
                    @else
                        <div class="flex size-8 items-center justify-center rounded-full bg-blue-soft text-xs font-bold text-brand-deep ring-1 ring-inset ring-brand/25">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                    @endif
                </div>
            </div>
        </header>

        <main class="mx-auto w-full min-w-0 max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
            <x-flash />
            @yield('content')
        </main>

        <footer class="border-t border-line/80 py-4">
            <p class="mx-auto max-w-7xl px-4 font-mono text-[10px] uppercase tracking-[0.18em] text-faint sm:px-6 lg:px-8">
                Grobook &mdash; sistem pengajuan naskah publikasi &middot; BPS Provinsi Sumatera Selatan
            </p>
        </footer>
    </div>
</body>
</html>
