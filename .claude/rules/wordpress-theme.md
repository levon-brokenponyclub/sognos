# Rules — WordPress Theme (themes/sognos/)

Applies to: `wp-content/themes/sognos/**`

## PHP

- All functions prefixed `sognos_`
- `functions.php` is a loader only — zero logic
- All logic lives in `functions/functions-*.php`
- New sections appended at bottom — never inserted mid-file
- Section header format required in every file:
  ```php
  /* ========================
  SECTION NAME
  ======================== */
  ```
- Sanitize all inputs. Escape all outputs.
- Capability checks required for all admin-facing code
- No `die()` or `exit()` outside AJAX handlers

## JavaScript

- `scripts.js` is an entry point only — no logic here
- UI behaviour → `js/ui/script-{feature}.js`
- Shared utilities → `js/core/script-{feature}.js`
- Mega menu → `js/mega-menu/script-{feature}.js`
- Every new JS file must be registered in `functions-assets.php`

## CSS

- No `box-shadow` unless explicitly requested
- No overriding Elementor-generated styles unless tightly scoped

## Loader sync

- Every new `functions/` PHP file → registered in `functions.php`
- Every new JS file → registered in `functions-assets.php`
- No orphaned files

## Structure tracking

- `Preferences.md` at repo root is the source of truth for the theme file tree
- Update it after any file creation, rename, or deletion
