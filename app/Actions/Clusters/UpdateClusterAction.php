<?php

namespace App\Actions\Clusters;

use App\DTOs\ClusterData;
use App\Models\Cluster;

class UpdateClusterAction
{
    public function execute(Cluster $cluster, ClusterData $data): Cluster
    {
        $cluster->update([
            'name' => $data->name,
            'environment' => $data->environment,
            'description' => $data->description,
        ]);

        return $cluster;
    }
}
