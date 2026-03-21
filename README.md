# Sognos Theme & Plugins

A modular, production-ready WordPress theme built on Hello Elementor with companion plugins designed for scalable enterprise development.

---

## Overview

**Sognos** is a WordPress theme built for maintainability, extensibility, and professional deployment. It provides:

- **Sognos Theme** — Modular architecture with separated PHP functions, layered JavaScript, native site options, and strict workflow conventions
- **Sognos Hero Slider** — An advanced Elementor widget for animated hero sliders with GSAP transitions, per-slide customization, and Elementor editor sync
- **Sognos Theme User Guide** — An admin documentation hub with role-based access, guide search, and source-of-truth sync for seeded system documentation

All components follow consistent coding standards and are version-tracked in a single repository for easier maintenance and deployment.

---

## Features

### Sognos Theme

- **Modular PHP Architecture** — Separated concerns across theme functions (setup, assets, content, admin, media, cleanup, site options)
- **Organized JavaScript Layers** — Core utilities, UI interactions, mega menu logic in isolated modules
- **Native Site Options** — WordPress-native global configuration system (no external page builder dependency)
- **Strict Code Organization** — Enforced section headers, function naming conventions, and load order rules
- **Built on Hello Elementor** — Page builder support with custom theme enhancements
- **Scalable Design** — Mega menu support, custom post types, media handling, and admin controls

### Sognos Hero Slider Plugin

- **Advanced Elementor Widget** — Drag-and-drop hero slider builder
- **GSAP-Powered Animations** — Smooth content transitions with CSS variables
- **Per-Slide Customization** — Background overlays, opacity, blend modes, color controls
- **Animated SVG Waves** — Visual wave animations with configurable visibility
- **Responsive Design** — Outer column alignment and spacing controls
- **Editor Auto-Sync** — Live preview follows the active repeater slide
- **CSS Variable Hydration** — Reliable per-slide color variable management

### Sognos Theme User Guide Plugin

- **Admin Documentation Hub** — App-style guide dashboard with search and filtering
- **Role-Based Access** — Super Admin edit, Admin/Editor read-only
- **Guide Categories** — Hierarchical taxonomy for organization
- **Source-of-Truth Sync** — Automatic seeded guide updates without duplicates
- **Structured Fields** — Summary, usage, support, ownership, internal notes
- **Activation-Safe** — Plugin-safe initialization and metadata backfill

---

## Project Structure

```
wp-content/
├── themes/
│   └── sognos/                        # WordPress theme (Hello Elementor based)
└── plugins/
    ├── sognos-hero-slider/            # Elementor hero slider widget plugin
    └── sognos-theme-user-guide/       # Admin documentation hub plugin
```

### `wp-content/themes/sognos/` — Theme Directory

**Key Files:**

- `functions.php` — Modular loader (imports 8 feature modules)
- `style.css` — Theme stylesheet
- `index.php` — WordPress template loader
- `page.php` — Flexible content rendering loop
- `screenshot.png` — Theme preview image

**`/functions` — Feature Modules:**

- `functions-setup.php` — Theme setup and initialization
- `functions-assets.php` — Script/style enqueuing with dependency ordering
- `functions-content.php` — Custom post types and content logic
- `functions-mega-menu.php` — Mega menu data and rendering
- `functions-admin.php` — Admin-side customizations
- `functions-media.php` — Media upload and handling
- `functions-cleanup.php` — Unused WordPress feature removal
- `functions-site-options.php` — Native global configuration

**`/inc` — CMS Data Layer:**

- `post-types/cpt-products.php` — `sognos_product` custom post type
- `post-types/taxonomies.php` — `sognos_product_cat` taxonomy
- `acf/fields-products.php` — Product ACF field group
- `acf/fields-flexible-content.php` — Page flexible content (15 layouts)

**`/template-parts/fc` — Flexible Content Templates:**

- `fc-hero.php`, `fc-feature-grid.php`, `fc-product-grid.php`
- `fc-content-image.php`, `fc-cta-band.php`, `fc-testimonials.php`

