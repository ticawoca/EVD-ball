# ProCache / $procache

ProCache is ProcessWire's ultimate caching and optimization module. It delivers pages
as static HTML files via `.htaccess` rules (bypassing PHP entirely), and provides
CSS/JS merge+minify, SCSS/LESS compilation, HTML minification, CDN URL rewriting,
cache-busting asset URLs, canonical link tags, and more.

Available as the `$procache` API variable and via `procache()` helper function.

```php
/** @var ProCache $procache Get the API variable */
$procache = wire('procache'); // or just $procache in templates

// Check status
if($procache->cacheOn()) {
    echo $procache->numCachedPages() . " pages in cache";
}

// Merge/minify CSS in template files and output <link> tag
echo $procache->link(['/site/templates/css/main.css', '/site/templates/css/layout.css']);

// Merge/minify JS in template files and output <script> tag
echo $procache->script(['/site/templates/js/jquery.js', '/site/templates/js/site.js']);
```

---

## Properties

### Cache settings

| Property           | Type           | Description                                                             |
|--------------------|----------------|-------------------------------------------------------------------------|
| `$cacheOn`         | `bool\|null`   | Whether the static cache is enabled (null = not yet configured)         |
| `$cacheTime`       | `int`          | Default cache file lifetime in seconds (default=3600)                   |
| `$cacheTimeCustom` | `string`       | Per-template custom cache times as `template=seconds` lines             |
| `$cacheTemplates`  | `array`        | Template IDs where static caching is enabled                            |
| `$urlSegments`     | `int`          | Max URL segment levels to cache (default=0)                             |
| `$https`           | `int\|bool`    | Cache HTTP and HTTPS requests separately? (default=0)                   |
| `$cacheHosts`      | `array`        | Hostnames to cache separately (from `$config->httpHosts`)               |
| `$docRootPath`     | `string`       | Server document root override when `%{DOCUMENT_ROOT}` doesn't work      |
| `$noMaintenance`   | `bool`         | Set true at runtime to suppress auto-maintenance (default=false)        |

### Cache-clear behaviors

| Property            | Type     | Description                                                                         |
|---------------------|----------|-------------------------------------------------------------------------------------|
| `$cacheClear`       | `array`  | Default cache-clear behaviors — one or more `CACHE_CLEAR_*` constant values        |
| `$cacheClearOff`    | `array`  | Conditions that bypass cache clearing — one or more `CACHE_CLEAR_OFF_*` constants  |
| `$cacheClearCustom` | `string` | Per-template custom cache-clear rules (managed in ProCache admin)                   |

### Bypass / skip-cache

| Property          | Type          | Description                                                                           |
|-------------------|---------------|---------------------------------------------------------------------------------------|
| `$noCacheGetVars` | `string`      | Newline-separated GET var names that skip the cache, or `*` for any (default=`*`)    |
| `$noCacheCookies` | `string\|bool`| Cookie names that disable cache; `false` = use default session cookie names          |

### HTML minification

| Property                | Type     | Description                                                                       |
|-------------------------|----------|-----------------------------------------------------------------------------------|
| `$minifyTemplates`      | `array`  | Template IDs where HTML minify is enabled (empty = all cacheable templates)       |
| `$minifyOptions`        | `array`  | Minify feature toggles: `htmlGuest`, `htmlUsers`, `htmlCache`, `jsHead`, `jsBody`, `cssHead`, `useTemplates` |
| `$minifyHTMLOptions`    | `array`  | HTML minification options: `js`, `css`, `uncomment`, `noXHTML`, `unblank`, `untag`, `unattr`, `unbool`, `unquote`, `hrefs` |
| `$minifyIgnoreTags`     | `string` | Space-separated HTML tags excluded from minification (default=`textarea pre svg`) |
| `$minifyBlocks`         | `string` | Space-separated block-level elements for whitespace collapsing                    |
| `$minifyRemoveBlankAttr`| `string` | Space-separated attribute names removed when blank (default=`class dir for id lang style title`) |
| `$minifyMaxImportCSS`   | `int`    | Max KB allowed for CSS `url()` images encoded inline (default=5)                  |
| `$minifyVersion`        | `string` | Minifier library: `''` (default, uses legacy), `'legacy'`, or `'latest'`          |

