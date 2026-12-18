<?php
declare(strict_types=1);

/**
 * Load all events from the single JSON source of truth.
 *
 * @return array<int, array<string, mixed>>
 */
function load_events(): array
{
    $file = dirname(__DIR__) . '/data/events.json';
    if (!is_file($file)) {
        return [];
    }

    $raw = file_get_contents($file);
    if ($raw === false) {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Find a single event by its slug ID.
 *
 * @return array<string, mixed>|null
 */
function find_event_by_id(string $id): ?array
{
    foreach (load_events() as $event) {
        if (($event['id'] ?? '') === $id) {
            return $event;
        }
    }
    return null;
}

/**
 * Escape text safely for HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
