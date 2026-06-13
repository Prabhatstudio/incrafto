# Component Guide

This project uses a mix of shared PHP includes, reusable partials, and page-specific templates. The goal is to keep the UI modular without overcomplicating the current frontend-first architecture.

## Active Shared Components

| File | Purpose | Dependencies | Data Needs | Reuse Notes |
| --- | --- | --- | --- | --- |
| `components/header.php` | Shared document head, meta tags, fonts, icons, and CSS links | `includes/config.php`, Google Fonts, Bootstrap Icons | Page title and description variables | Use on every public page |
| `components/navbar.php` | Main desktop and mobile navigation | `includes/config.php`, `assets/js/navbar.js`, CSS from `components.css` | Current page name for active states | Keep route names aligned with the active `pages/` files |
| `components/footer.php` | Global footer, policy links, reusable enquiry modal include, and shared JS includes | `includes/config.php`, JS files in `assets/js/` | Brand copy, contact links, social URLs | Used on every public page |
| `components/enquiry-modal.php` | Single site-wide enquiry modal | `assets/js/popup.js`, modal styles | Optional trigger metadata such as course and source | This is the only enquiry modal to keep in the project |
| `components/course-card.php` | Reusable course card partial | None | Course title, description, duration, tags, CTA, and icon | Use when rendering course grids or featured cards |

## Navigation Component

### `components/navbar.php`

Purpose:
- Renders the primary navigation, CTA buttons, and mobile menu.

Dependencies:
- `BASE_URL` from `includes/config.php`
- `assets/js/navbar.js`
- Styles from `assets/css/components.css`

Data requirements:
- Active page state
- Courses menu links
- Contact, login, and CTA links

Reusability notes:
- The navbar is page-aware and marks active routes.
- Courses open from the mega menu on desktop and the simplified menu on mobile.
- CTA buttons use `data-enquiry-trigger` so they can open the shared modal.

## Footer Component

### `components/footer.php`

Purpose:
- Shows footer branding, quick links, resources, contact actions, social links, the reusable modal, and shared JS includes.

Dependencies:
- `BASE_URL`
- `assets/js/main.js`
- `assets/js/popup.js`
- `assets/js/course-filter.js`

Data requirements:
- Footer links
- Contact email and WhatsApp link
- Social profile URLs

Reusability notes:
- Keep footer links synchronized with actual routes.
- The footer now includes the shared enquiry modal before scripts load.

## Head Component

### `components/header.php`

Purpose:
- Centralizes metadata, font loading, favicon, icons, and shared style includes.

Dependencies:
- `includes/config.php`
- Remote font and icon CDNs

Data requirements:
- `page_title`
- Optional `meta_description`

Reusability notes:
- This is the active header include.
- `includes/header.php` exists as a legacy alternate and should not be used for new development.

## Legacy Include

### `includes/header.php`

Purpose:
- Legacy header template from an earlier version of the site.

Current status:
- Not used by the active page set.
- References older routes and an older asset pipeline.

Guidance:
- Keep it documented as legacy only.
- Do not build new pages on top of it.

## Reusable Layout Patterns

These patterns repeat across multiple pages and should be treated as reusable UI building blocks even when they are not separate PHP files.

| Pattern | Where It Appears | Data Requirements | Notes |
| --- | --- | --- | --- |
| Hero sections | Home, About, Courses, Course, Campus Program, Corporate Training, Placement, Contact | Heading, subheading, CTA links, hero media, badges | Most heroes include floating cards or supporting stats |
| Section headings | Home, Courses, Contact, Corporate, Placement, Campus | Badge text, heading, description | Use consistent copy and spacing |
| Stat grids | Home, Placement, Campus, Corporate | Numbers, labels, optional icons | Good candidate for backend-driven metrics |
| Course cards | Home, Courses | Title, description, duration, tags, CTA | Best rendered through the reusable partial |
| Testimonial cards | Home, Placement, Corporate | Name, title, quote, avatar, outcome tag | Should come from a CMS or database later |
| FAQ accordion | Home, Course, Support pages | Question and answer | Currently toggled by JS |
| CTA panels | Home, Placement, Corporate, Campus | Headline, CTA buttons, supporting text | Keep one primary and one secondary action |
| Contact cards | Contact page | Channel type, label, value, icon | Best stored as editable content |
| Logo sliders | Home, Corporate, Placement | Logo image list | Should be data-driven if the partner list changes often |

## JavaScript Modules

| File | Purpose | Data/State |
| --- | --- | --- |
| `assets/js/navbar.js` | Mobile nav toggle, dropdown behavior, scroll lock | Menu state and submenu state |
| `assets/js/main.js` | Floating card motion, card reveal, FAQ accordion, card hover effects | DOM elements on homepage and FAQ sections |
| `assets/js/popup.js` | Shared enquiry modal open/close, focus trap, ESC handling, overlay click handling | Trigger metadata and modal form state |
| `assets/js/course-filter.js` | Course filter buttons and card visibility | Filter state and course categories |

## Integration Notes For Future Developers

- Keep component markup and class names stable so the CSS and JS continue to work.
- If you add backend content, prefer passing structured arrays into reusable partials rather than duplicating section markup.
- Use `BASE_URL` for every internal link and image path.
- Keep responsive overrides in the final stylesheet layer.
- Route any enquiry CTA through the shared modal instead of creating new popup variants.
