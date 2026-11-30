# The Compound — WordPress theme

A custom, from-scratch WordPress theme for **The Compound KZN** ([@thecompoundkzn](https://www.instagram.com/thecompoundkzn/)), a South Coast getaway on Bazley Beach with a sea-view stay, gym, studio, café, rooftop, events and workshops.

The look comes straight from their Instagram: charcoal gym walls, the red-orange asterisk badge, tall condensed caps paired with a red script word ("WHALE *Watching*", "KITE *Boarders*"), the hexagon LED gym lights, and the poster meta row ("Bazley Beach · Accommodates 12+ · KZN").

![Screenshot](screenshot.png)

## What's in it

**Home page sections** (each editable under **Appearance → Customize → The Compound**):

1. **Hero** — full-screen image, poster meta row, big title + script line, Book / What's on buttons, spinning badge.
2. **Ticker** — red scrolling strip: GYM ✱ STUDIO ✱ STAY ✱ EVENTS ✱ ROOFTOP ✱ CAFÉ ✱ WORKSHOPS.
3. **Everything under one roof** — 6 cards (Stay, Gym, Studio, Café, Events, Workshops) with image, title, script word, text and an optional link.
4. **Sea View Stay** — image, text, feature checklist and a booking button.
5. **Made for…** — 3 Instagram-style poster cards (Whale Watching, Kite Boarders, and a third you can rename) with blurred photo backgrounds.
6. **What's on** — the next 3 upcoming events, pulled automatically.
7. **Follow the feed** — 6 gallery images, or paste an Instagram-feed plugin shortcode to show the live feed.
8. **Come find us** — address, WhatsApp, phone, email, Instagram and a Google map.

**Also:**
- **Events & Workshops** post type (dashboard → *Events*) with date, time, price and ticket link fields. Past events drop off on their own. Includes an `/events/` listing page with type filters (Event / Workshop / Class) and an event page with a booking panel ("Get tickets", or "Book on WhatsApp" with the event name pre-filled).
- Floating WhatsApp button, mobile full-screen menu, sticky header that turns solid on scroll.
- Templates for journal/blog, pages, search, archives and 404 ("Lost *at sea*").
- Brand colours and fonts in the block editor (`theme.json`).
- Accessible: skip link, keyboard menu (Esc closes), focus styles, reduced-motion support.
- No page builder, no jQuery, no required plugins.

## Install

1. Zip the `the-compound` folder (or use `the-compound.zip` next to it).
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, upload, then **Activate**.
3. Go to **Settings → Permalinks** and click **Save** once, so `/events/` works.

## Set it up (about 15 minutes)

1. **Appearance → Customize → The Compound → Contact & booking**: add the booking link (Airbnb, Booking.com, LekkeSlaap…), WhatsApp number, email and socials. If there's no booking link, every Book button opens WhatsApp.
2. **Hero / What we offer / The stay / Made for… / Gallery**: upload photos and adjust the text. Every field already has starter copy, so anything you skip still looks finished.
3. **Appearance → Menus**: build a *Primary* menu. Links like `/#stay`, `/#events` and `/#contact` jump to home-page sections. With no menu set, the theme shows those links automatically.
4. **Events → Add event**: title, description, featured image, then the date/time/price/ticket fields in the sidebar.
5. Optional: **Site Identity** → upload their real logo file. Without one, the theme draws the badge in SVG.
6. Optional live Instagram: install *Smash Balloon Instagram Feed*, connect the account, and paste `[instagram-feed]` into *Gallery / Instagram → shortcode*.

## Placeholder copy to confirm with the client

Taken from their profile and posts: *4-Person Sea View Stay*, *Café | Studio | Gym | Events | Workshops*, *Bazley Beach, KZN*, and the Whale Watching / Kite Boarders poster text.

Written as placeholders, to confirm: the Studio, Café and Workshops blurbs, the third poster ("Fight *Camp*"), the stay feature list, and the hero line. There are no prices or contact details yet; add the real ones in the Customizer.

## Files

```
the-compound/
├── style.css               theme header
├── functions.php           setup, assets, menus, image sizes
├── theme.json              editor colours & fonts
├── inc/
│   ├── defaults.php        all default copy + compound_mod() helper
│   ├── customizer.php      "The Compound" Customizer panel
│   ├── events.php          Events & Workshops post type + meta box
│   └── template-tags.php   badge SVG, headings, icons, helpers
├── front-page.php          the landing page
├── header.php / footer.php
├── index.php, page.php, single.php, archive.php, search.php, 404.php
├── archive-compound_event.php, single-compound_event.php, taxonomy-compound_event_type.php
├── template-parts/         page hero, post card, event card, pagination
└── assets/css/main.css, assets/css/editor.css, assets/js/main.js
```

Requires WordPress 6.2+ and PHP 7.4+. Tested on WordPress 7.1.
