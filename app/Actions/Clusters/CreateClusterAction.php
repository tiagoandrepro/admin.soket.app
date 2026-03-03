<?php

namespace App\Actions\Clusters;

use App\DTOs\ClusterData;
use App\Models\Cluster;

class CreateClusterAction
{
    public function execute(ClusterData $data): Cluster
    {
        return Cluster::create([
            'name' => $data->name,
            'environment' => $data->environment,
            'description' => $data->description,
        ]);
    }
}
