# Backend Notes

This repository is now a frontend-complete PHP site with reusable layout components, a shared enquiry modal, a dynamic course detail template, and production-ready page structure. The backend layer is still intentionally lightweight, so this document lists the remaining integration work.

## Current State

- `includes/config.php` defines `BASE_URL`.
- The active UI is built from `components/header.php`, `components/navbar.php`, `components/footer.php`, `components/enquiry-modal.php`, and `components/course-card.php`.
- Public forms now have proper `name` attributes and modal-triggered CTAs are wired consistently across the site.
- Login and register pages are implemented as real frontend screens, but they are not connected to authentication logic yet.
- Course detail content is data-driven from PHP arrays and route slugs, but it still uses dummy content.

## Forms That Still Need Backend Processing

- Global enquiry modal submissions
- Contact form on `pages/contact.php`
- Campus program lead capture flows
- Corporate training lead capture flows
- Login form on `pages/login.php`
- Registration form on `pages/register.php`

Recommended backend flow:
1. Validate and sanitize inputs server-side.
2. Add CSRF protection.
3. Store submissions in a database or CRM.
4. Send internal notification emails.
5. Return clear success or error responses for the frontend.

## Suggested Data Model

| Table | Purpose |
| --- | --- |
| `users` | Student, counselor, and admin accounts |
| `roles` | Optional role mapping |
| `courses` | Course catalogue and slug data |
| `course_categories` | Course grouping and filters |
| `testimonials` | Social proof content |
| `faqs` | Support and landing-page FAQs |
| `leads` | Unified enquiry storage |
| `contact_submissions` | Contact form submissions |
| `campus_inquiries` | Campus partnership requests |
| `corporate_inquiries` | Corporate training requests |
| `placements` | Placement stories and metrics |
| `settings` | Brand copy, contact details, and SEO defaults |
| `media_assets` | Optional asset references |

## Suggested API / Endpoint Layer

- `POST /api/enquiry`
- `POST /api/contact`
- `POST /api/campus-inquiry`
- `POST /api/corporate-inquiry`
- `POST /api/auth/login`
- `POST /api/auth/register`
- `GET /api/courses`
- `GET /api/courses/{slug}`
- `GET /api/faqs`
- `GET /api/testimonials`

## Authentication Requirements

The login and register screens are ready for backend wiring, but the actual auth stack still needs:

- Session handling
- Password hashing and verification
- Role-aware access control
- Rate limiting
- Optional email verification
- Optional password reset flow

## Future Improvements

- Replace dummy course content with database-driven records.
- Add a reusable form controller for all enquiry flows.
- Store FAQ, testimonial, and placement content in admin-managed tables.
- Add logging and structured error handling for submissions.
- Keep using `BASE_URL` for all generated links and assets.
