<?php

namespace App\Http\Controllers;

use App\Actions\Clusters\CreateClusterAction;
use App\Actions\Clusters\UpdateClusterAction;
use App\DTOs\ClusterData;
use App\Http\Requests\StoreClusterRequest;
use App\Http\Requests\UpdateClusterRequest;
use App\Models\Cluster;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClusterController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('view clusters')) { abort(403); }

        $clusters = Cluster::withCount('nodes')->latest()->paginate(10);
        return Inertia::render('Clusters/Index', [
            'clusters' => $clusters
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('create clusters')) { abort(403); }
        return Inertia::render('Clusters/Create');
    }

    public function store(StoreClusterRequest $request, CreateClusterAction $action)
    {
        $action->execute(ClusterData::fromRequest($request));
        return redirect()->route('clusters.index')->with('message', 'Cluster created successfully.');
    }

    public function show(Cluster $cluster)
    {
        if (!auth()->user()->can('view clusters')) { abort(403); }
        $cluster->load('nodes');
        return Inertia::render('Clusters/Show', [
            'cluster' => $cluster
        ]);
    }

    public function edit(Cluster $cluster)
    {
        if (!auth()->user()->can('update clusters')) { abort(403); }
        return Inertia::render('Clusters/Edit', [
            'cluster' => $cluster
        ]);
    }

    public function update(UpdateClusterRequest $request, Cluster $cluster, UpdateClusterAction $action)
    {
        $action->execute($cluster, ClusterData::fromRequest($request));
        return redirect()->route('clusters.index')->with('message', 'Cluster updated successfully.');
    }

    public function destroy(Cluster $cluster)
    {
        if (!auth()->user()->can('delete clusters')) { abort(403); }
        $cluster->delete();
        return redirect()->route('clusters.index')->with('message', 'Cluster deleted successfully.');
    }
}
