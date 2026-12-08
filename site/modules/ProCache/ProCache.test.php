<?php namespace ProcessWire;

/**
 * WireTests test file for ProCache
 *
 * Tests deterministic, pure-logic parts of ProCache and its helper classes.
 * Does not test .htaccess delivery, full page render/cache-write integration,
 * or third-party minification/compilation libraries.
 */
class WireTest_ProCache extends WireTest {

	/**
	 * @var ProCache
	 *
	 */
	protected $procache;

	/**
	 * @var array Saved config values to restore after tests
	 *
	 */
	protected $saved = array();

	/**
	 * Construct
	 *
	 */
	public function __construct(WireTests $tests) {
		parent::__construct($tests);
		$this->procache = wire('procache');
	}

	/**
	 * Save current config values before tests modify them
	 *
	 */
	public function init() {
		$this->saved = array(
			'cdnHosts' => $this->procache->cdnHosts,
			'cdnStatus' => $this->procache->cdnStatus,
			'cdnExts' => $this->procache->cdnExts,
			'cacheHosts' => $this->procache->cacheHosts,
			'https' => $this->procache->https,
			'cacheClearCustom' => $this->procache->cacheClearCustom,
			'cacheTemplates' => $this->procache->cacheTemplates,
		);
	}

	/**
	 * Restore config values after tests
	 *
	 */
	public function finish() {
		foreach($this->saved as $key => $value) {
			$this->procache->set($key, $value);
		}
	}

	/**
	 * Run all ProCache tests
	 *
	 */
	public function execute() {
		$this->testBusterTimeStr();
		$this->testBusterUrl();
		$this->testBusterHttpUrl();
		$this->testCdnPathsToHosts();
		$this->testCdnUrl();
		$this->testCdnPopulate();
		$this->testCacheIndexBasename();
		$this->testGetContentTypeExt();
		$this->testCacheClearBehaviors();
		$this->testCacheClearCustomBehaviors();
		$this->testStaticEntryKeywordParsing();
	}

	/**
	 * Test ProCacheBuster::timeStr()
	 *
	 */
	protected function testBusterTimeStr() {
		$buster = $this->newBuster('qstr');
		$s1 = $buster->timeStr(1700000000);
		$s2 = $buster->timeStr(1700000000);
		$this->check('timeStr is consistent for same mtime', $s1, $s2);
		$this->check('timeStr returns non-empty string', true, strlen($s1) > 0);
		$s3 = $buster->timeStr(1700000001);
		$this->check('timeStr differs for different mtimes', true, $s1 !== $s3);
	}

	/**
	 * Test ProCacheBuster::url()
	 *
	 */
	protected function testBusterUrl() {
		$buster = $this->newBuster('qstr');

		// Use explicit mtime so no real file is needed
		$url = $buster->url('/site/templates/styles/test.css', array('mtime' => 1700000000));
		$this->check('buster url contains query string', true, strpos($url, '?') !== false);
		$this->check('buster url preserves path', true, strpos($url, '/site/templates/styles/test.css') !== false);

		// Fallback str when file cannot be located
		$url2 = $buster->url('/site/templates/styles/missing.css', array('str' => 'v2'));
		$this->check('buster url uses fallback str', true, strpos($url2, 'v2') !== false);

		// name-type URL should embed version in filename
		$busterName = $this->newBuster('name');
		$url3 = $busterName->url('/site/templates/styles/test.css', array('mtime' => 1700000000));
		$this->check('buster name-type url has no query string', true, strpos($url3, '?') === false);
		$this->check('buster name-type url keeps css extension', true, substr($url3, -4) === '.css');
	}

	/**
	 * Test ProCacheBuster::httpUrl()
	 *
	 */
	protected function testBusterHttpUrl() {
		$buster = $this->newBuster('qstr');
		$url = $buster->httpUrl('/site/templates/styles/test.css', array('mtime' => 1700000000));
		$this->check('buster httpUrl includes scheme and host', true, strpos($url, '://') !== false);
	}

