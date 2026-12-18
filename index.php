<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

$pageTitle = 'Alder House Events — Independent Portland Concerts, Festivals & Gatherings';
$pageDescription = 'Discover 2027 live music nights, craft print fairs, founder summits, workshops, and riverfront festivals across Portland, Oregon.';
$activePage = 'home';

$allEvents = load_events();

// Spotlight event (first event marked hero_spotlight, fallback to first event)
$spotlightEvent = $allEvents[0] ?? null;
foreach ($allEvents as $ev) {
    if (!empty($ev['hero_spotlight'])) {
        $spotlightEvent = $ev;
        break;
    }
}

// Featured events excluding the spotlight event (4 events for asymmetric 1 + 2 + 1 layout)
$featuredEvents = [];
foreach ($allEvents as $ev) {
    if ($spotlightEvent !== null && $ev['id'] === $spotlightEvent['id']) {
        continue;
    }
    if (!empty($ev['featured'])) {
        $featuredEvents[] = $ev;
    }
}
$featuredEvents = array_slice($featuredEvents, 0, 4);

// Fetch documentary photos via backend Unsplash proxy (24h cached in cache/unsplash_cache.json)
$heroPhoto = get_event_photo('live music festival crowd warm lights', 'landscape');
$spotlightPhoto = $spotlightEvent !== null
    ? get_event_photo((string) $spotlightEvent['photo_query'], (string) ($spotlightEvent['photo_orientation'] ?? 'landscape'))
    : null;

$featuredPhotos = [];
foreach ($featuredEvents as $ev) {
    $featuredPhotos[$ev['id']] = get_event_photo(
        (string) $ev['photo_query'],
        (string) ($ev['photo_orientation'] ?? 'landscape')
    );
}

include __DIR__ . '/includes/header.php';
?>

<!-- 1. FULL-BLEED HERO -->
<section class="hero-section" aria-labelledby="hero-heading">
  <?php if ($heroPhoto !== null && $heroPhoto['url'] !== ''): ?>
    <div class="hero-media">
      <img
        src="<?= e($heroPhoto['hero_url'] !== '' ? $heroPhoto['hero_url'] : $heroPhoto['url']) ?>"
        alt="<?= e($heroPhoto['alt']) ?>"
        fetchpriority="high"
      >
    </div>
  <?php endif; ?>
  <div class="hero-scrim" aria-hidden="true"></div>

  <div class="container hero-content">
    <div class="hero-inner">
      <span class="hero-kicker">
        <i data-lucide="calendar-range" aria-hidden="true"></i>
        2027 Season &bull; Portland, Oregon
      </span>
      <h1 id="hero-heading" class="hero-title">
        Gatherings built for real rooms and loud nights.
      </h1>
      <p class="hero-subtitle">
        Independent concerts, printmaking fairs, wood-fired kitchen workshops, and summer riverfront festivals produced by Alder House across Portland&rsquo;s favorite neighborhood venues.
      </p>

      <div class="hero-actions">
        <a href="register.php" class="btn btn-primary">
          <span>Reserve Your Interest</span>
          <i data-lucide="arrow-right" aria-hidden="true"></i>
        </a>
        <a href="events.php" class="btn btn-secondary btn-secondary--on-dark">
          <span>Explore 2027 Calendar</span>
        </a>
      </div>

      <div class="hero-bottom-meta">
        <div class="hero-season-stats">
          <span class="hero-stat-item">
            <i data-lucide="ticket" aria-hidden="true"></i>
            <span><?= count($allEvents) ?> Curated Events</span>
          </span>
          <span class="hero-stat-item">
            <i data-lucide="map-pin" aria-hidden="true"></i>
            <span>6 Neighborhood Venues</span>
          </span>
          <span class="hero-stat-item">
            <i data-lucide="users" aria-hidden="true"></i>
            <span>Intimate &amp; Open-Air Formats</span>
          </span>
        </div>

        <?php if ($heroPhoto !== null): ?>
          <p class="photo-credit photo-credit--on-dark">
            <i data-lucide="camera" aria-hidden="true"></i>
            <span>
              Photo by
              <a href="<?= e($heroPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($heroPhoto['photographer_name']) ?></a>
              on
              <a href="<?= e($heroPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
            </span>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- 2. NEXT-UP SPOTLIGHT (SPLIT TEXT / IMAGE) -->
