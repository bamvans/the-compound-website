# The Compound — WordPress theme

A custom, from-scratch WordPress theme for **The Compound KZN** ([@thecompoundkzn](https://www.instagram.com/thecompoundkzn/)): a boxing and strength gym on the KZN South Coast with a café, photo studio, rooftop, events and workshops.

The look comes from their Instagram: charcoal walls, the red-orange asterisk badge, condensed caps paired with a red script word (like their posters), and the hexagon LED lights from the gym.

Live preview: https://bamvans.github.io/the-compound-website/ (sample content and Unsplash stock photos).

![Screenshot](screenshot.png)

## What's in it

**Home page sections** (each editable under **Appearance → Customize → The Compound**):

1. **Hero:** photo, "THE COMPOUND *South Coast*", Book a session / What's on buttons, spinning badge.
2. **Intro line**, then **Train *with us*:** the gym section with kit list and photo.
3. **Ways *to train*:** Drop-in, Membership, Personal training (price lines editable; "Price on request" by default).
4. **Ticker** and **Everything *under one roof*:** Gym, Café, Studio, Events, Workshops, Rooftop cards.
5. **What's *on*:** the next upcoming events and workshops, pulled automatically.
6. **Follow *the feed*:** six photos, or a live Instagram feed via a plugin shortcode.
7. **Get *in touch*:** the enquiry form plus contact details.

Optional, hidden by default: an **Accommodation** section and **"Made for…" poster cards**. Fill in their titles in the Customizer to switch them on.

**Booking, payments & member login:**
- **Book & join** page template: class timetable, personal training, studio hire and memberships, each shown from a plugin (Amelia for bookings, Paid Memberships Pro for memberships) with **PayFast** or **Yoco** taking the payment.
- **Member area** page template: real WordPress login; members see their membership, billing and bookings.
- "Book now" and "Log in" in the header; every Book button opens the right section.
- Without the plugins, the Book page falls back to the enquiry form, so nothing breaks.
- **Step-by-step setup: see [BOOKING-SETUP.md](BOOKING-SETUP.md).**
- *Demo mode* (Customizer) shows a clickable sample booking flow for previews. Keep it off on the live site.

**Enquiry form (booking on request, no plugin needed):**
- Every "Enquire" button — hero, header, each offering card, each event — jumps to the form with the right option pre-selected (Stay, Gym, Studio, Café, Event, Workshop…). Event buttons also pre-fill the message with the event name.
- Fields: enquiry type, name, email, phone, number of people, from/to dates, message.
- Each enquiry is **emailed** to the address in *Customize → The Compound → Contact & booking* and **saved** under **Dashboard → Enquiries**, so nothing gets lost if an email bounces. Replies go straight to the visitor (Reply-To is set).
- Spam protection: honeypot field, nonce, and a rate limit of 5 enquiries per IP per 10 minutes.
- Use `[compound_enquiry]` to put the form on any other page, including inside Elementor (Shortcode widget).
- **Tip:** install the free *WP Mail SMTP* plugin on the live site so emails land in the inbox rather than spam.

**Works with Elementor:**
- Pick the **Full width (Elementor)** page template to build a page in Elementor with the theme's header and footer around it.
- Elementor Pro's Theme Builder can replace the header/footer if they ever want to.

**Also:**
- **Events & Workshops** post type (dashboard → *Events*) with date, time, price and an optional ticket link. Past events drop off on their own. Includes an `/events/` listing page with type filters (Event / Workshop / Class) and an event page with a details panel ("Get tickets" if a ticket link is set, otherwise "Enquire about this event").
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

1. **Appearance → Customize → The Compound → Contact & booking**: set **Send enquiries to** (their inbox), plus phone, WhatsApp, email and socials. Leave *External booking link* empty so all buttons go to the enquiry form.
2. **Hero / What we offer / The stay / Made for… / Gallery**: upload photos and adjust the text. Every field already has starter copy, so anything you skip still looks finished.
3. **Appearance → Menus**: build a *Primary* menu. Links like `/#stay`, `/#events` and `/#contact` jump to home-page sections. With no menu set, the theme shows those links automatically.
4. **Events → Add event**: title, description, featured image, then the date/time/price/ticket fields in the sidebar.
5. Optional: **Site Identity** → upload their real logo file. Without one, the theme draws the badge in SVG.
6. Optional live Instagram: install *Smash Balloon Instagram Feed*, connect the account, and paste `[instagram-feed]` into *Gallery / Instagram → shortcode*.

## Placeholder copy to confirm with the client

From their profile: *Café | Studio | Gym | Events | Workshops*, *Bazley Beach, KZN*, and their "Holidays mean x2, not skip" line.

Written as placeholders, to confirm: the hero line, the card blurbs, the gym kit list, the "Ways to train" options, and the sample events in the preview. There are no prices, hours or contact details yet; add the real ones in the Customizer.

## Files

```
the-compound/
├── style.css               theme header
├── functions.php           setup, assets, menus, image sizes
├── theme.json              editor colours & fonts
├── inc/
│   ├── defaults.php        all default copy + compound_mod() helper
│   ├── enquiry.php         enquiry form, email + saved Enquiries, [compound_enquiry]
│   ├── elementor.php       Elementor / Theme Builder compatibility
│   ├── booking.php         booking/membership settings, Book & Member pages, demo mode
│   ├── customizer.php      "The Compound" Customizer panel
│   ├── events.php          Events & Workshops post type + meta box
│   └── template-tags.php   badge SVG, headings, icons, helpers
├── front-page.php          the landing page
├── header.php / footer.php
├── index.php, page.php, single.php, archive.php, search.php, 404.php
├── template-full-width.php "Full width (Elementor)" page template
├── template-book.php       "Book & join" page template
├── template-account.php    "Member area" page template
├── archive-compound_event.php, single-compound_event.php, taxonomy-compound_event_type.php
├── template-parts/         page hero, post card, event card, pagination
└── assets/css/main.css, assets/css/editor.css, assets/js/main.js
```

Requires WordPress 6.2+ and PHP 7.4+. Tested on WordPress 7.1.

## Static preview on GitHub Pages

`../tools/export-static.py` turns a running local install into plain HTML for showing the design to the client. The result is in `/docs` on this branch.

1. On GitHub: **Settings → Pages → Build and deployment → Deploy from a branch**, choose this branch and the `/docs` folder, then **Save**.
2. After a minute it's live at `https://bamvans.github.io/the-compound-website/`.

The preview has a "Design preview" banner, and its enquiry form only shows a message. On the real WordPress site the form sends email.
