<?php

use App\Jobs\NodeHealthCheckJob;
use App\Models\Node;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Node::all()->each(function (Node $node) {
        NodeHealthCheckJob::dispatch($node);
        FetchNodeMetricsJob::dispatch($node);
    });
})->everyMinute();

Schedule::job(new \App\Jobs\AuditRetentionJob)->daily();
