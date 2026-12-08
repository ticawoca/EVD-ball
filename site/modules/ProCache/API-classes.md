# ProCache Helper Classes

Helper classes used by [[ProCache]] internally, and accessible for hooks, programmatic
cache management, and advanced use cases. Obtain instances via the corresponding
`$procache->get*()` methods or properties (e.g. `$procache->static`, `$procache->cdn`).

See [API.md](API.md) for the main `$procache` API variable reference.
See [API-buster.md](API-buster.md) for the `$buster` API variable reference.

---

# ProCacheFileMerger

Merges and minifies CSS, SCSS, LESS, and JS files into optimized single files.
Supports SCSS/LESS compilation, CDN URL rewriting, and SRI hashing.

Obtain a new instance via `$procache->getFileMerger()` (each call returns a fresh instance).

```php
$merger = $procache->getFileMerger();
$url = $merger->merge(['/site/templates/css/a.css', '/site/templates/css/b.css'], true)->url();
```

---

## Methods

#### `merge($files, $minify = false, $sri = false)`

Merge an array (or CSV string) of files into a single cached file. Returns `$this` for chaining.

```php
$merger->merge($files, true);          // merge + minify
$merger->merge($files, false);         // merge only
$merger->merge($files, true, true);    // merge + minify + compute SRI hash
echo $merger->url();                   // get resulting URL
echo $merger->path();                  // get resulting disk path
```

#### `url()` / `path()`

Get the URL or disk path of the most recently merged file.

#### `setExtension($ext)`

Force the output extension (auto-detected from files by default).

```php
$merger->setExtension('css')->merge($files, true);
```

#### `setDestination($path)`

Set the output directory for merged files (must exist and be writable).

#### `setExpiration($seconds)`

Set merged file lifetime. Files older than this are removed on next merge.

#### `mergeCSSFilesInMarkup($html, $minify = true)`

Find all `<link rel="stylesheet">` tags in `$html`, group them, and replace each group
with a single merged file reference. Returns updated HTML.

```php
$html = $merger->mergeCSSFilesInMarkup($html, true);
```

Add `?NoMinify` to any `<link>` href to exclude that file from merging.

#### `mergeJSFilesInMarkup($html, $head = true, $minify = true)`

Find all `<script src="...">` tags in `$html`, group them, and replace each group
with a single merged file reference.

```php
$html = $merger->mergeJSFilesInMarkup($html, true, true);  // head scripts
$html = $merger->mergeJSFilesInMarkup($html, false, true); // body scripts
```

Add `?NoMinify` to any `<script src>` to exclude that file from merging.

#### `compileSCSS($file, $options = [])`

Compile an SCSS file to CSS string, with CDN URL rewriting applied.

```php
$css = $merger->compileSCSS('/site/templates/css/styles.scss');
```

#### `compileLESS($file, $options = [])`

Compile a LESS file to CSS string.

#### `minifyInlineJS(&$out)`

Minify all inline `<script>` blocks in the given HTML string. Add `NoMinify` comment
to a `<script>` block to exclude it.

#### `minifyInlineCSS(&$out)`

Minify all `<style>` blocks in the given HTML string. Add `/* NoMinify */` to exclude.

#### `getFiles($ext = '', $sort = false)`

Get all files in the merged file cache. Returns array of `[ basename => path ]`.

```php
$allFiles = $merger->getFiles();
$cssFiles = $merger->getFiles('css');
$jsFiles  = $merger->getFiles('js');
$sorted   = $merger->getFiles('css', true); // newest first
```

#### `clean($ext = '', $expiredSeconds = 0)`

Remove expired files from the merged file cache (keeps newest version).
Returns count of removed files.

#### `clear($ext = '')`

Remove all files from the merged file cache.

#### `getHashSRI()`

Returns the SRI hash string (`sha256-...`) after a `merge(..., true, true)` call.

```php
$merger->merge($files, true, true);
$sri = $merger->getHashSRI(); // e.g. "sha256-abc123..."
```

---

# ProCacheStatic

Manages static cache files and database entries. Handles writing, path generation,
file lookup, clearing, and maintenance.

Accessible via `$procache->static` or `$procache->getStatic()`.

