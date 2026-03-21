# Sognos Theme

## Overview

Sognos is a modular WordPress theme built for scalable, maintainable, enterprise-ready development.

It is built to support both active feature development and production-ready deployment without drifting into monolithic theme code.

The theme is built on Hello Elementor and extended with a custom architecture that separates responsibilities across focused PHP modules, modular JavaScript layers, native site options, and strict workflow rules defined in Preferences.md.

## Architecture

### PHP Structure

`functions.php`

- Loader only
- Registers modular theme files in a single controlled entry point
- Must not become a feature implementation file

`/functions/functions-setup.php`

- Theme setup and foundational bootstrapping concerns

`/functions/functions-assets.php`

- Asset enqueue logic
- JavaScript dependency ordering
- Frontend script localization
- Versioning via `filemtime`

`/functions/functions-content.php`

- Content and custom post type logic
- Content-related WordPress registration and behavior

`/functions/functions-mega-menu.php`

- Mega menu data preparation
- Menu-class integration
- Mega-menu-related PHP support logic

`/functions/functions-admin.php`

- Admin-facing behavior and editor-side theme administration rules

`/functions/functions-media.php`

- Media-specific extensions and upload behavior

`/functions/functions-cleanup.php`

- Cleanup rules
- Comment disabling and related reductions of unused WordPress behavior

`/functions/functions-site-options.php`

- Native site options system
- Global theme configuration using WordPress admin pages and options storage
- No ACF Pro dependency

### JavaScript Structure

`/js/core/`

- Shared helpers
- Initialization logic
- Base utilities used by other modules

`/js/ui/`

- General interface behavior outside the mega menu
- Animations and header interactions

`/js/mega-menu/`

- Mega menu utilities
- Interaction logic
- Dynamic content rendering for menu panels

`/js/scripts.js`

- Root loader placeholder only
- No feature logic
- Reserved root entry file while real execution order is handled through WordPress enqueue dependencies and `script-init.js`

## Theme Structure

```text
sognos/
├── README.md
├── functions.php
├── index.php
├── page.php
├── screenshot.png
├── style.css
│
├── functions/
│   ├── functions-admin.php
│   ├── functions-assets.php
│   ├── functions-cleanup.php
│   ├── functions-content.php
│   ├── functions-media.php
│   ├── functions-mega-menu.php
│   ├── functions-setup.php
│   └── functions-site-options.php
│
├── inc/
│   ├── post-types/
│   │   ├── cpt-products.php
│   │   └── taxonomies.php
│   └── acf/
│       ├── fields-products.php
│       └── fields-flexible-content.php
│
├── template-parts/
│   └── fc/
│       ├── fc-hero.php
│       ├── fc-feature-grid.php
│       ├── fc-product-grid.php
│       ├── fc-content-image.php
│       ├── fc-cta-band.php
│       └── fc-testimonials.php
│
└── js/
    ├── scripts.js
    ├── core/
    │   ├── script-helpers.js
    │   └── script-init.js
    ├── mega-menu/
    │   ├── script-about.js
    │   ├── script-core.js
    │   ├── script-utils.js
    │   └── script-what.js
    └── ui/
        ├── script-animations.js
        └── script-header.js
```

## Development vs Production Modes

### Development Mode

- Modular enforcement is strict
- Structure must be updated after every change
- Preferences.md is actively enforced
- Refactoring is expected and frequent
- File selection must occur before any code is written
- Dependency registration must be updated whenever modules change

### Production Mode

- Structure is stable
- No experimental modules remain
- No unused files remain
- Only validated modules remain
- Documentation must match the filesystem exactly
- Asset loading must remain clean, explicit, and minimal

## Structure Enforcement

- Preferences.md is the source of truth
- README.md must reflect the real structure currently in the theme
- Any mismatch between filesystem and documentation must be resolved immediately
- Structure tracking is mandatory
- If a real theme file exists and is not documented in tracked structure, documentation must be updated before task completion

## Structure Sync Rule

After any file creation, rename, or deletion:

- update Preferences.md
- update README.md if structure changed
- documentation must always match the actual filesystem

## Development Workflow

Sognos development is structure-driven.

### Modular Enforcement Rules

- Every change must begin with file selection
- Feature logic must be placed in the correct module
- New code must extend existing modules where appropriate
- Duplicate logic is not allowed
- Monolithic files are not allowed
- File structure must remain synchronized with Preferences.md
- README.md must remain synchronized with Preferences.md when structure changes

### File Decision Workflow (Expanded)

Before ANY code:

1. Analyze the intent of the change
2. Classify the work type
3. Map it to the correct directory or module
4. Check whether an existing file must be extended
5. Check duplication before adding logic
6. Create a new file only when no valid existing module fits

