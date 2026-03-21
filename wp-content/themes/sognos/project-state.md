# Sognos Theme — Project State

## Current Phase

**Phase 8H (stable checkpoint)** — Mega Menu column system implemented. Injection alignment in progress.

---

## What Is Working

### CMS Core
- `sognos_product` CPT registered (`cpt-products.php`)
- `sognos_product_cat` taxonomy registered (`taxonomies.php`)
- Product ACF fields defined (`fields-products.php`)
- 15 Flexible Content layouts registered (`fields-flexible-content.php`)
- `page.php` renders FC layouts via template loop

### FC Template Parts (6 of 15)
- `fc-hero.php`
- `fc-feature-grid.php`
- `fc-product-grid.php`
- `fc-content-image.php`
- `fc-cta-band.php`
- `fc-testimonials.php`

### Global Components
- ACF field groups defined in `fields-global-components.php`:
  - `group_sognos_global_cta_band` — Theme, Headline, Subheadline, Primary CTA (label/URL/style), Secondary CTA, BG Image
  - `group_sognos_global_testimonials` — Repeater: Quote, Name, Role, Company, Avatar, Rating
  - `group_sognos_mega_menu_left` — Title, Description, CTA Label, CTA URL (conditional on label)
  - `group_sognos_mega_menu_columns` — Repeater: Parent Menu (what/about/partners/knowledge), Title, Icon, Source (manual/post_type/taxonomy), conditional sub-fields per source
- Data stored in WP options table via `post_id => 'option'`
- Global Components tab renders CTA Band + Testimonials + Mega Menu Left via `acf_form()`
- Mega Menu tab renders Mega Menu Left + Mega Menu Columns via `acf_form()`

### Sognos Core Admin System
- Single top-level WP admin menu: `Sognos Core` (`toplevel_page_sognos-core`)
- Vertical tab layout — 5 tabs: Header & Footer, Global Components, Mega Menu, Products, Settings
- Global Components tab: `acf_form()` renders CTA Band + Testimonials + Mega Menu Left groups
- Mega Menu tab: `acf_form()` renders `group_sognos_mega_menu_left` only — fake inputs removed
- `acf_form_head()` loaded on `admin_enqueue_scripts` scoped to this hook
- Tab switching: vanilla JS (`script-sognos-admin.js`) — `display` toggling, no CSS dependency
- Layout CSS: `css/admin-sognos-core.css` — flex sidebar/main, active tab border indicator, ACF containment

### Elementor Bridge
- `[sognos_mega_menu_left]` — registered in `functions-content.php`, reads 4 option fields, outputs title/description/CTA
- `[sognos_mega_menu_columns menu="what"]` — retained for fallback/debug only. Do not use in Elementor templates.
- All outputs guarded and escaped

### Mega Menu Column Auto-Injection (PHP-driven)
- `sognos_output_mega_menu_column_panels()` — hooked to `wp_footer` at priority 30
- Groups all ACF columns by parent key, renders HTML server-side via `sognos_render_mega_menu_columns()`
- Outputs a hidden `#sognos-mega-columns-data` container + inline JS injection script
- Injection script finds each `.mega-panel` by `data-menu` attribute (primary) or positional `orderMap` fallback (what=0, about=1, knowledge=2, partners=3)
- Guards against double-inject via `.sognos-mega-columns` presence check
- Elementor panels no longer require shortcodes — column content is injected automatically

**Dual rendering system active:**
- Legacy `.mega-col` renderer (primary, stable)
- New `.sognos-mega-columns` injection (secondary, in-progress)

Injection currently tied to panel structure using `appendChild`. No full migration completed yet.

**In Progress:**
- Mega Menu column injection alignment (positioning + targeting)

### Mega Menu Column Seed
- `sognos_seed_mega_menu_columns()` — hooked to `acf/init`
- Runs only when `WP_DEBUG` is true AND `sognos_mega_menu_columns` option is empty
- Seeds 6 columns across 3 parent keys: `what` (3 columns), `about` (1), `knowledge` (2)
- No-op on any site with existing column data

---

## Known Issues / Gaps

| Issue | Impact | Notes |
|---|---|---|
| `sognos_mega_menu_left_*` ACF fields not yet populated | `[sognos_mega_menu_left]` outputs empty until data saved in Sognos Core | Fields registered — go to Global Components tab and save content |
| ACF field group location rule is `options_page: sognos-global-components` | That options page slug is not registered | `acf_form()` bypasses location rules via explicit `field_groups` — works for admin UI, but `get_field()` on frontend still needs options page or direct `post_id => 'option'` |
| Mega Menu tab | Wired — ACF form renders and saves | ✓ Complete |
| `.sognos-mega-columns` may render outside `.mega-right` | Column content mispositioned | Depends on panel resolution and whether `.mega-right` is found inside resolved panel |
| Logging mismatch between rendered DOM and debug selector | Console columns count may not reflect visible output | `.sognos-mega-column__title` selector vs actual DOM structure |
| Dual rendering system temporarily causes duplication | `.mega-col` and `.sognos-mega-columns` both render in same panel | No migration completed — both systems active simultaneously |
| 9 FC template parts missing | Those layouts produce no output | fc-logo-strip, fc-stats, fc-faq, fc-video, fc-steps, fc-team-grid, fc-icon-row, fc-text-block, fc-spacer |
| CTA Band and Testimonials FC templates call global options | End-to-end not verified | Fields exist in `fields-global-components.php`, but `fc-cta-band.php` / `fc-testimonials.php` stubs may still need option field names confirmed |
| No CSS for any FC template parts | Templates render unstyled | |

---

## Architecture Notes

- Child theme of Hello Elementor — always `get_stylesheet_directory()`, never `get_template_directory()`
- `functions.php` is a loader only — all logic in `functions/`
- CMS data layer in `inc/` (post types, taxonomies, ACF field definitions)
- `functions-site-options.php` is data/sanitization layer only — no admin menu registration
- `functions-sognos-core.php` owns all admin UI
- `fields-global-components.php` ACF location rule targets `sognos-global-components` options page slug (no longer registered — this is intentional)

---

## File Map (key files only)

| File | Purpose |
|---|---|
| `functions.php` | Loader only |
| `functions/functions-sognos-core.php` | Admin menu + tab UI + ACF form |
| `functions/functions-assets.php` | Enqueue — frontend + admin |
| `functions/functions-content.php` | CPT registration + shortcodes |
| `functions/functions-site-options.php` | Sanitizers + option helpers (data only) |
| `inc/acf/fields-global-components.php` | Global CTA Band + Testimonials field definitions |
| `inc/acf/fields-flexible-content.php` | 15 FC layout definitions |
| `css/admin-sognos-core.css` | Admin layout styles |
| `js/ui/script-sognos-admin.js` | Admin tab JS |
| `page.php` | FC render loop |

---

## Next Steps

1. Go to Sognos Core → Mega Menu → verify Mega Menu Left and Columns fields both render
2. Add test columns (manual, post_type, taxonomy) → save → verify `[sognos_mega_menu_columns]` outputs correct HTML
3. Verify `[sognos_mega_menu_left]` continues to output live data
3. Verify `fc-cta-band.php` and `fc-testimonials.php` option field names match `fields-global-components.php` exactly
4. Begin remaining 9 FC template parts (logo strip, stats, FAQ, video, steps, team grid, icon row, text block, spacer)
