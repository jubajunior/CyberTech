<?php

namespace App\Models\Concerns;

trait HasRemoteMediaUrl
{
    private const YOUTUBE_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
        'www.youtu.be',
    ];

    private const GOOGLE_PHOTOS_HOSTS = [
        'photos.google.com',
        'photos.app.goo.gl',
        'lh3.googleusercontent.com',
    ];

    public static function mediaTypeForUrl(?string $url): ?string
    {
        $host = self::httpsHost($url);

        if (in_array($host, self::YOUTUBE_HOSTS, true)) {
            return self::youtubeVideoIdForUrl($url) !== null ? 'video' : null;
        }

        if (! in_array($host, self::GOOGLE_PHOTOS_HOSTS, true)) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);

        return is_string($path) && trim($path, '/') !== '' ? 'image' : null;
    }

    public function youtubeEmbedUrl(): ?string
    {
        $videoId = self::youtubeVideoIdForUrl($this->getAttribute('media_url'));

        return $videoId === null ? null : "https://www.youtube-nocookie.com/embed/{$videoId}";
    }

    public function youtubeThumbnailUrl(): ?string
    {
        $videoId = self::youtubeVideoIdForUrl($this->getAttribute('media_url'));

        return $videoId === null ? null : "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
    }

    public function isGooglePhotosLink(): bool
    {
        return in_array(self::httpsHost($this->getAttribute('media_url')), ['photos.google.com', 'photos.app.goo.gl'], true);
    }

    public function isGooglePhotosImage(): bool
    {
        return self::httpsHost($this->getAttribute('media_url')) === 'lh3.googleusercontent.com';
    }

    private static function httpsHost(?string $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $parts = parse_url($url);
        if (! is_array($parts)
            || ($parts['scheme'] ?? null) !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])) {
            return null;
        }

        if (isset($parts['port']) && $parts['port'] !== 443) {
            return null;
        }

        $host = $parts['host'] ?? null;

        return is_string($host) ? strtolower($host) : null;
    }

    private static function youtubeVideoIdForUrl(?string $url): ?string
    {
        $host = self::httpsHost($url);
        if (! is_string($host) || ! in_array($host, self::YOUTUBE_HOSTS, true) || ! is_string($url)) {
            return null;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $videoId = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = explode('/', $path, 2)[0] ?? null;
        } else {
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $videoId = $query['v'] ?? null;

            if (! is_string($videoId) && preg_match('~^(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})(?:/|$)~', $path, $matches) === 1) {
                $videoId = $matches[1];
            }
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/D', $videoId) === 1
            ? $videoId
            : null;
    }
}
