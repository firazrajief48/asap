@extends('layouts.app', ['title' => 'Informasi dampak asap — ASAP'])

@section('content')
<div class="shell section">
    <div class="section-head">
        <div>
            <div class="eyebrow">Informasi untuk masyarakat</div>
            <h1>Waspada dampak asap</h1>
            <p class="lead">Ikuti imbauan keselamatan dan kesehatan terbaru. Jika ada keadaan darurat, utamakan keselamatan dan hubungi layanan setempat.</p>
        </div>
        <a class="button secondary" href="{{ url('/') }}">Kembali ke beranda</a>
    </div>

    @if ($advisories->isEmpty())
        <div class="card"><h2>Belum ada pemberitahuan aktif</h2><p>Saat ini belum ada informasi dampak asap yang perlu diikuti. Tetap jaga kesehatan dan periksa kembali halaman ini bila kondisi berubah.</p></div>
    @else
        @foreach (['darurat' => 'Pemberitahuan darurat', 'keselamatan' => 'Imbauan keselamatan', 'kesehatan' => 'Imbauan kesehatan', 'layanan_pengungsian' => 'Titik layanan dan pengungsian'] as $type => $heading)
            @if ($advisories->has($type))
                <section class="section" style="padding-top:22px" aria-labelledby="heading-{{ $type }}">
                    <div class="section-head"><div><h2 id="heading-{{ $type }}">{{ $heading }}</h2><p>{{ $advisories[$type]->count() }} informasi aktif</p></div></div>
                    <div class="grid">
                        @foreach ($advisories[$type] as $advisory)
                            <article class="card advisory-{{ $advisory->severity_level }}">
                                <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap"><span class="pill">{{ $advisory->severity_label }}</span>@if ($advisory->is_emergency)<span class="pill emergency-pill">DARURAT</span>@endif</div>
                                <h3 style="margin-top:16px">{{ $advisory->title }}</h3>
                                <p style="white-space:pre-line">{{ $advisory->message }}</p>
                                @if ($type === 'layanan_pengungsian')
                                    <div class="notice" style="margin-bottom:0"><strong>{{ $advisory->service_name }}</strong><br>{{ $advisory->service_address }}@if ($advisory->service_phone)<br>Telepon: {{ $advisory->service_phone }}@endif</div>
                                    @if ($advisory->latitude !== null && $advisory->longitude !== null)<p class="hint" style="margin-top:12px">Lokasi: {{ $advisory->latitude }}, {{ $advisory->longitude }}</p>@endif
                                @endif
                                @if ($advisory->starts_at || $advisory->ends_at)<p class="hint" style="margin-top:14px">Berlaku: {{ $advisory->starts_at?->translatedFormat('d M Y H:i') ?? 'sekarang' }} — {{ $advisory->ends_at?->translatedFormat('d M Y H:i') ?? 'sampai ada pemberitahuan berikutnya' }}</p>@endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    @endif
</div>
@endsection

@push('head')<style>
    .advisory-darurat { border-top:5px solid #b91c1c; }
    .advisory-siaga { border-top:5px solid #c2410c; }
    .advisory-waspada { border-top:5px solid #a16207; }
    .advisory-informasi { border-top:5px solid #0f766e; }
    .emergency-pill { background:#fee2e2; color:#991b1b; }
    html.dark .advisory-darurat { border-top-color:#f87171; }
    html.dark .advisory-siaga { border-top-color:#fb923c; }
    html.dark .advisory-waspada { border-top-color:#facc15; }
    html.dark .advisory-informasi { border-top-color:#2dd4bf; }
    html.dark .emergency-pill { background:#450a0a; color:#fecaca; }
</style>@endpush