<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Alder House Events — Independent Portland Gatherings';
$pageDescription = $pageDescription ?? 'Concerts, craft fairs, summits, and seasonal gatherings across Portland, Oregon.';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand-mark" href="index.php" aria-label="Alder House Events Home">
        <span class="brand-dot" aria-hidden="true"></span>
        <span class="brand-text">
          <span class="brand-name">Alder House</span>
          <span class="brand-sub">Portland Gatherings</span>
        </span>
      </a>

      <button
        type="button"
        class="nav-toggle"
        aria-expanded="false"
        aria-controls="primary-navigation"
        aria-label="Open navigation menu"
      >
        <i data-lucide="menu" class="icon-open" aria-hidden="true"></i>
        <i data-lucide="x" class="icon-close" aria-hidden="true"></i>
      </button>

      <nav id="primary-navigation" class="site-nav" aria-label="Primary navigation">
        <ul class="nav-list">
          <li>
            <a href="index.php" class="nav-link<?= $activePage === 'home' ? ' is-active' : '' ?>"<?= $activePage === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
          </li>
          <li>
            <a href="events.php" class="nav-link<?= $activePage === 'events' ? ' is-active' : '' ?>"<?= $activePage === 'events' ? ' aria-current="page"' : '' ?>>Events</a>
          </li>
          <li>
            <a href="about.php" class="nav-link<?= $activePage === 'about' ? ' is-active' : '' ?>"<?= $activePage === 'about' ? ' aria-current="page"' : '' ?>>About</a>
          </li>
          <li>
            <a href="contact.php" class="nav-link<?= $activePage === 'contact' ? ' is-active' : '' ?>"<?= $activePage === 'contact' ? ' aria-current="page"' : '' ?>>Contact</a>
          </li>
        </ul>
        <a href="register.php" class="btn btn-primary nav-cta">Register Interest</a>
      </nav>
    </div>
  </header>

  <main id="main-content">
