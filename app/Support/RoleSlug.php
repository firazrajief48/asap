<?php

namespace App\Support;

final class RoleSlug
{
    public const ADMIN_DINAS = 'admin_dinas';
    public const PIMPINAN = 'pimpinan';
    public const OPERATOR_PUSAT = 'operator_pusat';
    public const PETUGAS_LAPANGAN = 'petugas_lapangan';
    public const BNPB = 'mitra_bnpb';
    public const POLRI = 'mitra_polri';
    public const BPBD_DAMKAR = 'mitra_bpbd_damkar';

    public const INTERNAL = [
        self::ADMIN_DINAS, self::PIMPINAN, self::OPERATOR_PUSAT,
        self::PETUGAS_LAPANGAN, self::BNPB, self::POLRI, self::BPBD_DAMKAR,
    ];

    // Evidence rahasia hanya tersedia untuk pengelola internal; mitra POLRI
    // mendapat akses melalui controller yang memeriksa laporan diteruskan POLRI.
    public const EVIDENCE = [self::ADMIN_DINAS, self::PIMPINAN, self::OPERATOR_PUSAT];

    public const PERSONAL_DATA = [
        self::ADMIN_DINAS, self::PIMPINAN, self::OPERATOR_PUSAT,
    ];

    private function __construct() {}
}