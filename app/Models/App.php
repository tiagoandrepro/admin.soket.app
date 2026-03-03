<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class App extends Model
{
    use HasFactory, Auditable;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'key',
        'secret',
        'max_connections',
        'enable_client_messages',
        'enabled',
        'max_backend_events_per_sec',
        'max_client_events_per_sec',
        'max_read_req_per_sec',
        'max_presence_members_per_channel',
        'max_presence_member_size_in_kb',
        'max_channel_name_length',
        'max_event_channels_at_once',
        'max_event_name_length',
        'max_event_payload_in_kb',
        'max_event_batch_size',
        'enable_user_authentication',
        'webhooks',
    ];

    protected $casts = [
        'enable_client_messages' => 'boolean',
        'enabled' => 'boolean',
        'enable_user_authentication' => 'boolean',
        'webhooks' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::random(16);
            }
            if (empty($model->key)) {
                $model->key = Str::random(20);
            }
            if (empty($model->secret)) {
                $model->secret = Str::random(20);
            }
        });
    }
}
