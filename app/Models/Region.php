<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['code', 'name', 'province', 'region_type', 'regency_city', 'description', 'reference_latitude', 'reference_longitude', 'min_latitude', 'max_latitude', 'min_longitude', 'max_longitude', 'elevation_m', 'metadata', 'is_active'];

    protected function casts(): array
    {
        return ['reference_latitude' => 'decimal:7', 'reference_longitude' => 'decimal:7', 'min_latitude' => 'decimal:7', 'max_latitude' => 'decimal:7', 'min_longitude' => 'decimal:7', 'max_longitude' => 'decimal:7', 'elevation_m' => 'integer', 'metadata' => 'array', 'is_active' => 'boolean'];
    }

    public function reports(): HasMany { return $this->hasMany(Report::class); }
    public function smokeAdvisories(): HasMany { return $this->hasMany(SmokeAdvisory::class); }
    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeType($query, string $type) { return $query->where('region_type', $type); }
    public function scopeWilayah($query, string $region) { return $query->where(fn ($q) => $q->where('name', 'like', "%{$region}%")->orWhere('code', $region)); }
    public function getRegionTypeLabelAttribute(): ?string { return $this->labelFor($this->region_type, ['gunung' => 'Gunung', 'taman_nasional' => 'Taman Nasional', 'kawasan_hutan' => 'Kawasan Hutan', 'wilayah_administratif' => 'Wilayah Administratif']); }
    public function getStatusLabelAttribute(): string { return $this->is_active ? 'Aktif' : 'Tidak aktif'; }
}