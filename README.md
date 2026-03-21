# Sognos

A theme-based CMS built on WordPress + Elementor, designed around a clear separation of concerns.

---

## Overview

Sognos is a production WordPress system where:

- **ACF** owns the data
- **The theme** owns the logic, rendering, and admin
- **Elementor** owns the layout and presentation

Editors never interact with ACF directly. Content is exposed to Elementor through shortcodes. Elementor templates contain layout only — no business logic, no hardcoded content.

---

## Architecture

### Theme — Core System

The theme is the primary system layer. It handles:

- CMS data registration (CPTs, taxonomies, ACF field groups)
- Page rendering via Flexible Content template parts
- Custom admin interface (Sognos Core)
- Frontend JS and asset management
- Shortcode bridge to Elementor

All PHP logic lives in modular `functions/` files. `functions.php` is a loader only.

### ACF — Data Layer

ACF Pro manages two categories of content:

- **Flexible Content** — drives page structure via per-page layout blocks
- **Global Components** — site-wide options (CTA Band, Testimonials, Mega Menu content)

ACF data is retrieved in PHP and output via template parts or shortcodes. ACF is never surfaced to editors as a primary interface.

### Elementor — Presentation Layer

Elementor handles page layout only. Content is injected via shortcodes (`[sognos_*]`) placed inside Elementor Shortcode widgets. No content is duplicated between ACF and Elementor.

### Plugins — Isolated Functionality

Custom functionality outside the theme's responsibility lives in self-contained plugins:

- **Sognos Hero Slider** — Elementor widget with GSAP animations, per-slide controls, SVG waves
- **Sognos Theme User Guide** — Admin documentation hub with role-based access and programmatic guide seeding

---

## Sognos Core (Admin System)

A custom admin UI registered as a single top-level WP admin menu entry.

- Vertical tab layout: Header & Footer, Global Components, Mega Menu, Products, Settings
- Global Components tab renders ACF option fields via `acf_form()` — no raw ACF interface exposed
- All tabs isolated to one admin page — no scattered submenu pages

Purpose: centralised content control without exposing raw ACF to editors.

---

## Content System

Page structure is driven by the `page_flexible_content` ACF field group. Each page selects layouts from 15 registered blocks. `page.php` loops the field and calls the corresponding template part in `template-parts/fc/`.

If a template part does not exist, it fails silently — no error, no output. This is intentional.

---

## Elementor Bridge

```
ACF Options (data) → PHP Shortcode (bridge) → Elementor Shortcode Widget (presentation)
```

Shortcodes live in `functions/functions-content.php`. They retrieve ACF option fields, guard empty values, escape output, and return clean HTML. Elementor receives only rendered markup — no data retrieval logic inside Elementor.

---

## Project Structure

```
wp-content/
├── themes/
│   └── sognos/                        ← active theme (all logic here)
└── plugins/
    ├── sognos-hero-slider/            ← Elementor hero slider widget
    └── sognos-theme-user-guide/       ← admin documentation hub
```

For detailed file structure, see `wp-content/themes/sognos/README.md`.

---

## Development Model

- **Modular architecture** — each concern has a dedicated file in `functions/`
- **`functions.php`** is a loader only — no logic
- **`scripts.js`** is an entry point only — no logic
- **File decision required** before writing any code — classify the work, map it to the correct file
- **No duplication** — shared logic lives in shared modules
- **No monoliths** — files split by responsibility, not convenience

For rules and enforcement, see `Preferences.md`.

---

## Documentation System

| File | Purpose |
|---|---|
| `Preferences.md` | Development rules, file decision engine, naming conventions |
| `README.md` (this file) | System overview — entry point for new developers |
| `wp-content/themes/sognos/README.md` | Theme architecture detail |
| `project-state.md` (per component) | Current build state, phase tracking, known issues |

Start here. Go to `Preferences.md` for rules. Go to `project-state.md` for current build state.

---

## Current Status

| Area | Status |
|---|---|
| CMS core (CPTs, taxonomy, ACF fields) | Complete |
| Flexible Content (15 layouts registered) | Complete |
| FC template parts | 6 of 15 complete |
| Sognos Core admin system | Established — tabs wired, Global Components active |
| Elementor bridge (shortcodes) | Started — `[sognos_mega_menu_left]` registered |
| FC template CSS / JS | Not started |

---

## Git

**Remote:** `https://github.com/levon-brokenponyclub/sognos`
**Branch:** `main`

Only custom files are tracked. WordPress core, uploads, and third-party plugins are excluded.

```bash
git add wp-content/themes/sognos/ \
        wp-content/plugins/sognos-hero-slider/ \
        wp-content/plugins/sognos-theme-user-guide/ \
        CLAUDE.md .claude/ .gitignore README.md Preferences.md

git commit -m "type: short description"
git push origin main
```
