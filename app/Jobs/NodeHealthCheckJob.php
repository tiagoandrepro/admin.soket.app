<?php

namespace App\Jobs;

use App\Models\Node;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class NodeHealthCheckJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Node $node
    ) {}

    public function handle(): void
    {
        try {
            $response = Http::timeout(5)->get($this->node->base_url . '/up');
            
            $status = $response->successful() ? 'online' : 'offline';
            
            // Check traffic acceptance if online
            $acceptingTraffic = $this->node->accepting_traffic;
            if ($status === 'online') {
                $trafficResponse = Http::timeout(2)->get($this->node->base_url . '/accept-traffic');
                $acceptingTraffic = $trafficResponse->successful();
            }

            $this->node->update([
                'status' => $status,
                'accepting_traffic' => $acceptingTraffic,
                'last_seen_at' => now(),
            ]);
        } catch (\Exception $e) {
            $this->node->update([
                'status' => 'offline',
                'last_seen_at' => $this->node->last_seen_at ?? now(), // Keep last seen if exists
            ]);
        }
    }
}
