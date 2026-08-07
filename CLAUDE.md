# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is
A server-rendered PHP marketing site for Heritage Crest Publishing (ebook
publishing / ghostwriting / book marketing agency). No framework, no build
step, no package manager — plain PHP includes, Bootstrap 5, and vanilla JS.

## Running locally
There's no build tooling or dependency manifest. Serve the directory with
PHP's built-in server from the project root:

```
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php`. There is no lint or test
command configured in this repo.

## Architecture

**Page pattern**: each top-level page is a `.php` file at the project root
that sets a couple of variables and wraps its content with the shared
header/footer includes:

```php
<?php
$pageTitle = 'Home';
$pageDescription = '...';
include 'includes/header.php';
?>
<!-- page markup -->
<?php include 'includes/footer.php'; ?>
```

- [includes/header.php](includes/header.php) opens `<html>`/`<body>`, emits
  `<title>`/meta tags from `$pageTitle`/`$pageDescription`, loads all CDN
  assets (Google Fonts, Bootstrap 5, Font Awesome 5, AOS), and renders the
  top bar + main nav. It also defines `SITE_NAME` and computes `$currentPage
  = basename($_SERVER['PHP_SELF'])` to highlight the active nav link — any
  new page must match one of the filenames checked there (`index.php`,
  `about.php`, `services.php`, `books.php`, `testimonials.php`,
  `blogs.php`, `contact.php`) to get an active nav state.
- [includes/footer.php](includes/footer.php) renders the site footer and
  loads Bootstrap JS, AOS, GSAP + ScrollTrigger, and
  [js/main.js](js/main.js), in that order — page-specific scripts belong
  after this include, not in `header.php`.
- Only [index.php](index.php) exists today. The nav and footer already link
  to `about.php`, `services.php`, `books.php`, `testimonials.php`,
  `blogs.php`, `contact.php`, and `authors.php`, which don't exist yet —
  when creating them, follow the same header/footer include pattern.

**Styling**: one stylesheet, [css/style.css](css/style.css), imports the
Google Fonts and defines the `:root` custom-property block plus all
component styles below it (base reset, header/nav, sections, cards, etc.).
[js/main.js](js/main.js) initializes AOS/GSAP, toggles a `.scrolled` class
on `#siteHeader` and a `.show` class on `#backToTop` on scroll, and closes
the mobile nav collapse on link click.

## Project rules

### Layout: Bootstrap grid only
Use Bootstrap's standard grid classes for layout — don't invent custom
layout classes or write custom CSS for spacing/alignment that Bootstrap
already provides.

- `container` (or `container-fluid`) to wrap section content
- `row` for grid rows, with utility classes as needed (e.g. `align-items-center`, `g-4`, `gy-5`)
- `col`, `col-md-4`, `col-lg-6`, etc. for columns

```html
<div class="container">
    <div class="row align-items-center">
        <div class="col-lg-6">...</div>
        <div class="col-lg-6">...</div>
    </div>
</div>
```

Custom classes (e.g. `.hc-card`, `.hero`) are fine for component styling —
just not as a replacement for the grid/alignment utilities above.

### Theme variables: short, unprefixed names
CSS custom properties live in the `:root` block in
[css/style.css](css/style.css) and use short names, not a project prefix
(`--primary`, `--black`, `--font-heading`, etc., not `--hc-primary`).
Reference them as `var(--primary)`, `var(--black)`, etc. When adding a new
brand color, add it to that same `:root` block using the same short-name
convention.

Note: `--secondary` is referenced in a couple of places (`.brand-accent`,
`.section-subtitle`) but is not currently defined in `:root` — check before
assuming it resolves to a color.