**`/js` — JavaScript Modules:**

- `/core/` — Shared helpers and initialization (`script-helpers.js`, `script-init.js`)
- `/ui/` — Interface behavior and animations (`script-animations.js`, `script-header.js`)
- `/mega-menu/` — Mega menu utilities (`script-core.js`, `script-utils.js`, `script-about.js`, `script-what.js`)
- `scripts.js` — Root entry point (WordPress dependency management)

### `wp-content/plugins/sognos-hero-slider/` — Plugin Directory

**Key Files:**

- `sognos-hero-slider.php` — Plugin header and setup
- `/assets/` — Stylesheets and JavaScript
- `/includes/class-sognos-hero-slider-widget.php` — Main Elementor widget class
- `README.md` — Plugin documentation

### `wp-content/plugins/sognos-theme-user-guide/` — Plugin Directory

**Key Files:**

- `sognos-theme-user-guide.php` — Plugin header and setup
- `/includes/` — Service classes for admin pages, dashboard, guide sync, post types, permissions, etc.
- `/assets/css/admin.css` — Admin interface styling
- `README.md` — Plugin documentation

---

## Installation

### 1. Install the Theme

1. Upload the `sognos/` folder to `wp-content/themes/`
2. Go to **Appearance > Themes** in WordPress admin
3. Activate **Sognos**

### 2. Install Sognos Hero Slider Plugin

1. Upload `sognos-hero-slider/` to `wp-content/plugins/`
2. Go to **Plugins** in WordPress admin
3. Activate **Sognos Hero Slider**

### 3. Install Sognos Theme User Guide Plugin

1. Upload `sognos-theme-user-guide/` to `wp-content/plugins/`
2. Go to **Plugins** in WordPress admin
3. Activate **Sognos Theme User Guide**
4. A new **User Guide** menu item appears in the admin sidebar

---

## Usage

### Theme Configuration

**Via WordPress Admin (Native Site Options):**

- Navigate to **Appearance > Sognos Settings** (if configured)
- Adjust global theme behavior without coding

**Via Elementor:**

- Create and edit pages using Elementor page builder
- Theme integrates seamlessly with Elementor controls and rendering

### Sognos Hero Slider

1. Open a page in Elementor
2. Search for **Sognos Hero Slider** in the widget panel
3. Drag the widget onto your page
4. **Add Slides** using the repeater controls
5. **Configure Each Slide:**
   - Set title, description, button text/links
   - Add background overlay image (optional)
   - Adjust overlay opacity, position, blend mode
   - Set slide-specific colors (dots, text, buttons)
6. **Global Settings:**
   - Autoplay speed and behavior
   - Navigation controls (dots, arrows)
   - Wave animation settings
   - Container spacing and alignment
7. Save the page; the slider renders with GSAP-powered animations

### Sognos Theme User Guide

1. Go to **User Guide** in the WordPress admin menu
2. **Dashboard Tab** — Overview of documentation hub
3. **Create Guide Entries:**
   - Click **Guide Entries**
   - Click **Add New**
   - Fill in title, category, content
   - Add structured metadata (summary, usage, support, owner)
   - Publish
4. **Organize Guides:**
   - Go to **Guide Categories**
   - Create hierarchical category structure
   - Assign guides to categories
5. **Search Guides:**
   - Click **Find Guides**
   - Search by keyword (title/content)
   - Filter by category
6. **Read-Only Mode:**
   - Non-Super-Admin users see guides in read-only viewer
   - Super Admin can edit directly
7. **Source-Managed Guides:**
   - Plugin automatically syncs system guides (e.g., Site Settings, Hero Slider docs) on activation
   - Updates sync without creating duplicates based on source key/version

---

## Configuration & Preferences

### Development Standards

All code must follow rules defined in **Preferences.md**:

#### Naming Conventions

- All PHP functions must be prefixed with `sognos_`
- Example: `function sognos_enqueue_scripts() {}`

#### Section Headers (Mandatory)