Required pre-write output:

Target file: /js/ui/script-header.js
Reason: Header UI behavior
Action: Extend existing file

### No Monolithic Files

- `functions.php` must remain a loader only
- `scripts.js` must remain a root loader placeholder only
- Feature logic must live inside dedicated modular files

### No Duplicate Logic

- Shared behavior must live in shared modules
- Mega menu behavior must live in mega menu modules
- UI behavior must live in UI modules
- PHP concerns must stay isolated by responsibility

### Enqueue Dependency Management

All frontend scripts must be explicitly enqueued with dependency order defined in `functions-assets.php`.

This ensures:

- helpers load before dependent scripts
- mega menu utilities load before mega menu feature modules
- initialization runs after all required modules are available
- no implicit bundler behavior is assumed

### When Adding JS

- Decide file first
- Place logic in the correct directory
- Update `functions-assets.php`
- Define dependencies explicitly
- Maintain correct load order
- Keep all functions in global scope for WordPress compatibility

### When Adding PHP

- Never implement feature logic directly in `functions.php`
- Use the correct file inside `/functions/`
- If a new PHP module is created, register it in `functions.php`
- Follow the responsibility split already established in the theme

### Refactoring Rules

Refactoring must occur when:

- a file exceeds reasonable size (approximately 250 lines)
- logic overlaps responsibilities
- duplication appears
- a file becomes hard to scan quickly

Refactoring is part of development, not optional.

Delaying refactoring is not allowed.

## Coding Standards

### Section Headers

All JS, PHP, and CSS files must use this format:

```text
/* ========================
SECTION NAME
======================== */
```

### Naming Rules

- All PHP functions must use the `sognos_` prefix
- New PHP modules must follow `functions-{feature}.php`
- New JS modules must follow `script-{feature}.js`

### WordPress Standards

- Sanitize all inputs
- Escape all outputs
- Use capability checks for admin behavior
- Keep code modular and maintainable
- Avoid overengineering
- Follow WordPress-compatible JavaScript patterns
- Do not assume a bundler, transpiler, or import system

## Forbidden Practices

- adding logic to `functions.php`
- adding logic to `scripts.js`
- duplicating logic across modules
- skipping dependency registration
- ignoring the file decision process

## Mega Menu System

The mega menu is data-driven and modular.

### Architecture

The system is split across PHP and JavaScript.

PHP responsibilities:

- Prepare mega menu data
- Support menu item integration
- Provide data needed by frontend rendering

JavaScript responsibilities:

- Utilities for panel selection and attribute enforcement
- Core interaction handling for hover/open/close behavior
- About panel rendering
- What panel rendering
- Safe initialization order

### JavaScript Breakdown

`script-utils.js`

- `sognos_force_mega_attributes()`
- `sognos_get_mega_panel()`

`script-core.js`

- `sognos_mega_menu()`
- `sognos_open_mega_panel()`

`script-about.js`

- `sognos_about_menu_dynamic()`

`script-what.js`

- `sognos_what_menu_dynamic()`

### Data-Menu Attribute System

Mega menu panels rely on a `data-menu` mapping strategy.

The system supports resilient panel resolution by:

- checking explicit `data-menu` attributes first
- falling back to deterministic panel order where needed
- normalizing missing attributes before interaction logic binds

### Dynamic Rendering

The mega menu renders panel content dynamically from structured data.

This allows:

- content-driven menu output
- modular rendering logic
- safer future extension for new menu sections
- reduced dependence on fragile editor-side markup assumptions

## Site Options System

The site options system is native to WordPress and does not require ACF Pro.

It uses:

- `add_menu_page`
- `add_submenu_page`
- `register_setting`
- `get_option`
- `update_option`

### Scope

The system is structured to support:

- Navigation
- Mega Menu
- Global Content
- Contact & Company

### Architecture Goals

- Centralized global content management
- Non-technical editing workflow
- Scalable growth for future site-wide settings
- Independence from Elementor for structured configuration data

## Custom Plugins

The Sognos theme relies on tightly integrated custom plugins to extend functionality without bloating the theme.

### Sognos Hero Slider

Overview:

A custom Elementor widget providing a reusable, highly configurable hero slider.

Key Capabilities:

- Repeater-based slide management
- GSAP-powered transitions
- Animated SVG wave system
- Per-slide styling via CSS variables
- Per-slide overlay image + blend modes
- Per-slide navigation color control
- Elementor editor live preview sync
- Global layout and alignment controls

Role in System:

- Handles complex frontend animation logic outside the theme
- Keeps animation and UI logic decoupled from core theme
- Provides reusable hero component across pages

