<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak — ASAP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-slate-50 p-6 dark:bg-slate-950">
    <main class="w-full max-w-xl rounded-3xl border border-line bg-white p-8 text-center shadow-xl dark:border-slate-700 dark:bg-slate-900 sm:p-12">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100 text-2xl font-black text-red-700 dark:bg-red-950 dark:text-red-200">403</div>
        <p class="eyebrow">Akses terbatas</p>
        <h1 class="mt-3 text-3xl font-black text-ink-900 dark:text-white">Halaman ini bukan kewenangan Anda</h1>
        <p class="mt-4 text-ink-600 dark:text-slate-300">Role akun Anda tidak diizinkan membuka halaman tersebut. Silakan kembali ke dashboard Anda atau masuk menggunakan akun yang sesuai.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a class="button secondary" href="{{ url('/') }}">Ke halaman utama</a>
            @auth <a class="button" href="{{ url()->previous() }}">Kembali</a> @else <a class="button" href="{{ route('internal.login.form') }}">Login internal</a> @endauth
        </div>
    </main>
</body>
</html>