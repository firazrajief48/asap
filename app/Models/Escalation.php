<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Escalation extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['report_id', 'escalation_rule_id', 'escalated_by_user_id', 'target_agency_name', 'target_role_slug', 'status', 'due_at', 'triggered_at', 'acknowledged_at', 'resolved_at', 'reason', 'resolution_note'];
    protected function casts(): array { return ['due_at' => 'datetime', 'triggered_at' => 'datetime', 'acknowledged_at' => 'datetime', 'resolved_at' => 'datetime']; }
    public function report(): BelongsTo { return $this->belongsTo(Report::class); }
    public function rule(): BelongsTo { return $this->belongsTo(EscalationRule::class, 'escalation_rule_id'); }
    public function escalatedBy(): BelongsTo { return $this->belongsTo(User::class, 'escalated_by_user_id'); }
    public function scopeStatus($query, string $status) { return $query->where('status', $status); }
    public function scopeOpen($query) { return $query->whereNotIn('status', ['selesai']); }
    public function getStatusLabelAttribute(): ?string { return $this->labelFor($this->status, ['terpicu' => 'Terpicu', 'dikirim' => 'Dikirim', 'diterima' => 'Diterima', 'ditangani' => 'Ditangani', 'selesai' => 'Selesai']); }
}