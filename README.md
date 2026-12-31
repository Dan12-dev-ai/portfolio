# Daniel Degu Demelash — Portfolio

A dark, premium portfolio for Daniel Degu Demelash (Software Engineer, Distributed AI Systems Developer, Technology Entrepreneur, CEO at ENDOD DIGITAL HEALTH).

Built with plain HTML5, CSS3, vanilla JavaScript, and PHP 8+. No frameworks, no build step, no database.

The design follows the composition and visual rhythm of a reference portfolio: dark charcoal base (`#1A191D`), Poppins and Roboto Mono type, a fixed monospace navigation with numbers, a full-screen hero with an original glowing-orb scene, three overlapping bordered expertise cards, a large quotation band, a "My Work" section with filters and project covers, purple experience bars, a black contact panel with a purple form tile, optional coloured testimonial tiles, and a minimal footer with a scroll-to-top button. All code, text, images, and graphics are original.

## Pages

- `index.php` — Home: hero (portrait, name, title, intro quote, social links), My Expertise, Personal Philosophy quote, My Work (featured ENDOD project + filters + project grid + detail dialogs), Professional Experience, optional Testimonials, Contact band with form.
- `about.php` — About: hero with portrait, Professional Introduction, My Engineering Journey, Technical Expertise (areas A–E + core capabilities), What I Build, Leadership & Entrepreneurship (ENDOD + 7 pillars), Engineering Philosophy, Future Vision, contact band.
- `contact.php` — Contact: intro hero, contact band with direct links and the same secure form.

The "Featured In" section is omitted on purpose: there are no verified features yet.

## Project structure

```
index.php                      Home page
about.php                      About page
contact.php                    Contact page
config/config.php              Site settings, placeholders, CSRF/session helpers
config/content.php             Editable data: projects, experience, testimonials
includes/header.php            Shared <head>, navigation, opens <main>
includes/footer.php            Shared footer, scroll-to-top button, script tag
includes/contact-section.php   Contact band (links + secure form)
backend/contact-handler.php    Contact form endpoint
assets/css/style.css           Base design system
assets/css/animations.css      Motion, reveal-on-scroll, reduced motion
assets/css/responsive.css      Desktop, laptop, tablet, mobile breakpoints
assets/js/main.js              Nav, scrollspy, reveal, filters, project dialog,
                               accordion, carousel, form, scroll-to-top
assets/images/profile.jpg      Portrait photo (from "dani profile.jpg")
assets/images/work/            Original SVG project covers
assets/images/og-image.*       Social share image (SVG source + PNG)
assets/icons/favicon.svg       Favicon
robots.txt / sitemap.xml       Search engine files
.htaccess                      Basic hosting hardening and caching (Apache)
```

## Setup

1. Edit `config/config.php` and replace the placeholders:
   - `SITE_URL` — your domain, for example `https://your-domain.com` (no trailing slash)
   - `CONTACT_EMAIL` — the address that receives contact messages
   - `CONTACT_FROM_EMAIL` — a sender address on your domain
   - `LINKEDIN_URL`, `GITHUB_URL` — your profiles
   - `APP_SECRET` — a long random string (signs the form timestamp)
2. Update the domain in `robots.txt` and `sitemap.xml`.
3. Optional: edit `config/content.php` to update project status, descriptions, stack lists, and experience focus areas.
4. Upload the folder to a PHP 8+ host. No database is needed.

## Content rules in this project

- Work that is not live is marked honestly ("In progress", "Research & exploration — in progress"). Only ENDOD DIGITAL HEALTH has an external link.
- Experience shows "Present" instead of invented dates.
- Testimonials are off by default. The section is hidden until `$testimonials` in `config/content.php` has real, permitted quotes.
- The profile photo is `assets/images/profile.jpg`. Replace it with a newer photo when you want.

## Project filters and detail dialogs

Filters use the category keys in `config/content.php` (`ai`, `distributed`, `web`, `software`). Each project card has `data-categories`. "View details" opens an accessible native `<dialog>` with the long description, role, stack, and an external link when one exists.

## Contact form

`backend/contact-handler.php` checks:

- Request method (POST only).
- CSRF token from the session (`hash_equals`).
- Honeypot field `website` (must stay empty).
- Signed form timestamp: minimum 3 seconds, maximum 2 hours.
- Simple rate limit: one message per 15 seconds per session.
- Field validation: name (2–100), email format, subject, message (10–5000 characters).
- Header-injection cleanup on name, email, and subject.
- Redirect target (`return_to`) is limited to `index.php` or `contact.php`.

On success it sends mail with PHP `mail()` and returns JSON for JavaScript requests, or redirects back to the form's section with a session message when JavaScript is off.

`mail()` needs a working mail server (sendmail or an SMTP relay in `php.ini`). Without it the form shows a friendly error with the fallback email address.

## Local preview

```bash
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/index.php`.

On a machine without a mail server, a valid submission returns an error message from `mail()`. That is expected. To test the success path locally:

```bash
php -d sendmail_path=/bin/true -S 127.0.0.1:8000
```
