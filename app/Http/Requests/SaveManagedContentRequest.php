<?php

namespace App\Http\Requests;

use App\Models\Video;
use App\Services\YoutubeUrlParser;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveManagedContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $module = (string) $this->route('module');
        $permission = match ($module) {
            'albums', 'songs' => 'music.manage',
            'videos' => 'videos.manage',
            'events' => 'events.manage',
            'announcements' => 'announcements.manage',
            'galleries' => 'galleries.manage',
            default => null,
        };

        return $permission !== null && ($this->user()?->can($permission) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $module = (string) $this->route('module');
        $uniqueSlug = fn (string $table): array => [
            'required', 'string', 'max:255', 'alpha_dash', Rule::unique($table, 'slug')->ignore($this->route('id')),
        ];

        $requiresVideoUpload = false;
        if ($module === 'videos' && $this->input('source') === 'upload') {
            $id = $this->route('id');
            $requiresVideoUpload = ! $id || ! Video::query()->whereKey($id)->whereNotNull('video_path')->exists();
        }

        $rules = match ($module) {
            'albums' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('albums'),
                'description' => ['nullable', 'string', 'max:10000'], 'release_year' => ['nullable', 'integer', 'between:1800,2200'],
                'sort_order' => ['nullable', 'integer', 'min:0'], 'artwork' => ['nullable', 'image', 'max:5120'],
            ],
            'songs' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('songs'),
                'album_id' => ['nullable', 'integer', Rule::exists('albums', 'id')->whereNull('deleted_at')], 'description' => ['nullable', 'string', 'max:10000'],
                'track_number' => ['nullable', 'integer', 'min:1', 'max:999'], 'duration_seconds' => ['nullable', 'integer', 'min:1', 'max:86400'],
                'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:20480'],
            ],
            'videos' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('videos'),
                'description' => ['nullable', 'string', 'max:10000'], 'source' => ['required', Rule::in(['youtube', 'upload'])],
                'youtube_url' => ['required_if:source,youtube', 'nullable', 'url', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->input('source') === 'youtube' && filled($value) && ! app(YoutubeUrlParser::class)->isValid((string) $value)) {
                        $fail('Enter a recognized YouTube watch, short, embed, shorts, or live URL.');
                    }
                }],
                'video' => [$requiresVideoUpload ? 'required' : 'nullable', 'prohibited_unless:source,upload', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
                'thumbnail' => ['nullable', 'image', 'max:5120'],
            ],
            'events' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('events'),
                'description' => ['required', 'string', 'max:20000'], 'venue' => ['required', 'string', 'max:255'],
                'address' => ['nullable', 'string', 'max:2000'], 'starts_at' => ['required', 'date'],
                'ends_at' => ['nullable', 'date', 'after:starts_at'], 'poster' => ['nullable', 'image', 'max:5120'],
            ],
            'announcements' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('announcements'),
                'category' => ['nullable', 'string', 'max:80'], 'body' => ['required', 'string', 'max:30000'],
                'image' => ['nullable', 'image', 'max:5120'],
            ],
            'galleries' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('galleries'),
                'description' => ['nullable', 'string', 'max:10000'],
                'event_id' => ['nullable', 'integer', Rule::exists('events', 'id')->whereNull('deleted_at')],
            ],
            default => [],
        };

        if ($rules === []) {
            return [];
        }

        return [
            ...$rules,
            'published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
