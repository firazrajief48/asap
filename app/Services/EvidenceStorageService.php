<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportEvidence;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class EvidenceStorageService
{
    public function __construct(private readonly AuditLogService $audit) {}

    public function store(Report $report, UploadedFile $file): ReportEvidence
    {
        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true) || $file->getSize() > 10 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'Bukti harus berupa foto JPEG, PNG, atau WebP maksimal 10 MB.']);
        }

        $plain = file_get_contents($file->getRealPath());
        $path = 'reports/'.$report->getKey().'/'.bin2hex(random_bytes(16)).'.enc';
        $disk = Storage::disk('private');
        $disk->put($path, Crypt::encryptString($plain));
        $originalName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file->getClientOriginalName())) ?: 'bukti.'.$file->extension();
        $evidence = $report->evidences()->create([
            'uploaded_by_user_id' => auth()->id(), 'storage_disk' => 'private', 'file_path' => $path,
            'original_filename' => mb_substr($originalName, 0, 255), 'mime_type' => $file->getMimeType(),
            'file_size_bytes' => strlen($plain), 'sha256' => hash('sha256', $plain),
            'encryption_algorithm' => 'Laravel Crypt (AES-256-CBC)', 'encryption_key_reference' => 'APP_KEY',
            'metadata' => ['encrypted' => true, 'source' => 'internal_upload'],
        ]);
        $this->audit->record('buat_bukti', $evidence, ['report_id' => $report->id], [], [], true, true);
        return $evidence;
    }

    public function download(ReportEvidence $evidence): array
    {
        $contents = Storage::disk($evidence->storage_disk)->get($evidence->file_path);
        $plain = Crypt::decryptString($contents);
        $this->audit->record('lihat_unduh_bukti_sensitif', $evidence, ['report_id' => $evidence->report_id], [], [], true, true);
        return ['contents' => $plain, 'mime' => $evidence->mime_type, 'filename' => $evidence->original_filename ?: 'bukti.jpg'];
    }

    public function delete(ReportEvidence $evidence): void
    {
        Storage::disk($evidence->storage_disk)->delete($evidence->file_path);
        $this->audit->record('hapus_bukti', $evidence, ['report_id' => $evidence->report_id], [], [], true, true);
        $evidence->delete();
    }
}