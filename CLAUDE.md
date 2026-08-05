# Heritage Crest Publishing — Project Rules

## Layout: Bootstrap grid only
Use Bootstrap's standard grid classes for layout — don't invent custom layout
classes or write custom CSS for spacing/alignment that Bootstrap already
provides.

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

## Theme variables: short, unprefixed names
CSS custom properties live in `:root` in [css/theme.css](css/theme.css) and
use short names, not a project prefix.

```css
:root {
    --primary: #7a1f2b;
    --primary-dark: #591420;
    --secondary: #c9a24b;
    --black: #1c1410;
    --light: #faf6ef;
    --cream: #f2e9d8;
    --text: #3a2f28;
    --muted: #7d7167;
    --white: #ffffff;
}
```

Reference them as `var(--primary)`, `var(--black)`, etc. When adding a new
brand color, add it to this same `:root` block using the same short-name
convention.
