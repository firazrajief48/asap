<?php

namespace App\Console\Commands;

use App\Services\EscalationService;
use Illuminate\Console\Command;

class EscalateOverdueReports extends Command
{
    protected $signature = 'reports:escalate-overdue';
    protected $description = 'Mengeksekusi eskalasi otomatis laporan prioritas tinggi yang melewati SLA respons';

    public function handle(EscalationService $service): int
    {
        $count = $service->escalateOverdue();
        $this->info("{$count} eskalasi otomatis dibuat.");

        return self::SUCCESS;
    }
}