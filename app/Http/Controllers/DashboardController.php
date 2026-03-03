<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Cluster;
use App\Models\Node;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // Cache stats for 60 seconds to reduce DB load
        $stats = Cache::remember('dashboard_stats', 60, function () {
            return [
                'total_apps' => App::count(),
                'enabled_apps' => App::where('enabled', true)->count(),
                'total_clusters' => Cluster::count(),
                'total_nodes' => Node::count(),
                'online_nodes' => Node::where('status', 'online')->count(),
                'accepting_traffic_nodes' => Node::where('accepting_traffic', true)->count(),
                
                // Real-time metrics aggregated from nodes
                'total_connections' => Node::sum('current_connections'),
                'total_messages' => Node::sum('total_messages_published'),
            ];
        });

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recent_clusters' => Cluster::withCount('nodes')->latest()->take(5)->get(),
        ]);
    }
}
