<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

function setting($key, $default = null)
{
    $settings = Cache::remember('settings', now()->addHours(12), function () {
        return Setting::pluck('value', 'key');
    });
    return $settings[$key] ?? $default;
    // return Setting::where('key', $key)->value('value') ?? $default;
}
