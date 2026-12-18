<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

$pageTitle = 'About Alder House Events — Independent Portland Producers';
$pageDescription = 'Meet the six-person Portland collective behind Alder House Events: our story since 2018, neighborhood venues, and production principles.';
$activePage = 'about';

$allEvents = load_events();
$studioPhoto = get_event_photo('creative team planning event studio table', 'landscape');
$venuePhoto = get_event_photo('acoustic live music intimate venue warm lighting', 'landscape');

include __DIR__ . '/includes/header.php';
?>

<!-- 1. EDITORIAL PAGE HEADER -->
<section class="page-banner" aria-labelledby="about-heading">
  <div class="container page-banner-grid">
    <div>
      <span class="eyebrow">Our Story &bull; Est. 2018</span>
      <h1 id="about-heading" class="page-banner-title">
        Six Portland producers making room for real gatherings.
      </h1>
    </div>
    <p class="page-banner-lead">
      Alder House Events started in a shared SE Alder Street print shop when three friends wanted concerts, craft markets, and workshops that felt like neighborhood block parties instead of corporate ticketing funnels.
    </p>
  </div>
</section>

<!-- 2. FOUNDING STORY SPLIT -->
<section class="about-story-section" aria-labelledby="story-heading">
  <div class="container about-story-grid">
    <div class="about-photo-col">
      <?php if ($studioPhoto !== null && $studioPhoto['url'] !== ''): ?>
        <div class="photo-frame photo-frame--bordered">
          <img
            src="<?= e($studioPhoto['url']) ?>"
            alt="<?= e('Alder House production studio — ' . $studioPhoto['alt']) ?>"
            loading="lazy"
          >
        </div>
        <p class="photo-credit">
          <i data-lucide="camera" aria-hidden="true"></i>
          <span>
            Photo by
            <a href="<?= e($studioPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($studioPhoto['photographer_name']) ?></a>
            on
            <a href="<?= e($studioPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
          </span>
        </p>
      <?php endif; ?>
    </div>

    <div class="about-story-copy">
      <h2 id="story-heading" class="section-heading">Started with one loaned PA system and 140 folding chairs.</h2>
      <p>
        In November 2018, sound engineer <strong>Devon Reyes</strong>, baker and culinary producer <strong>Tomas Lindqvist</strong>, and venue booker <strong>Mara Vance</strong> rented an empty lumber warehouse on SE Alder Street for a single rainy-night brass show and screen-printing pop-up.
      </p>
      <p>
        Eight years and more than sixty gatherings later, Alder House still works the same way: we partner directly with independent Portland halls, conservatories, and riverfront parks, keep door fees honest, and publish full set times up front so nobody misses the opener waiting in a bar line.
      </p>
      <div class="about-facts-strip">
        <div class="fact-block">
          <span class="fact-number">2018</span>
          <span class="fact-label">First warehouse show in SE Portland</span>
        </div>
        <div class="fact-block">
          <span class="fact-number">64+</span>
          <span class="fact-label">Concerts, fairs &amp; summits produced</span>
        </div>
        <div class="fact-block">
          <span class="fact-number">10 mi</span>
          <span class="fact-label">Radius for local crew &amp; kitchens</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. PRODUCERS & ROLES (DARK NEUTRAL ASYMMETRIC BAND) -->
