<?php

namespace App\Console\Commands;

use Database\Seeders\TestAccountSeeder;
use Illuminate\Console\Command;

class SeedTestAccounts extends Command
{
    protected $signature = 'asap:seed-accounts';

    protected $description = 'Reset tujuh akun ujicoba ASAP dengan password 123';

    public function handle(): int
    {
        $this->call(TestAccountSeeder::class);
        $this->info('Tujuh akun ujicoba berhasil disinkronkan (password: 123).');

        return self::SUCCESS;
    }
}