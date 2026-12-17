<?php

namespace App\Models;

use App\Models\Concerns\HasIndonesianLabels;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportEvidence extends Model
{
    use HasFactory, HasIndonesianLabels;

    protected $fillable = ['report_id', 'uploaded_by_user_id', 'storage_disk', 'file_path', 'original_filename', 'mime_type', 'file_size_bytes', 'sha256', 'encryption_algorithm', 'encryption_key_reference', 'encryption_iv', 'metadata'];
    protected function casts(): array { return ['file_size_bytes' => 'integer', 'metadata' => 'array']; }
    public function report(): BelongsTo { return $this->belongsTo(Report::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by_user_id'); }
    public function getLabelAttribute(): string { return $this->original_filename ?: basename($this->file_path); }
}