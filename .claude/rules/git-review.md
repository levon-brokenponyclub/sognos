# Rules — Git

Applies to: all files in this repo

## Never commit without explicit instruction

Ask the user before staging or committing anything.

## Never commit these files

- `wp-config.php`
- `debug.log`
- `wp-content/uploads/**`
- `wp-content/plugins/elementor/**`
- `wp-content/plugins/elementor-pro/**`
- `wp-content/plugins/advanced-custom-fields/**`
- `wp-content/plugins/advanced-custom-fields-pro/**`
- `wp-content/plugins/image-optimization/**`

## Commit message format

```
type: short description
```

Types: `feat` / `fix` / `refactor` / `docs` / `chore`

## Never

- Force push
- Amend published commits
- Skip the `/pre-commit` checklist
