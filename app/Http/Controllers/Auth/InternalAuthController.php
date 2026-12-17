<?php

namespace App\Http\Controllers\Auth;

use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class InternalAuthController
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $key = 'internal-login:'.strtolower($data['email']).'|'.$request->ip();

        abort_if(RateLimiter::tooManyAttempts($key, 5), 429, 'Terlalu banyak percobaan login.');

        if (! Auth::guard('web')->attempt(['email' => $data['email'], 'password' => $data['password'], 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            AuditLog::create(['action' => 'login_gagal', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent(), 'metadata' => ['email' => $data['email']]]);
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();
        AuditLog::create(['user_id' => $user->id, 'action' => 'login', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);

        return response()->json(['message' => 'Login berhasil.', 'user' => $user->load('role')]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            AuditLog::create(['user_id' => $user->id, 'action' => 'logout', 'route_name' => $request->route()?->getName(), 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);
        }
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logout berhasil.']);
    }
}