# Heritage Crest — Project Tree & Quick Reference

Quick reference for project structure, CSS classes, and JS methods. Use this to avoid checking every page.

## Directory Tree

```
Heritage-Crest/
├── index.php                  # Homepage — all sections
├── about.php                  # About page — about + sponsors + contact + footer
├── services.php               # Services page — services slider + contact + footer
├── testimonials.php           # Testimonials page — testimonial cards + footer
├── contact.php                # Contact page — contact section + footer
├── assets/
│   ├── icons/                 # Icon images (check marks, logos)
│   └── images/                # All photos, backgrounds, book covers, logos
├── css/
│   └── style.css              # Global stylesheet (~2266 lines)
├── includes/
│   ├── header.php             # HTML head, nav, top bar
│   ├── footer.php             # Footer, newsletter, scripts
│   ├── contact.php            # Contact form section
│   ├── services-slider.php    # Book services Slick carousel
│   └── featured-tabs.php      # Genre book tabs
└── js/
    └── main.js                # AOS, GSAP, Slick, cursor, tabs (~324 lines)
```

## Page Sections Cheat Sheet

| Section Class | Used In | Description |
|---------------|---------|-------------|
| `.hero-section` | index | Banner bg, headline, form, CTAs |
| `.sponsors` | index, about | Infinite logo scroll (Slick) |
| `.about-sec` | index, about | Image + accordion (Vision/Mission) |
| `.services-sec` | index, services | Slick carousel of service cards |
| `.publishing-partner` | index | Image collage + process points |
| `.special-welcome` | index | 50% off banner with side images |
| `.featured-sec` | index | Tabbed book showcase |
| `.trust-sec` | index | Trusted slider + FAQ accordion |
| `.testimonial-sec` | index, testimonials | Stats bar + testimonial cards grid |
| `.cta-sec` | index | Final CTA with books imagery |
| `.contact-sec` | includes/contact, contact.php | Image + contact form |
| `.main-footer` | footer.php | Newsletter, links, copyright |

## Key CSS Classes

### Layout
| Class | Purpose |
|-------|---------|
| `.container` / `.container-fluid` | Bootstrap container |
| `.row` | Bootstrap row |
| `.col-*` | Bootstrap columns |

### Buttons
| Class | Style |
|-------|-------|
| `.btn-primary` | Gradient bg, black text, rounded pill |
| `.btn-secondary` | Outline style |
| `.btn-gradient` | Gradient bg (footer, testimonials) |

### Typography
| Class | Purpose |
|-------|---------|
| `.main-title` | Large section heading |
| `.main-sub-title` | Small uppercase subtitle |
| `.gsap-split-words` | Word-by-word scroll animation wrapper |
| `.brand-accent` | Uses `var(--secondary)` |

### Utilities
| Class | Purpose |
|-------|---------|
| `.spacing` | `padding: 100px 0` |
| `.spacing-top` | `padding-top: 100px` |
| `.spacing-bottom` | `padding-bottom: 100px` |
| `.blue-sec` | Dark blue background modifier |
| `.text-center` | Center text |

### Form Classes
| Class | Purpose |
|-------|---------|
| `.banner-form-input` | Hero form inputs |
| `.banner-form-textarea` | Hero form textarea |
| `.banner-form-btn` | Hero form submit button |
| `.contact-form` | Contact form wrapper |
| `.btn-submit` | Contact form submit button |

### Card Classes
| Class | Purpose |
|-------|---------|
| `.testimonial-card` | Testimonial card wrapper |
| `.trusted-card` | Trust/process slider card |
| `.book-card` | Service slider book card |
| `.book-card.medium` | Medium featured book |
| `.book-card.large` | Large featured book |

## CSS Variables (Theme)

```css
:root {
    --primary: #D6C68B;
    --primary-dark: #0F2944;
    --primary-light: rgba(15, 41, 68, 0.8);
    --gradient-sec: linear-gradient(180deg, #744F21, #E0B66C, #744F21);
    --black: #1c1410;
    --c1: #f1c66b;
    --light: #faf6ef;
    --cream: #f2e9d8;
    --text: #111;
    --muted: #333;
    --white: #ffffff;
    --font-heading: "Oswald", sans-serif;
    --font-body: "Plus Jakarta Sans", sans-serif;
    --transition: all 0.2s ease-in-out;
    --radius: 10px;
    --shadow-sm: 0 2px 10px rgba(28, 20, 16, 0.06);
    --shadow-md: 0 10px 30px rgba(28, 20, 16, 0.1);
}
```

> **Note:** `--secondary` is referenced but NOT defined in `:root`.

## JavaScript Methods & Initializations

### AOS Init
```javascript
AOS.init({ duration: 400, easing: 'ease-out-cubic', once: true, offset: 40 });
```

### GSAP Split Words
Add class `.gsap-split-words` to any heading. On scroll, words animate in with stagger.

### Slick Sliders
| ID/Class | Settings |
|----------|----------|
| `.sponsor-slider` | slidesToShow: 6, autoplay: 2s, linear |
| `#bookServicesSlider` | centerMode, 3 slides, dots + arrows |
| `#testimonial_slider` | 3 slides, autoplay, dots, responsive |
| `.trusted-slider` | 3 slides, arrows, responsive |

### Tab Switcher
```javascript
// Tabs use .tab-btn with data-target attribute
// Content panes use .tab-pane with matching ID
```

### Custom Cursor
Elements `.cursor1` and `.cursor2` follow mouse. Auto-enabled when present in DOM.

### Sticky Header
Header gets `.scrolled` when `scrollY > 50`.

### Back to Top
Element `#backToTop` gets `.show` when `scrollY > 400`.

### Mobile Nav
Links in `#mainNav` auto-collapse navbar on click.

## Nav Active States (header.php)

| Page File | Nav Label |
|-----------|-----------|
| `index.php` | Home |
| `about.php` | About Us |
| `services.php` | Services |
| `books.php` | Portfolio (placeholder) |
| `testimonials.php` | Testimonials |
| `blogs.php` | Our Blogs (placeholder) |
| `contact.php` | Contact Us |

## Adding a New Page

1. Create `newpage.php` with `$pageTitle`, `$pageDescription`, and `include 'includes/header.php'`
2. Add content
3. Include `includes/footer.php` at the end
4. Add nav link in `includes/header.php` with active state check matching the filename
5. If the page needs the contact form, include `includes/contact.php`
