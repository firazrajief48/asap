<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EscalationRule extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['priority_level', 'response_time_minutes', 'target_agency_name', 'target_role_slug', 'description', 'is_active'];
    protected function casts(): array { return ['response_time_minutes' => 'integer', 'is_active' => 'boolean']; }
    public function escalations(): HasMany { return $this->hasMany(Escalation::class); }
    public function scopePriority($query, string $level) { return $query->where('priority_level', $level); }
    public function scopeActive($query) { return $query->where('is_active', true); }
    public function getPriorityLabelAttribute(): ?string { return $this->labelFor($this->priority_level, ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'kritis' => 'Kritis']); }
    public function getStatusLabelAttribute(): string { return $this->is_active ? 'Aktif' : 'Tidak aktif'; }
}