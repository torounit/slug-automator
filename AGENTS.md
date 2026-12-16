# AGENTS.md

## Commands

### PHP

```bash
composer install          # Install dependencies
composer lint             # Run PHPCS (uses phpcs.xml.dist)
composer lint:fix         # Auto-fix with PHPCBF
pnpm run test:php         # Run PHPUnit tests on wp-env
```

The AI tests (`@group ai`) are skipped unless an AI provider API key is configured. To run them locally, create `.wp-env.test.override.json` (ignored by git), restart the test environment, and run `pnpm run test:php:base --group ai` to run only them:

```json
{
	"config": {
		"ANTHROPIC_API_KEY": "sk-ant-..."
	}
}
```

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
