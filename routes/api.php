<?php

use App\Models\District;
use App\Models\Regency;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('wilayah')->group(function (): void {
    Route::get('kabupaten', fn () => response()->json(
        Regency::query()->orderBy('name')->get(['id', 'code', 'name', 'type'])
    ));

    Route::get('kecamatan', function (Request $request) {
        $query = District::query()->orderBy('name');
        $parent = $request->input('regency_id', $request->input('kabupaten_id'));
        if ($parent !== null) {
            $query->where('regency_id', $parent);
        }
        return response()->json($query->get(['id', 'regency_id', 'code', 'name']));
    });

    Route::get('desa', function (Request $request) {
        $query = Village::query()->orderBy('name');
        $parent = $request->input('district_id', $request->input('kecamatan_id'));
        if ($parent !== null) {
            $query->where('district_id', $parent);
        }
        return response()->json($query->get(['id', 'district_id', 'code', 'name', 'type']));
    });
});