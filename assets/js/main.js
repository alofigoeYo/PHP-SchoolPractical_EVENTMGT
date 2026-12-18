document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }

  // Mobile navigation toggle
  const navToggle = document.querySelector('.nav-toggle');
  const siteNav = document.querySelector('.site-nav');

  if (navToggle && siteNav) {
    navToggle.addEventListener('click', () => {
      const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
      const nextState = !isExpanded;
      navToggle.setAttribute('aria-expanded', String(nextState));
      navToggle.setAttribute('aria-label', nextState ? 'Close navigation menu' : 'Open navigation menu');
      siteNav.classList.toggle('is-open', nextState);
    });

    siteNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Open navigation menu');
        siteNav.classList.remove('is-open');
      });
    });
  }

  // Events page category filter
  const filterChips = document.querySelectorAll('.filter-chip');
  const eventCards = document.querySelectorAll('.event-row-card');
  const emptyState = document.getElementById('events-empty-state');

  if (filterChips.length > 0 && eventCards.length > 0) {
    filterChips.forEach((chip) => {
      chip.addEventListener('click', () => {
        const filter = chip.getAttribute('data-filter') || 'all';

        filterChips.forEach((btn) => {
          const active = btn === chip;
          btn.classList.toggle('is-active', active);
          btn.setAttribute('aria-pressed', String(active));
        });

        let visibleCount = 0;
        eventCards.forEach((card) => {
          const category = card.getAttribute('data-category') || '';
          const matches = filter === 'all' || category === filter;
          card.hidden = !matches;
          if (matches) {
            visibleCount += 1;
          }
        });

        if (emptyState) {
          emptyState.hidden = visibleCount > 0;
        }
      });
    });
  }

  // Register page live selected-event preview
  const eventSelect = document.getElementById('event_id');
  const previewTitle = document.getElementById('preview-title');
  const previewMeta = document.getElementById('preview-meta');
  const previewHint = document.getElementById('preview-hint');
  const previewDate = document.getElementById('preview-date');
  const previewTime = document.getElementById('preview-time');
  const previewVenue = document.getElementById('preview-venue');
  const previewPrice = document.getElementById('preview-price');

  const updateEventPreview = () => {
    if (!eventSelect || !previewTitle || !previewMeta || !previewHint) {
      return;
    }

    const option = eventSelect.options[eventSelect.selectedIndex];
    if (!option || !option.value) {
      previewTitle.textContent = 'Choose an event from the list';
      previewMeta.hidden = true;
      previewHint.hidden = false;
      return;
    }

    const rawLabel = option.textContent ? option.textContent.split(' (')[0].trim() : option.value;
    previewTitle.textContent = rawLabel;
    if (previewDate) previewDate.textContent = option.getAttribute('data-date') || '';
    if (previewTime) previewTime.textContent = option.getAttribute('data-time') || '';
    if (previewVenue) previewVenue.textContent = option.getAttribute('data-venue') || '';
    if (previewPrice) previewPrice.textContent = option.getAttribute('data-price') || '';

    previewMeta.hidden = false;
    previewHint.hidden = true;
  };

  if (eventSelect) {
    updateEventPreview();
    eventSelect.addEventListener('change', updateEventPreview);
  }
});