### CDN

| Property        | Type     | Description                                                                              |
|-----------------|----------|------------------------------------------------------------------------------------------|
| `$cdnStatus`    | `int`    | CDN status: 0=off, 1=guests only, 2=logged-in only, 3=all (use `CDN_STATUS_*` constants)|
| `$cdnHosts`     | `string` | Newline-separated `/path/=cdn.host.com` mappings                                         |
| `$cdnExts`      | `string` | Space-separated file extensions served by CDN (blank = all)                              |
| `$cdnAttrs`     | `string` | Space-separated HTML attributes scanned for CDN URLs (default=`src srcset href`)         |
| `$cdnTemplates` | `array`  | Template IDs for CDN (empty = all applicable templates)                                  |

### Tweaks and buster

| Property        | Type           | Description                                                                                       |
|-----------------|----------------|---------------------------------------------------------------------------------------------------|
| `$bodyClass`    | `string`       | Class name added to `<body>` tag in cached output only                                            |
| `$canonical`    | `int\|string`  | Canonical link tag: `0`=no, `1`=current scheme, `'http'`=force HTTP, `'https'`=force HTTPS       |
| `$slashUrls`    | `int`          | Trailing slash: `1`=require, `0`=either, `-1`=disallow                                            |
| `$busterUrlType`| `string`       | Buster URL format: `'qstr'` (`?xtime`), `'qvar'` (`?v=xtime`), `'name'` (`file.xtime.ext`)       |
| `$assetExpireTime`| `int`        | CSS/JS merged file expiry in seconds (0=default/never expire)                                     |
| `$debug`        | `bool`         | Enable ProCache debug mode — appends timing comment to HTML output                                |

### SCSS/LESS compilers

| Property    | Type     | Description                                                                                 |
|-------------|----------|---------------------------------------------------------------------------------------------|
| `$scssType` | `string` | SCSS compiler: `'leafo-1.11.0'`, `'leafo-1.12.1'`, `'leafo-2.0.1'`, or blank for auto-detect by PHP version  |
| `$lessType` | `string` | LESS compiler: `'wikimedia-3.0.0'`, `'wikimedia-5.4.0'`, `'leafo'`, `'module'`, or blank   |

### Read-only helpers

| Property      | Type                  | Description                                  |
|---------------|-----------------------|----------------------------------------------|
| `$buster`     | `ProCacheBuster`      | Cache-buster instance (also `$buster` API var)|
| `$static`     | `ProCacheStatic`      | Static cache management instance             |
| `$hooker`     | `ProCacheHooker`      | ProcessWire hooks handler                    |
| `$files`      | `ProCacheFiles`       | File utilities instance                      |
| `$minify`     | `ProCacheMinify`      | HTML/CSS/JS minify instance                  |
| `$minifyHTML` | `ProCacheMinifyHTML`  | HTML minifier instance                       |
| `$cdn`        | `ProCacheCDN`         | CDN management instance                      |
| `$tweaks`     | `ProCacheTweaks`      | Output tweaks instance                       |
| `$htaccess`   | `ProCacheHtaccess`    | .htaccess manager instance                   |
| `$tests`      | `ProCacheTests`       | Testing utilities instance                   |

---

## Constants

### Cache-clear behaviors (`$cacheClear` values)

