<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

$pageTitle = '2027 Events Calendar — Alder House Events';
$pageDescription = 'Full 2027 schedule of Alder House concerts, festivals, conferences, workshops, and wedding showcases in Portland with dates, venues, prices, and timetables.';
$activePage = 'events';

$events = load_events();

// Collect unique categories in display order
$categories = [];
foreach ($events as $ev) {
    $cat = (string) ($ev['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}

// Fetch Unsplash photos (cached 24h in cache/unsplash_cache.json)
$eventPhotos = [];
foreach ($events as $ev) {
    $eventPhotos[$ev['id']] = get_event_photo(
        (string) $ev['photo_query'],
        (string) ($ev['photo_orientation'] ?? 'landscape')
    );
}

include __DIR__ . '/includes/header.php';
?>

<!-- 1. CALENDAR HEADER + CATEGORY FILTER -->
<section class="page-banner" aria-labelledby="events-heading">
  <div class="container">
    <div class="page-banner-grid">
      <div>
        <span class="eyebrow">2027 Full Schedule</span>
        <h1 id="events-heading" class="page-banner-title">
          Every gathering on the calendar.
        </h1>
      </div>
      <p class="page-banner-lead">
        Browse all <?= count($events) ?> upcoming concerts, fairs, summits, workshops, and showcases. Click any event to jump straight to registration with that date pre-selected.
      </p>
    </div>

    <div class="filter-bar" role="group" aria-label="Filter events by category">
      <button type="button" class="filter-chip is-active" data-filter="all" aria-pressed="true">
        All Events (<?= count($events) ?>)
      </button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" class="filter-chip" data-filter="<?= e(strtolower($cat)) ?>" aria-pressed="false">
          <?= e($cat) ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2. FULL EVENTS DIRECTORY -->
<section class="events-directory-section" aria-label="Upcoming events list">
  <div class="container">
    <div class="events-directory-list">
      <?php foreach ($events as $index => $ev): ?>
        <?php
        $photo = $eventPhotos[$ev['id']] ?? null;
        $catSlug = strtolower((string) ($ev['category'] ?? ''));
        $isDarkAccent = ($index % 2 === 1);
        ?>
        <article
          id="<?= e((string) $ev['id']) ?>"
          class="event-row-card<?= $isDarkAccent ? ' event-row-card--alt' : '' ?>"
          data-category="<?= e($catSlug) ?>"
        >
          <div class="event-row-media">
            <div class="event-date-stamp" aria-hidden="true">
              <?= e((string) $ev['short_date']) ?>
            </div>
            <?php if ($photo !== null && $photo['url'] !== ''): ?>
              <div class="photo-frame">
                <img
                  src="<?= e($photo['url']) ?>"
                  alt="<?= e((string) $ev['title'] . ' — ' . $photo['alt']) ?>"
                  loading="lazy"
                >
              </div>
              <p class="photo-credit">
                <i data-lucide="camera" aria-hidden="true"></i>
                <span>
                  Photo by
                  <a href="<?= e($photo['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($photo['photographer_name']) ?></a>
                  on
                  <a href="<?= e($photo['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
                </span>
              </p>
            <?php endif; ?>
          </div>

          <div class="event-row-content">
            <div class="event-tag-row">
              <span class="event-category"><?= e((string) $ev['category']) ?></span>
              <span class="event-price"><?= e((string) $ev['price']) ?></span>
            </div>

            <h2 class="event-row-title"><?= e((string) $ev['title']) ?></h2>
            <p class="event-row-description"><?= e((string) $ev['description']) ?></p>

            <div class="event-row-meta">
              <div class="meta-row">
                <i data-lucide="calendar" aria-hidden="true"></i>
                <div>
                  <strong>Date &amp; Hours</strong><br>
                  <span><?= e((string) $ev['date']) ?> &bull; <?= e((string) $ev['time']) ?></span>
                </div>
              </div>
              <div class="meta-row">
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <div>
                  <strong>Venue</strong><br>
                  <span><?= e((string) $ev['venue']) ?>, <?= e((string) $ev['city']) ?></span>
                </div>
              </div>
            </div>

            <?php if (!empty($ev['schedule']) && is_array($ev['schedule'])): ?>
              <div class="event-schedule-box">
                <h3 class="schedule-heading">
                  <i data-lucide="clock" aria-hidden="true"></i>
                  <span>Run of Show / Schedule</span>
                </h3>
                <ul class="schedule-list">
                  <?php foreach ($ev['schedule'] as $slot): ?>
                    <li><?= e((string) $slot) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <div class="spotlight-actions">
              <a href="register.php?event=<?= e(urlencode((string) $ev['id'])) ?>" class="btn btn-primary">
                <span>Register Interest</span>
                <i data-lucide="arrow-up-right" aria-hidden="true"></i>
              </a>
              <a href="contact.php#faq" class="btn btn-secondary">
                <span>Event Policies &amp; FAQ</span>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="events-empty-state" id="events-empty-state" hidden>
      No events match that category right now. Reset the filter to see all <?= count($events) ?> events.
    </p>
  </div>
</section>

<!-- 3. BOTTOM CALLOUT -->
<section class="callout-section" aria-labelledby="events-callout-heading">
  <div class="container callout-inner">
    <div>
      <h2 id="events-callout-heading" class="callout-title">Planning a group or private inquiry?</h2>
      <p class="callout-text">
        Reach out for group table reservations, accessibility seating, or vendor applications.
      </p>
    </div>
    <div class="callout-actions">
      <a href="register.php" class="btn callout-btn-dark">
        <span>Register Now</span>
        <i data-lucide="arrow-right" aria-hidden="true"></i>
      </a>
      <a href="contact.php" class="btn btn-secondary btn-secondary--on-dark">
        <span>Contact Box Office</span>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
