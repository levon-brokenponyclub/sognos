# CLAUDE.md — Sognos WordPress Project

## Working Style

- DO respond with: file path, action taken, brief reason. Nothing else by default.
- DO NOT provide full file contents in chat unless explicitly asked.
- DO NOT explain what WordPress is, what a hook does, or add tutorial-level commentary.
- DO NOT summarise what you just did at the end of a response.
- Output format after any change:
  1. `preferences.md followed: yes`
  2. Scope (one line)
  3. Files changed (paths only)
  4. Change summary (bullet points, concise)
  5. Validation notes

---

## Repo Structure

```
wp-content/
├── themes/
│   └── sognos/                  ← ACTIVE THEME (edit here)
│       ├── style.css
│       ├── functions.php        ← loader only — no logic here
│       ├── index.php
│       ├── functions/           ← all PHP logic lives here
│       │   ├── functions-setup.php
│       │   ├── functions-assets.php
│       │   ├── functions-content.php
│       │   ├── functions-admin.php
│       │   ├── functions-media.php
│       │   ├── functions-mega-menu.php
│       │   ├── functions-cleanup.php
│       │   └── functions-site-options.php
│       └── js/
│           ├── scripts.js       ← global entry point
│           ├── core/            script-helpers.js, script-init.js
│           ├── mega-menu/       script-core.js, script-about.js, script-what.js, script-utils.js
│           └── ui/              script-animations.js, script-header.js
│
└── plugins/
    ├── sognos-hero-slider/      ← CUSTOM PLUGIN
    │   ├── sognos-hero-slider.php
    │   ├── assets/
    │   └── includes/
    │       └── class-sognos-hero-slider-widget.php
    │
    └── sognos-theme-user-guide/ ← CUSTOM PLUGIN (admin docs hub)
        ├── sognos-theme-user-guide.php
        ├── assets/
        └── includes/
            ├── class-stug-plugin.php
            ├── class-stug-admin-page.php
            ├── class-stug-dashboard.php
            ├── class-stug-guide-sync.php
            ├── class-stug-meta-boxes.php
            ├── class-stug-permissions.php
            ├── class-stug-post-type.php
            ├── class-stug-search-page.php
            └── class-stug-viewer.php
```

Third-party plugins (`elementor`, `elementor-pro`, `advanced-custom-fields-pro`, `image-optimization`) are **read-only** — never edit them.

---

## Coding Rules

### PHP

- DO prefix all functions with `sognos_`.
- DO use this section header format everywhere:
  ```php
  /* ========================
  SECTION NAME
  ======================== */
  ```
- DO keep `functions.php` as a loader only — all logic goes in `functions/`.
- DO append new sections at the bottom of the correct file.
- DO NOT insert code into the middle of existing sections.
- DO sanitize all inputs. DO escape all outputs.
- DO add capability checks for any admin-facing functionality.
- DO NOT use `die()` or `exit()` outside of AJAX handlers.

### JavaScript

- DO place files in the correct subdirectory based on function:
  - UI behaviour → `js/ui/`
  - Shared utilities → `js/core/`
  - Mega menu logic → `js/mega-menu/`
- DO name files `script-{feature}.js`.
- DO NOT put logic in `scripts.js` directly — it is an entry point only.

### CSS

- DO NOT add `box-shadow` unless explicitly requested.
- DO NOT override Elementor-generated styles unless scoped tightly.

---

## File Decision Rules (REQUIRED before writing any code)

Before writing code, determine:

1. **What is this?** — UI behaviour / shared utility / mega menu / content/CPT / admin / asset enqueue / site options
2. **Where does it go?** — Map to the correct file in `functions/` or `js/`
3. **Does the file already exist?** — Extend it. If not, create it with correct naming.

DO NOT write code before completing this step.

---

## Plugin Boundaries

| Concern | Location |
|---|---|
| Theme layout, enqueue, hooks, menus, CPTs | `themes/sognos/` |
| Hero slider widget & GSAP logic | `plugins/sognos-hero-slider/` |
| Admin documentation, guide seeding, permissions | `plugins/sognos-theme-user-guide/` |
| Page builder, ACF, image optimisation | Third-party — read only |

- DO NOT add hero slider logic to the theme.
- DO NOT add admin guide logic to the theme.
- DO NOT add theme enqueue or setup logic to a plugin.
- Plugins MUST be self-contained — no cross-plugin `require` or `include`.

---

## Documentation Rules

- Every plugin change MUST include:
  1. Version bump in plugin header
  2. Updated plugin `README.md` — `How to Use` + `Change Log`
  3. Updated Sognos Theme User Guide entry (if end-user-facing)
- User Guide entries MUST follow this structure:
  - Overview / How to Use / Key Features / Important Notes / Troubleshooting / Version
- DO NOT allow documentation to drift from real functionality.
- `Preferences.md` is the source of truth for tracked theme structure — update it if the file tree changes.

---

## Enqueue & Loader Sync

- After adding any JS file → update `functions-assets.php` with handle, src, deps, and version.
- After adding any PHP file in `functions/` → register it in `functions.php`.
- DO NOT leave orphaned files that are not loaded.

---

## Git Workflow

- DO NOT commit unless explicitly instructed.
- Commit message format: `type: short description` (e.g. `fix: hero slider CSS variable hydration`)
- Types: `feat`, `fix`, `refactor`, `docs`, `chore`
- DO NOT commit `wp-config.php`, `debug.log`, or any file in `wp-content/uploads/`.
- DO NOT force push.

---

## Validation Before Completion

Confirm all of the following before marking a task done:

- [ ] Correct file placement
- [ ] No duplicated logic
- [ ] Enqueue / loader updated
- [ ] Plugin version bumped (if plugin changed)
- [ ] README updated (if plugin changed)
- [ ] User Guide updated (if user-facing change)
- [ ] Theme structure in `Preferences.md` updated (if files added/removed)
- [ ] No shadows added unless requested
- [ ] No code written before file decision was made

---

## Forbidden

- Writing code before selecting the target file
- Editing third-party plugins (`elementor`, `elementor-pro`, `advanced-custom-fields`, `advanced-custom-fields-pro`, `image-optimization`)
- Adding logic to `functions.php` directly (loader only)
- Skipping version/README update on plugin changes
- Cross-plugin requires or includes
- Adding `box-shadow` unprompted
- Committing without explicit instruction
