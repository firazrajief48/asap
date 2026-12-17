<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusLog extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['report_id', 'changed_by_user_id', 'previous_status', 'new_status', 'handling_note', 'changed_at'];
    protected function casts(): array { return ['changed_at' => 'datetime']; }
    public function report(): BelongsTo { return $this->belongsTo(Report::class); }
    public function changedBy(): BelongsTo { return $this->belongsTo(User::class, 'changed_by_user_id'); }
    public function getNewStatusLabelAttribute(): ?string { return $this->labelFor($this->new_status, ['baru' => 'Baru', 'diverifikasi' => 'Diverifikasi', 'ditugaskan' => 'Ditugaskan', 'dalam_penanganan' => 'Dalam Penanganan', 'terkendali' => 'Terkendali', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak']); }
}