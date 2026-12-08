<?php namespace ProcessWire;

class ProCacheCli extends ProCacheClass {
	
	/**
	 * Get available commands (for CliModule interface)
	 *
	 * @return array
	 *
	 */
	public function getCliCommands() {
		$commands = [
			'cache-status [on|off]' => 'Get cache status (JSON, optionally turn on or off',
			'cache-prime <page>' => 'Prime cache for given page',
			'cache-entries <page>' => 'List cache entry DB  rows for given page',
			'cache-path [page]' => 'Get the cache path, optionally for page',
			'cache-file <page>' => 'Get the primary cache file for page',
			'cache-files <page>' => 'Get all cache files for page (JSON)',
			'cache-total' => 'Get total number of cached files',
			'cache-allow <page>' => 'Is caching allowed for page? (yes or no)',
			'cache-clear <page>' => 'Clear cache for page and return files cleared (JSON)',
			'cache-reset' => 'Reset/clear entire cache',
			'cache-maint' => 'Run cache maintenance now, return cleared files (JSON)',
			'cache-times' => 'Get all cache times (JSON)',
			'cache-behaviors' => 'Get all cache behaviors (JSON)',
			'cdn-allow [page]' => 'Allow CDN? Optionally for page (yes or no)',
			'cdn-url <url>' => 'Given a local asset URL, return the CDN URL for it',
			'htaccess-check' => 'Get status of .htaccess file state for caching',
			'buster-url <url|file>' => 'Get a cache busted URL for given url or file',
			'echo HTML | php index.php procache minify-html ' => 'Minify HTML from stdin',
			'echo CSS | php index.php procache minify-css ' => 'Minify CSS from stdin',
			'echo JS | php index.php procache minify-js ' => 'Minify Javascript from stdin',
			':note' => [ '<page> = page ID or path', '<template> = template name' ],
		];
		return $commands;
	}
	
