<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookDeliveryLog extends Model
{
    protected $fillable = [
        'app_id',
        'url',
        'event',
        'status_code',
        'latency_ms',
        'error',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function app()
    {
        return $this->belongsTo(App::class);
    }
}