	/**
	 * Test ProCacheCDN::pathsToHosts()
	 *
	 */
	protected function testCdnPathsToHosts() {
		$rootURL = $this->wire()->config->urls->root;
		$this->procache->cdnHosts = "/site/assets/=cdn.example.com\n/site/templates/=cdn2.example.com";
		$cdn = $this->newCDN();
		$map = $cdn->pathsToHosts();

		$assetsPath = $rootURL . 'site/assets/';
		$templatesPath = $rootURL . 'site/templates/';

		$this->check('pathsToHosts maps site/assets/', true, isset($map[$assetsPath]));
		$this->check('pathsToHosts maps site/templates/', true, isset($map[$templatesPath]));
		$this->check('pathsToHosts longest path is first', array_keys($map)[0], $templatesPath);
	}

	/**
	 * Test ProCacheCDN::url()
	 *
	 */
	protected function testCdnUrl() {
		$rootURL = $this->wire()->config->urls->root;
		$this->procache->cdnHosts = "/site/assets/=cdn.example.com";
		$cdn = $this->newCDN();

		$url = $cdn->url($rootURL . 'site/assets/files/123/photo.jpg');
		$this->check('cdn url rewrites matching local path', true, strpos($url, 'cdn.example.com') !== false);

		$url2 = $cdn->url('/not-cached/test.jpg');
		$this->check('cdn url leaves non-matching path alone', '/not-cached/test.jpg', $url2);

		// requireExt should reject unconfigured extensions
		$this->procache->cdnExts = 'css js';
		$cdn2 = $this->newCDN();
		$url3 = $cdn2->url($rootURL . 'site/assets/files/123/photo.jpg', true);
		$this->check('cdn url with requireExt rejects unconfigured ext', $rootURL . 'site/assets/files/123/photo.jpg', $url3);
	}

	/**
	 * Test ProCacheCDN::populateCDN()
	 *
	 */
	protected function testCdnPopulate() {
		$rootURL = $this->wire()->config->urls->root;
		$this->procache->cdnHosts = "/site/assets/=cdn.example.com";
		$this->procache->cdnExts = 'css js jpg jpeg gif png svg webp';
		$this->procache->cdnAttrs = 'src srcset href';
		$cdn = $this->newCDN();

		// HTML replacement
		$html = '<img src="' . $rootURL . 'site/assets/files/123/photo.jpg" alt="test">';
		$result = $cdn->populateCDN($html, 'html');
		$this->check('populateCDN html returns true on replacement', true, $result);
		$this->check('populateCDN html rewrites src URL', true, strpos($html, 'cdn.example.com') !== false);

		// Non-matching URL left alone
		$html2 = '<img src="/other/path/photo.jpg" alt="test">';
		$result2 = $cdn->populateCDN($html2, 'html');
		$this->check('populateCDN html returns false when no replacement', false, $result2);
		$this->check('populateCDN html leaves non-matching URL alone', true, strpos($html2, '/other/path/photo.jpg') !== false);

		// CSS replacement
		$css = 'body { background: url(' . $rootURL . 'site/assets/files/123/bg.jpg); }';
		$result3 = $cdn->populateCDN($css, 'css');
		$this->check('populateCDN css returns true on replacement', true, $result3);
		$this->check('populateCDN css rewrites url()', true, strpos($css, 'cdn.example.com') !== false);
	}

	/**
	 * Test ProCacheStatic::cacheIndexBasename()
	 *
	 */
	protected function testCacheIndexBasename() {
		$static = $this->procache->static;

		// No separate HTTPS, no host-specific caching
		$this->procache->https = 0;
		$this->procache->cacheHosts = array();
		$name = $static->cacheIndexBasename();
		$this->check('cacheIndexBasename default', 'index.html', $name);

		// HTTPS file with custom extension (requires $procache->https enabled)
		$this->procache->https = 1;
		$name2 = $static->cacheIndexBasename('', true, 'xml');
		$this->check('cacheIndexBasename https xml', 'https.xml', $name2);

		// Host-specific caching
		$this->procache->cacheHosts = array('example.com');
		$name3 = $static->cacheIndexBasename('example.com', false, 'html');
		$this->check('cacheIndexBasename with host', 'index-example_com.html', $name3);
	}

