<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveSmokeAdvisoryRequest;
use App\Models\SmokeAdvisory;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SmokeAdvisoryController
{
    public function publicInfo(): View
    {
        $advisories = SmokeAdvisory::query()
            ->published()
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->latest('is_emergency')
            ->latest('published_at')
            ->get()
            ->groupBy('advisory_type');

        return view('public.smoke-advisories', compact('advisories'));
    }

    public function index(): View
    {
        $advisories = SmokeAdvisory::query()->latest()->paginate(12);

        return view('internal.smoke-advisories.index', compact('advisories'));
    }

    public function create(): View
    {
        return view('internal.smoke-advisories.form', ['advisory' => new SmokeAdvisory()]);
    }

    public function store(SaveSmokeAdvisoryRequest $request, AuditLogService $audit): RedirectResponse
    {
        $data = $this->cleanData($request->validated());
        $data['created_by_user_id'] = $request->user()->id;
        $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;

        $advisory = SmokeAdvisory::create($data);
        $audit->record('buat_info_asap', $advisory, [], [], $advisory->getAttributes());

        return redirect()->route('internal.smoke-advisories.index')->with('success', 'Informasi dampak asap berhasil disimpan.');
    }

    public function edit(SmokeAdvisory $smokeAdvisory): View
    {
        return view('internal.smoke-advisories.form', ['advisory' => $smokeAdvisory]);
    }

    public function update(SaveSmokeAdvisoryRequest $request, SmokeAdvisory $smokeAdvisory, AuditLogService $audit): RedirectResponse
    {
        $old = $smokeAdvisory->getAttributes();
        $data = $this->cleanData($request->validated());
        $data['published_at'] = ($data['is_published'] ?? false)
            ? ($smokeAdvisory->published_at ?? now())
            : null;

        $smokeAdvisory->update($data);
        $audit->record('ubah_info_asap', $smokeAdvisory, [], $old, $smokeAdvisory->fresh()->getAttributes());

        return redirect()->route('internal.smoke-advisories.index')->with('success', 'Informasi dampak asap berhasil diperbarui.');
    }

    public function archive(SmokeAdvisory $smokeAdvisory, AuditLogService $audit): RedirectResponse
    {
        $old = $smokeAdvisory->getAttributes();
        $smokeAdvisory->update(['is_published' => false, 'published_at' => null]);
        $audit->record('arsip_info_asap', $smokeAdvisory, [], $old, $smokeAdvisory->fresh()->getAttributes());

        return back()->with('success', 'Informasi dampak asap diarsipkan dan tidak lagi tampil untuk masyarakat.');
    }

    private function cleanData(array $data): array
    {
        $data['is_emergency'] = (bool) ($data['is_emergency'] ?? false);
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        return $data;
    }
}