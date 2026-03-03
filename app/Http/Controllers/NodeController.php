<?php

namespace App\Http\Controllers;

use App\Actions\Nodes\CreateNodeAction;
use App\Actions\Nodes\UpdateNodeAction;
use App\DTOs\NodeData;
use App\Http\Requests\StoreNodeRequest;
use App\Http\Requests\UpdateNodeRequest;
use App\Models\Cluster;
use App\Models\Node;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NodeController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('view nodes')) { abort(403); }

        $nodes = Node::with('cluster')->latest()->paginate(10);
        return Inertia::render('Nodes/Index', [
            'nodes' => $nodes
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('create nodes')) { abort(403); }
        return Inertia::render('Nodes/Create', [
            'clusters' => Cluster::all(['id', 'name'])
        ]);
    }

    public function store(StoreNodeRequest $request, CreateNodeAction $action)
    {
        $action->execute(NodeData::fromRequest($request));
        return redirect()->route('nodes.index')->with('message', 'Node created successfully.');
    }

    public function show(Node $node)
    {
        if (!auth()->user()->can('view nodes')) { abort(403); }
        $node->load('cluster');
        return Inertia::render('Nodes/Show', [
            'node' => $node
        ]);
    }

    public function edit(Node $node)
    {
        if (!auth()->user()->can('update nodes')) { abort(403); }
        return Inertia::render('Nodes/Edit', [
            'node' => $node,
            'clusters' => Cluster::all(['id', 'name'])
        ]);
    }

    public function update(UpdateNodeRequest $request, Node $node, UpdateNodeAction $action)
    {
        $action->execute($node, NodeData::fromRequest($request));
        return redirect()->route('nodes.index')->with('message', 'Node updated successfully.');
    }

    public function destroy(Node $node)
    {
        if (!auth()->user()->can('delete nodes')) { abort(403); }
        $node->delete();
        return redirect()->route('nodes.index')->with('message', 'Node deleted successfully.');
    }

    public function toggleTraffic(Node $node)
    {
        if (!auth()->user()->can('toggle node traffic')) { abort(403); }
        $node->update(['accepting_traffic' => !$node->accepting_traffic]);
        return back()->with('message', 'Node traffic state toggled.');
    }
}
