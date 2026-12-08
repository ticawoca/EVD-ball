<?php namespace ProcessWire;

/**
 * ProcessWire ProCache: Front-end to Wikimedia LESS compiler
 * 
 * #pw-breadcrumb ProCache
 * #pw-headline ProCache Wikimedia LESS compiler
 * #pw-summary Front-end interface to the Wikimedia LESS compiler. 
 * 
 * #pw-body = 
 * #pw-body
 *
 * @method string|bool compile($file, array $options = array())
 *
 */

class ProCacheCompilerWikimediaLESS extends ProCacheCompiler {
	
	protected $compress = false;
	protected $baseUrl = '';

	/**
	 * Get new instance of LESS parser
	 * 
	 * @return \Less_Parser
	 *
	 */
	protected function compiler() {
		if(!class_exists("\\Less_Parser")) {
			$procache = $this->procache;
			$lessType = $procache->lessType;
			if(empty($lessType)) $lessType = 'wikimedia';
			if($lessType === 'wikimedia') $lessType = 'wikimedia-3.0.0';
			$versionFile = dirname(__FILE__) . "/less-$lessType/lib/Less/Autoloader.php";
			if(!is_file($versionFile)) {
				$versionFile = dirname(__FILE__) . "/less-wikimedia-3.0.0/lib/Less/Autoloader.php";
			}
			require_once($versionFile);
		}
		\Less_Autoloader::register();
		$less = new \Less_Parser(array('compress' => $this->compress));
		return $less;
	}
	
	public function setCompress($compress) {
		$this->compress = $compress ? true : false;
	}
	
	public function setBaseUrl($url) {
		$this->baseUrl = $url;
	}
	
	public function getCompiler($reset = false) {
		/** @var \Less_Parser $compiler */
		$compiler = parent::getCompiler($reset);
		$dirs = $this->getImportDirs();
		if(count($dirs)) $compiler->SetImportDirs($dirs);
		return $compiler;
	}

	/**
	 * Compile LESS file
	 * 
	 * @param string $file
	 * @param array $options
	 * @return bool|string
	 * 
	 */
	public function ___compile($file, array $options = array()) {
		
		if(!parent::___compile($file, $options)) return false;
		if(!$this->needsCompile($file)) return true;
		
		$targetFile = $this->getTargetFile();
		$compiler = $this->getCompiler(); /** @var \Less_Parser $compiler */

		$procache = $this->wire('procache'); /** @var ProCache $procache */
		$timer = $procache && $procache->debugMode() ? Debug::timer('ProCacheCompileLESS') : null;
		$error = '';
		
		try {
			if($this->baseUrl) {
				$compiler->parseFile($file, $this->baseUrl);
			} else {
				$compiler->parseFile($file);
			}
			$css = $compiler->getCss();
			if($targetFile) $css = $this->filePutContents($this->targetFile, $css);
		} catch(\Exception $e) {
			$procache->consoleError('ProCache LESS compile error:', $e->getMessage());
			$error = $this->compileError('LESS', $file, $e->getMessage());
			$css = $error;
		}

		if($timer) {
			$timer = Debug::timer($timer);
			$basename = basename($file);
			if($error) $error = "\n$error";
			$msg = "Compile LESS in $basename: {$timer}s ($procache->lessType)";
			$procache->consoleLog($msg);
			$procache->debugInfo("$msg$error");
		} else {
			$procache->consoleLog("Compile LESS in " . basename($file));
		}
		
		if($compiler) $compiler->Reset(); // for next call
		
		return $css;
	}
	
}