<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cluster extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'name',
        'environment',
        'description',
    ];

    public function nodes()
    {
        return $this->hasMany(Node::class);
    }
}
