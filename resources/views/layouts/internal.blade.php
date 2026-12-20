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
            'admin_dinas' => [['label' => 'Dashboard', 'url' => route('internal.admin.dashboard'), 'icon' => '⌂'], ['label' => 'Manajemen akun', 'url' => route('internal.admin.users'), 'icon' => '♙'], ['label' => 'SLA & eskalasi', 'url' => route('internal.admin.sla'), 'icon' => '◷'], ['label' => 'Audit log', 'url' => route('internal.admin.audit'), 'icon' => '▤'], ['label' => 'Laporan operasional', 'url' => route('internal.operational-reports.index'), 'icon' => '▣'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => '◈']],
            'pimpinan' => [['label' => 'Dashboard', 'url' => route('internal.pimpinan.dashboard'), 'icon' => '⌂'], ['label' => 'Laporan tereskalasi', 'url' => route('internal.leadership.escalations'), 'icon' => '⚠'], ['label' => 'Peta sebaran', 'url' => route('internal.leadership.map'), 'icon' => '⌖']],
            'operator_pusat' => [['label' => 'Dashboard', 'url' => route('internal.operator.dashboard'), 'icon' => '⌂'], ['label' => 'Laporan operasional', 'url' => route('internal.operational-reports.index'), 'icon' => '▣'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => '◈']],
            'petugas_lapangan' => [['label' => 'Tugas saya', 'url' => route('internal.petugas.tasks'), 'icon' => '✓']],
            'mitra_bnpb' => [['label' => 'Dashboard BNPB', 'url' => route('internal.mitra.bnpb.dashboard'), 'icon' => '⌂']],
            'mitra_polri' => [['label' => 'Dugaan pembakaran', 'url' => route('internal.mitra.polri.burning'), 'icon' => '⌂']],
            'mitra_bpbd_damkar' => [['label' => 'Penugasan', 'url' => route('internal.mitra.bpbd.assignments'), 'icon' => '⌂'], ['label' => 'Informasi asap', 'url' => route('internal.smoke-advisories.index'), 'icon' => '◈']],
            default => [],
        };
    @endphp
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-line bg-white dark:border-slate-800 dark:bg-slate-900 lg:min-h-screen lg:w-72 lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between gap-3 px-5 py-5 lg:block">
                <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline"><img class="h-10 w-10 object-contain" src="{{ asset('images/asap-mark.png') }}" alt="Logo ASAP"><span><strong class="block text-lg">ASAP</strong><small class="text-xs text-ink-600 dark:text-slate-400">Ruang kerja internal</small></span></a>
                <button type="button" class="rounded-xl border border-line px-3 py-2 text-sm font-bold lg:hidden" onclick="document.querySelector('#internal-menu').classList.toggle('hidden')" aria-label="Buka menu">☰</button>
            </div>
            <nav id="internal-menu" class="hidden space-y-1 px-3 pb-4 lg:block" aria-label="Menu internal">
                <p class="px-3 pb-2 pt-4 text-xs font-black uppercase tracking-widest text-ink-600 dark:text-slate-400">Menu utama</p>
                @foreach ($menus as $menu)
                    <a href="{{ $menu['url'] }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-bold transition hover:bg-asap-50 hover:text-asap-700 dark:hover:bg-slate-800 dark:hover:text-orange-300"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-asap-100 text-asap-700 dark:bg-slate-800 dark:text-orange-300">{{ $menu['icon'] }}</span>{{ $menu['label'] }}</a>
                @endforeach
            </nav>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="border-b border-line bg-white/90 dark:border-slate-800 dark:bg-slate-900/90">
                <div class="flex min-h-20 items-center justify-between gap-4 px-5 sm:px-8">
                    <div><p class="text-sm text-ink-600 dark:text-slate-400">{{ now()->isoFormat('dddd, D MMMM Y') }}</p><h1 class="text-xl font-black sm:text-2xl">{{ $heading ?? 'Ruang kerja ASAP' }}</h1></div>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <button class="theme-toggle rounded-xl border border-line bg-white p-2 dark:bg-slate-800" type="button" aria-label="Aktifkan mode gelap"><span class="sun-icon">☀</span><span class="moon-icon">☾</span></button>
                        <div class="hidden text-right sm:block"><strong class="block text-sm">{{ auth()->user()->name }}</strong><span class="text-xs text-ink-600 dark:text-slate-400">{{ $role?->name }}</span></div>
                        <form method="post" action="{{ route('internal.logout') }}">@csrf<button class="rounded-xl border border-red-200 px-3 py-2 text-sm font-bold text-red-700 transition hover:bg-red-50 dark:border-red-900 dark:text-red-300 dark:hover:bg-red-950" type="submit">Keluar</button></form>
                    </div>
                </div>
            </header>
            <main class="px-5 py-7 sm:px-8 sm:py-10">@if (session('success'))<div class="notice mb-6">{{ session('success') }}</div>@endif @yield('content')</main>
        </div>
    </div>
    <script>const b=document.querySelector('.theme-toggle');b?.addEventListener('click',()=>{const d=document.documentElement.classList.toggle('dark');localStorage.setItem('asap-theme',d?'dark':'light')});</script>
</body>
</html>