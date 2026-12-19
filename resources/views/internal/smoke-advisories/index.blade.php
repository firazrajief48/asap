@extends('layouts.app', ['title' => 'Kelola informasi dampak asap — ASAP'])

@section('content')
<div class="shell section">
    <div class="section-head"><div><div class="eyebrow">Ruang kerja operator</div><h1>Informasi dampak asap</h1><p class="lead">Kelola imbauan, titik layanan/pengungsian, dan pemberitahuan darurat untuk masyarakat.</p></div><a class="button" href="{{ route('internal.smoke-advisories.create') }}">+ Tambah informasi</a></div>
    @if (session('success'))<div class="notice">{{ session('success') }}</div>@endif
    <div class="card table-scroll" style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;min-width:760px"><thead><tr><th style="text-align:left;padding:12px;border-bottom:2px solid var(--line)">Informasi</th><th style="text-align:left;padding:12px;border-bottom:2px solid var(--line)">Status</th><th style="text-align:left;padding:12px;border-bottom:2px solid var(--line)">Dibuat</th><th style="text-align:right;padding:12px;border-bottom:2px solid var(--line)">Aksi</th></tr></thead><tbody>
        @forelse ($advisories as $advisory)<tr><td style="padding:16px 12px;border-bottom:1px solid var(--line)"><span class="pill">{{ $advisory->advisory_type_label }}</span><strong style="display:block;margin-top:7px">{{ $advisory->title }}</strong><span class="hint">{{ $advisory->severity_label }}</span></td><td style="padding:16px 12px;border-bottom:1px solid var(--line)">{{ $advisory->status_label }}@if ($advisory->is_emergency)<br><span class="pill emergency-pill">Darurat</span>@endif</td><td style="padding:16px 12px;border-bottom:1px solid var(--line)">{{ $advisory->created_at->format('d/m/Y H:i') }}</td><td style="padding:16px 12px;border-bottom:1px solid var(--line);text-align:right"><a class="button secondary" href="{{ route('internal.smoke-advisories.edit', $advisory) }}">Ubah</a>@if ($advisory->is_published)<form style="display:inline" method="post" action="{{ route('internal.smoke-advisories.archive', $advisory) }}">@csrf @method('PATCH') <button class="button secondary" type="submit" onclick="return confirm('Arsipkan informasi ini?')">Arsipkan</button></form>@endif</td></tr>@empty<tr><td colspan="4" style="padding:30px;text-align:center">Belum ada informasi yang dibuat.</td></tr>@endforelse
        </tbody></table>
        <div style="margin-top:20px">{{ $advisories->links() }}</div>
    </div>
</div>
@endsection

@push('head')<style>.emergency-pill{background:#fee2e2;color:#991b1b}html.dark .emergency-pill{background:#450a0a;color:#fecaca}</style>@endpush