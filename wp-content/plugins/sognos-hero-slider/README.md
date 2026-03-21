# Sognos Hero Slider

## Overview

**Author**: Broken Pony Club
**Website**: https://www.brokenpony.club
**Version**: 1.4.6

Sognos Hero Slider is a custom WordPress plugin built for Elementor and the Sognos site. It provides a reusable hero slider widget with editable slides, theme-aware styling, GSAP-powered content transitions, animated SVG line waves, per-slide background overlay image blending, per-slide navigation color controls, global outer-column alignment controls, reliable Elementor editor slide preview syncing, and resilient per-slide CSS variable hydration.

---

## How to Use

1. Place the plugin in `wp-content/plugins/sognos-hero-slider`.
2. Activate `Sognos Hero Slider` from the WordPress Plugins screen.
3. Open a page in Elementor.
4. Search for `Sognos Hero Slider` in the Elementor widget panel.
5. Drag the widget onto the page.
6. Add or edit slides in the repeater controls.
7. For each slide, optionally configure background overlay image, opacity, position, size, repeat, and blend mode.
8. Set per-slide dot colors, wave visibility, and content styling from the repeater sections.
9. Use the global layout controls to set container spacing, outer column alignment, and outer column justification for the two slide columns.
10. Configure autoplay, navigation, wave settings, typography, and global animation options from the widget settings.
11. In Elementor editor, selecting a repeater slide now syncs the live preview to that slide, including per-slide gradient and button color variables.

## Change Log

### 1.4.6

- Fixed Elementor editor slide sync — preview now correctly shows the active repeater slide when editing slides 2 and up
- Fixed root cause: panel DOM lives in `window.parent.document` (Elementor runs the preview in an iframe), not `document`; all panel queries now target the correct document
- Replaced non-existent Elementor class selectors with correct multi-selector detection using `aria-expanded`, `elementor-active`, and `elementor-open`
- Added `getPanelDocument()` helper with cross-origin guard for safe parent frame access
- Added 60ms debounce to `handleEditorInteraction` to prevent MutationObserver from firing redundant sync calls
- Added same-index guard so `forceGoTo` is not called when the preview is already showing the correct slide
- Scoped MutationObserver `attributeFilter` to `class` and `aria-expanded` only — reduces noise from unrelated DOM mutations
- Fixed `getElementorRepeaterActiveIndex` in bootstrap to use parent document and correct selectors
- Cleaned up `destroy` to remove listener from parent document and clear debounce timer

### 1.4.5

- Fixed Elementor editor initialization so the preview moves to the active repeater slide instead of always defaulting to slide 1
- Added per-slide CSS variable hydration during initialization so all slides have complete color variables before first interaction
- Added transition-time variable hydration before theme application so slide-specific colors stay correct when switching slides
- Added a post-init safety hydration pass to backfill missing slide variables without affecting GSAP transition flow

### 1.4.4

- Added Elementor editor slide-sync so the live preview follows the active repeater row (editing Slide 2 now shows Slide 2)
- Removed legacy root color variable synchronization from JavaScript
- Removed legacy root color variable fallbacks from CSS to simplify color flow to global and per-slide variables only

### 1.4.3

- Added Global Background Gradient controls in Style > Colors
- Changed global color controls to populate fallback CSS variables instead of directly overriding slide elements
- Updated slider CSS so per-slide background, text, and button settings take precedence over global controls in both frontend and Elementor preview

### 1.4.2

- Fixed Elementor control-name collisions that caused per-slide color settings to fall back to defaults in render output
- Renamed conflicting widget-level style controls so repeater slide background, text, and button colors persist correctly in editor and frontend

### 1.4.1

- Removed runtime theme-mode dependency so all visual styling is driven by per-slide settings
- Added legacy markup normalization to strip old theme classes and data attributes at slider init
- Added compatibility mapping so legacy root variables fall back to active slide values during transitions
- Increased per-slide text and button color precedence to prevent theme or editor stylesheet overrides
- Bumped plugin asset version for cache-busting in frontend and Elementor editor

### 1.4.0

- Removed vertical centering from the content column so slide copy starts at the top without extra empty space
- Updated the two slide columns to behave as equal-height columns by default
- Added global outer-column alignment controls for `align-items` and `justify-items` on the slider grid
- Updated README description, usage guidance, and plugin version to match the current layout controls

### 1.3.0

- Added per-slide overlay blend mode control for background image overlays
- Added per-slide inactive and active dot color controls
- Repositioned slider navigation to anchor at the bottom of the content column and align against the image column baseline on desktop
- Updated README description, usage guidance, and plugin version to match the current widget feature set

### 1.2.0

- Moved slider dots and arrows into each slide content area so navigation sits in normal content flow under the button
- Updated frontend slider logic to support per-slide navigation containers across multiple slides
- Added per-slide wave visibility toggle
- Added per-slide background image overlay support with controls for opacity, position, size, and repeat
- Added animated wave visibility switching per active slide
- Updated documentation and plugin version to reflect the new per-slide presentation controls

### 1.1.0

- Fixed Elementor widget load order to prevent `Widget_Base` fatal errors in wp-admin
- Added widget editor typography controls for title, subtitle, body copy, and button
- Added widget editor color controls for title, subtitle, body copy, and button
- Added per-slide repeater controls for title, subtitle, and body copy colors
- Added clearer repeater control sections for text colors, button colors, and panel or overlay colors
- Added per-slide content panel background and slide overlay background controls
- Added global layout and spacing controls for container width, padding, column gap, content width, content panel spacing, element spacing, and button width
- Updated scoped CSS to rely on Elementor controls and per-slide CSS variables instead of hardcoded typography values
- Updated documentation to reflect current plugin capabilities

### 1.0.0

- Initial release
- Added native Elementor widget registration
- Added repeater-based slide controls
- Added scoped frontend CSS and JS
- Added GSAP-powered slide transitions and animated SVG line waves