<section class="manifesto-section" aria-labelledby="team-heading">
  <div class="container manifesto-grid">
    <div class="manifesto-lead">
      <span class="eyebrow eyebrow--light">The Collective</span>
      <h2 id="team-heading" class="section-heading">Small crew, hands on every load-in.</h2>
      <p class="manifesto-copy">
        You will find the same people answering your registration emails on Tuesday and taping stage cables on Saturday afternoon.
      </p>
      <div>
        <a href="events.php" class="btn btn-primary">
          <span>See Our 2027 Season</span>
          <i data-lucide="arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <ul class="pillars-list">
      <li class="pillar-row">
        <span class="pillar-num">01</span>
        <div>
          <h3 class="pillar-title">Mara Vance &mdash; Programming &amp; Venue Partnerships</h3>
          <p class="pillar-desc">Books Revolution Hall bills, coordinates permit logistics along Waterfront Park, and curates our conference speaker roster.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">02</span>
        <div>
          <h3 class="pillar-title">Devon Reyes &mdash; Sound, Stage &amp; Lighting</h3>
          <p class="pillar-desc">Designs acoustic setups for timber auditoriums and outdoor riverfront stages so brass sections and acoustic trios sound clear at every seat.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">03</span>
        <div>
          <h3 class="pillar-title">Tomas Lindqvist &mdash; Culinary &amp; Maker Markets</h3>
          <p class="pillar-desc">Runs hands-on sourdough workshops, pairs local food carts with fairs, and manages exhibitor booths at Castaway Warehouse.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">04</span>
        <div>
          <h3 class="pillar-title">Nadia Okafor &mdash; Guest Experience &amp; Weddings</h3>
          <p class="pillar-desc">Leads conservatory wedding showcases, accessibility accommodations, and early-interest registration communications.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">05</span>
        <div>
          <h3 class="pillar-title">Samira Patel &mdash; Print, Posters &amp; Maker Curation</h3>
          <p class="pillar-desc">Coordinates risograph show posters with local print shops and curates the 60-booth Pacific Craft &amp; Printmaking Fair roster.</p>
        </div>
      </li>
      <li class="pillar-row">
        <span class="pillar-num">06</span>
        <div>
          <h3 class="pillar-title">Owen Gallagher &mdash; Site Operations &amp; Box Office</h3>
          <p class="pillar-desc">Runs day-of load-ins, volunteer teams, and transparent check-in desks across all six Portland venues.</p>
        </div>
      </li>
    </ul>
  </div>
</section>

<!-- 4. VENUE PHILOSOPHY SPLIT -->
<section class="about-venue-section" aria-labelledby="venues-heading">
  <div class="container about-venue-grid">
    <div class="about-venue-copy">
      <span class="eyebrow">Where We Gather</span>
      <h2 id="venues-heading" class="section-heading">Rooms with history, never blank convention boxes.</h2>
      <p>
        Every event on our 2027 calendar starts with the room itself—a former 1906 high school auditorium in Buckman, a daylight-flooded warehouse in NW Portland, a glass conservatory tucked behind a nursery, or the lawn beside the Hawthorne Bridge.
      </p>
      <ul class="venue-bullet-list">
        <li>
          <i data-lucide="check" aria-hidden="true"></i>
          <span>Step-free entrance routes and reserved seating clearly marked on every event notice.</span>
        </li>
        <li>
          <i data-lucide="check" aria-hidden="true"></i>
          <span>Real-time capacity alerts for registrants before general ticket links go public.</span>
        </li>
        <li>
          <i data-lucide="check" aria-hidden="true"></i>
          <span>Zero dynamic surge pricing or hidden checkout fees.</span>
        </li>
      </ul>
      <div class="spotlight-actions">
        <a href="register.php" class="btn btn-primary">
          <span>Register Your Interest</span>
          <i data-lucide="arrow-up-right" aria-hidden="true"></i>
        </a>
        <a href="contact.php" class="btn btn-secondary">
          <span>Pitch a Venue or Band</span>
        </a>
      </div>
    </div>

    <div class="about-photo-col">
      <?php if ($venuePhoto !== null && $venuePhoto['url'] !== ''): ?>
        <div class="photo-frame photo-frame--bordered">
          <img
            src="<?= e($venuePhoto['url']) ?>"
            alt="<?= e('Intimate Portland live venue — ' . $venuePhoto['alt']) ?>"
            loading="lazy"
          >
        </div>
        <p class="photo-credit">
          <i data-lucide="camera" aria-hidden="true"></i>
          <span>
            Photo by
            <a href="<?= e($venuePhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($venuePhoto['photographer_name']) ?></a>
            on
            <a href="<?= e($venuePhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
          </span>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
