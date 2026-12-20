<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use App\Support\RoleSlug;

class ReportPolicy
{
    public function viewAny(User $user): bool { return $this->hasRole($user, RoleSlug::INTERNAL); }
    public function view(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::PIMPINAN, RoleSlug::OPERATOR_PUSAT]) || ($this->hasRole($user, RoleSlug::PETUGAS_LAPANGAN) && $report->assigned_to_user_id === $user->id); }
    public function viewPersonalData(User $user, Report $report): bool { return $this->hasRole($user, RoleSlug::PERSONAL_DATA); }
    public function viewEvidence(User $user, Report $report): bool { return $this->hasRole($user, RoleSlug::EVIDENCE); }
    public function create(User $user): bool { return $this->hasRole($user, RoleSlug::INTERNAL); }
    public function verify(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT]); }
    public function changePriority(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT]); }
    public function assign(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT]); }
    public function changeStatus(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT]); }
    public function escalate(User $user, Report $report): bool { return $this->hasRole($user, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT, RoleSlug::PIMPINAN]); }

    private function hasRole(User $user, array|string $roles): bool
    {
        return $user->is_active && $user->role && in_array($user->role->slug, (array) $roles, true);
    }
}