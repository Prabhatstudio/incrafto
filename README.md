# Incrafto

Incrafto is a PHP-based training and placement marketing website for course discovery, lead generation, campus programs, corporate training, and placement support.

## Current Architecture

- `components/header.php` loads metadata, fonts, icons, and shared CSS.
- `components/navbar.php` renders the responsive navigation and courses mega menu.
- `components/footer.php` renders the global footer, shared JS, and the reusable enquiry modal.
- `pages/` contains the public page templates and route targets.
- `assets/css/` contains global, component, page, and responsive styles.
- `assets/js/` contains navigation, modal, filtering, and shared interaction logic.
- `includes/config.php` defines `BASE_URL`.

The legacy `includes/header.php` file remains in the repo for reference only and is not used by the active page set.

## What’s Included

- Home, About, Courses, Course Detail, Placement, Campus Program, Corporate Training, Contact, Login, and Register pages.
- Utility pages for FAQ, Privacy Policy, Terms, and Refund Policy.
- A single reusable enquiry modal shared across the site.
- A data-driven course detail template with hero, overview, outcomes, curriculum, projects, tools, placement support, testimonials, FAQ, and CTA sections.
- Responsive layouts for mobile, tablet, laptop, desktop, ultra-wide, and large screens.

## Installation

1. Copy the project to your Apache document root or keep it in the current `incrafto` folder.
2. Ensure Apache rewrite support is enabled.
3. Confirm `BASE_URL` in `includes/config.php` matches the deployment path.
4. Open the site through the configured local URL, for example `http://localhost/incrafto/`.

There is no Composer, npm, or database bootstrap step in the current repository.

## Folder Structure

```text
incrafto/
|-- index.php
|-- .htaccess
|-- README.md
|-- assets/
|   |-- css/
|   |-- js/
|   `-- images/
|-- components/
|-- includes/
|-- pages/
`-- doc/
```

## Routing

- `/` -> `index.php`
- `/about` -> `pages/about.php`
- `/courses` -> `pages/courses.php`
- `/course/{slug}` -> `pages/course.php`
- `/placement` -> `pages/placement.php`
- `/campus-program` -> `pages/campus-program.php`
- `/corporate-training` -> `pages/corporate-training.php`
- `/contact` -> `pages/contact.php`
- `/login` -> `pages/login.php`
- `/register` -> `pages/register.php`

## Reusable Components

- `components/header.php` - shared head markup and stylesheet includes.
- `components/navbar.php` - responsive nav, courses menu, and CTA triggers.
- `components/footer.php` - footer content, policy links, and shared scripts.
- `components/enquiry-modal.php` - single reusable enquiry modal.
- `components/course-card.php` - reusable course card partial.

## Notes

- Use `BASE_URL` for internal links and asset paths.
- Keep page-specific styles in the matching CSS file when possible.
- Keep the reusable modal as the single source of truth for enquiry CTAs.
- Backend form processing is still future work and should be added behind a dedicated submission endpoint.