Use consistent headers in all files:

```php
/* ========================
SECTION NAME
======================== */
```

#### functions.php Load Order (STRICT)

1. SAFETY CHECK
2. ASSET ENQUEUE
3. HOOKS
4. DISABLE COMMENTS
5. MEDIA
6. (new sections appended at end)

Never insert code mid-section; always append new functionality.

#### File Decision Engine

Before writing code, determine the correct location:

**JS:**

- UI behavior → `/js/ui/`
- Shared utilities → `/js/core/`
- Mega menu → `/js/mega-menu/`

**PHP:**

- Setup → `functions-setup.php`
- Assets → `functions-assets.php`
- Content → `functions-content.php`
- Mega menu → `functions-mega-menu.php`
- Admin → `functions-admin.php`
- Media → `functions-media.php`
- Cleanup → `functions-cleanup.php`
- Site options → `functions-site-options.php`

#### Documentation Sync (Critical)

Whenever functionality changes:

- Update plugin version numbers
- Update plugin header descriptions
- Update README files (Overview, How to Use, Changelog)
- Update **Sognos Theme User Guide** entries
- Ensure **Preferences.md** reflects current conventions
- Verify no documentation drift

#### Enqueue & Loader Rules

- After adding JS files → update `functions-assets.php` with dependencies
- After adding PHP files → register in theme's main `functions.php`
- Maintain correct load order
- Define all dependencies explicitly

---

## Development Notes

### Architecture Decisions

**Modular PHP** — Functions split into focused modules to prevent `functions.php` bloat and enable clear responsibility separation.

**Layered JavaScript** — Core utilities, UI behaviors, and mega menu logic organized separately to simplify maintenance and test isolation.

**WordPress-Native Options** — Uses WordPress admin pages and options storage instead of external dependencies (no ACF Pro required).

**Strict Load Order** — Enforced sequence in main loader prevents hidden dependencies and ensures predictable initialization.

**Section Headers** — Visual organization aid; enforces grouped logic and prevents ungrouped code blocks.

**Source-of-Truth Sync** — User Guide plugin auto-syncs system documentation (e.g., features added/changed by plugins) so docs stay current without manual updates.

### Code Quality Standards

- Clean, modular structure
- Follow WordPress best practices
- Always sanitize inputs
- Always escape outputs
- Use capability checks for admin features
- Keep code minimal and maintainable
- Avoid overengineering
- Never add shadows unless explicitly requested

### Git Workflow

**Remote:** `https://github.com/levon-brokenponyclub/sognos`
**Branch:** `main`

Only custom project files are tracked. WordPress core, uploads, and third-party plugins are excluded via `.gitignore`.

```bash
git add wp-content/themes/sognos/ \
        wp-content/plugins/sognos-hero-slider/ \
        wp-content/plugins/sognos-theme-user-guide/ \
        CLAUDE.md .claude/ .gitignore

git status --short
git commit -m "type: short description"
git push origin main
```

---

## Future Improvements / TODO

- Expand site options pages with additional global controls
- Add more Elementor widgets (form builder, gallery, etc.)
- Internationalization (i18n) support
- Accessibility (a11y) audit and improvements
- Performance optimization for large deployments
- Unit tests for critical theme functions
- API endpoints for external integrations
- Mobile-specific admin improvements for guide management
- Advanced user guide analytics and usage tracking

---

## Support & Maintenance

**Author:** Broken Pony Club  
**Website:** https://www.brokenpony.club

For documentation, feature requests, or bug reports, refer to the **Sognos Theme User Guide** plugin in WordPress admin.

---

## License

All code is the property of Broken Pony Club. See individual plugin/theme headers for specific license details.

---

## Contributing

When making changes:

1. Follow all standards in **Preferences.md**
2. Update version numbers for plugins
3. Update README files (Overview, How to Use, Changelog)
4. Update **Sognos Theme User Guide** entries
5. Update theme structure in **Preferences.md** if files are added/removed
6. Verify no documentation drift
7. Commit and push changes to the repository
