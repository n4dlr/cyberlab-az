<?php

namespace App\Console\Commands;

use App\Services\ContentImportService;
use Illuminate\Console\Command;

class ImportContentCommand extends Command
{
    protected $signature = 'content:import {--path= : Məzmun qovluğunun yolu}';

    protected $description = 'content/<lesson-id>/ qovluqlarındakı dərsləri, testləri, lüğəti və labları bazaya import edir';

    public function handle(ContentImportService $importer): int
    {
        $stats = $importer->importFromDirectory($this->option('path'));

        $this->info('Məzmun uğurla import edildi:');
        foreach ($stats as $key => $count) {
            $this->line(" - {$key}: {$count}");
        }

        return self::SUCCESS;
    }
}
