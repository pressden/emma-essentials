# Emma Essentials

Companion plugin for the [Emma](https://github.com/pressden/emma) theme: site behavior that doesn't belong in a theme, so it keeps working whichever theme is active.

## What it does

- **Emoji**: removes the emoji detection script and styles WordPress adds to every page.
- **Search**: when Yoast SEO is active, keeps posts marked noindex out of site search.

## Requirements

WordPress 7.2 or later, PHP 8.4 or later.

## Development

```sh
composer install
composer lint       # WordPress coding standards + PHPCompatibility
composer lint:fix
```

## License

GPLv2 or later. See [LICENSE](LICENSE).
