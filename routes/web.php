<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClusterController;

use App\Http\Controllers\NodeController;
use App\Http\Controllers\AppController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('clusters', ClusterController::class);
    Route::resource('nodes', NodeController::class);
    Route::post('/nodes/{node}/toggle-traffic', [NodeController::class, 'toggleTraffic'])->name('nodes.toggle-traffic');

    Route::resource('apps', AppController::class);
    Route::post('/apps/{app}/toggle', [AppController::class, 'toggle'])->name('apps.toggle');
    Route::post('/apps/{app}/reveal', [AppController::class, 'revealSecret'])->name('apps.reveal');
    Route::post('/apps/{app}/rotate', [AppController::class, 'rotateSecret'])->name('apps.rotate');
    Route::post('/apps/{app}/webhooks', [AppController::class, 'addWebhook'])->name('apps.webhooks.store');
    Route::delete('/apps/{app}/webhooks/{index}', [AppController::class, 'removeWebhook'])->name('apps.webhooks.destroy');

    Route::get('/audit', \App\Http\Controllers\AuditLogController::class)->name('audit.index');
});