<?php if ($spotlightEvent !== null): ?>
<section class="spotlight-section" aria-labelledby="spotlight-heading">
  <div class="container spotlight-grid">
    <div class="spotlight-copy">
      <div class="spotlight-date-badge">
        <i data-lucide="flame" aria-hidden="true"></i>
        <span>Opening Night Spotlight &bull; <?= e((string) $spotlightEvent['short_date']) ?></span>
      </div>
      <span class="eyebrow"><?= e((string) $spotlightEvent['category']) ?></span>
      <h2 id="spotlight-heading" class="spotlight-title"><?= e((string) $spotlightEvent['title']) ?></h2>
      <p class="spotlight-summary"><?= e((string) $spotlightEvent['description']) ?></p>

      <div class="spotlight-meta">
        <div class="meta-row">
          <i data-lucide="calendar" aria-hidden="true"></i>
          <div>
            <strong>Date</strong><br>
            <span><?= e((string) $spotlightEvent['date']) ?></span>
          </div>
        </div>
        <div class="meta-row">
          <i data-lucide="clock" aria-hidden="true"></i>
          <div>
            <strong>Schedule</strong><br>
            <span><?= e((string) $spotlightEvent['time']) ?></span>
          </div>
        </div>
        <div class="meta-row">
          <i data-lucide="map-pin" aria-hidden="true"></i>
          <div>
            <strong>Venue</strong><br>
            <span><?= e((string) $spotlightEvent['venue']) ?>, <?= e((string) $spotlightEvent['city']) ?></span>
          </div>
        </div>
        <div class="meta-row">
          <i data-lucide="tag" aria-hidden="true"></i>
          <div>
            <strong>Admission</strong><br>
            <span><?= e((string) $spotlightEvent['price']) ?></span>
          </div>
        </div>
      </div>

      <div class="spotlight-actions">
        <a href="register.php?event=<?= e(urlencode((string) $spotlightEvent['id'])) ?>" class="btn btn-primary">
          <span>Register for This Night</span>
          <i data-lucide="arrow-up-right" aria-hidden="true"></i>
        </a>
        <a href="events.php#<?= e((string) $spotlightEvent['id']) ?>" class="btn btn-secondary">
          <span>See Full Lineup</span>
        </a>
      </div>
    </div>

    <div class="spotlight-photo-wrap">
      <?php if ($spotlightPhoto !== null && $spotlightPhoto['url'] !== ''): ?>
        <div class="photo-frame">
          <img
            src="<?= e($spotlightPhoto['url']) ?>"
            alt="<?= e((string) $spotlightEvent['title'] . ' — ' . $spotlightPhoto['alt']) ?>"
            loading="lazy"
          >
        </div>
        <p class="photo-credit">
          <i data-lucide="camera" aria-hidden="true"></i>
          <span>
            Photo by
            <a href="<?= e($spotlightPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($spotlightPhoto['photographer_name']) ?></a>
            on
            <a href="<?= e($spotlightPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
          </span>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 3. FEATURED EVENTS (ASYMMETRIC 1 + 2 + 1 POSTER LAYOUT) -->
