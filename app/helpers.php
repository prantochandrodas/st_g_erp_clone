<?php

use Illuminate\Support\Str;

function screen_for(string $path): ?string
{
    foreach (config('screens') as $pattern => $screen) {
        if (Str::is($pattern, $path)) {
            return $screen;
        }
    }

    return null;
}