| Constant                         | Value | Description                                            |
|----------------------------------|-------|--------------------------------------------------------|
| `ProCache::CACHE_CLEAR_SELF`     | 0     | Clear the saved page itself (always assumed)           |
| `ProCache::CACHE_CLEAR_CHILDREN` | 1     | Clear the page and all its children                    |
| `ProCache::CACHE_CLEAR_PARENTS`  | 2     | Clear all parents of the page (except homepage)        |
| `ProCache::CACHE_CLEAR_HOME`     | 3     | Clear the homepage                                     |
| `ProCache::CACHE_CLEAR_SITE`     | 4     | Clear the entire site cache                            |
| `ProCache::CACHE_CLEAR_PAGES`    | 5     | Clear specific page IDs                                |
| `ProCache::CACHE_CLEAR_SELECTOR` | 6     | Clear pages matching a selector                        |
| `ProCache::CACHE_CLEAR_FAMILY`   | 7     | Clear page, parent, siblings, children, grandchildren  |
| `ProCache::CACHE_CLEAR_REFERENCES`| 8    | Clear pages that reference this page                   |
| `ProCache::CACHE_CLEAR_REFERENCING`| 11  | Clear pages that this page references                  |
| `ProCache::CACHE_CLEAR_NOSELF`   | 9     | Suppress clearing the saved page itself                |

### Cache-clear bypass conditions (`$cacheClearOff` values)

| Constant                             | Value | Description                                                  |
|--------------------------------------|-------|--------------------------------------------------------------|
| `ProCache::CACHE_CLEAR_OFF_TEMPLATE` | 1     | Skip clear when saved page uses a non-cached template        |
| `ProCache::CACHE_CLEAR_OFF_SYSTEM`   | 2     | Skip clear when saved page is a system page                  |
| `ProCache::CACHE_CLEAR_OFF_SITE`     | 3     | Skip clear when page is saved via API rather than admin      |

### CDN status constants

| Constant                    | Value | Description                           |
|-----------------------------|-------|---------------------------------------|
| `ProCache::CDN_STATUS_OFF`  | 0     | CDN disabled                          |
| `ProCache::CDN_STATUS_GUEST`| 1     | CDN for guest (non-logged-in) users   |
| `ProCache::CDN_STATUS_USERS`| 2     | CDN for logged-in users only          |
| `ProCache::CDN_STATUS_ALL`  | 3     | CDN for all visitors                  |

### Other constants

| Constant                           | Value       | Description                               |
|------------------------------------|-------------|-------------------------------------------|
| `ProCache::DB_TABLE`               | `'pages_procache'` | Database table name                |
| `ProCache::MIN_PW_VERSION`         | `'3.0.200'` | Minimum required ProcessWire version      |
| `ProCache::MAX_PAGE_NUM`           | 1000        | Max pagination number cached per page     |
| `ProCache::MAINTENANCE_SECONDS`    | 30          | Seconds between automatic maintenance runs|
| `ProCache::HTACCESS_TWEAKS_VERSION`| `'3.0'`     | Current .htaccess tweaks format version   |

---

## Methods

### Status

#### `cacheOn($set = null)`

Get or set the cache enabled/disabled state. Commits the state to module config when setting.

```php
// Get current state
$isOn = $procache->cacheOn(); // returns bool

// Enable cache
$procache->cacheOn(true);

// Disable cache
$procache->cacheOn(false);
```

#### `isPageCacheable(Page $page)`

Returns `true` if the page's template is configured for caching in ProCache.
Does not indicate whether a cache file currently exists or would be created.

```php
if($procache->isPageCacheable($page)) {
    echo "This page can be cached";
}
```

#### `allowCacheForPage(Page $page)` *(hookable)*

Returns `true` if a cache file should be written for this page in the current request.
This will always be `false` for logged-in users, requests with GET/POST vars, etc.
Hook this to add custom allow/deny logic.

```php
$wire->addHookAfter('ProCache::allowCacheForPage', function(HookEvent $event) {
    $page = $event->arguments(0);
    // Disable caching for a specific page
    if($page->id === 1234) $event->return = false;
});
```

#### `setRenderPage($page)`

Tell ProCache which page is being rendered, when it differs from `$page`. Useful when
a template swaps the rendered page mid-render.