### Sognos Theme User Guide

Overview:

A custom admin plugin providing a centralized documentation hub inside WordPress.

Key Capabilities:

- Custom post type for guides
- Category taxonomy for organization
- Admin dashboard UI with search and filtering
- Read-only guide viewer
- Role-based access control (Super Admin edit only)
- Programmatic guide seeding and sync system
- Structured guide fields (Overview, Usage, Features, etc.)

Role in System:

- Acts as the internal documentation system for the theme and plugins
- Ensures documentation stays synchronized with implementation
- Supports onboarding and long-term maintainability

The theme and its custom plugins form a unified system. The theme handles structure and rendering, while plugins handle complex, reusable, or isolated functionality. This separation prevents theme bloat and improves maintainability.

## Development Phase Usage

During active development:

- Extend existing modules before creating new ones
- Refactor by concern, not by convenience
- Keep file responsibilities narrow and clear
- Update Preferences.md whenever structure changes
- Keep README and documentation synchronized with real implementation

### Adding New Modules

- Choose the correct directory first
- Use the required naming convention
- Add section headers immediately
- Register new PHP modules in `functions.php`
- Register new JS modules in `functions-assets.php`

### Safe Refactoring

- Preserve public behavior
- Move logic by responsibility
- Avoid side-effect rewrites during structural changes
- Validate dependencies after every modular split

### Preferences.md

Preferences.md is part of the theme system.

It defines:

- file decision rules
- structure tracking rules
- modular enforcement rules
- sync requirements for documentation and architecture

It must be treated as an implementation contract, not optional guidance.

## Production Guidelines

### Performance

- Load only required scripts
- Keep dependencies explicit
- Avoid dead modules and unused script registrations
- Preserve modular code without introducing unnecessary frontend weight

### Asset Versioning

Script versions are derived from `filemtime` to support cache busting during deployment.

### Dependency Loading

- Dependencies must remain explicit in `functions-assets.php`
- Initialization must remain last in the sequence
- Helper and utility layers must load before dependent modules

### Stability Rules

- No debug code in production
- No abandoned modules
- No duplicate logic paths
- No undocumented structural drift
- No ad hoc logic in root loader files
- No experimental modules in production
- No unused files in production

## Deployment Checklist

- [ ] Theme structure matches Preferences.md
- [ ] No duplicate logic exists across modules
- [ ] Scripts are properly enqueued with correct dependencies
- [ ] No debug code remains
- [ ] User Guide entries are updated
- [ ] Documentation is in sync with implementation
- [ ] New PHP files are registered in `functions.php`
- [ ] New JS files are registered in `functions-assets.php`
- [ ] Asset load order is still valid

## User Guide System

The User Guide system is designed to be programmatic and consistent.

Documentation entries must use this structure:

- Overview
- How to Use
- Key Features
- Important Notes
- Troubleshooting
- Version

Documentation must:

- be seeded programmatically when required
- avoid duplicates
- stay synchronized with real functionality
- remain safe for controlled WordPress usage

## Principles

- modularity first
- structure enforced
- documentation always in sync
- scalable by design

---

## CMS Data Layer

The CMS data layer lives in `inc/` and is separate from the theme logic in `functions/`. It is loaded via `functions.php` after the module loader block.

### Post Types

**`sognos_product`**

- Public, has archive, slug: `products`
- Supports title and thumbnail only — no editor
- REST enabled

### Taxonomies

**`sognos_product_cat`**

- Hierarchical, attached to `sognos_product` only
- Slug: `product-category`
- REST enabled

### ACF Field Groups

**Product Fields** (`fields-products.php`)

Attached to `sognos_product`. Fields: tagline, icon, brand colour, CTA label, CTA URL (conditional on label), featured toggle.

**Flexible Content** (`fields-flexible-content.php`)

Attached to all Pages. Field name: `page_flexible_content`. 15 layouts registered:

| Layout          | Template slug      | Template exists               |
| --------------- | ------------------ | ----------------------------- |
| Hero            | `fc_hero`          | Yes                           |
| Feature Grid    | `fc_feature_grid`  | Yes                           |
| Content + Image | `fc_content_image` | Yes                           |
| CTA Band        | `fc_cta_band`      | Yes — global source is a stub |
| Testimonials    | `fc_testimonials`  | Yes — global source is a stub |
| Product Grid    | `fc_product_grid`  | Yes                           |
| Logo Strip      | `fc_logo_strip`    | No                            |
| Stats           | `fc_stats`         | No                            |
| FAQ             | `fc_faq`           | No                            |
| Video           | `fc_video`         | No                            |
| Steps           | `fc_steps`         | No                            |
| Team Grid       | `fc_team_grid`     | No                            |
| Icon Row        | `fc_icon_row`      | No                            |
| Text Block      | `fc_text_block`    | No                            |
| Spacer          | `fc_spacer`        | No                            |

