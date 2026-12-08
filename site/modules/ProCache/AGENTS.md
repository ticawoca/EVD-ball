# Agent Notes: ProCache

## What this is

ProCache is a commercially licensed ProcessWire module for static page caching and front-end optimization (CSS/JS minify, CDN, SCSS/LESS compile, asset busters, etc.).

**Do not redistribute.** This module is licensed per site. See `README.md` for terms.

## Where to start

- **Public API reference:** `API.md` is the canonical reference for the `$procache` API variable and related helper classes.
- **Human docs:** `README.md` covers installation, configuration, troubleshooting, and usage.
- **Core module:** `ProCache.module`
- **Helper classes:** `ProCacheBuster.php`, `ProCacheStatic.php`, `ProCacheStaticClear.php`, `ProCacheStaticEntry.php`, `ProCacheCDN.php`, `ProCacheMinify.php`, `ProCacheMinifyHTML.php`, `ProCacheFileMerger.php`, `ProCacheFiles.php`, `ProCacheTweaks.php`, `ProCacheHtaccess.php`, `ProCacheTests.php`, `ProCacheHooker.php`, `ProCacheStaticBehaviors.php`, `ProCacheCompiler*.php`.

## Conventions

- Code lives in the `ProcessWire` namespace.
- ProcessWire coding style: tabs for indentation, not spaces.
- Database access: `$this->wire()->database` (property), not `$this->wire()->database()` (method).
- Hookable methods use the `___methodName()` triple-underscore convention.
- NullPage instances: use `$pages->newNullPage()`, never `new NullPage()` directly.
- Prefer strict comparisons (`=== null`) and `array_key_exists()` over `isset()` where null is valid.

## Leave these alone

The following directories contain third-party libraries. Do not modify them unless updating the library itself:

- `less-leafo-0.5.0/`
- `less-wikimedia-3.0.0/`
- `less-wikimedia-5.4.0/`
- `scss-leafo-1.11.0/`
- `scss-leafo-1.12.1/`
- `scss-leafo-2.0.1/`
- `minify-latest/`
- `minify/`
- `path-converter/`

## Testing

ProCache includes a `ProCache.test.php` file for ProcessWire's WireTests module. Run it from the ProcessWire root:

```bash
php index.php test ProCache
```

ProCache also includes internal testing utilities accessible via `$procache->tests`. Manual verification is typically done via the ProCache admin and front-end cache inspection.

## CLI commands

ProCache provides CLI commands via `php index.php procache ...` for inspection and manual cache management:

| Command | Purpose |
|---------|---------|
| `cache-status [on\|off]` | Get cache status as JSON; optionally enable or disable caching |
| `cache-prime <page>` | Generate the cache file for a page |
| `cache-entries <page>` | List cache database rows for a page (JSON) |
| `cache-path [page]` | Get cache path, optionally for a specific page |
| `cache-file <page>` | Get primary cache file for a page |
| `cache-files <page>` | Get all cache files for a page (JSON) |
| `cache-total` | Total number of cached files |
| `cache-allow <page>` | Check if caching is allowed for a page |
| `cache-clear <page>` | Clear cache for a page and return files cleared (JSON) |
| `cache-reset` | Clear entire cache |
| `cache-maint` | Run cache maintenance now and return cleared files (JSON) |
| `cache-times` | Get all cache times (JSON) |
| `cache-behaviors` | Get all cache behaviors (JSON) |
| `cdn-allow [page]` | Check if CDN is allowed, optionally for a page |
| `cdn-url <url>` | Convert a local asset URL to a CDN URL |
| `htaccess-check` | Check whether `.htaccess` needs ProCache rule updates |
| `buster-url <url\|file>` | Get a cache-busted URL for an asset |
| `minify-html` | Minify HTML from stdin |
| `minify-css` | Minify CSS from stdin |
| `minify-js` | Minify JavaScript from stdin |

`<page>` can be a page ID or path.

## Common gotchas

- The static cache is bypassed entirely via `.htaccess`; PHP-side code runs only on cache miss or when caching is disabled.
- Cache files live in `/site/assets/ProCache-{hash}/`.
- Merged/minified assets live in `/site/assets/pwpc/`.
- The `pages_procache` database table tracks cache entries; the filesystem is authoritative.
