# /new-feature

Run this before writing ANY code for a new feature.

## Step 1 — Classify the work

Answer each question before proceeding:

1. What is this? (pick one)
   - UI behaviour
   - Shared utility
   - Mega menu feature
   - Content / CPT logic
   - Admin functionality
   - Asset / enqueue logic
   - Site options
   - Plugin feature (which plugin?)

2. Where does it go?
   - JS UI behaviour → `themes/sognos/js/ui/script-{feature}.js`
   - JS shared logic → `themes/sognos/js/core/script-{feature}.js`
   - JS mega menu → `themes/sognos/js/mega-menu/script-{feature}.js`
   - PHP setup → `themes/sognos/functions/functions-setup.php`
   - PHP assets → `themes/sognos/functions/functions-assets.php`
   - PHP content → `themes/sognos/functions/functions-content.php`
   - PHP mega menu → `themes/sognos/functions/functions-mega-menu.php`
   - PHP admin → `themes/sognos/functions/functions-admin.php`
   - PHP media → `themes/sognos/functions/functions-media.php`
   - PHP cleanup → `themes/sognos/functions/functions-cleanup.php`
   - PHP site options → `themes/sognos/functions/functions-site-options.php`
   - Hero slider → `plugins/sognos-hero-slider/`
   - Admin guide → `plugins/sognos-theme-user-guide/`

3. Does the target file already exist?
   - YES → extend it, append at bottom of correct section
   - NO → create it with correct naming convention

## Step 2 — State your decision

Output before writing a single line of code:

```
Target file: [path]
Reason: [one line]
Action: [Extend / Create]
```

## Step 3 — Backend gate

STOP. Ask: is all backend logic for this feature complete?

- [ ] Data model / CPT registered?
- [ ] ACF fields defined?
- [ ] PHP hooks and output functions written?
- [ ] Enqueue registered in functions-assets.php?

DO NOT proceed to frontend styling until every box is checked.

## Step 4 — After writing code

- [ ] Enqueue / loader updated?
- [ ] Plugin version bumped? (if plugin changed)
- [ ] README updated? (if plugin changed)
- [ ] Preferences.md structure updated? (if files added/removed)
- [ ] No box-shadow added?
- [ ] No logic added to functions.php directly?
