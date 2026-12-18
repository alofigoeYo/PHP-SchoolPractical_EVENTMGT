<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/events_loader.php';
require_once __DIR__ . '/api/photos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$eventId = trim((string) ($_POST['event_id'] ?? ''));

$errors = [];

// 1. Validate full name
if ($fullName === '') {
    $errors['full_name'] = 'Please enter your full name.';
} elseif (mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Full name must be at least 2 characters.';
}

// 2. Validate email
if ($email === '') {
    $errors['email'] = 'Please enter your email address.';
} elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Please enter a valid email address (for example, name@example.com).';
}

// 3. Validate phone (allow common separators, require 7-15 digits and no letters)
if ($phone === '') {
    $errors['phone'] = 'Please enter your phone number.';
} else {
    $digitsOnly = preg_replace('/\D+/', '', $phone) ?? '';
    $hasValidChars = preg_match('/^[+\d\s().-]+$/', $phone) === 1;
    $digitCount = strlen($digitsOnly);

    if (!$hasValidChars || $digitCount < 7 || $digitCount > 15) {
        $errors['phone'] = 'Please enter a valid phone number (7 to 15 digits).';
    }
}

// 4. Validate event selection against events.json
$selectedEvent = null;
if ($eventId === '') {
    $errors['event_id'] = 'Please select an event from the list.';
} else {
    $selectedEvent = find_event_by_id($eventId);
    if ($selectedEvent === null) {
        $errors['event_id'] = 'The selected event could not be found in our calendar.';
    }
}

// Redirect back on validation errors, keeping user input
if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_old'] = [
        'full_name' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'event_id' => $eventId,
    ];
    header('Location: register.php');
    exit;
}

// Confirmation page state (all output sanitized via e() / htmlspecialchars)
$pageTitle = 'Registration Confirmed — ' . (string) $selectedEvent['title'] . ' | Alder House Events';
$pageDescription = 'Your interest registration for ' . (string) $selectedEvent['title'] . ' has been received.';
$activePage = 'register';

$eventPhoto = get_event_photo(
    (string) $selectedEvent['photo_query'],
    (string) ($selectedEvent['photo_orientation'] ?? 'landscape')
);

include __DIR__ . '/includes/header.php';
?>

<section class="confirmation-section" aria-labelledby="confirm-heading">
  <div class="container confirmation-grid">
    <div class="confirmation-card">
      <div class="confirmation-badge">
        <i data-lucide="check-circle-2" aria-hidden="true"></i>
        <span>Interest Registered</span>
      </div>

      <h1 id="confirm-heading" class="confirmation-title">
        You&rsquo;re on the list for <?= e((string) $selectedEvent['title']) ?>.
      </h1>

      <p class="confirmation-lead">
        Thank you, <strong><?= e($fullName) ?></strong>. We&rsquo;ve logged your interest and will send early-access details to <strong><?= e($email) ?></strong> before general release.
      </p>

      <div class="confirmation-event-box">
        <h2 class="confirmation-subheading">Event Details</h2>
        <div class="confirmation-details-grid">
          <div class="meta-row">
            <i data-lucide="sparkles" aria-hidden="true"></i>
            <div>
              <strong>Event</strong><br>
              <span><?= e((string) $selectedEvent['title']) ?> (<?= e((string) $selectedEvent['category']) ?>)</span>
            </div>
          </div>
          <div class="meta-row">
            <i data-lucide="calendar" aria-hidden="true"></i>
            <div>
              <strong>Date &amp; Hours</strong><br>
              <span><?= e((string) $selectedEvent['date']) ?> &bull; <?= e((string) $selectedEvent['time']) ?></span>
            </div>
          </div>
          <div class="meta-row">
            <i data-lucide="map-pin" aria-hidden="true"></i>
            <div>
              <strong>Venue</strong><br>
              <span><?= e((string) $selectedEvent['venue']) ?>, <?= e((string) $selectedEvent['city']) ?></span>
            </div>
          </div>
          <div class="meta-row">
            <i data-lucide="tag" aria-hidden="true"></i>
            <div>
              <strong>Listed Price</strong><br>
              <span><?= e((string) $selectedEvent['price']) ?></span>
            </div>
          </div>
        </div>
      </div>

      <div class="confirmation-attendee-box">
        <h2 class="confirmation-subheading">Your Submitted Details</h2>
        <dl class="attendee-dl">
          <div>
            <dt>Full Name</dt>
            <dd><?= e($fullName) ?></dd>
          </div>
          <div>
            <dt>Email</dt>
            <dd><?= e($email) ?></dd>
          </div>
          <div>
            <dt>Phone</dt>
            <dd><?= e($phone) ?></dd>
          </div>
        </dl>
      </div>

      <div class="spotlight-actions">
        <a href="events.php#<?= e((string) $selectedEvent['id']) ?>" class="btn btn-primary">
          <span>View Full Event Schedule</span>
          <i data-lucide="arrow-right" aria-hidden="true"></i>
        </a>
        <a href="register.php" class="btn btn-secondary">
          <span>Register for Another Event</span>
        </a>
        <a href="index.php" class="btn btn-secondary">
          <span>Back to Home</span>
        </a>
      </div>
    </div>

    <aside class="confirmation-side">
      <?php if ($eventPhoto !== null && $eventPhoto['url'] !== ''): ?>
        <div class="photo-frame photo-frame--bordered">
          <img
            src="<?= e($eventPhoto['url']) ?>"
            alt="<?= e((string) $selectedEvent['title'] . ' — ' . $eventPhoto['alt']) ?>"
          >
        </div>
        <p class="photo-credit">
          <i data-lucide="camera" aria-hidden="true"></i>
          <span>
            Photo by
            <a href="<?= e($eventPhoto['photographer_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($eventPhoto['photographer_name']) ?></a>
            on
            <a href="<?= e($eventPhoto['unsplash_url']) ?>" target="_blank" rel="noopener noreferrer">Unsplash</a>
          </span>
        </p>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
