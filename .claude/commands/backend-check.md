# /backend-check

Run this before touching ANY frontend CSS or JS for a feature.

This exists because frontend work started before backend was complete has caused rework. Do not skip it.

## Hard gate — answer every question

### Data layer

- [ ] CPT or taxonomy registered and flushed?
- [ ] ACF field groups defined and assigned to correct post type / location?
- [ ] All required fields have fallback values in PHP output?

### PHP output layer

- [ ] Template function written and tested?
- [ ] All data retrieved via correct WP functions (`get_field`, `get_post_meta`, `WP_Query`, etc.)?
- [ ] Output correctly escaped (`esc_html`, `esc_url`, `wp_kses_post`)?
- [ ] Enqueue registered in `functions-assets.php` with correct deps and version?

### Logic layer

- [ ] All AJAX handlers registered and nonce-verified? (if applicable)
- [ ] All REST endpoints registered? (if applicable)
- [ ] Capability checks in place for any admin logic?

### Integration

- [ ] Feature renders correct HTML structure in browser?
- [ ] No PHP errors or warnings in debug log?
- [ ] Data populates correctly from WordPress admin?

## If ANY box is unchecked — STOP

Do not write CSS. Do not write frontend JS. Do not style anything.

Complete the backend first. Run `/backend-check` again when done.

## When all boxes are checked

State clearly:
```
Backend complete for: [feature name]
Cleared to begin frontend on: [date]
```

Then proceed.
