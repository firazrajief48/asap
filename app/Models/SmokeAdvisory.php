<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmokeAdvisory extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['region_id', 'created_by_user_id', 'advisory_type', 'severity_level', 'title', 'message', 'service_name', 'service_address', 'service_phone', 'latitude', 'longitude', 'published_at', 'starts_at', 'ends_at', 'is_emergency', 'is_published'];
    protected function casts(): array { return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'published_at' => 'datetime', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_emergency' => 'boolean', 'is_published' => 'boolean']; }
    public function region(): BelongsTo { return $this->belongsTo(Region::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by_user_id'); }
    public function scopeType($query, string $type) { return $query->where('advisory_type', $type); }
    public function scopeSeverity($query, string $severity) { return $query->where('severity_level', $severity); }
    public function scopePublished($query) { return $query->where('is_published', true); }
    public function getAdvisoryTypeLabelAttribute(): ?string { return $this->labelFor($this->advisory_type, ['keselamatan' => 'Keselamatan', 'kesehatan' => 'Kesehatan', 'layanan_pengungsian' => 'Layanan Pengungsian', 'darurat' => 'Darurat']); }
    public function getSeverityLabelAttribute(): ?string { return $this->labelFor($this->severity_level, ['informasi' => 'Informasi', 'waspada' => 'Waspada', 'siaga' => 'Siaga', 'darurat' => 'Darurat']); }
    public function getStatusLabelAttribute(): string { return $this->is_published ? 'Dipublikasikan' : 'Draf'; }
}