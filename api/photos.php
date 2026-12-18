<?php
declare(strict_types=1);

const UNSPLASH_CACHE_TTL_SECONDS = 86400; // 24 hours
const UNSPLASH_UTM_APP = 'alder_house_events';

/**
 * Read a single environment variable from the project root .env file or process environment.
 */
function read_env_value(string $keyName, ?string $envPath = null): ?string
{
    $envPath = $envPath ?? (dirname(__DIR__) . '/.env');
    if (is_file($envPath)) {
        $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines !== false) {
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                    continue;
                }

                $parts = explode('=', $trimmed, 2);
                if (count($parts) !== 2) {
                    continue;
                }

                if (trim($parts[0]) === $keyName) {
                    $value = trim($parts[1]);
                    $value = trim($value, "\"'");
                    if ($value !== '' && $value !== 'PASTE_KEY_HERE') {
                        return $value;
                    }
                    return null;
                }
            }
        }
    }

    $envVar = getenv($keyName);
    if (is_string($envVar)) {
        $envVar = trim($envVar, " \t\n\r\0\x0B\"'");
        if ($envVar !== '' && $envVar !== 'PASTE_KEY_HERE') {
            return $envVar;
        }
    }

    return null;
}

/**
 * Load the local JSON cache file for Unsplash queries.
 *
 * @return array<string, array<string, mixed>>
 */
function load_unsplash_cache(string $cacheFile): array
{
    if (!is_file($cacheFile)) {
        return [];
    }

    $raw = @file_get_contents($cacheFile);
    if ($raw === false) {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Persist the Unsplash cache map safely to disk.
 *
 * @param array<string, array<string, mixed>> $cache
 */
function save_unsplash_cache(string $cacheFile, array $cache): void
{
    $cacheDir = dirname($cacheFile);
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0755, true);
    }

    $encoded = json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($encoded !== false) {
        @file_put_contents($cacheFile, $encoded, LOCK_EX);
    }
}

/**
 * Append required Unsplash UTM referral parameters to a link.
 */
function with_unsplash_utm(string $url): string
{
    if ($url === '') {
        return 'https://unsplash.com/?utm_source=' . UNSPLASH_UTM_APP . '&utm_medium=referral';
    }
    $separator = str_contains($url, '?') ? '&' : '?';
    return $url . $separator . 'utm_source=' . UNSPLASH_UTM_APP . '&utm_medium=referral';
}

/**
 * Return cached photos for a key if non-empty, or null if absent.
 *
 * @param array<string, array<string, mixed>> $cache
 * @return array<int, array<string, string>>|null
 */
function get_cached_entry_photos(array $cache, string $cacheKey): ?array
{
    if (
        isset($cache[$cacheKey]['photos'])
        && is_array($cache[$cacheKey]['photos'])
        && count($cache[$cacheKey]['photos']) > 0
    ) {
        return $cache[$cacheKey]['photos'];
    }
    return null;
}

/**
 * Fetch documentary event photos from Unsplash with 24-hour local JSON caching
 * and graceful stale-cache fallback when the API key is missing or requests fail.
 *
 * @return array{photos: array<int, array<string, string>>, cached: bool, stale: bool, error: string|null}
 */
