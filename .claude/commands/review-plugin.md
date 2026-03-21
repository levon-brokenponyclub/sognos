# /review-plugin

Run this after ANY change to a custom plugin.

## Required for every plugin change — no exceptions

### sognos-hero-slider

- [ ] Version bumped in `plugins/sognos-hero-slider/sognos-hero-slider.php` header
- [ ] `plugins/sognos-hero-slider/README.md` updated:
  - How to Use section reflects current behaviour
  - Change Log entry added with version + summary
- [ ] If end-user-facing: User Guide entry updated in Sognos Theme User Guide

### sognos-theme-user-guide

- [ ] Version bumped in `plugins/sognos-theme-user-guide/sognos-theme-user-guide.php` header
- [ ] `plugins/sognos-theme-user-guide/README.md` updated:
  - How to Use section reflects current behaviour
  - Change Log entry added with version + summary
- [ ] User Guide entry updated (this IS the guide plugin — update in-plugin seeded content)

## User Guide entry structure (MANDATORY format)

Every guide entry must contain:

1. Overview
2. How to Use
3. Key Features
4. Important Notes
5. Troubleshooting
6. Version

## Cross-plugin boundary check

- [ ] No `require` or `include` referencing another plugin
- [ ] No theme enqueue logic added to a plugin
- [ ] No plugin logic added to the theme

## Documentation drift check

Read the current README and the actual code. Do they match?

- [ ] README describes what the code actually does right now
- [ ] No deprecated features still documented as active
- [ ] No features in code that are undocumented