### Rendering

`page.php` loops `page_flexible_content` and calls `get_template_part( 'template-parts/fc/' . $layout )` per row. Missing template files fail silently (no output, no PHP error).

---

## Build Progress

### Completed

- **Phase 1–4** — Architecture planning, content model design, admin UX, product content model
- **Phase 5** — CPT (`sognos_product`), taxonomy (`sognos_product_cat`), and product ACF fields registered via PHP
- **Phase 6** — All 15 Flexible Content layouts registered via PHP in `fields-flexible-content.php`
- **Phase 7** — Rendering layer base: `page.php` + 6 FC template parts (`fc-hero`, `fc-feature-grid`, `fc-product-grid`, `fc-content-image`, `fc-cta-band`, `fc-testimonials`)

### In Progress / Incomplete

- 9 FC template parts not yet created (logo strip, stats, FAQ, video, steps, team grid, icon row, text block, spacer)
- CTA Band and Testimonials global source branches are stubs — they call ACF option fields that do not exist yet
- No CSS written for FC template parts
- No JS written for interactive FC components (slider, accordion, etc.)

### Known Constraints

- No custom server-side ACF validation — `required` flags and conditional logic only. `acf/validate_value` is documented as a future option.
- CTA field pairing is enforced by conditional logic only, not hard validation.
- Global options fields (for CTA Band + Testimonials global source) are Phase 8 work.

---

## Next Session — Phase 8

### Goal

Register ACF options page fields so the global source branches in `fc-cta-band.php` and `fc-testimonials.php` render correctly.

### Tasks

1. **Create `inc/acf/fields-site-options.php`**
   - Register an ACF options page: `Sognos Settings`
   - Sub-page: `Global Components`
   - Fields for: Global CTA Band (headline, subheadline, CTA label, URL, style, secondary CTA, theme, bg image)
   - Fields for: Global Testimonials (repeater: quote, name, role, company, avatar, rating)

2. **Register the new file in `functions.php`**

3. **Update `fc-cta-band.php` and `fc-testimonials.php`**
   - Remove the `TODO` comments
   - Confirm option field names match the registered fields exactly

4. **Flush permalinks** in WP Admin → Settings → Permalinks if not already done after CPT registration

5. **Begin remaining 9 FC templates** (optional in same session)

---

## GitHub Repository

**Remote:** `https://github.com/levon-brokenponyclub/sognos`
**Branch:** `main`

### What is tracked

Only custom project files are committed. No WordPress core, no third-party plugins.

| Tracked            | Path                                          |
| ------------------ | --------------------------------------------- |
| Sognos theme       | `wp-content/themes/sognos/`                   |
| Hero slider plugin | `wp-content/plugins/sognos-hero-slider/`      |
| User guide plugin  | `wp-content/plugins/sognos-theme-user-guide/` |
| Project config     | `CLAUDE.md`, `.claude/`, `.gitignore`         |

### What is never committed

- `wp-config.php`
- `debug.log` / `*.log`
- `wp-content/uploads/`
- `wp-content/plugins/elementor/`
- `wp-content/plugins/elementor-pro/`
- `wp-content/plugins/advanced-custom-fields/`
- `wp-content/plugins/advanced-custom-fields-pro/`
- `wp-content/plugins/image-optimization/`
- WordPress core (`/wp-admin/`, `/wp-includes/`, root `wp-*.php`)

### Commit and Push Workflow

```bash
# 1. Navigate to project root
cd /Users/levongravett/Desktop/BPC/Sites/sognos/app/public

# 2. Stage only tracked paths
git add wp-content/themes/sognos/ \
        wp-content/plugins/sognos-hero-slider/ \
        wp-content/plugins/sognos-theme-user-guide/ \
        CLAUDE.md .claude/ .gitignore

# 3. Review staged files before committing
git status --short

# 4. Commit with typed message
git commit -m "type: short description"

# 5. Push
git push origin main
```

### Commit Message Types

| Type       | Use for                              |
| ---------- | ------------------------------------ |
| `feat`     | New feature or layout                |
| `fix`      | Bug fix                              |
| `refactor` | Code restructure, no behavior change |
| `docs`     | README, CLAUDE.md, comments only     |
| `chore`    | Enqueue update, version bump, config |

### First Push (one time only)

If the local branch has not been pushed yet:

```bash
git push -u origin main
```