<?php if (count($featuredEvents) > 0): ?>
<section class="featured-section" aria-labelledby="featured-heading">
  <div class="container">
    <div class="section-header-row">
      <div>
        <span class="eyebrow">2027 Lineup</span>
        <h2 id="featured-heading" class="section-heading">Featured Gatherings</h2>
      </div>
      <p class="section-intro">
        From sunlit print markets to late-night riverfront stages, every date is capped to keep the room human-sized.
      </p>
    </div>

    <?php
    $leadEvent = $featuredEvents[0] ?? null;
    $pairEvents = array_slice($featuredEvents, 1, 2);
    $stripEvent = $featuredEvents[3] ?? null;
    ?>

    <!-- Lead Horizontal Feature -->
    <?php if ($leadEvent !== null): ?>
      <?php $leadPhoto = $featuredPhotos[$leadEvent['id']] ?? null; ?>
      <article class="event-lead">
        <div class="event-lead-media">
          <?php if ($leadPhoto !== null && $leadPhoto['url'] !== ''): ?>
            <div class="photo-frame">
              <img src="<?= e($leadPhoto['url']) ?>" alt="<?= e($leadPhoto['alt']) ?>" loading="lazy">
            </div>
            <p class="photo-credit">
              <i data-lucide="camera" aria-hidden="true"></i>
              <span>
                Photo by
                <a href="<?= e($leadPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($leadPhoto['photographer_name']) ?></a>
                on
                <a href="<?= e($leadPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
              </span>
            </p>
          <?php endif; ?>
        </div>

        <div class="event-lead-body">
          <div>
            <div class="event-tag-row">
              <span class="event-category"><?= e((string) $leadEvent['category']) ?></span>
              <span class="event-price"><?= e((string) $leadEvent['price']) ?></span>
            </div>
            <h3 class="event-card-title"><?= e((string) $leadEvent['title']) ?></h3>
            <p class="event-card-summary"><?= e((string) $leadEvent['summary']) ?></p>

            <div class="event-card-details">
              <div class="event-detail-line">
                <i data-lucide="calendar" aria-hidden="true"></i>
                <span><?= e((string) $leadEvent['date']) ?> &bull; <?= e((string) $leadEvent['time']) ?></span>
              </div>
              <div class="event-detail-line">
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <span><?= e((string) $leadEvent['venue']) ?>, <?= e((string) $leadEvent['city']) ?></span>
              </div>
            </div>
          </div>

          <div class="spotlight-actions">
            <a href="register.php?event=<?= e(urlencode((string) $leadEvent['id'])) ?>" class="btn btn-primary">
              <span>Register Interest</span>
              <i data-lucide="arrow-up-right" aria-hidden="true"></i>
            </a>
            <a href="events.php#<?= e((string) $leadEvent['id']) ?>" class="btn btn-secondary">
              <span>Details</span>
            </a>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <!-- Two-Up Poster Pair -->
    <?php if (count($pairEvents) > 0): ?>
      <div class="events-pair-grid">
        <?php foreach ($pairEvents as $ev): ?>
          <?php $evPhoto = $featuredPhotos[$ev['id']] ?? null; ?>
          <article class="event-poster">
            <div class="event-poster-media">
              <?php if ($evPhoto !== null && $evPhoto['url'] !== ''): ?>
                <div class="photo-frame">
                  <img src="<?= e($evPhoto['url']) ?>" alt="<?= e($evPhoto['alt']) ?>" loading="lazy">
                </div>
                <p class="photo-credit">
                  <i data-lucide="camera" aria-hidden="true"></i>
                  <span>
                    Photo by
                    <a href="<?= e($evPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($evPhoto['photographer_name']) ?></a>
                    on
                    <a href="<?= e($evPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
                  </span>
                </p>
              <?php endif; ?>
            </div>

            <div class="event-poster-body">
              <div>
                <div class="event-tag-row">
                  <span class="event-category"><?= e((string) $ev['category']) ?></span>
                  <span class="event-price"><?= e((string) $ev['price']) ?></span>
                </div>
                <h3 class="event-card-title"><?= e((string) $ev['title']) ?></h3>
                <p class="event-card-summary"><?= e((string) $ev['summary']) ?></p>

                <div class="event-card-details">
                  <div class="event-detail-line">
                    <i data-lucide="calendar" aria-hidden="true"></i>
                    <span><?= e((string) $ev['date']) ?></span>
                  </div>
                  <div class="event-detail-line">
                    <i data-lucide="map-pin" aria-hidden="true"></i>
                    <span><?= e((string) $ev['venue']) ?>, <?= e((string) $ev['city']) ?></span>
                  </div>
                </div>
              </div>

              <div class="spotlight-actions">
                <a href="register.php?event=<?= e(urlencode((string) $ev['id'])) ?>" class="btn btn-primary">
                  <span>Register Interest</span>
                </a>
                <a href="events.php#<?= e((string) $ev['id']) ?>" class="btn btn-secondary">
                  <span>Schedule</span>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Dark Ink Horizontal Strip Feature -->
    <?php if ($stripEvent !== null): ?>
      <?php $stripPhoto = $featuredPhotos[$stripEvent['id']] ?? null; ?>
      <article class="event-strip">
        <div class="event-strip-media">
          <?php if ($stripPhoto !== null && $stripPhoto['url'] !== ''): ?>
            <div class="photo-frame">
              <img src="<?= e($stripPhoto['url']) ?>" alt="<?= e($stripPhoto['alt']) ?>" loading="lazy">
            </div>
            <p class="photo-credit photo-credit--on-dark">
              <i data-lucide="camera" aria-hidden="true"></i>
              <span>
                Photo by
                <a href="<?= e($stripPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($stripPhoto['photographer_name']) ?></a>
                on
                <a href="<?= e($stripPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
              </span>
            </p>
          <?php endif; ?>
        </div>

        <div class="event-strip-body">
          <div>
            <div class="event-tag-row">
              <span class="event-category"><?= e((string) $stripEvent['category']) ?></span>
              <span class="event-price"><?= e((string) $stripEvent['price']) ?></span>
            </div>
            <h3 class="event-card-title"><?= e((string) $stripEvent['title']) ?></h3>
            <p class="event-card-summary"><?= e((string) $stripEvent['summary']) ?></p>

            <div class="event-card-details">
              <div class="event-detail-line">
                <i data-lucide="calendar" aria-hidden="true"></i>
                <span><?= e((string) $stripEvent['date']) ?> &bull; <?= e((string) $stripEvent['time']) ?></span>
              </div>
              <div class="event-detail-line">
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <span><?= e((string) $stripEvent['venue']) ?>, <?= e((string) $stripEvent['city']) ?></span>
              </div>
            </div>
          </div>

          <div class="spotlight-actions">
            <a href="register.php?event=<?= e(urlencode((string) $stripEvent['id'])) ?>" class="btn btn-primary">
              <span>Register Early Bird</span>
              <i data-lucide="arrow-up-right" aria-hidden="true"></i>
            </a>
            <a href="events.php#<?= e((string) $stripEvent['id']) ?>" class="btn btn-secondary btn-secondary--on-dark">
              <span>Lineup &amp; Gates</span>
            </a>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <div class="featured-footer-cta">
      <p class="featured-count-note">
        Showing 5 featured highlights from our <?= count($allEvents) ?>-event 2027 season, including the Hawthorne Courtyard Wedding Showcase.
      </p>
      <a href="events.php" class="btn btn-secondary">
        <span>View All <?= count($allEvents) ?> Events</span>
        <i data-lucide="arrow-right" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 4. ORGANIZER MANIFESTO BAND -->
