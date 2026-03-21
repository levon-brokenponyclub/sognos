# /pre-commit

Run this before EVERY commit. No exceptions.

## 1 — What changed?

List every modified file and classify each as:
- theme / plugin / docs / config

## 2 — Forbidden file check

STOP if any of these are staged:

- `wp-config.php`
- `debug.log`
- Anything inside `wp-content/uploads/`
- Anything inside `elementor/`, `elementor-pro/`, `advanced-custom-fields/`, `advanced-custom-fields-pro/`, `image-optimization/`

## 3 — Plugin change checklist

If any plugin file changed:

- [ ] Version bumped in plugin header
- [ ] README updated (How to Use + Change Log)
- [ ] User Guide updated (if end-user-facing)

## 4 — Theme change checklist

If any theme file changed:

- [ ] No logic added directly to `functions.php`
- [ ] New PHP files registered in `functions.php` loader
- [ ] New JS files registered in `functions-assets.php`
- [ ] `Preferences.md` updated if file structure changed
- [ ] No orphaned files left unregistered

## 5 — Code quality check

- [ ] All inputs sanitized
- [ ] All outputs escaped
- [ ] No `die()` or `exit()` outside AJAX handlers
- [ ] No `box-shadow` added without request
- [ ] All functions prefixed `sognos_`
- [ ] Section headers used in all modified files

## 6 — Commit message format

```
type: short description
```

Types: `feat` / `fix` / `refactor` / `docs` / `chore`

Examples:
- `feat: add mega menu keyboard navigation`
- `fix: hero slider CSS variable hydration on mobile`
- `docs: update hero slider README change log`
- `chore: bump plugin versions`

DO NOT force push. DO NOT skip this checklist.
