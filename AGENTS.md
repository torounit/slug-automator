# AGENTS.md

## Commands

### PHP

```bash
composer install          # Install dependencies
composer lint             # Run PHPCS (uses phpcs.xml.dist)
composer lint:fix         # Auto-fix with PHPCBF
pnpm run test:php         # Run PHPUnit tests on wp-env
```

The AI tests (`@group ai`) are skipped unless an AI provider API key is available. To run only them locally, start the test environment with `pnpm run test:php:setup`, then pipe an Anthropic API key to `pnpm run test:php:ai`. The key is read from standard input and exported as `ANTHROPIC_API_KEY` for the PHPUnit process only, so it is not written to any file or passed as a command-line argument:

```bash
op read "op://<vault>/<item>/credential" | pnpm run test:php:ai
```

Any command that prints the key works in place of `op read` (1Password CLI). Do not put the key in `.wp-env.test.override.json`: wp-env writes `config` values to `wp-config.php` in plain text.

### JavaScript / TypeScript

```bash
pnpm install        # Install dependencies
pnpm run build      # Production build → build/
pnpm start          # Development watch mode
pnpm run format     # Format JS/TS/CSS/JSON files
pnpm run lint:js    # ESLint
pnpm run lint:style # Stylelint
```

## Coding Standards

Follows WordPress Coding Standards (see `phpcs.xml.dist`). Namespaces and class names use underscore-separated capitalized words (e.g. `Slug_Automator\Slug_Automator`), not PascalCase.