function fetch_unsplash_photos(
    string $query,
    int $perPage = 1,
    string $orientation = 'landscape',
    ?string $cacheFile = null,
    ?string $envPath = null
): array {
    $cleanQuery = trim($query);
    if ($cleanQuery === '') {
        return ['photos' => [], 'cached' => false, 'stale' => false, 'error' => 'Missing search query.'];
    }

    $perPage = max(1, min(10, $perPage));
    $allowedOrientations = ['landscape', 'portrait', 'squarish'];
    if (!in_array($orientation, $allowedOrientations, true)) {
        $orientation = 'landscape';
    }

    $cacheFile = $cacheFile ?? (dirname(__DIR__) . '/cache/unsplash_cache.json');
    $cacheKey = strtolower($cleanQuery) . '|' . $perPage . '|' . $orientation;
    $cache = load_unsplash_cache($cacheFile);
    $now = time();

    $cachedPhotos = get_cached_entry_photos($cache, $cacheKey);
    $cachedAt = (int) ($cache[$cacheKey]['cached_at'] ?? 0);

    // 1. Fresh cache hit (< 24h)
    if ($cachedPhotos !== null && ($now - $cachedAt) < UNSPLASH_CACHE_TTL_SECONDS) {
        return [
            'photos' => $cachedPhotos,
            'cached' => true,
            'stale' => false,
            'error' => null,
        ];
    }

    // 2. Check API key — fall back silently to stale cache if missing
    $accessKey = read_env_value('UNSPLASH_ACCESS_KEY', $envPath);
    if ($accessKey === null) {
        if ($cachedPhotos !== null) {
            return ['photos' => $cachedPhotos, 'cached' => true, 'stale' => true, 'error' => null];
        }
        return ['photos' => [], 'cached' => false, 'stale' => false, 'error' => null];
    }

    // 3. Ensure cURL is available — fall back silently to stale cache if unavailable
    if (!function_exists('curl_init')) {
        if ($cachedPhotos !== null) {
            return ['photos' => $cachedPhotos, 'cached' => true, 'stale' => true, 'error' => null];
        }
        return ['photos' => [], 'cached' => false, 'stale' => false, 'error' => 'PHP cURL extension is required.'];
    }

    $endpoint = 'https://api.unsplash.com/search/photos?' . http_build_query([
        'query' => $cleanQuery,
        'per_page' => $perPage,
        'orientation' => $orientation,
        'content_filter' => 'high',
    ]);

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            'Authorization: Client-ID ' . $accessKey,
            'Accept-Version: v1',
            'Accept: application/json',
        ],
    ]);

    $responseBody = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    // 4. Network or HTTP failure — keep using stale cache without erroring
    if ($responseBody === false || $httpCode < 200 || $httpCode >= 300) {
        if ($cachedPhotos !== null) {
            return ['photos' => $cachedPhotos, 'cached' => true, 'stale' => true, 'error' => null];
        }
        $msg = $curlErr !== '' ? 'Unable to reach Unsplash.' : ('Unsplash request failed with status ' . $httpCode . '.');
        return ['photos' => [], 'cached' => false, 'stale' => false, 'error' => $msg];
    }

    $decoded = json_decode($responseBody, true);
    $results = $decoded['results'] ?? [];
    if (!is_array($results)) {
        $results = [];
    }

    $photos = [];
    foreach ($results as $item) {
        $regularUrl = (string) ($item['urls']['regular'] ?? '');
        $rawUrl = (string) ($item['urls']['raw'] ?? '');
        $heroUrl = $rawUrl !== ''
            ? $rawUrl . (str_contains($rawUrl, '?') ? '&' : '?') . 'w=1600&q=80&auto=format&fit=crop'
            : $regularUrl;

        $alt = (string) ($item['alt_description'] ?? $item['description'] ?? '');
        if (trim($alt) === '') {
            $alt = 'Documentary photograph of ' . $cleanQuery;
        }

        $photographerName = (string) ($item['user']['name'] ?? 'Unsplash Contributor');
        $photographerLink = with_unsplash_utm((string) ($item['user']['links']['html'] ?? 'https://unsplash.com'));
        $photoPageLink = with_unsplash_utm((string) ($item['links']['html'] ?? 'https://unsplash.com'));

        $photos[] = [
            'id' => (string) ($item['id'] ?? ''),
            'url' => $regularUrl,
            'hero_url' => $heroUrl,
            'thumb_url' => (string) ($item['urls']['small'] ?? $regularUrl),
            'alt' => ucfirst(trim($alt)),
            'photographer_name' => $photographerName,
            'photographer_url' => $photographerLink,
            'photo_page_url' => $photoPageLink,
            'unsplash_url' => with_unsplash_utm('https://unsplash.com'),
        ];
    }

    // 5. Empty or malformed response — keep using stale cache if available
    if (count($photos) === 0 && $cachedPhotos !== null) {
        return [
            'photos' => $cachedPhotos,
            'cached' => true,
            'stale' => true,
            'error' => null,
        ];
    }

    if (count($photos) > 0) {
        $cache[$cacheKey] = [
            'cached_at' => $now,
            'query' => $cleanQuery,
            'photos' => $photos,
        ];
        save_unsplash_cache($cacheFile, $cache);
    }

    return [
        'photos' => $photos,
        'cached' => false,
        'stale' => false,
        'error' => null,
    ];
}

/**
 * Convenience helper returning the first matching photo for a query.
 *
 * @return array<string, string>|null
 */
function get_event_photo(string $query, string $orientation = 'landscape'): ?array
{
    $result = fetch_unsplash_photos($query, 1, $orientation);
    return $result['photos'][0] ?? null;
}

// Serve JSON when requested directly as an HTTP endpoint (/api/photos.php)
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');

    $query = (string) ($_GET['query'] ?? $_GET['q'] ?? '');
    $perPage = (int) ($_GET['per_page'] ?? 1);
    $orientation = (string) ($_GET['orientation'] ?? 'landscape');

    $result = fetch_unsplash_photos($query, $perPage, $orientation);
    if ($result['error'] !== null && count($result['photos']) === 0) {
        http_response_code(400);
    }

    echo json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
