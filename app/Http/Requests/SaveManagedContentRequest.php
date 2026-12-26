<?php

namespace App\Http\Requests;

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

        return match ($module) {
            'albums' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('albums'),
                'description' => ['nullable', 'string', 'max:10000'], 'release_year' => ['nullable', 'integer', 'between:1800,2200'],
                'sort_order' => ['nullable', 'integer', 'min:0'], 'artwork' => ['nullable', 'image', 'max:5120'],
                'published' => ['nullable', 'boolean'],
            ],
            'songs' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('songs'),
                'album_id' => ['nullable', 'integer', 'exists:albums,id'], 'description' => ['nullable', 'string', 'max:10000'],
                'track_number' => ['nullable', 'integer', 'min:1', 'max:999'], 'duration_seconds' => ['nullable', 'integer', 'min:1', 'max:86400'],
                'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:20480'], 'published' => ['nullable', 'boolean'],
            ],
            'videos' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('videos'),
                'description' => ['nullable', 'string', 'max:10000'], 'source' => ['required', Rule::in(['youtube', 'upload'])],
                'youtube_url' => ['required_if:source,youtube', 'nullable', 'url', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->input('source') === 'youtube' && filled($value) && ! $this->validYoutubeUrl((string) $value)) {
                        $fail('Enter a recognized YouTube watch, short, or embed URL.');
                    }
                }],
                'video' => [$this->route('id') ? 'nullable' : 'required_if:source,upload', 'prohibited_unless:source,upload', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
                'thumbnail' => ['nullable', 'image', 'max:5120'], 'published' => ['nullable', 'boolean'],
            ],
            'events' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('events'),
                'description' => ['required', 'string', 'max:20000'], 'venue' => ['required', 'string', 'max:255'],
                'address' => ['nullable', 'string', 'max:2000'], 'starts_at' => ['required', 'date'],
                'ends_at' => ['nullable', 'date', 'after:starts_at'], 'poster' => ['nullable', 'image', 'max:5120'],
                'published' => ['nullable', 'boolean'],
            ],
            'announcements' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('announcements'),
                'category' => ['nullable', 'string', 'max:80'], 'body' => ['required', 'string', 'max:30000'],
                'image' => ['nullable', 'image', 'max:5120'], 'published' => ['nullable', 'boolean'],
            ],
            'galleries' => [
                'title' => ['required', 'string', 'max:255'], 'slug' => $uniqueSlug('galleries'),
                'description' => ['nullable', 'string', 'max:10000'], 'event_id' => ['nullable', 'integer', 'exists:events,id'],
                'published' => ['nullable', 'boolean'],
            ],
            default => [],
        };
    }

    private function validYoutubeUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ! isset($parts['host'])) {
            return false;
        }
        $host = strtolower($parts['host']);
        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = trim((string) ($parts['path'] ?? ''), '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? null;
            if (preg_match('~\A/(?:embed|shorts)/([A-Za-z0-9_-]{11})\z~', $parts['path'] ?? '', $matches)) {
                $id = $matches[1];
            }
        } else {
            return false;
        }

        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $id) === 1;
    }
}
