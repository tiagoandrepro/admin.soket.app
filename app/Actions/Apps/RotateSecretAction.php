<?php

namespace App\Actions\Apps;

use App\Models\App;
use Illuminate\Support\Str;

class RotateSecretAction
{
    public function execute(App $app): App
    {
        $app->update([
            'secret' => Str::random(20),
        ]);

        return $app;
    }
}
