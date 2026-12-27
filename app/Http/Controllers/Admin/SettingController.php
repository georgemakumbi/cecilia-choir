<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogger;
use App\Services\ChoirSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('settings.manage');

        $stored = Setting::query()->whereIn('key', ChoirSettings::KEYS)->pluck('value', 'key');

        return view('admin.settings.edit', [
            'values' => [
                'name' => $stored->get('choir.name', config('choir.name')),
                'tagline' => $stored->get('choir.tagline', config('choir.tagline')),
                'location' => $stored->get('choir.location', config('choir.location')),
                'mission' => $stored->get('choir.mission', config('choir.mission')),
                'vision' => $stored->get('choir.vision', config('choir.vision')),
                'values' => $stored->get('choir.values', implode(', ', (array) config('choir.values', []))),
                'email' => $stored->get('choir.email', config('choir.email')),
                'phone' => $stored->get('choir.phone', config('choir.phone')),
                'facebook_url' => $stored->get('choir.social_links.Facebook', config('choir.social_links.Facebook')),
                'instagram_url' => $stored->get('choir.social_links.Instagram', config('choir.social_links.Instagram')),
                'youtube_url' => $stored->get('choir.social_links.YouTube', config('choir.social_links.YouTube')),
            ],
        ]);
    }

    public function update(Request $request, ChoirSettings $settings, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('settings.manage');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:500'],
            'location' => ['required', 'string', 'max:255'],
            'mission' => ['required', 'string', 'max:2000'],
            'vision' => ['required', 'string', 'max:2000'],
            'values' => ['required', 'string', 'max:1000'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'facebook_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'youtube_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $map = [
            'choir.name' => $data['name'],
            'choir.tagline' => $data['tagline'],
            'choir.location' => $data['location'],
            'choir.mission' => $data['mission'],
            'choir.vision' => $data['vision'],
            'choir.values' => $data['values'],
            'choir.email' => $data['email'] ?? null,
            'choir.phone' => $data['phone'] ?? null,
            'choir.social_links.Facebook' => $data['facebook_url'] ?? null,
            'choir.social_links.Instagram' => $data['instagram_url'] ?? null,
            'choir.social_links.YouTube' => $data['youtube_url'] ?? null,
        ];

        $oldValues = Setting::query()->whereIn('key', ChoirSettings::KEYS)->pluck('value', 'key')->all();

        foreach ($map as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'is_public' => true],
            );
        }

        $settings->forget();
        $settings->apply();

        $audit->record('settings.updated', $request->user(), null, $oldValues, $map);

        return back()->with('status', 'Site settings saved.');
    }
}
