<?php

namespace App\Services;

class YoutubeUrlParser
{
    /** @var list<string> */
    private const SHORT_HOSTS = ['youtu.be', 'www.youtu.be'];

    /** @var list<string> */
    private const YOUTUBE_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
    ];

    public function extractId(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));
        if (! is_array($parts) || ! isset($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = (string) ($parts['path'] ?? '');
        $id = null;

        if (in_array($host, self::SHORT_HOSTS, true)) {
            $id = trim($path, '/');
        } elseif (in_array($host, self::YOUTUBE_HOSTS, true)) {
            parse_str((string) ($parts['query'] ?? ''), $query);
            $id = $query['v'] ?? null;

            if ($path !== '/watch' && preg_match('~\A/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})\z~', $path, $matches) === 1) {
                $id = $matches[1];
            }
        }

        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $id) === 1 ? $id : null;
    }

    public function isValid(?string $url): bool
    {
        return $this->extractId($url) !== null;
    }
}