```php
$static = $procache->static;
```

---

## Methods

#### `getCachePath($page = null, $options = [])`  *(hookable)*

Returns the filesystem path to the cache directory, optionally for a specific page.
See `ProCache::getCachePath()` which delegates to this method.

#### `getCachePathRoot()`  *(hookable)*

Returns the root cache path (`/site/assets/ProCache-xxx/`). Hook this to redirect the
cache to a different filesystem location.

#### `hasCacheFile(Page $page, $options = [])`

See `ProCache::hasCacheFile()`.

#### `pageInfo(Page $page)`

See `ProCache::pageInfo()`.

#### `numCachedPages()`

Returns the total count of cached URLs from the database.

#### `findCacheEntries($options = [])`

Query the cache database and return matching [[ProCacheStaticEntry]] objects.

```php
// All entries for a page
$entries = $static->findCacheEntries(['page' => $page]);

// Entries with URL segments
$entries = $static->findCacheEntries(['urlSegments' => true]);

// Entries matching a path pattern
$entries = $static->findCacheEntries(['path' => '/products/*']);

// Entries for non-default languages
$entries = $static->findCacheEntries(['language' => true]);

// Only paginations (page number 2+)
$entries = $static->findCacheEntries(['pageNum' => true]);
```

**Options:**

| Option           | Type                       | Description                                                             |
|------------------|----------------------------|-------------------------------------------------------------------------|
| `page`           | `Page\|null`               | Limit to this page                                                      |
| `path`           | `string`                   | Exact path or wildcard (e.g. `'/products/*'`, `'*-sale/'`)              |
| `urlSegmentStr`  | `string`                   | Match exact URL segment string (wildcards/regex supported)              |
| `urlSegments`    | `array\|bool`              | `true`=only URL segments; `false`=exclude; array=has any of these       |
| `pageNum`        | `int\|bool`                | `true`=only paginated; `false`=exclude paginated; int=specific pageNum  |
| `language`       | `Language\|int\|string\|bool` | `true`=non-default only; `false`=default only; or specific language  |
| `hasParent`      | `Page\|int`                | Entries whose page has this as an ancestor (only effective for IDs > 99) |

#### `newEntry($data = [])`

Create a new [[ProCacheStaticEntry]] object (not persisted until `renderCache()` runs).

#### `getCacheTime($template = null)`

See `ProCache::getCacheTime()`.

#### `cacheIndexBasename($hostname = '', $https = null, $ext = 'html')`

Returns the filename for a cache index file given the hostname, scheme, and extension.

```php
$name = $static->cacheIndexBasename();          // "index.html"
$name = $static->cacheIndexBasename('', true);  // "https.html"
$name = $static->cacheIndexBasename('example.com', false, 'xml'); // "index-example_com.xml"
```

#### `cacheIndexBasenames($ext = 'html', $getVerbose = false)`

Returns all possible cache index filenames for the current configuration
(all host/scheme combinations).

#### `getContentTypeExt($item)`

Returns the file extension corresponding to a template's content type.

```php
$ext = $static->getContentTypeExt($page->template); // e.g. 'html', 'xml', 'json'
```

#### `allowCacheForPage(Page $page)`

Called internally by `ProCache::allowCacheForPage()`. See that method.

#### `executeCacheClearBehaviors(Page $page)`

Execute all configured cache-clear behaviors for the given page (called on page save).
Returns array of `[ behaviorName => count ]`. If `CACHE_CLEAR_SITE` is present, clears
the entire cache and returns immediately without executing any other behaviors.

#### `getCacheClearBehaviors($options = [])`

See `ProCache::getCacheClearBehaviors()`.

#### `clear()`

Returns the [[ProCacheStaticClear]] instance (for access to its clearing methods).

---

# ProCacheStaticClear

Handles clearing of static cache files and database rows.

Accessible via `$procache->static->clear()`.

```php
$clear = $procache->static->clear();
```

---

## Methods

#### `clearPage(Page $page, $options = [])`

Clear cache for a specific page. See `ProCache::clearPage()` for full documentation.

#### `clearPages(PageArray $items, $options = [])`

