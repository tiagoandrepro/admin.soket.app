<?php

namespace App\Actions\Nodes;

use App\DTOs\NodeData;
use App\Models\Node;

class UpdateNodeAction
{
    public function execute(Node $node, NodeData $data): Node
    {
        $node->update([
            'cluster_id' => $data->clusterId,
            'base_url' => $data->baseUrl,
            'tags' => $data->tags,
        ]);

        return $node;
    }
}
