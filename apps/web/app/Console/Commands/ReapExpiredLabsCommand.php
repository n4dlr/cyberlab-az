<?php

namespace App\Console\Commands;

use App\Models\LabEvent;
use App\Models\LabInstance;
use App\Services\OrchestratorClient;
use Illuminate\Console\Command;

class ReapExpiredLabsCommand extends Command
{
    protected $signature = 'labs:reap';

    protected $description = 'Vaxtı bitmiş (TTL) lab instansiyalarını dayandırır və yetim resursları təmizləyir';

    public function handle(OrchestratorClient $orchestrator): int
    {
        $expired = LabInstance::query()
            ->where('status', 'running')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($expired as $instance) {
            try {
                $orchestrator->stopInstance($instance);
            } catch (\Throwable) {
                // Konteyner artıq silinmiş ola bilər
            }
            $instance->forceFill(['status' => 'expired'])->save();
            LabEvent::create(['lab_instance_id' => $instance->id, 'type' => 'expired']);
        }

        $activeIds = LabInstance::query()
            ->whereIn('status', ['starting', 'running'])
            ->pluck('id')
            ->all();

        try {
            $orchestrator->reapOrphans($activeIds);
        } catch (\Throwable) {
            // Orchestrator əlçatmaz olduqda növbəti dövrdə təmizlənəcək
        }

        $this->info("TTL təmizlənməsi tamamlandı. Dayandırılan: {$expired->count()}");

        return self::SUCCESS;
    }
}