Clear cache for multiple pages. Unlike `ProCache::clearPages()` (which defaults to
returning an array of files), this method defaults `getFiles` to `false` and returns
a count. Pass `['getFiles' => true]` to get the file array instead.

#### `clearAll()`

Clear the entire cache. See `ProCache::clearAll()`.

#### `clearBranch(Page $page)`

Clear the page and its entire subtree from the cache. Returns count of items cleared.

```php
$qty = $clear->clearBranch($page);
```

#### `clearPath($path, $options = [])`

Clear by path or wildcard path, regardless of page.

```php
$qty = $clear->clearPath('/products/shoes/');
$qty = $clear->clearPath('/products/*');
$qty = $clear->clearPath('*-sale/');
```

#### `cacheMaintenance($options = [])`

Expire cache files that have exceeded their cache time. See `ProCache::cacheMaintenance()`.

---

## Hookable methods

| Hook                                              | When                                     | Arguments             |
|---------------------------------------------------|------------------------------------------|-----------------------|
| `ProCacheStaticClear::allowClearCacheEntry(...)`  | Before clearing each individual entry    | `$page`, `$entry`     |
| `ProCacheStaticClear::clearPageReady(...)`        | Before starting to clear a page          | `$page`, `$options`   |
| `ProCacheStaticClear::clearedPage(...)`           | After clearing a page (options include cleared files) | `$page`, `$options` |

```php
// Prevent clearing entries with a specific URL segment
$wire->addHookAfter('ProCacheStaticClear::allowClearCacheEntry', function(HookEvent $event) {
    /** @var ProCacheStaticEntry $entry */
    $entry = $event->arguments(1);
    if(in_array('preview', $entry->urlSegments)) {
        $event->return = false; // don't clear preview URLs
    }
});
```

---

# ProCacheStaticEntry

Represents a single URL entry in the ProCache static cache database.
Returned by `ProCacheStatic::findCacheEntries()`.

```php
$entries = $procache->static->findCacheEntries(['page' => $page]);
foreach($entries as $entry) {
    echo $entry->path;
    echo $entry->urlSegmentStr;
    echo $entry->pageNum;
    echo implode(',', $entry->cacheFiles);
}
```

---

## Properties

| Property         | Type                 | Description                                           |
|------------------|----------------------|-------------------------------------------------------|
| `$path`          | `string`             | URL path for this entry (e.g. `/products/widget/`)    |
| `$pages_id`      | `int`                | ID of the Page this entry belongs to                  |
| `$parent_id`     | `int`                | ID of the Page's parent                               |
| `$templates_id`  | `int`                | ID of the Page's template                             |
| `$created`       | `int`                | Unix timestamp when the cache entry was created       |
| `$urlSegments`   | `array`              | URL segments as array (e.g. `['photos', 'landscape']`)|
| `$urlSegmentStr` | `string`             | URL segments as string (e.g. `'photos/landscape'`)    |
| `$pageNum`       | `int`                | Pagination number (0=none/root, 2+=paginated)         |
| `$language_id`   | `int`                | Language ID (0 = default language)                    |
| `$parent_ids`    | `array`              | Ancestor page IDs for this entry (excludes system pages with id < 100) |
| `$flags`         | `int`                | Bitfield of `ProCacheStatic::flags*` constants        |
| `$cachePath`     | `string` *(read-only)*| Full disk path to this entry's cache directory       |
| `$cacheFiles`    | `array` *(read-only)*| Full disk paths of existing cache index files         |
| `$page`          | `Page\|NullPage`     | Page object for this entry                            |
| `$parent`        | `Page\|NullPage`     | Parent Page object for this entry                     |
| `$template`      | `Template\|null`     | Template object for this entry                        |
| `$language`      | `Language\|null`     | Language object for this entry                        |

Aliases: `$id` → `$pages_id`, `$pageID` → `$pages_id`, `$parentID` → `$parent_id`,
`$templateID` → `$templates_id`, `$languageID` → `$language_id`.

---

# ProCacheCDN

Manages CDN URL rewriting for HTML and CSS output. Replaces configured local paths
with CDN hostnames in asset URLs.