```php
$procache->setRenderPage($differentPage);
```

#### `numCachedPages()`

Returns the total number of URLs in the static cache (from the database).

```php
echo $procache->numCachedPages();
```

#### `pageInfo(Page $page)`

Returns an associative array of `[ "path/to/index.html" => "Y-m-d H:i:s" ]` for all
cached files for the given page, an empty array if the page is cacheable but has no
files yet, or `false` if the page is not configured for caching.

```php
$info = $procache->pageInfo($page);
if($info === false) {
    echo "Not a cached page";
} elseif(empty($info)) {
    echo "Cacheable but no files yet";
} else {
    foreach($info as $path => $created) {
        echo "$path cached at $created\n";
    }
}
```

#### `getCachePath($page = null, $options = [])`

Returns the filesystem path to the cache directory, optionally for a specific page.
Creates the directory if it doesn't exist and `cacheOn` is true.

```php
// Root cache directory
$path = $procache->getCachePath();

// Directory for a specific page
$path = $procache->getCachePath($page);

// With options
$path = $procache->getCachePath($page, [
    'pageNum' => 2,             // pagination number
    'urlSegments' => ['photos'],// URL segments
    'language' => $language,    // Language object
    'create' => true,           // create if not present
]);
```

#### `hasCacheFile(Page $page, $options = [])`

Returns the cache filename string if the page has a cache file, or `false` if not.

```php
$file = $procache->hasCacheFile($page);
if($file) {
    echo "Cached at: $file";
}

// Check for a specific variation
$file = $procache->hasCacheFile($page, [
    'pageNum' => 2,
    'urlSegments' => ['photos'],
    'language' => $languages->get('de'),
    'https' => true,
    'getFile' => false, // return false or filename (default), vs. always filename
]);
```

---

### Cache clearing

#### `clearPage(Page $page, $options = [])`

Clear the cache for a specific page. By default clears all variants (all languages,
paginations, URL segments).

```php
// Clear all variants
$qty = $procache->clearPage($page);

// Clear only the root URL (no URL segments or paginations)
$qty = $procache->clearPage($page, ['urlSegments' => false, 'pageNum' => false]);

// Clear only German language variant
$qty = $procache->clearPage($page, ['language' => $languages->get('de')]);

// Clear only pagination 2+
$qty = $procache->clearPage($page, ['pageNum' => true, 'clearRoot' => false]);

// Get array of files cleared instead of count
$files = $procache->clearPage($page, ['getFiles' => true]);
```

**Options:**

| Option          | Type               | Description                                                                     |
|-----------------|--------------------|---------------------------------------------------------------------------------|
| `language`      | `Language\|string` | Clear only this language                                                        |
| `urlSegmentStr` | `string`           | Clear only entries matching this segment string (wildcards and regex supported) |
| `urlSegments`   | `array\|bool`      | Clear specific segments; `false`=none; empty array=all (default)                |
| `pageNum`       | `int\|bool`        | Specific pageNum; `true`=all >1; `false`=none; `0`=all (default)               |
| `clearRoot`     | `bool\|null`       | Clear root index file; `null`=auto (default)                                    |
| `rmdir`         | `bool`             | Remove directories instead of index files                                       |
| `getFiles`      | `bool`             | Return array of cleared paths instead of count                                  |

#### `clearPages(PageArray $items, $getFiles = true)`

Clear cache for multiple pages at once.

```php
$items = $pages->find('template=product');
$count = $procache->clearPages($items, false); // returns int
$files = $procache->clearPages($items, true);  // returns array
```

#### `clearAll()` *(hookable)*

Clear the entire static cache. Returns the number of items cleared.

```php
$qty = $procache->clearAll();
```

#### `cacheMaintenance($options = [])`

Expire and remove cache files that have exceeded their configured lifetime.
Runs automatically every 30 seconds; call manually for CRON-based maintenance.

