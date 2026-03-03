<?php

namespace App\Http\Controllers;

use App\Actions\Apps\CreateAppAction;
use App\Actions\Apps\RotateSecretAction;
use App\Actions\Apps\UpdateAppAction;
use App\DTOs\AppData;
use App\Http\Requests\StoreAppRequest;
use App\Http\Requests\UpdateAppRequest;
use App\Models\App;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('view apps')) { abort(403); }

        $apps = App::latest()->paginate(10);
        return Inertia::render('Apps/Index', [
            'apps' => $apps
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('create apps')) { abort(403); }
        return Inertia::render('Apps/Create');
    }

    public function store(StoreAppRequest $request, CreateAppAction $action)
    {
        $action->execute(AppData::fromRequest($request));
        return redirect()->route('apps.index')->with('message', 'App created successfully.');
    }

    public function show(App $app)
    {
        if (!auth()->user()->can('view apps')) { abort(403); }
        return Inertia::render('Apps/Show', [
            'app' => $app
        ]);
    }

    public function edit(App $app)
    {
        if (!auth()->user()->can('update apps')) { abort(403); }
        return Inertia::render('Apps/Edit', [
            'app' => $app
        ]);
    }

    public function update(UpdateAppRequest $request, App $app, UpdateAppAction $action)
    {
        $action->execute($app, AppData::fromRequest($request));
        return redirect()->route('apps.index')->with('message', 'App updated successfully.');
    }

    public function destroy(App $app)
    {
        if (!auth()->user()->can('delete apps')) { abort(403); }
        $app->delete();
        return redirect()->route('apps.index')->with('message', 'App deleted successfully.');
    }

    public function toggle(App $app)
    {
        if (!auth()->user()->can('toggle apps')) { abort(403); }
        $app->update(['enabled' => !$app->enabled]);
        return back()->with('message', 'App status toggled.');
    }

    public function revealSecret(App $app)
    {
        if (!auth()->user()->can('reveal app secrets')) { abort(403); }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'reveal_secret',
            'resource_type' => App::class,
            'resource_id' => $app->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return response()->json(['secret' => $app->secret]);
    }

    public function rotateSecret(App $app, RotateSecretAction $action)
    {
        if (!auth()->user()->can('rotate app secrets')) { abort(403); }

        $action->execute($app);
        return back()->with('message', 'App secret rotated.');
    }

    public function addWebhook(Request $request, App $app, \App\Actions\Apps\AddWebhookAction $action)
    {
        if (!auth()->user()->can('create webhooks')) { abort(403); }

        $webhookData = $request->validate([
            'url' => ['required', 'url'],
            'event_types' => ['required', 'array'],
            'headers' => ['nullable', 'array'],
        ]);

        $action->execute($app, $webhookData);
        return back()->with('message', 'Webhook added successfully.');
    }

    public function removeWebhook(App $app, int $index, \App\Actions\Apps\RemoveWebhookAction $action)
    {
        if (!auth()->user()->can('delete webhooks')) { abort(403); }

        $action->execute($app, $index);
        return back()->with('message', 'Webhook removed successfully.');
    }
}
