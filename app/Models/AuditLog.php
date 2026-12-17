<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory, HasIndonesianLabels;

    public $timestamps = false;
    protected $fillable = ['user_id', 'action', 'auditable_type', 'auditable_id', 'route_name', 'ip_address', 'user_agent', 'accessed_sensitive_data', 'accessed_evidence', 'old_values', 'new_values', 'metadata', 'created_at'];
    protected function casts(): array { return ['auditable_id' => 'integer', 'accessed_sensitive_data' => 'boolean', 'accessed_evidence' => 'boolean', 'old_values' => 'array', 'new_values' => 'array', 'metadata' => 'array', 'created_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function scopeAction($query, string $action) { return $query->where('action', $action); }
    public function scopeSensitive($query) { return $query->where('accessed_sensitive_data', true); }
    public function scopeEvidenceAccess($query) { return $query->where('accessed_evidence', true); }
    public function getLabelAttribute(): string { return ucwords(str_replace(['_', '-'], ' ', $this->action)); }
}