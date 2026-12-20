<?php

namespace App\Http\Controllers\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class InternalAuthController
{
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['login' => ['required', 'string'], 'password' => ['required', 'string']]);
        $login = strtolower(trim($data['login']));
        $key = 'internal-login:'.$login.'|'.$request->ip();

        abort_if(RateLimiter::tooManyAttempts($key, 5), 429, 'Terlalu banyak percobaan login.');

        $user = User::query()
            ->where('is_active', true)
            ->where(function ($query) use ($login): void {
                $query->whereRaw('LOWER(username) = ?', [$login])
                    ->orWhereRaw('LOWER(email) = ?', [$login]);
            })
            ->first();

        if (! $user || ! Auth::guard('web')->attempt(['id' => $user->id, 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            AuditLog::create(['action' => 'login_gagal', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent(), 'metadata' => ['login' => $login]]);
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();
        AuditLog::create(['user_id' => $user->id, 'action' => 'login', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);

        $redirectUrl = match ($user->roleSlug) {
            'admin_dinas' => route('internal.admin.dashboard'),
            'pimpinan' => route('internal.pimpinan.dashboard'),
            'operator_pusat' => route('internal.operator.dashboard'),
            'petugas_lapangan' => route('internal.petugas.tasks'),
            'mitra_bnpb' => route('internal.mitra.bnpb.dashboard'),
            'mitra_polri' => route('internal.mitra.polri.burning'),
            'mitra_bpbd_damkar' => route('internal.mitra.bpbd.assignments'),
            default => route('internal.login.form'),
        };

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Login berhasil.', 'redirect_url' => $redirectUrl, 'user' => $user->load('role')]);
        }

        return redirect()->to($redirectUrl)->with('success', 'Login berhasil.');
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            AuditLog::create(['user_id' => $user->id, 'action' => 'logout', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);
        }
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logout berhasil.']);
        }

        return redirect()->route('internal.login.form')->with('success', 'Logout berhasil.');
    }
}