Accessible via `$procache->cdn` or `$procache->getCDN()`.

---

## Methods

#### `allowCDN($page = null)`

Returns `true` if CDN is enabled and active for the given page/request.
Pass a boolean to force CDN on (`true`) or off (`false`) for the current request.

```php
$procache->cdn->allowCDN(true);  // force CDN on for this request
$procache->cdn->allowCDN(false); // force CDN off for this request
```

#### `url($url, $requireExt = false)`

Convert a local URL to a CDN URL. Returns the original URL unchanged if it doesn't
match any configured CDN path.

```php
$cdnUrl = $procache->cdn->url('/site/assets/files/123/photo.jpg');
```

#### `populateCDN(&$out, $type = 'html')`

Replace all matching local URLs with CDN URLs in a content string.
Returns `true` if any replacements were made.

#### `pathsToHosts($https = null)`

Returns array of `[ '/local/path/' => '//cdn.host.com/' ]` mappings,
sorted longest-path-first for correct matching. Pass `true` to exclude `http://`-prefixed
hosts (protocol-relative `//…` and `https://` hosts are always included).

#### `attrs($attrs = [], $replace = false)`

Get or add runtime CDN HTML attributes (in addition to the configured defaults).

```php
$procache->cdn->attrs(['data-src', 'data-background']);
```

#### `exts($exts = [], $replace = false)`

Get or add runtime CDN file extensions.

```php
$procache->cdn->exts(['mp4', 'webm']);
```

---

# ProCacheMinify

Handles HTML minification and CSS/JS merge+minify pipeline for rendered page output.

Accessible via `$procache->minify` or `$procache->getMinify()`.

---

## Methods

#### `renderMerge(Page $page, &$out)`

Merge and minify `<link>` and `<script>` tags in the rendered output according to the
options set in ProCache admin (jsHead, jsBody, cssHead toggles). Called automatically
during page render. Returns `true` if any changes were made.

#### `renderMinify(Page $page, &$out, $allowCache)`

Minify the HTML of rendered output according to the minify options configured in
ProCache admin. Called automatically during page render. Returns `true` if minification
was applied.

#### `minifyHtml(&$out, $options = [], $debug = false)`

Minify HTML directly. See `ProCache::minifyHtml()`.

#### `getHtmlMinifier($options = [])`

Returns a configured [[ProCacheMinifyHTML]] instance ready to call `minify($html)` on.

```php
$minifier = $procache->minify->getHtmlMinifier();
$html = $minifier->minify($html);
```

---

# ProCacheFiles

File I/O utilities used internally by ProCache. Wraps ProcessWire's `WireFiles`
with a few ProCache-specific additions.

Accessible via `$procache->files` or `$procache->getFiles()`.

---

## Methods

| Method                         | Description                                                             |
|--------------------------------|-------------------------------------------------------------------------|
| `mkdir($path, $recursive)`     | Create a directory                                                      |
| `rmdir($path, $recursive)`     | Remove a directory recursively                                          |
| `rmdir2($path, $recursive)`    | Two-step rmdir: rename first to prevent mid-delete reads               |
| `rename($oldName, $newName)`   | Rename a file or directory                                              |
| `unlink($filename)`            | Remove a file                                                           |
| `filePutContents($file, $data)`| Write to a file with `LOCK_EX`                                          |
| `tmpDirCleanup()`              | Remove leftover `ProCache-tmp*` dirs in `/site/assets/`                 |

---

# ProCacheTweaks

Applies output tweaks to rendered HTML: canonical link tags, `<body>` class injection,
and debug output. Called automatically during page render.

Accessible via `$procache->tweaks` or `$procache->getTweaks()`.

---

## Methods

#### `renderOutputTweaksEarly(Page $page, &$html)`

Applies tweaks that must run before other output manipulation (currently: canonical
link tag injection). Returns count of tweaks applied.

#### `renderOutputTweaks(Page $page, &$html)`

Applies tweaks that run after other manipulation: ProCache debug HTML comment,
ProCache debug body paragraph, and JavaScript console errors/logs for superusers.
Returns count of tweaks applied.

#### `renderOutputTweaksCacheOnly(&$html)`