<section class="manifesto-section" aria-labelledby="manifesto-heading">
  <div class="container manifesto-grid">
    <div class="manifesto-lead">
      <span class="eyebrow eyebrow--light">Why Alder House</span>
      <h2 id="manifesto-heading" class="section-heading">Built by neighborhood producers, not ticketing algorithms.</h2>
      <p class="manifesto-copy">
        Since 2018, our six-person Portland team has turned timber halls, glass greenhouses, and riverfront lawns into places where strangers actually talk to each other.
      </p>
      <div>
        <a href="about.php" class="btn btn-secondary btn-secondary--on-dark">
          <span>Meet the Organizers</span>
          <i data-lucide="arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <ol class="pillars-list">
      <li class="pillar-row">
        <span class="pillar-num">01</span>
        <div>
          <h3 class="pillar-title">Honest Room Capacities</h3>
          <p class="pillar-desc">We cap attendance below venue limits so you can reach the stage, the sourdough table, or the printmaker&rsquo;s booth without fighting a crush.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">02</span>
        <div>
          <h3 class="pillar-title">Transparent Door Pricing</h3>
          <p class="pillar-desc">No surprise service fee stacked at checkout. Every price listed on our calendar is the real price you pay when tickets release.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">03</span>
        <div>
          <h3 class="pillar-title">Local Crew &amp; Kitchens</h3>
          <p class="pillar-desc">Sound engineers, bakers, florists, and poster printers are hired from within ten miles of each venue.</p>
        </div>
      </li>
    </ol>
  </div>
</section>

<!-- 5. REGISTRATION CALLOUT BANNER -->
<section class="callout-section" aria-labelledby="callout-heading">
  <div class="container callout-inner">
    <div>
      <h2 id="callout-heading" class="callout-title">Put your name down before doors open.</h2>
      <p class="callout-text">
        Register your interest in under a minute and we&rsquo;ll reserve your spot notification 48 hours before public release.
      </p>
    </div>

    <div class="callout-actions">
      <a href="register.php" class="btn callout-btn-dark">
        <span>Register Now</span>
        <i data-lucide="arrow-right" aria-hidden="true"></i>
      </a>
      <a href="contact.php" class="btn btn-secondary btn-secondary--on-dark">
        <span>Questions &amp; FAQ</span>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
