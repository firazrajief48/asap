@extends('layouts.app', ['title' => 'Login internal — ASAP'])
@section('content')
<div class="shell form-wrap" style="max-width:560px">
    <div class="form-card">
        <div class="login-identity"><img class="h-9 w-9" src="{{ asset('images/asap-mark.png') }}" alt="Logo ASAP — Lapor Cepat, Tangani Tepat"><img class="h-9 w-auto" src="{{ asset('images/unesa.png') }}" alt="Logo Universitas Negeri Surabaya"><span class="unesa-label">UNESA</span></div>
        <div class="eyebrow">Ruang kerja internal</div>
        <h1 class="text-4xl sm:text-5xl">Selamat datang kembali</h1>
        <p class="lead">Masuk untuk memproses laporan dan mengelola informasi dampak asap.</p>
        <div id="login-result" aria-live="polite"></div>
        <form id="login-form" action="{{ route('internal.login') }}" method="post">
            @csrf
            <div class="field">
                <label for="login">Username atau Email</label>
                <input id="login" name="login" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required>
            </div>
            <div class="field mt-4">
                <label for="password">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="pr-14">
                    <button id="password-toggle" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700" type="button" aria-label="Tampilkan password" aria-pressed="false" title="Tampilkan password">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                    </button>
                </div>
            </div>
            <label class="check my-4"><input type="checkbox" name="remember" value="1"><span>Ingat perangkat ini</span></label>
            <button class="button" type="submit">Masuk ke dashboard</button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const passwordInput = document.querySelector('#password');
    const passwordToggle = document.querySelector('#password-toggle');
    passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
        passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        passwordToggle.title = isVisible ? 'Tampilkan password' : 'Sembunyikan password';
    });

    document.querySelector('#login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.currentTarget;
        const result = document.querySelector('#login-result');
        result.innerHTML = '<div class="notice">Memeriksa akun…</div>';
        try {
            const response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: new FormData(form) });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(' ') || 'Login gagal.');
            window.location.assign(data.redirect_url);
        } catch (error) {
            result.innerHTML = `<div class="notice error">${error.message}</div>`;
        }
    });
</script>
@endpush