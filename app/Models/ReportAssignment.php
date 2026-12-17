<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAssignment extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['report_id', 'assigned_by_user_id', 'assigned_to_user_id', 'agency_name', 'unit_name', 'contact_phone', 'assignment_status', 'assignment_note', 'assigned_at', 'accepted_at', 'completed_at'];
    protected function casts(): array { return ['assigned_at' => 'datetime', 'accepted_at' => 'datetime', 'completed_at' => 'datetime']; }
    public function report(): BelongsTo { return $this->belongsTo(Report::class); }
    public function assigner(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by_user_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to_user_id'); }
    public function scopeStatus($query, string $status) { return $query->where('assignment_status', $status); }
    public function getStatusLabelAttribute(): ?string { return $this->labelFor($this->assignment_status, ['ditugaskan' => 'Ditugaskan', 'diterima' => 'Diterima', 'dalam_perjalanan' => 'Dalam Perjalanan', 'di_lokasi' => 'Di Lokasi', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan']); }
}