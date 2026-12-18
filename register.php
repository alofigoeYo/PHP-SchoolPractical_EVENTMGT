<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

$pageTitle = 'Register Interest — Alder House Events';
$pageDescription = 'Register your interest for upcoming 2027 Alder House concerts, fairs, summits, workshops, and wedding showcases in Portland.';
$activePage = 'register';

$events = load_events();

$errors = $_SESSION['register_errors'] ?? [];
$old = $_SESSION['register_old'] ?? [];
unset($_SESSION['register_errors'], $_SESSION['register_old']);

$fullNameValue = (string) ($old['full_name'] ?? '');
$emailValue = (string) ($old['email'] ?? '');
$phoneValue = (string) ($old['phone'] ?? '');

$selectedEventId = (string) ($old['event_id'] ?? '');
if ($selectedEventId === '' && isset($_GET['event'])) {
    $candidateId = trim((string) $_GET['event']);
    if (find_event_by_id($candidateId) !== null) {
        $selectedEventId = $candidateId;
    }
}

$registerPhoto = get_event_photo('concert friends crowd smiling warm documentary', 'landscape');

include __DIR__ . '/includes/header.php';
?>

<!-- 1. PAGE BANNER -->
<section class="page-banner" aria-labelledby="register-heading">
  <div class="container page-banner-grid">
    <div>
      <span class="eyebrow">2027 Early Interest</span>
      <h1 id="register-heading" class="page-banner-title">
        Save your spot before tickets go wide.
      </h1>
    </div>
    <p class="page-banner-lead">
      Leave your details and choose an upcoming gathering below. Registered guests receive direct early-access links and schedule updates 48 hours before public release.
    </p>
  </div>
</section>

<!-- 2. REGISTRATION FORM + SIDEBAR -->
<section class="register-section" aria-label="Event registration form">
  <div class="container register-grid">
    <div class="register-form-card">
      <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert--error" role="alert" aria-live="polite">
          <div class="form-alert-header">
            <i data-lucide="alert-circle" aria-hidden="true"></i>
            <strong>Please fix the <?= count($errors) === 1 ? 'issue' : count($errors) . ' issues' ?> below before submitting:</strong>
          </div>
          <ul class="form-alert-list">
            <?php foreach ($errors as $errMsg): ?>
              <li><?= e((string) $errMsg) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="process_register.php" method="POST" class="register-form" novalidate>
        <div class="form-field<?= isset($errors['full_name']) ? ' has-error' : '' ?>">
          <label for="full_name" class="form-label">
            Full Name <span class="required-mark" aria-hidden="true">*</span>
          </label>
          <input
            type="text"
            id="full_name"
            name="full_name"
            class="form-input"
            value="<?= e($fullNameValue) ?>"
            placeholder="e.g. Jordan Alvarez"
            autocomplete="name"
            aria-required="true"
            <?= isset($errors['full_name']) ? 'aria-invalid="true" aria-describedby="error-full-name"' : '' ?>
          >
          <?php if (isset($errors['full_name'])): ?>
            <p id="error-full-name" class="field-error"><?= e((string) $errors['full_name']) ?></p>
          <?php endif; ?>
        </div>

        <div class="form-row-two">
          <div class="form-field<?= isset($errors['email']) ? ' has-error' : '' ?>">
            <label for="email" class="form-label">
              Email Address <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <input
              type="email"
              id="email"
              name="email"
              class="form-input"
              value="<?= e($emailValue) ?>"
              placeholder="jordan@example.com"
              autocomplete="email"
              aria-required="true"
              <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="error-email"' : '' ?>
            >
            <?php if (isset($errors['email'])): ?>
              <p id="error-email" class="field-error"><?= e((string) $errors['email']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-field<?= isset($errors['phone']) ? ' has-error' : '' ?>">
            <label for="phone" class="form-label">
              Phone Number <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <input
              type="tel"
              id="phone"
              name="phone"
              class="form-input"
              value="<?= e($phoneValue) ?>"
              placeholder="(503) 555-0192"
              autocomplete="tel"
              aria-required="true"
              <?= isset($errors['phone']) ? 'aria-invalid="true" aria-describedby="error-phone"' : '' ?>
            >
            <?php if (isset($errors['phone'])): ?>
              <p id="error-phone" class="field-error"><?= e((string) $errors['phone']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="form-field<?= isset($errors['event_id']) ? ' has-error' : '' ?>">
          <label for="event_id" class="form-label">
            Select Event <span class="required-mark" aria-hidden="true">*</span>
          </label>
          <select
            id="event_id"
            name="event_id"
            class="form-select"
            aria-required="true"
            <?= isset($errors['event_id']) ? 'aria-invalid="true" aria-describedby="error-event-id"' : '' ?>
          >
            <option value="">Choose an upcoming event...</option>
            <?php foreach ($events as $ev): ?>
              <?php
              $evId = (string) ($ev['id'] ?? '');
              $isSelected = ($selectedEventId === $evId);
              ?>
              <option
                value="<?= e($evId) ?>"
                data-date="<?= e((string) $ev['date']) ?>"
                data-time="<?= e((string) $ev['time']) ?>"
                data-venue="<?= e((string) $ev['venue'] . ', ' . (string) $ev['city']) ?>"
                data-price="<?= e((string) $ev['price']) ?>"
                <?= $isSelected ? 'selected' : '' ?>
              >
                <?= e((string) $ev['title'] . ' (' . (string) $ev['short_date'] . ' — ' . (string) $ev['venue'] . ')') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['event_id'])): ?>
            <p id="error-event-id" class="field-error"><?= e((string) $errors['event_id']) ?></p>
          <?php endif; ?>
        </div>

        <div class="form-submit-row">
          <button type="submit" class="btn btn-primary">
            <span>Submit Registration</span>
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </button>
          <p class="form-privacy-note">
            No spam. We only contact you about the event you select.
          </p>
        </div>
      </form>
    </div>

    <aside class="register-sidebar">
      <div class="selected-event-preview" id="selected-event-preview">
        <span class="eyebrow eyebrow--light">Selected Gathering</span>
        <h2 class="preview-title" id="preview-title">Choose an event from the list</h2>
        <div class="preview-meta" id="preview-meta" hidden>
          <p><i data-lucide="calendar" aria-hidden="true"></i> <span id="preview-date"></span></p>
          <p><i data-lucide="clock" aria-hidden="true"></i> <span id="preview-time"></span></p>
          <p><i data-lucide="map-pin" aria-hidden="true"></i> <span id="preview-venue"></span></p>
          <p><i data-lucide="tag" aria-hidden="true"></i> <span id="preview-price"></span></p>
        </div>
        <p class="preview-hint" id="preview-hint">
          Pick any concert, market, summit, workshop, or showcase in the dropdown to preview its date, venue, and admission rate.
        </p>
      </div>

      <?php if ($registerPhoto !== null && $registerPhoto['url'] !== ''): ?>
        <div class="register-photo-box">
          <div class="photo-frame photo-frame--bordered">
            <img
              src="<?= e($registerPhoto['url']) ?>"
              alt="<?= e('Guests enjoying an Alder House gathering — ' . $registerPhoto['alt']) ?>"
              loading="lazy"
            >
          </div>
          <p class="photo-credit">
            <i data-lucide="camera" aria-hidden="true"></i>
            <span>
              Photo by
              <a href="<?= e($registerPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($registerPhoto['photographer_name']) ?></a>
              on
              <a href="<?= e($registerPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
            </span>
          </p>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
