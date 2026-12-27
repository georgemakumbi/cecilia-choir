<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Throwable;

class ChoirSettings
{
    private const CACHE_KEY = 'choir.settings';

    /** @var list<string> */
    public const KEYS = [
        'choir.name',
        'choir.tagline',
        'choir.location',
        'choir.mission',
        'choir.vision',
        'choir.values',
        'choir.email',
        'choir.phone',
        'choir.social_links.Facebook',
        'choir.social_links.Instagram',
        'choir.social_links.YouTube',
    ];

    public function apply(): void
    {
        try {
            $stored = Cache::rememberForever(
                self::CACHE_KEY,
                fn (): array => Setting::query()
                    ->whereIn('key', self::KEYS)
                    ->pluck('value', 'key')
                    ->all(),
            );
        } catch (Throwable) {
            return;
        }

        foreach ($stored as $key => $value) {
            if ($key === 'choir.values') {
                if (is_string($value) && trim($value) !== '') {
                    $values = array_values(array_filter(array_map('trim', explode(',', $value))));
                    if ($values !== []) {
                        config()->set('choir.values', $values);
                    }
                }

                continue;
            }

            if ($value !== null && $value !== '') {
                config()->set($key, $value);
            }
        }
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
