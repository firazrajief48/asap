<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\EscalationRule;
use App\Models\Role;
use App\Models\SlaRule;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function users(): View
    {
        return view('internal.admin.users', ['users' => User::with('role')->orderBy('name')->paginate(20), 'roles' => Role::orderBy('name')->get()]);
    }

    public function storeUser(Request $request, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'email' => 'required|email|max:150|unique:users,email', 'password' => 'required|string|min:12', 'role_id' => 'required|exists:roles,id', 'agency_name' => 'nullable|string|max:150', 'position' => 'nullable|string|max:100', 'phone' => 'nullable|string|max:30']);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data + ['is_active' => true]);
        $audit->record('kelola_user', $user, ['event' => 'buat_user'], [], ['name' => $user->name, 'email' => $user->email, 'role_id' => $user->role_id]);
        return back()->with('success', 'Akun internal berhasil dibuat.');
    }

    public function toggleUser(User $user, AuditLogService $audit): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 422, 'Akun Anda sendiri tidak dapat dinonaktifkan.');
        $old = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);
        $audit->record('kelola_user', $user, ['event' => $user->is_active ? 'aktifkan_user' : 'nonaktifkan_user'], $old, ['is_active' => $user->is_active]);
        return back()->with('success', 'Status akun diperbarui.');
    }

    public function sla(): View
    {
        return view('internal.admin.sla', ['rules' => SlaRule::orderBy('priority_level')->get(), 'legacyRules' => EscalationRule::orderBy('priority_level')->get()]);
    }

    public function updateSla(Request $request, SlaRule $slaRule, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'response_time_minutes' => 'required|integer|min:1|max:10080', 'escalation_after_minutes' => 'nullable|integer|min:1|max:10080', 'target_role_slug' => 'nullable|string|max:50', 'is_active' => 'nullable|boolean']);
        $old = $slaRule->only(array_keys($data));
        $slaRule->update($data + ['is_active' => $request->boolean('is_active')]);
        $audit->record('ubah_sla', $slaRule, [], $old, $slaRule->only(array_keys($data)));
        return back()->with('success', 'Aturan SLA diperbarui dan tercatat di audit log.');
    }

    public function audit(): View
    {
        return view('internal.admin.audit', ['logs' => AuditLog::with('user')->latest('created_at')->paginate(30)]);
    }
}