<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

$pageTitle = 'Contact & FAQ — Alder House Events';
$pageDescription = 'Get in touch with Alder House Events in Portland, Oregon and browse answers to common questions on tickets, accessibility, refunds, and vendor booths.';
$activePage = 'contact';

$contactPhoto = get_event_photo('coffee shop meeting notebook event planning candid', 'landscape');

$faqs = [
    [
        'question' => 'Does registering interest guarantee me a ticket?',
        'answer' => 'Registering places you on our 48-hour early-access list before public ticket links go live. For capped workshops like the Sourdough & Hearth session (12 seats), spots are allocated in the order registrants confirm once the booking link arrives.',
    ],
    [
        'question' => 'Are there extra service fees added on top of listed prices?',
        'answer' => 'No. Every admission rate shown on our calendar—from the $15 craft fair entry to the $145 Makers Summit pass—is the final door price with no hidden convenience or facility surcharges.',
    ],
    [
        'question' => 'What is your refund or name-transfer policy if my plans change?',
        'answer' => 'You can transfer a confirmed spot to a friend at no charge anytime before doors open, or request a full refund up to 7 days prior to the event date by replying to your confirmation email.',
    ],
    [
        'question' => 'Are all six venues wheelchair accessible?',
        'answer' => 'Yes. Revolution Hall, Castaway Warehouse, Ecotrust, Laurelhurst Conservatory, Blockhouse, and Waterfront Park all have step-free entry routes and accessible restrooms. Email us at least 48 hours ahead if you need reserved front-row seating or ASL interpretation.',
    ],
    [
        'question' => 'Can I bring children or attend with a group?',
        'answer' => 'Daytime festivals like the Pacific Craft & Printmaking Fair (kids enter free) and the Willamette Solstice Gathering are all-ages. Evening concerts at Revolution Hall are 21+ on the main floor with an all-ages balcony section.',
    ],
    [
        'question' => 'How do local bands, printmakers, or food carts apply to participate?',
        'answer' => 'Send a short note with two links to your work, set, or menu to hello@alderhouseevents.com at least six weeks before the season date you are eyeing. Mara and Tomas review every local pitch directly.',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<!-- 1. PAGE BANNER -->
<section class="page-banner" aria-labelledby="contact-heading">
  <div class="container page-banner-grid">
    <div>
      <span class="eyebrow">Box Office &amp; Studio</span>
      <h1 id="contact-heading" class="page-banner-title">
        Talk to the crew producing the room.
      </h1>
    </div>
    <p class="page-banner-lead">
      Questions about group seating, step-free access, vendor booths, or press credentials go straight to our SE Alder Street office—never an automated ticket queue.
    </p>
  </div>
</section>

<!-- 2. CONTACT DETAILS + PHOTO SPLIT -->
<section class="contact-section" aria-label="Contact information">
  <div class="container contact-grid">
    <div class="contact-details-col">
      <div class="contact-block">
        <h2 class="contact-block-title">Direct Box Office</h2>
        <ul class="contact-info-list">
          <li>
            <i data-lucide="mail" aria-hidden="true"></i>
            <div>
              <strong>Email</strong><br>
              <a href="mailto:hello@alderhouseevents.com">hello@alderhouseevents.com</a>
            </div>
          </li>
          <li>
            <i data-lucide="phone" aria-hidden="true"></i>
            <div>
              <strong>Phone</strong><br>
              <a href="tel:+15035550148">+1 (503) 555-0148</a>
            </div>
          </li>
          <li>
            <i data-lucide="map-pin" aria-hidden="true"></i>
            <div>
              <strong>Studio Office</strong><br>
              <span>418 SE Alder St, Suite 200, Portland, OR 97214</span>
            </div>
          </li>
          <li>
            <i data-lucide="clock" aria-hidden="true"></i>
            <div>
              <strong>Office Hours</strong><br>
              <span>Tuesday &ndash; Saturday, 10:00 AM &ndash; 6:00 PM PT</span>
            </div>
          </li>
        </ul>
      </div>

      <div class="contact-desks-grid">
        <div class="desk-card">
          <h3 class="desk-title">Vendors &amp; Artists</h3>
          <p>Booking inquiries for the Craft Fair or Riverfront Solstice stages: email links and availability to <a href="mailto:booking@alderhouseevents.com">booking@alderhouseevents.com</a>.</p>
        </div>
        <div class="desk-card">
          <h3 class="desk-title">Access &amp; Group Passes</h3>
          <p>Need companion seating, dietary accommodations for workshops, or 6+ summit passes? Call us directly during studio hours.</p>
        </div>
      </div>
    </div>

    <div class="contact-photo-col">
      <?php if ($contactPhoto !== null && $contactPhoto['url'] !== ''): ?>
        <div class="photo-frame photo-frame--bordered">
          <img
            src="<?= e($contactPhoto['url']) ?>"
            alt="<?= e('Alder House planning desk — ' . $contactPhoto['alt']) ?>"
            loading="lazy"
          >
        </div>
        <p class="photo-credit">
          <i data-lucide="camera" aria-hidden="true"></i>
          <span>
            Photo by
            <a href="<?= e($contactPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($contactPhoto['photographer_name']) ?></a>
            on
            <a href="<?= e($contactPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
          </span>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 3. COLLAPSIBLE FAQ SECTION (6 QUESTIONS) -->
<section id="faq" class="faq-section" aria-labelledby="faq-heading">
  <div class="container faq-layout">
    <div class="faq-intro">
      <span class="eyebrow">Frequently Asked</span>
      <h2 id="faq-heading" class="section-heading">Six quick answers before you show up.</h2>
      <p class="faq-subtext">
        Still unsure about a specific venue or schedule? Register your interest and reply to your note, or call our box office Tuesday through Saturday.
      </p>
      <a href="register.php" class="btn btn-primary">
        <span>Register Interest</span>
        <i data-lucide="arrow-right" aria-hidden="true"></i>
      </a>
    </div>

    <div class="faq-list">
      <?php foreach ($faqs as $idx => $item): ?>
        <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
          <summary class="faq-question">
            <span><?= e($item['question']) ?></span>
            <i data-lucide="chevron-down" class="faq-chevron" aria-hidden="true"></i>
          </summary>
          <div class="faq-answer">
            <p><?= e($item['answer']) ?></p>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
