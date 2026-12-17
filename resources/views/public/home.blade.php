@extends('layouts.app', ['title' => 'ASAP — Lapor dan tetap aman'])

@section('content')
<section class="shell hero">
    <div>
        <div class="eyebrow">Akses cepat untuk warga</div>
        <h1>Asap terlihat? <span class="text-asap-500">Laporkan sekarang.</span></h1>
        <p class="lead">Bantu tim merespons lebih cepat. Kirim laporan dalam beberapa langkah, lalu pantau progresnya dengan tiket laporan.</p>
        <div class="actions"><a class="button" href="{{ url('/lapor') }}">Buat laporan sekarang</a><a class="button secondary" href="{{ url('/cek-tiket') }}">Cek tiket laporan</a></div>
    </div>
    <aside class="hero-card" aria-label="Pesan keselamatan">
        <div class="icon" aria-hidden="true">🌫️</div><h2>Utamakan napas aman</h2>
        <p>Jika udara terasa pekat, gunakan masker, kurangi aktivitas luar, dan pindah ke ruang dengan sirkulasi udara yang lebih baik.</p>
    </aside>
</section>
<section class="section shell" id="dampak-asap">
    <div class="section-head"><div><div class="eyebrow">Tetap terinformasi</div><h2>Dampak asap hari ini</h2></div><p>Info penting untuk kamu dan keluarga.</p></div>
    <div class="grid">
        @forelse($advisories ?? [] as $advisory)
            <article class="card"><span class="pill">{{ $advisory->severity_level ?? 'informasi' }}</span><h3>{{ $advisory->title }}</h3><p>{{ $advisory->message }}</p>@if($advisory->service_phone)<p style="margin-top:12px"><strong>Butuh bantuan:</strong> {{ $advisory->service_phone }}</p>@endif</article>
        @empty
            <article class="card"><span class="pill">Kesehatan</span><h3>Jaga kelompok rentan</h3><p>Anak-anak, lansia, ibu hamil, dan orang dengan asma sebaiknya membatasi aktivitas di luar saat asap pekat.</p></article>
            <article class="card"><span class="pill">Keselamatan</span><h3>Kenali tanda bahaya</h3><p>Segera cari bantuan jika mengalami sesak napas, nyeri dada, pusing berat, atau bibir membiru.</p></article>
            <article class="card"><span class="pill">Darurat</span><h3>Jika ada api aktif</h3><p>Menjauh dari titik api, jangan menerobos asap, dan laporkan lokasi dengan koordinat yang akurat.</p></article>
        @endforelse
    </div>
</section>
<section class="section shell" id="cara-aman"><div class="card"><div class="eyebrow">Langkah singkat</div><h2>Laporkan dengan aman</h2><div class="grid"><p><strong>01 · Menjauh</strong><br>Pastikan kamu berada di tempat aman sebelum mengirim laporan.</p><p><strong>02 · Catat lokasi</strong><br>Gunakan titik lokasi dan tambahkan keterangan yang kamu lihat.</p><p><strong>03 · Simpan tiket</strong><br>Tiket membantu kamu mengecek perkembangan laporan.</p></div></div></section>
@endsection