```php
// Default: removes expired files, returns count
$qty = $procache->cacheMaintenance();

// Test mode (no actual deletions)
$files = $procache->cacheMaintenance(['testMode' => true, 'getFiles' => true]);

// Custom cache times override for this run
$qty = $procache->cacheMaintenance(['cacheTimes' => ['basic-page' => 1800]]);
```

#### `tmpDirCleanup()`

Remove any leftover `ProCache-tmp*` directories in `/site/assets/`. Intended for
CRON on large sites where full cache clears can time out.

```php
$qty = $procache->tmpDirCleanup();
```

#### `getCacheTime($template = null)`

Get cache lifetime in seconds for a template, all templates, or as a formatted string.

```php
// Cache time for one template
$seconds = $procache->getCacheTime('basic-page');
$seconds = $procache->getCacheTime($template); // Template object

// Array of all template cache times, indexed by template name
$times = $procache->getCacheTime();

// Templates with custom (non-default) cache times only
$customTimes = $procache->getCacheTime(-1);

// Formatted "template=seconds" string for all templates (commented defaults)
$str = $procache->getCacheTime(true);

// Formatted string for custom-only templates
$str = $procache->getCacheTime(false);
```

#### `getCacheClearBehaviors($options = [])`

Get the configured cache-clear behaviors for all templates or a specific template.

```php
// Behaviors for all cached templates, indexed by template name
$all = $procache->getCacheClearBehaviors();

// Behaviors for one template
$behaviors = $procache->getCacheClearBehaviors(['template' => 'basic-page']);

// For the current page's template
$behaviors = $procache->getCacheClearBehaviors(['page' => $page]);

// Only templates with custom (non-default) behaviors
$custom = $procache->getCacheClearBehaviors(['onlyCustom' => true]);

// With verbose return array (keys: source, skip, value, abbrs, names, pages, selector)
$verbose = $procache->getCacheClearBehaviors(['verbose' => true]);
```

Return value (for a single template):
```php
[
    ProCache::CACHE_CLEAR_SELF => ProCache::CACHE_CLEAR_SELF,
    ProCache::CACHE_CLEAR_SITE => ProCache::CACHE_CLEAR_SITE,
    // ...
]
```

---

### CDN

#### `allowCDN($page = null)`

Returns `true` if CDN is currently active for the given page and request.

```php
if($procache->allowCDN()) {
    echo "CDN is active for current page";
}
if($procache->allowCDN($page)) {
    echo "CDN is active for this specific page";
}
```

#### `cdnUrl($url, $requireExt = true)`

Convert a local URL to a CDN URL. Returns the original URL if CDN is not active or
the URL doesn't match any configured CDN path.

```php
$cdnUrl = $procache->cdnUrl('/site/assets/files/123/photo.jpg');
// e.g. "//cdn.example.com/assets/files/123/photo.jpg"

// Allow any file extension (not just configured CDN extensions)
$cdnUrl = $procache->cdnUrl('/site/templates/styles/main.css', false);
```

#### `populateCDN(&$content, $type = 'html')`

Replace matching local URLs with CDN URLs in a content string, regardless of whether
CDN is currently enabled. Returns `true` if any replacements were made.

```php
$html = $page->body;
$procache->populateCDN($html, 'html');

$css = file_get_contents('/site/templates/styles/main.css');
$procache->populateCDN($css, 'css');
```

#### `renderCDN(Page $page, &$content, $type = 'html')`

Populate CDN URLs into content only if CDN is enabled and allowed for the given page.

```php
$html = $page->render();
$procache->renderCDN($page, $html, 'html');
```

---

### Merge and minify

ProCache can merge and minify CSS/SCSS/LESS/JS files into single optimized files,
automatically regenerating them when source files change.

#### `css($files, $minify = true)`

Merge (and optionally minify) CSS, SCSS, or LESS files into a single file.
Returns the URL of the merged file.

