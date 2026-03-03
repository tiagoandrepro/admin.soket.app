<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $fillable = [
        'cluster_id',
        'type',
        'url',
        'credentials',
    ];

    protected $casts = [
        'credentials' => 'array',
    ];

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }
}
