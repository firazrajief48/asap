@extends('layouts.internal', ['title' => 'Dashboard internal — ASAP', 'heading' => 'Dashboard '.$user->role->name])

@section('content')
<div class="mx-auto max-w-7xl">
    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div><p class="eyebrow">Ruang kerja {{ $user->role->name }}</p><h2 class="mt-2 text-3xl font-black sm:text-4xl">Selamat datang, {{ $user->name }}</h2><p class="lead mt-3">Pantau informasi dan pekerjaan yang sesuai dengan kewenangan akun Anda.</p></div>
        <span class="pill">Akun aktif</span>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        <article class="card"><div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-asap-100 text-xl text-asap-700 dark:bg-orange-950 dark:text-orange-200">◉</div><h3>Akses berbasis peran</h3><p>Menu dan halaman yang tampil disesuaikan dengan role {{ $user->role->name }}.</p></article>
        <article class="card"><div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-100 text-xl text-teal-700 dark:bg-teal-950 dark:text-teal-200">✓</div><h3>Siap digunakan</h3><p>Kerangka dashboard ini menjadi titik awal untuk modul operasional Tahap berikutnya.</p></article>
        <article class="card"><div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-xl text-slate-700 dark:bg-slate-800 dark:text-slate-200">⌁</div><h3>Kolaborasi ASAP</h3><p>Koordinasi penanganan api dan penyelamatan dalam satu ruang kerja terintegrasi.</p></article>
    </div>
    <div class="mt-6 rounded-2xl border border-dashed border-line bg-white p-6 dark:border-slate-700 dark:bg-slate-900"><p class="text-sm font-bold text-ink-600 dark:text-slate-400">Status sistem</p><p class="mt-2 text-lg font-black">Dashboard {{ $user->role->name }} berhasil dimuat.</p><p class="mt-1 text-ink-600 dark:text-slate-400">Gunakan sidebar untuk membuka fitur yang diizinkan untuk akun ini.</p></div>
</div>
@endsection