<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Node extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'cluster_id',
        'base_url',
        'tags',
        'status',
        'accepting_traffic',
        'last_seen_at',
    ];

    protected $casts = [
        'accepting_traffic' => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }
}