```php
// Single file (converts SCSS to CSS on the fly)
$url = $procache->css('/site/templates/css/styles.scss');

// Multiple files as array
$url = $procache->css([
    '/site/templates/css/reset.css',
    '/site/templates/css/main.scss',
    '/site/templates/css/layout.less',
]);

// CSV string
$url = $procache->css('/site/templates/css/a.css, /site/templates/css/b.css');

// Merge without minifying
$url = $procache->css($files, false);
```

#### `js($files, $minify = true)`

Merge (and optionally minify) JavaScript files into a single file.
Returns the URL of the merged file.

```php
$url = $procache->js([
    '/site/templates/js/jquery.js',
    '/site/templates/js/site.js',
]);
```

#### `merge($files, $minify = true)`

Generic merge for any file type. Auto-detects extension from the first file.

```php
$url = $procache->merge($files);
```

#### `link($files, $minify = true, $media = '')`

Merge CSS/SCSS/LESS files and return a complete `<link rel="stylesheet">` HTML tag.

```php
echo $procache->link(['/site/templates/css/main.scss']);
// <link rel='stylesheet' href='/site/assets/pwpc/pwpc-abc123.css' />

echo $procache->link($cssFiles, true, 'print');
// <link rel='stylesheet' media='print' href='...' />
```

#### `script($files, $minify = true, $type = '')`

Merge JS files and return a complete `<script>` HTML tag.

```php
echo $procache->script($jsFiles);
// <script src='/site/assets/pwpc/pwpc-abc123.js'></script>

echo $procache->script($jsFiles, true, 'defer');
// <script defer src='...'></script>
```

#### `minifyHtml(&$html, $options = [], $debug = false)`

Minify an HTML string directly, applying the options configured in ProCache admin.
Modifies the `$html` variable in place. Returns percent of bytes saved.

```php
$html = $page->render();
$pctSaved = $procache->minifyHtml($html);

// Override specific options
$procache->minifyHtml($html, ['uncomment' => true, 'unquote' => false]);
```

---

### Helpers

The following getter methods return singleton instances of ProCache helper classes.
They can also be accessed as properties, e.g. `$procache->static`.

| Method                | Returns               | Description                                  |
|-----------------------|-----------------------|----------------------------------------------|
| `getBuster()`         | `ProCacheBuster`      | Cache-buster for asset URLs                  |
| `getStatic()`         | `ProCacheStatic`      | Static cache management                      |
| `getFileMerger()`     | `ProCacheFileMerger`  | New instance of file merger/minifier         |
| `getCDN()`            | `ProCacheCDN`         | CDN URL management                           |
| `getMinify()`         | `ProCacheMinify`      | HTML/CSS/JS minification                     |
| `getMinifyHTML()`     | `ProCacheMinifyHTML`  | HTML minifier                                |
| `getFiles()`          | `ProCacheFiles`       | File I/O utilities                           |
| `getTweaks()`         | `ProCacheTweaks`      | Output tweaks (body class, canonical, debug) |
| `getHtaccess()`       | `ProCacheHtaccess`    | .htaccess rule management                    |
| `getTests()`          | `ProCacheTests`       | Cache performance testing                    |
| `getCompilerSCSS()`   | `ProCacheCompilerSCSS`| SCSS compiler                                |
| `getCompilerLESS()`   | `ProCacheCompilerLeafoLESS\|ProCacheCompilerWikimediaLESS\|ProCacheCompilerModuleLESS` | LESS compiler (`ProCacheCompilerModuleLESS` when `$lessType='module'` and the Less module is installed) |

Note: `getFileMerger()` always returns a **new instance** (not a singleton).

---

### Debug

#### `debugMode()`

Returns `true` if ProCache debug mode is active (either `$procache->debug` or `$config->debug`).

#### `debugInfo($value = '', $prepend = false)`

Add a string to the debug info log, or with no argument return the current log as array.
Debug info is appended as an HTML comment at the end of the `</html>` tag.

```php
$procache->debugInfo("My custom note");
$all = $procache->debugInfo(); // returns array
```

