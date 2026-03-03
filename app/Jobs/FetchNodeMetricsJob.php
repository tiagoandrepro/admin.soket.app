<?php

namespace App\Jobs;

use App\Models\Node;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class FetchNodeMetricsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Node $node
    ) {}

    public function handle(): void
    {
        if ($this->node->status !== 'online') {
            return;
        }

        $metricsUrl = $this->node->metrics_url ?? $this->getFallbackMetricsUrl();

        try {
            $response = Http::timeout(5)->get($metricsUrl);

            if ($response->successful()) {
                $content = $response->body();
                
                $metrics = [
                    'current_connections' => $this->parseMetric($content, 'soketi_connected_total') 
                                          ?? $this->parseMetric($content, 'soketi_connections_active') 
                                          ?? 0,
                    'total_messages_published' => $this->parseMetric($content, 'soketi_messages_published_total') ?? 0,
                ];

                $this->node->update([
                    'current_connections' => $metrics['current_connections'],
                    'total_messages_published' => $metrics['total_messages_published'],
                    'raw_metrics' => $metrics, // Store for future extensions
                ]);
            }
        } catch (\Exception $e) {
            // Log error or silently fail if metrics port is unreachable
        }
    }

    protected function getFallbackMetricsUrl(): string
    {
        // Typically Soketi metrics are on port 9601
        $url = parse_url($this->node->base_url);
        $host = $url['host'] ?? '127.0.0.1';
        $scheme = $url['scheme'] ?? 'http';
        
        return "{$scheme}://{$host}:9601/metrics";
    }

    protected function parseMetric(string $content, string $name): ?float
    {
        // Simple Prometheus metric parser
        if (preg_match("/^{$name}\s+([\d\.]+)/m", $content, $matches)) {
            return (float) $matches[1];
        }
        return null;
    }
}
