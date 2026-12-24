<?php

namespace App\Services;

use App\Models\Lab;
use App\Models\LabInstance;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class OrchestratorClient
{
    public function startInstance(LabInstance $instance, Lab $lab): array
    {
        $response = Http::timeout(20)
            ->withHeaders($this->headers())
            ->post($this->baseUrl().'/v1/instances/start', [
                'instance_id' => $instance->id,
                'user_id' => $instance->user_id,
                'lesson_code' => $lab->lesson->code,
                'runtime' => $lab->runtime,
                'image' => $lab->image,
                'network_profile' => $lab->network_profile,
                'cpu_limit' => (float) $lab->cpu_limit,
                'mem_limit_mb' => (int) $lab->mem_limit,
                'ttl_minutes' => (int) $lab->ttl_minutes,
            ]);

        $response->throw();

        return $response->json();
    }

    public function stopInstance(LabInstance $instance): void
    {
        $response = Http::timeout(15)
            ->withHeaders($this->headers())
            ->post($this->baseUrl()."/v1/instances/{$instance->id}/stop", [
                'container_ref' => $instance->container_ref,
                'network_ref' => $instance->network_ref,
            ]);

        $response->throw();
    }

    public function resetInstance(LabInstance $instance, Lab $lab): array
    {
        $response = Http::timeout(25)
            ->withHeaders($this->headers())
            ->post($this->baseUrl()."/v1/instances/{$instance->id}/reset", [
                'instance_id' => $instance->id,
                'user_id' => $instance->user_id,
                'lesson_code' => $lab->lesson->code,
                'runtime' => $lab->runtime,
                'image' => $lab->image,
                'network_profile' => $lab->network_profile,
                'cpu_limit' => (float) $lab->cpu_limit,
                'mem_limit_mb' => (int) $lab->mem_limit,
                'ttl_minutes' => (int) $lab->ttl_minutes,
                'old_container_ref' => $instance->container_ref,
                'old_network_ref' => $instance->network_ref,
            ]);

        $response->throw();

        return $response->json();
    }

    public function verifyInstance(LabInstance $instance): array
    {
        $response = Http::timeout(20)
            ->withHeaders($this->headers())
            ->post($this->baseUrl()."/v1/instances/{$instance->id}/verify", [
                'container_ref' => $instance->container_ref,
            ]);

        $response->throw();

        return $response->json();
    }

    public function reapOrphans(array $activeIds): array
    {
        $response = Http::timeout(15)
            ->withHeaders($this->headers())
            ->post($this->baseUrl().'/v1/reap-orphans', [
                'active_instance_ids' => array_values($activeIds),
            ]);

        $response->throw();

        return $response->json();
    }

    public function generateTerminalTicket(LabInstance $instance, User $user, int $ttlSeconds = 120): string
    {
        $payload = json_encode([
            'instance_id' => $instance->id,
            'user_id' => $user->id,
            'container_ref' => $instance->container_ref,
            'exp' => time() + $ttlSeconds,
        ], JSON_THROW_ON_ERROR);

        $b64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $b64, (string) config('cyberlab.terminal_secret'));

        return "{$b64}.{$sig}";
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('cyberlab.orchestrator_url'), '/');
    }

    private function headers(): array
    {
        return [
            'X-Service-Token' => (string) config('cyberlab.orchestrator_token'),
            'Accept' => 'application/json',
        ];
    }
}
