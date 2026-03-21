# Rules — WordPress Plugins (plugins/sognos-*)

Applies to: `wp-content/plugins/sognos-hero-slider/**`, `wp-content/plugins/sognos-theme-user-guide/**`

## Boundaries

- Plugins are self-contained — no cross-plugin `require` or `include`
- No theme enqueue or setup logic inside a plugin
- No plugin logic inside the theme

## Every change requires

1. Version bump in plugin file header
2. README updated: How to Use + Change Log
3. User Guide entry updated (if end-user-facing)

## User Guide entry format (mandatory)

1. Overview
2. How to Use
3. Key Features
4. Important Notes
5. Troubleshooting
6. Version

## Read-only plugins — never edit

- `elementor/`
- `elementor-pro/`
- `advanced-custom-fields/`
- `advanced-custom-fields-pro/`
- `image-optimization/`

## Code standards

- PHP functions prefixed `sognos_` (theme) or scoped to plugin class
- Sanitize inputs. Escape outputs.
- Capability checks for all admin features
- No `die()` or `exit()` outside AJAX handlers
- Section header format required:
  ```php
  /* ========================
  SECTION NAME
  ======================== */
  ```
