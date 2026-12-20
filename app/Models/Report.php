<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['ticket_code', 'region_id', 'village_id', 'reporter_user_id', 'assigned_to_user_id', 'report_type', 'urgency_level', 'priority_level', 'latitude', 'longitude', 'location_accuracy_m', 'location_source', 'address_note', 'occurred_at', 'reported_at', 'handling_status', 'description', 'field_notes', 'verified_at', 'is_anonymous', 'reporter_name', 'reporter_email', 'reporter_phone', 'identity_consent_at', 'privacy_notice_version', 'identity_expires_at', 'is_suspected_arson', 'arson_notes'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'location_accuracy_m' => 'decimal:2', 'occurred_at' => 'datetime', 'reported_at' => 'datetime', 'verified_at' => 'datetime', 'identity_consent_at' => 'datetime', 'identity_expires_at' => 'datetime', 'is_anonymous' => 'boolean', 'is_suspected_arson' => 'boolean'];
    }

    public function region(): BelongsTo { return $this->belongsTo(Region::class); }
    public function village(): BelongsTo { return $this->belongsTo(Village::class); }
    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'reporter_user_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to_user_id'); }
    public function evidences(): HasMany { return $this->hasMany(ReportEvidence::class); }
    public function assignments(): HasMany { return $this->hasMany(ReportAssignment::class); }
    public function statusLogs(): HasMany { return $this->hasMany(StatusLog::class); }
    public function escalations(): HasMany { return $this->hasMany(Escalation::class); }
    public function mitraNotes(): HasMany { return $this->hasMany(MitraReportNote::class); }

    public function scopeType($query, string $type) { return $query->where('report_type', $type); }
    public function scopeJenis($query, string $type) { return $this->scopeType($query, $type); }
    public function scopeUrgency($query, string $level) { return $query->where('urgency_level', $level); }
    public function scopeUrgensi($query, string $level) { return $this->scopeUrgency($query, $level); }
    public function scopePriority($query, string $level) { return $query->where('priority_level', $level); }
    public function scopePrioritas($query, string $level) { return $this->scopePriority($query, $level); }
    public function scopeStatus($query, string $status) { return $query->where('handling_status', $status); }
    public function scopeRegion($query, int $regionId) { return $query->where('region_id', $regionId); }
    public function scopeWilayah($query, int|string $wilayah)
    {
        if (is_int($wilayah) || ctype_digit($wilayah)) {
            return $query->where('region_id', (int) $wilayah);
        }

        return $query->whereHas('region', fn ($regionQuery) => $regionQuery
            ->where('code', $wilayah)
            ->orWhere('name', 'like', "%{$wilayah}%"));
    }
    public function scopeHighPriority($query) { return $query->whereIn('priority_level', ['tinggi', 'kritis']); }
    public function scopePrioritasTinggi($query) { return $this->scopeHighPriority($query); }

    public function getReportTypeLabelAttribute(): ?string { return $this->labelFor($this->report_type, ['titik_api' => 'Titik Api', 'asap' => 'Asap', 'dugaan_pembakaran' => 'Dugaan Pembakaran']); }
    public function getUrgencyLabelAttribute(): ?string { return $this->labelFor($this->urgency_level, ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'kritis' => 'Kritis']); }
    public function getPriorityLabelAttribute(): ?string { return $this->labelFor($this->priority_level, ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'kritis' => 'Kritis']); }
    public function getStatusLabelAttribute(): ?string { return $this->labelFor($this->handling_status, ['baru' => 'Baru', 'diverifikasi' => 'Diverifikasi', 'ditugaskan' => 'Menuju Lokasi / Ditugaskan', 'dalam_penanganan' => 'Sedang Ditangani', 'terkendali' => 'Terkendali', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak']); }
}