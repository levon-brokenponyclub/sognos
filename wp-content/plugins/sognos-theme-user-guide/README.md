# Sognos Theme User Guide

## Overview

**Author**: Broken Pony Club
**Website**: https://www.brokenpony.club
**Version**: 1.6.2

Sognos Theme User Guide is a custom WordPress plugin built for the Sognos site. It provides an app-style admin documentation hub with a dashboard, guide search, read-only viewer pages, role-based access controls, and source-of-truth sync for seeded system guides.

---

## How to Use

1. Place the plugin in `wp-content/plugins/sognos-theme-user-guide`.
2. Activate `Sognos Theme User Guide` from the WordPress Plugins screen.
3. In WordPress admin, click `User Guide` in the left menu.
4. Review the onboarding intro on the `Sognos Theme User Guide` welcome screen.
5. Create documentation entries under `User Guide` -> `Guide Entries`.
6. Organize entries under `Guide Categories` using the hierarchical taxonomy.
7. On activation, the plugin syncs registered system guides by source key and source version without creating duplicates.
8. Use the structured guide fields to capture summary, usage, support details, ownership, and internal notes without overwriting the main guide content.
9. Open `User Guide` -> `Find Guides` to search by keyword and optionally filter by guide category.
10. Open guides in read-only mode using the admin viewer route: `admin.php?page=stug_view_guide&id={guide_id}`.
11. Super Admin can edit guides in wp-admin; Admin and Editor roles use the dashboard/search/viewer only.
12. Use source-managed system guides and manually maintained guides together, with source-managed guides kept aligned by sync definitions.

## Change Log

### 1.6.2

- Updated seeded Hero Slider guide to source version 1.4.5
- Updated Hero Slider guide content to reflect features added in 1.4.1–1.4.5: Elementor editor slide sync, per-slide CSS variable hydration, safety backfill pass, global background gradient controls, and per-slide color precedence rules
- Added troubleshooting entries for per-slide color issues and editor sync failures

### 1.6.1

- Removed administrator-role fallback assignment for `sognos_super_admin` edit capability
- Updated activation capability assignment to grant edit capability to the activating user or existing `sognos_super_admin` role users only
- Enforced super-admin-only guide editing while keeping Administrator and Editor users in read-only hub mode
- Added super-admin edit actions in guide viewer and search results so super admins can use the same read-only view flow with direct edit access
- Added one-time legacy capability cleanup to remove stale `sognos_super_admin` grants from Administrator role/users

### 1.6.0

- Added `STUG_Guide_Sync` service for controlled internal auto-sync of seeded guide entries
- Added source definition support with title, category, source key, source version, post content, and structured meta values
- Added source tracking metadata for synced guides using `_stug_source_key` and `_stug_source_version`
- Added activation-time sync execution and callable sync method (`STUG_Plugin::sognos_sync_guides_now()`) for future manual/admin triggers
- Added `Site Settings` seeded/synced guide using current exported environment details and standard section structure
- Improved `Sognos Hero Slider` guide sync with source version `1.4.0` and aligned post content/meta field updates
- Added activation-safe backfill for missing structured meta values from existing sectioned guide content

### 1.5.0

- Added custom capability `sognos_super_admin` for controlled guide edit permissions on non-multisite installs
- Added activation-time capability assignment to current user with administrator fallback for safe access recovery
- Replaced multisite-only `is_super_admin()` edit checks with `current_user_can( 'sognos_super_admin' )`
- Updated guide/taxonomy capability mapping so only `sognos_super_admin` users can edit documentation content
- Fixed Hero Slider seeding to populate structured meta fields (`_stug_summary`, `_stug_what`, `_stug_how`, `_stug_features`, `_stug_notes`, `_stug_troubleshooting`)
- Added activation-safe backfill to populate missing structured meta from existing guide section content
- Added dashboard data-layer methods for category cards, per-category counts, recent guides, and top guides per category (no UI changes)

### 1.4.1

- Replaced frontend guide routes with a modern app-style admin dashboard under `User Guide`
- Added visual dashboard sections for quick actions, recent guides, and category navigation
- Added read-only admin guide viewer page (`stug_view_guide`) for clean consumption without editor UI
- Updated role controls so Admin and Editor can access dashboard/search/viewer but cannot access guide edit screens
- Kept existing Step 4 search functionality and integrated result actions with the new viewer page
- Updated admin styling for a cleaner Elementor-style layout with no shadows

### 1.4.0

- Added frontend guide index at `/user-guide/` with optional category filter
- Added frontend single guide viewer at `/user-guide/{guide-slug}` using plugin-managed templates
- Added template loader class and plugin template files for archive/single guide rendering
- Added role-based access rules so only Super Admin can edit guide content in wp-admin
- Added frontend access control allowing only Super Admin, Administrator, and Editor to view guides
- Added dedicated frontend stylesheet with a clean layout and no shadows

### 1.3.0

- Added a new admin submenu page `Find Guides` under `User Guide`
- Added keyword search for published `stug_guide` entries using title and main content
- Added optional `stug_category` filtering for narrowing search results
- Added a clean admin results table showing title, preview, categories, and edit action
- Added minimal admin styling for the search page UI

### 1.2.0

- Added native WordPress meta boxes for structured guide fields on `stug_guide` entries
- Split guide editing into grouped meta boxes for Overview, Usage, Support, Meta, and Internal Notes
- Added nonce verification and sanitized save handling for all structured guide fields
- Added admin styling for the new guide meta box UI

### 1.1.1

- Added activation-safe seeding for a `Sognos Hero Slider` guide entry
- Added duplicate prevention using `get_page_by_title()` before inserting seeded guide content
- Added automatic creation and assignment of the `Custom Plugins` guide category when required
- Added standardized guide content sections for Overview, How to Use, Key Features, Important Notes, Troubleshooting, and Version

### 1.1.0

- Refactored the plugin into a lean OOP structure with dedicated bootstrap, admin page, and post type classes
- Added the `stug_guide` custom post type with support for title, editor, and revisions
- Added the hierarchical `stug_category` taxonomy for organizing guide entries
- Integrated guide entries under the existing top-level `User Guide` admin menu
- Added a dedicated admin stylesheet for the welcome screen and future admin UI foundation

### 1.0.0

- Initial release
- Added secure plugin bootstrap for admin-only execution
- Added a top-level WordPress admin menu labeled `User Guide` with a gear icon
- Added a welcome screen titled `Sognos Theme User Guide`
- Added a short onboarding intro and placeholder sections for future documentation areas
