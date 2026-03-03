<?php

namespace App\Actions\Nodes;

use App\DTOs\NodeData;
use App\Models\Node;

class CreateNodeAction
{
    public function execute(NodeData $data): Node
    {
        return Node::create([
            'cluster_id' => $data->clusterId,
            'base_url' => $data->baseUrl,
            'tags' => $data->tags,
        ]);
    }
}