	/**
	 * Execute (for CliModule interface)
	 *
	 * @param array $args
	 *
	 */
	public function executeCli($args) {
		$config = $this->wire()->config;
		
		$valueRequired = [
			'cache-prime',
			'cache-entries',
			'cache-file',
			'cache-files',
			'cache-allow',
			'cache-clear',
			'cdn-url',
		];
		
		$behaviors = [
			0 => 'self',
			1 => 'children',
			2 => 'parents',
			3 => 'home',
			4 => 'site',
			5 => 'pages',
			6 => 'selector',
			7 => 'family',
			8 => 'references',
			9 => 'noself',
			11 => 'referencing',
		];
		
		if(empty($args)) {
			echo "No action specified\n";
			return;
		}
		
		$action = array_shift($args);
		$commands = $this->getCliCommands();
		$value = count($args) ? (string) array_shift($args) : '';
		$response = [];
		$page = null;
		$template = null;
		$error = '';
		$allowPage = false;
		$allowTemplate = false;
		
		if(empty($value) && in_array($action, $valueRequired)) {
			echo "Action '$action' also requires a value\n";
			return;
		}
		
		foreach(array_keys($commands) as $command) {
			if(strpos($command, $action) !== 0) continue;
			if(strpos($command, 'page')) $allowPage = true;
			if(strpos($command, 'template')) $allowTemplate = true;
			break;
		}
		
		if($allowPage && ctype_digit($value)) {
			$page = $this->wire()->pages->get((int) $value);
		} else if($allowPage && strpos($value, '/') !== false) {
			$page = $this->wire()->pages->get($value);
		} else if($allowTemplate && $value) {
			$template = $this->wire()->templates->get($value);
			if($template) {
				$template = $template->name;
			} else {
				$error = "Template '$value' not found\n";
			}
		}
		
		if(!$template && $page && $page->id) $template = $page->template->name;
		if($page && !$page->id) $error = "Page '$value' not found\n";
		if($error) $action = 'error';
		
		switch($action) {
			case 'cache-status':
				if($value) {
					$value = strtolower($value);
					if($value === 'on' || $value === 'yes') $value = true;
					if($value === 'off' || $value === 'no') $value = false;
					if(is_bool($value)) $this->procache->cacheOn($value);
				}
				$response = [
					'status' => $this->procache->cacheOn() ? 'on' : 'off',
					'path' => $this->procache->getCachePath(),
					'qty' => $this->procache->numCachedPages(),
				];
				break;
			case 'cache-prime':
				if($this->procache->isPageCacheable($page)) {
					$http = new WireHttp();
					$html = $http->get($page->httpUrl);
					if($html) {
						$bytes = strlen($html);
						$cacheFile = $this->procache->hasCacheFile($page);
						$response = ['status' => 'cached', 'url' => $page->httpUrl, 'cacheFile' => $cacheFile, 'bytes' => $bytes];
					} else {
						$response = ['status' => 'error', 'error' => $http->getError() ];
					}
					unset($html);
				} else {
					$response = [ 'status' => 'error', 'error' => "Page $page is not cacheable"];
				}
				break;
			case 'cache-entries':
				foreach($this->procache->static->findCacheEntries([ 'page' => $page ]) as $entry) {
					$response[] = $entry->getArray();
				}
				break;
			case 'cache-path':
				$response = $this->procache->getCachePath($page);
				break;
			case 'cache-file':
				$response = $this->procache->hasCacheFile($page);
				break;
			case 'cache-files':
				$response = $this->procache->pageInfo($page);
				break;
			case 'cache-total':
				$response = $this->procache->numCachedPages();
				break;
			case 'cache-allow':
				$response = $this->procache->isPageCacheable($page) ? 'yes' : 'no';
				break;
			case 'cache-clear':
				$response = $this->procache->clearPage($page, [ 'getFiles' => true ]);
				break;
			case 'cache-reset':
				$response = $this->procache->clearAll();
				break;
			case 'cache-maint':
				$response = $this->procache->cacheMaintenance([ 'getFiles' => true ]);
				break;
			case 'cache-times':
				$response = $this->procache->getCacheTime($template);
				break;
			case 'cache-behaviors':
				$response = $this->procache->getCacheClearBehaviors([ 'template' => $template ]);
				foreach($response as $templateName => $ids) {
					foreach($ids as $key => $n) {
						$response[$templateName][$key] = (isset($behaviors[$n]) ? $behaviors[$n] : $n);
					}
					$response[$templateName] = array_values($response[$templateName]);
				}
				break;
			case 'cdn-allow':
				$response = $this->procache->allowCDN($page) ? 'yes' : 'no';
				break;
			case 'cdn-url':
				$response = $this->procache->cdnUrl($value);
				break;
			case 'buster-url':
				$value = '/' . ltrim($value, '/');
				$response = $this->procache->buster->url($value);
				break;
			case 'minify-html':
				$html = file_get_contents('php://stdin');
				$this->procache->minifyHTML($html);
				echo $html . "\n";
				$response = '';
				unset($html);
				break;
			case 'minify-css':
				$css = file_get_contents('php://stdin');
				$minify = $this->procache->getFileMerger()->getMinifierCSS();
				$minify->add($css);
				$response = $minify->execute();
				unset($css);
				break;
			case 'minify-js':
				$js = file_get_contents('php://stdin');
				$minify = $this->procache->getFileMerger()->getMinifierJS();
				$minify->add($js);
				$response = $minify->execute();
				unset($js);
				break;
			case 'htaccess-check':
				$info = $this->procache->htaccess->checkHtaccessFile();
				if($info === '') {
					$response = 'No updates needed';
				} else {
					$response = "  # Updates needed:\n$info";
				}
				break;
			case 'error':
				break;
			default:
				$error = "Unknown action: $action";
		}
		
		if($error) $response = [ 'error' => $error ];
		if(is_array($response)) {
			echo json_encode($response, JSON_PRETTY_PRINT);
		} else {
			echo $response;
		}
	}
	
}