#### `consoleError($a, $b = null)` and `consoleLog($a, $b = null)`

Queue a message to appear in the browser's JavaScript console. Only output to logged-in
superusers, or when `$config->debug` or `$procache->debug` is enabled.

```php
$procache->consoleError('ProCache issue', $message);
$procache->consoleLog('ProCache info', $details);

// Retrieve all queued items (pass true)
$errors = $procache->consoleError(true);
$logs = $procache->consoleLog(true);
```

---

## Hookable methods

| Hook                                             | When                                         | Arguments                       |
|--------------------------------------------------|----------------------------------------------|---------------------------------|
| `ProCache::allowCacheForPage(Page $page)`        | When deciding whether to write a cache file  | `$page`                         |
| `ProCache::clearAll()`                           | When clearing the entire cache               | —                               |
| `ProCacheStatic::getCachePathRoot()`             | When determining the root cache path         | —                               |
| `ProCacheStatic::getCachePath($page, $options)`  | When building a cache path for a page        | `$page`, `$options`             |
| `ProCacheStatic::getCachePathSegments(...)`      | When assembling URL path segments            | `$segments`, `$page`, `$options`|
| `ProCacheStatic::writeCacheFileReady(...)`       | Just before writing a cache file             | `$page`, `$content`, `$file`, `$options` |
| `ProCacheStaticClear::allowClearCacheEntry(...)` | Before clearing each cache entry             | `$page`, `$entry`               |
| `ProCacheStaticClear::clearPageReady(...)`       | Before a page's cache is cleared             | `$page`, `$options`             |
| `ProCacheStaticClear::clearedPage(...)`          | After a page's cache has been cleared        | `$page`, `$options`             |
| `ProCacheStaticBehaviors::executeCacheClearBehaviors(...)` | When executing clear behaviors     | `$page`, `$behaviors`           |
| `ProCacheHooker::pageStatusChanged(...)`         | When a page's status changes                 | `$page`, `$fromStatus`, `$toStatus` |

```php
// Prevent specific pages from being cached
$wire->addHookAfter('ProCache::allowCacheForPage', function(HookEvent $event) {
    $page = $event->arguments(0);
    if($page->hasField('no_cache') && $page->no_cache) {
        $event->return = false;
    }
});

// Inject a cache timestamp into the HTML before writing
$wire->addHookAfter('ProCacheStatic::writeCacheFileReady', function(HookEvent $event) {
    $content = &$event->return;
    $content = str_replace('</body>', '<!-- cached: ' . date('Y-m-d H:i:s') . ' --></body>', $content);
});

// Override the root cache path
$wire->addHookAfter('ProCacheStatic::getCachePathRoot', function(HookEvent $event) {
    $event->return = '/custom/path/to/cache/';
});
```

---

## Global helper functions

Two procedural helper functions are available when ProCache is installed:

```php
// Get the ProCache instance
$procache = procache();

// Get a cache-busted URL (uses $buster->url())
$url = buster('/site/templates/images/logo.png');

// Get HTTP URL including scheme and hostname
$url = buster('/site/templates/images/logo.png', true);

// Get the ProCacheBuster instance
$buster = buster();
```

Both functions are available in two forms: in the `ProcessWire` namespace
(`pwpc-func-ns.php`) and in the global namespace (`pwpc-func.php`).

---

## See also

- **[API-buster.md](API-buster.md)** — [[ProCacheBuster]] / `$buster` API variable and `buster()` helper function
- **[API-classes.md](API-classes.md)** — Helper classes for hooks, programmatic cache clearing, and advanced use: [[ProCacheFileMerger]], [[ProCacheStatic]], [[ProCacheStaticClear]], [[ProCacheStaticEntry]], [[ProCacheCDN]], [[ProCacheMinify]], [[ProCacheFiles]], [[ProCacheTweaks]], [[ProCacheHtaccess]], [[ProCacheTests]]
