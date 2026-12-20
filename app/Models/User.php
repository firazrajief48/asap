<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasIndonesianLabels;

    protected $fillable = ['role_id', 'name', 'username', 'email', 'password', 'agency_name', 'position', 'phone', 'is_active', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean', 'last_login_at' => 'datetime'];
    }

    public function role(): BelongsTo { return $this->belongsTo(Role::class); }
    public function reportedReports(): HasMany { return $this->hasMany(Report::class, 'reporter_user_id'); }
    public function assignedReports(): HasMany { return $this->hasMany(Report::class, 'assigned_to_user_id'); }
    public function uploadedEvidences(): HasMany { return $this->hasMany(ReportEvidence::class, 'uploaded_by_user_id'); }
    public function createdAssignments(): HasMany { return $this->hasMany(ReportAssignment::class, 'assigned_by_user_id'); }
    public function assignedReportAssignments(): HasMany { return $this->hasMany(ReportAssignment::class, 'assigned_to_user_id'); }
    public function statusLogs(): HasMany { return $this->hasMany(StatusLog::class, 'changed_by_user_id'); }
    public function smokeAdvisories(): HasMany { return $this->hasMany(SmokeAdvisory::class, 'created_by_user_id'); }
    public function escalations(): HasMany { return $this->hasMany(Escalation::class, 'escalated_by_user_id'); }
    public function auditLogs(): HasMany { return $this->hasMany(AuditLog::class); }

    public function getStatusLabelAttribute(): string { return $this->is_active ? 'Aktif' : 'Tidak aktif'; }

    public function getRoleSlugAttribute(): ?string
    {
        return $this->role?->slug;
    }

    public function hasRole(string|array $roles): bool
    {
        return $this->is_active
            && in_array($this->roleSlug, (array) $roles, true);
    }
}