	/**
	 * Test ProCacheStatic::getContentTypeExt()
	 *
	 */
	protected function testGetContentTypeExt() {
		$static = $this->procache->static;
		$templates = $this->wire()->templates;
		$template = null;
		foreach($templates as $t) {
			$template = $t;
			break;
		}
		if(!$template) {
			$this->ok('getContentTypeExt skipped: no templates available');
			return;
		}
		$ext = $static->getContentTypeExt($template);
		$this->check('getContentTypeExt returns a string', true, is_string($ext) && strlen($ext));
		$this->check('getContentTypeExt default is html', 'html', $ext);
	}

	/**
	 * Test ProCacheStaticBehaviors::getCacheClearBehaviors()
	 *
	 */
	protected function testCacheClearBehaviors() {
		$static = $this->procache->static;
		$behaviors = $static->getCacheClearBehaviors();
		$this->check('getCacheClearBehaviors returns array', true, is_array($behaviors));

		$all = $static->getCacheClearBehaviors(array('verbose' => true));
		if(count($all)) {
			$first = reset($all);
			$this->check('verbose has source key', true, isset($first['source']));
			$this->check('verbose has value key', true, isset($first['value']));
			$this->check('verbose has abbrs key', true, isset($first['abbrs']));
			$this->check('verbose has names key', true, isset($first['names']));
			$this->check('verbose has pages key', true, isset($first['pages']));
			$this->check('verbose has selector key', true, isset($first['selector']));
		}
	}

	/**
	 * Test parsing of custom cache-clear rules
	 *
	 */
	protected function testCacheClearCustomBehaviors() {
		$template = null;
		foreach($this->wire()->templates as $t) {
			if($t->flags & Template::flagSystem) continue;
			$template = $t;
			break;
		}
		if(!$template) {
			$this->ok('custom cache-clear behaviors skipped: no non-system templates available');
			return;
		}

		// Ensure the template is considered cacheable by ProCache for this test
		$cacheTemplates = $this->procache->cacheTemplates;
		$cacheTemplates[$template->id] = $template->id;
		$this->procache->cacheTemplates = $cacheTemplates;

		$this->procache->cacheClearCustom = $template->name . "=1,2";
		$static = $this->procache->static;
		$behaviors = $static->getCacheClearBehaviors(array('template' => $template->name));

		$this->check('custom behaviors include CACHE_CLEAR_SELF', true, isset($behaviors[ProCache::CACHE_CLEAR_SELF]));
		$this->check('custom behaviors include CACHE_CLEAR_CHILDREN', true, isset($behaviors[ProCache::CACHE_CLEAR_CHILDREN]));
		$this->check('custom behaviors include CACHE_CLEAR_PARENTS', true, isset($behaviors[ProCache::CACHE_CLEAR_PARENTS]));
	}

	/**
	 * Test ProCacheStaticEntry keyword/data parsing
	 *
	 */
	protected function testStaticEntryKeywordParsing() {
		$static = $this->procache->static;
		$entry = $static->newEntry();
		$entry->set('keywords', 'p101 p102 uphotos ulandscape n3 l2');

		$this->check('entry parses parent_ids', array(101, 102), $entry->parent_ids);
		$this->check('entry parses urlSegments', array('photos', 'landscape'), $entry->urlSegments);
		$this->check('entry parses pageNum', 3, $entry->pageNum);
		$this->check('entry parses language_id', 2, $entry->language_id);

		// Round-trip: generated keywords should match input
		$this->check('entry keywords round-trip', 'p101 p102 n3 uphotos ulandscape l2', $entry->keywords);
	}

	/**
	 * Create a fresh ProCacheBuster instance with the given urlType
	 *
	 * @param string $urlType
	 * @return ProCacheBuster
	 *
	 */
	protected function newBuster($urlType = 'qstr') {
		require_once(__DIR__ . '/ProCacheBuster.php');
		$buster = new ProCacheBuster();
		$buster->set('urlType', $urlType);
		return $buster;
	}

	/**
	 * Create a fresh ProCacheCDN instance that sees current procache config
	 *
	 * @return ProCacheCDN
	 *
	 */
	protected function newCDN() {
		require_once(__DIR__ . '/ProCacheCDN.php');
		return new ProCacheCDN($this->procache);
	}
}