Applies tweaks that only affect the cached version of the file (currently: class
injection via `$procache->bodyClass`). Injects into the `<body>` tag if present,
otherwise falls back to the `<html>` tag. Called internally before cache write.
Returns count of tweaks applied.

---

# ProCacheHtaccess

Reads, validates, and updates the ProcessWire `.htaccess` file with ProCache's static
cache delivery rules.

Accessible via `$procache->htaccess` or `$procache->getHtaccess()`.

---

## Methods

#### `checkHtaccessFile()`

Check whether the live `.htaccess` file needs ProCache rule updates. Returns a blank
string if no update is needed, or a string of rules that need to be added if an update
is required. Also writes an example file at `.htaccess-procache` when updates are needed.

```php
$needed = $procache->htaccess->checkHtaccessFile();
if($needed) {
    echo "Please add these rules to your .htaccess:\n$needed";
}
```

#### `getLiveHtaccessFile($getUrl = false)`

Returns the disk path (or URL) of the live `.htaccess` file.

#### `getLiveHtaccessContents()`

Returns the contents of the live `.htaccess` file.

#### `getLiveHtaccessVersion()`

Returns the ProCache version string found in the live `.htaccess` file, or blank if none.

#### `getRequiredHtaccessVersion()`

Returns the ProCache version string that the current installation requires.

#### `getExampleHtaccessFile($getUrl = false)`

Returns the path (or URL) of the example `.htaccess-procache` file that ProCache
generates when updates are needed.

---

# ProCacheTests

Cache performance testing utilities. Measures the time difference between a non-cached
and a statically cached page request.

Accessible via `$procache->tests` or `$procache->getTests()`.

---

## Methods

#### `urlCacheTest($url, $testNum = 1)`

Test a URL for cached vs. non-cached performance. Returns a verbose associative array
with timing data for `normal`, `primed`, and `cached` requests.

```php
$result = $procache->tests->urlCacheTest('https://example.com/products/');
if($result['success']) {
    echo "Cache saves " . round($result['timeSavedPct']) . "%";
    echo " (" . $result['timeSaved'] . "s per request)";
}
```

Return array keys: `success`, `message`, `normal`, `primed`, `cached`,
`timeSaved`, `timeSavedPct`, `when`.

Each of `normal`, `primed`, `cached` contains: `url`, `success`, `message`,
`qty`, `code`, `head`, `content`, `timer`, `size`, `type`.

#### `urlCacheTestQty($url, $qty)`

Run `urlCacheTest()` multiple times and return averaged results.

```php
$result = $procache->tests->urlCacheTestQty('https://example.com/', 5);
echo "Average: " . round($result['timeSavedPct']) . "% faster when cached";
```

---

## Notes

- ProCache requires ProcessWire 3.0.200 or newer.
- `$procache` is the API variable; it is also accessible via `procache()` (namespaced)
  or `procache()` (global namespace) helper functions.
- `$buster` is a separate API variable pointing to the [[ProCacheBuster]] instance.
- Static cache files are stored in `/site/assets/ProCache-{hash}/` where `{hash}` is
  derived from the license key.
- Merged/minified CSS and JS files are stored in `/site/assets/pwpc/`.
- The `pages_procache` database table tracks cache entries; it is advisory only —
  the filesystem is authoritative.
- ProCache's static file delivery bypasses PHP entirely via `.htaccess` rewrite rules;
  the PHP-side code runs only on a cache miss or when caching is disabled.
- See [[ProCacheCompiler]] (abstract), `ProCacheCompilerSCSS`, `ProCacheCompilerLeafoLESS`,
  and `ProCacheCompilerWikimediaLESS` for SCSS/LESS compiler details.

**Source files:** `ProCache.module`, `ProCacheBuster.php`, `ProCacheFileMerger.php`,
`ProCacheStatic.php`, `ProCacheStaticClear.php`, `ProCacheStaticEntry.php`,
`ProCacheCDN.php`, `ProCacheMinify.php`, `ProCacheMinifyHTML.php`,
`ProCacheFiles.php`, `ProCacheTweaks.php`, `ProCacheHtaccess.php`, `ProCacheTests.php`
