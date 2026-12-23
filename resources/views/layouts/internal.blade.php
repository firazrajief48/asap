<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard internal — ASAP' }}</title>
    <script>try{const t=localStorage.getItem('asap-theme');document.documentElement.classList.toggle('dark',t==='dark'||(!t&&matchMedia('(prefers-color-scheme: dark)').matches))}catch(e){}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-full bg-slate-50 text-ink-900 dark:bg-slate-950 dark:text-slate-100">
    @php
        $role = auth()->user()->role;
        $menus = match ($role?->slug) {
            'admin_dinas' => [['label' => 'Dashboard', 'url' => route('internal.admin.dashboard'), 'icon' => 'dashboard'], ['label' => 'Manajemen akun', 'url' => route('internal.admin.users'), 'icon' => 'users'], ['label' => 'SLA & eskalasi', 'url' => route('internal.admin.sla'), 'icon' => 'clock'], ['label' => 'Audit log', 'url' => route('internal.admin.audit'), 'icon' => 'audit'], ['label' => 'Laporan operasional', 'url' => route('internal.operational-reports.index'), 'icon' => 'reports'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => 'smoke']],
            'pimpinan' => [['label' => 'Dashboard', 'url' => route('internal.leadership.dashboard'), 'icon' => 'dashboard'], ['label' => 'Laporan tereskalasi', 'url' => route('internal.leadership.escalations'), 'icon' => 'alert'], ['label' => 'Peta sebaran', 'url' => route('internal.leadership.map'), 'icon' => 'map']],
            'operator_pusat' => [['label' => 'Dashboard', 'url' => route('internal.operator.dashboard'), 'icon' => 'dashboard'], ['label' => 'Laporan operasional', 'url' => route('internal.operational-reports.index'), 'icon' => 'reports'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => 'smoke']],
            'petugas_lapangan' => [['label' => 'Tugas saya', 'url' => route('internal.petugas.tasks'), 'icon' => 'tasks']],
            'mitra_bnpb' => [['label' => 'Dashboard BNPB', 'url' => route('internal.mitra.bnpb.dashboard'), 'icon' => 'dashboard']],
            'mitra_polri' => [['label' => 'Dugaan pembakaran', 'url' => route('internal.mitra.polri.burning'), 'icon' => 'burning']],
            'mitra_bpbd_damkar' => [['label' => 'Penugasan', 'url' => route('internal.mitra.bpbd.assignments'), 'icon' => 'tasks'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => 'smoke']],
            default => [],
        };
    @endphp
    <div id="internal-shell" class="internal-shell isolate flex h-screen min-h-screen w-full overflow-x-hidden overflow-y-hidden">
        <div id="internal-backdrop" class="internal-backdrop fixed inset-0 z-40 hidden pointer-events-none bg-slate-950/35" aria-hidden="true"></div>
        <aside id="internal-sidebar" class="internal-sidebar fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full shrink-0 flex-col overflow-hidden border-r border-line bg-white shadow-2xl transition-transform duration-200 ease-out dark:border-slate-800 dark:bg-slate-900">
            <div class="sidebar-header flex shrink-0 items-center justify-between gap-3 px-5 py-5">
                <a href="{{ url('/') }}" class="sidebar-brand flex min-w-0 items-center gap-3 no-underline"><img class="h-10 w-10 shrink-0 object-contain" src="{{ asset('images/asap-mark.png') }}" alt="Logo ASAP"><span class="sidebar-label min-w-0"><strong class="block text-lg">ASAP</strong><small class="text-xs text-ink-600 dark:text-slate-400">Ruang kerja internal</small></span></a>
                <button type="button" class="sidebar-close flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-line transition hover:border-asap-500 hover:text-asap-700 dark:hover:text-orange-300" aria-label="Tutup menu" title="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"></path></svg>
                </button>
            </div>
            <nav id="internal-menu" class="min-h-0 flex-1 space-y-1 overflow-y-auto overscroll-contain px-3 pb-4" aria-label="Menu internal">
                <p class="sidebar-label pb-2 pt-4 text-xs font-black uppercase tracking-widest text-ink-600 dark:text-slate-400">Menu utama</p>
                @foreach ($menus as $menu)
                    <a href="{{ $menu['url'] }}" title="{{ $menu['label'] }}" class="internal-menu-link flex min-w-0 items-center gap-3 rounded-xl px-2 py-2 font-bold transition hover:bg-asap-50 hover:text-asap-700 dark:hover:bg-slate-800 dark:hover:text-orange-300"><span class="menu-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-asap-100 text-asap-700 dark:bg-slate-800 dark:text-orange-300">
                        @switch($menu['icon'])
                            @case('dashboard') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> @break
                            @case('users') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg> @break
                            @case('clock') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> @break
                            @case('audit') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/></svg> @break
                            @case('reports') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"/><path d="M4 19h16M8 15v-4M12 15V7M16 15v-2"/></svg> @break
                            @case('smoke') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 17c0-2 2-2 2-4s-2-2-2-4M12 19c0-2 2-2 2-4s-2-2-2-4M19 17c0-2 2-2 2-4s-2-2-2-4"/></svg> @break
                            @case('alert') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10.3 3.2 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.2a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/></svg> @break
                            @case('map') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3-6-3Z"/><path d="M9 3v15m6-12v15"/></svg> @break
                            @case('tasks') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 11 3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg> @break
                            @case('burning') <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22a7 7 0 0 0 7-7c0-4-3-6-5-9l-2 4c-1-2-3-3-3-6-3 2-5 6-5 10a7 7 0 0 0 8 8Z"/><path d="M12 22a3 3 0 0 0 3-3c0-2-1-3-2-4l-1 2c-1-1-2-2-2-3-1 1-2 3-2 5a4 4 0 0 0 4 3Z"/></svg> @break
                        @endswitch
                    </span><span class="sidebar-label truncate">{{ $menu['label'] }}</span></a>
                @endforeach
            </nav>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <header class="z-10 shrink-0 border-b border-line bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90">
                <div class="flex min-h-20 items-center justify-between gap-4 px-5 sm:px-8">
                    <div class="flex min-w-0 items-center gap-3"><button id="sidebar-toggle-mobile" class="relative z-30 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-line bg-white transition hover:border-asap-500 hover:text-asap-700 dark:bg-slate-800 dark:hover:text-orange-300" type="button" aria-label="Buka sidebar" title="Buka sidebar" aria-expanded="false" aria-controls="internal-sidebar"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg><span class="sr-only">Buka sidebar</span></button><div class="min-w-0"><p class="text-sm text-ink-600 dark:text-slate-400">{{ now()->isoFormat('dddd, D MMMM Y') }}</p><h1 class="truncate text-xl font-black sm:text-2xl">{{ $heading ?? 'Ruang kerja ASAP' }}</h1></div></div>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <button class="theme-toggle inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-line bg-white p-0 transition hover:border-asap-500 hover:text-asap-700 dark:bg-slate-800 dark:hover:text-orange-300" type="button" aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti mode gelap atau terang">
                            <svg class="theme-toggle-icon block h-5 w-5 shrink-0" data-theme-icon="sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l-1.41-1.41M17.66 6.34l-1.41-1.41"></path></svg>
                            <svg class="theme-toggle-icon block h-5 w-5 shrink-0" data-theme-icon="moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.5 6.5 0 0 0 21 12.8Z"></path></svg>
                        </button>
                        <div class="hidden text-right sm:block"><strong class="block text-sm">{{ auth()->user()->name }}</strong><span class="text-xs text-ink-600 dark:text-slate-400">{{ $role?->name }}</span></div>
                        <form method="post" action="{{ route('internal.logout') }}">@csrf<button class="rounded-xl border border-red-200 px-3 py-2 text-sm font-bold text-red-700 transition hover:bg-red-50 dark:border-red-900 dark:text-red-300 dark:hover:bg-red-950" type="submit">Keluar</button></form>
                    </div>
                </div>
            </header>
            <main class="min-h-0 w-full flex-1 overflow-y-auto overflow-x-hidden px-5 py-7 sm:px-8 sm:py-10">@if (session('success'))<div class="notice mb-6">{{ session('success') }}</div>@endif @yield('content')</main>
        </div>
    </div>
</body>
</html>