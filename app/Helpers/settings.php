<?php
use App\Models\Setting;

    function setting($key, $default = null)
    {
        return Setting::where('key' , $key)->value('value') ?? $default;
    }

