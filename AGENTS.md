# Image rules
- Use the Unsplash API for all images. The key is in .env as UNSPLASH_ACCESS_KEY.
- Never hardcode the key or expose it to frontend code. Fetch photos through a backend route.
- Cache results so we don't re-fetch on every page load.
- Credit the photographer next to each photo, as Unsplash requires.
- Never use placeholder boxes or emoji in place of images.
- Search terms should fit an events site: candid, documentary-style event photos.

# Design rules (no AI slop)

## Look and feel
- Pick ONE vibe and stick to it: warm, energetic, and human (think festival poster, not corporate SaaS).
- Colors: one main accent color, one dark neutral, one light neutral. Max 3 colors total plus white/black. No rainbow.
- Fonts: max 2. One bold display font for headings, one clean font for body. Load from Google Fonts. Don't use Inter or Roboto for everything.
- Photos do the heavy lifting: big, full-width hero images, and event cards led by a large photo.

## Banned (these scream "AI made this")
- Purple-to-blue gradients
- Emoji used as icons (use a real icon set like Lucide)
- Three identical rounded cards in a row as the only layout
- Centered-everything layouts, with every section the same shape
- Heavy drop shadows and glowing effects on everything
- Lorem ipsum. Use realistic event names, dates, and venues instead.

## Do this instead
- Consistent spacing: use multiples of 8px everywhere.
- Strong hierarchy: one big headline per section, plenty of white space.
- Vary the layout between sections (full-bleed photo, split text/image, grid, etc.).
- Real-feeling content: event titles, dates, locations, and prices should look believable.
- Mobile first. Check it looks good on a phone-sized screen.
- Buttons: one primary style, one secondary style, used consistently.
- Every image has alt text, and text over photos has enough contrast to read.

## Before saying "done"
- Run the app, look at it, and tell me what still looks generic.
