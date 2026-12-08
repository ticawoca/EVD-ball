# ProCacheBuster / $buster

Cache-buster for static asset URLs. Appends a version string derived from the file's
modification time so browsers fetch a fresh copy when files change.

Available as the `$buster` API variable and via the `buster()` helper function.

```php
// In a template file
echo "<link rel='stylesheet' href='" . $buster->url('/site/templates/css/main.css') . "'>";
echo "<img src='" . $buster->url($page->images->first->url) . "'>";
```

---

## Methods

#### `url($url, $options = [])`

Returns a cache-busted version of the given asset URL.

```php
$url = $buster->url('/site/templates/css/main.css');
// e.g. /site/templates/css/main.css?1k3z

// With explicit disk path (avoids filesystem lookup)
$url = $buster->url($file->url, ['file' => $file->filename]);

// With fallback version string if file isn't on disk
$url = $buster->url($url, ['str' => 'v2']);

// Without HTML-encoding of & in query strings
$url = $buster->url($url, ['of' => false]);
```

**Options:**

| Option  | Type     | Description                                                                |
|---------|----------|----------------------------------------------------------------------------|
| `mtime` | `int`    | Use this unix timestamp instead of auto-detecting from disk                |
| `file`  | `string` | Disk path to the file (avoids URL→path conversion)                         |
| `str`   | `string` | Fallback version string if file cannot be located                          |
| `of`    | `bool`   | Output formatting: HTML-encode `&` in query strings (default=`true`)       |

The URL type is controlled by `$procache->busterUrlType`:
- `'qstr'` (default): `/file.css?1k3z`
- `'qvar'`: `/file.css?v=1k3z`
- `'name'`: `/file.1k3z.css`

#### `httpUrl($url, $options = [])`

Same as `url()` but returns the full URL including scheme and hostname.

```php
$url = $buster->httpUrl('/site/templates/images/logo.png');
// e.g. https://example.com/site/templates/images/logo.png?1k3z
```

#### `timeStr($mtime = 0)`

Returns a base-36 version string derived from the given modification time (or request
time if omitted). The value is expressed relative to the site install time
(`$config->installed`), not as a raw Unix timestamp. Useful for custom buster
implementations.

```php
$version = $buster->timeStr(filemtime('/path/to/file.js'));
// e.g. "1k3z" (seconds since site install, base-36)
```

#### `html($html, $options = [])`

Cache-bust all asset URLs found in an HTML string using the TextformatterBuster module.

```php
$html = $buster->html($page->body);
```

