<?php namespace ProcessWire;

/**
 * ProcessWire ProCache: Leafo LESS compiler
 * 
 * #pw-breadcrumb ProCache
 * #pw-summary Front-end to Leafo LESS compiler
 * #pw-body = 
 * #pw-body
 *
 * @method string|bool compile($file, array $options = array())
 *
 */

class ProCacheCompilerLeafoLESS extends ProCacheCompiler {
	
	protected $formatter = null;
	
	public function setFormatter($formatter) {
		$this->formatter = $formatter;
	}

	/**
	 * Get new instance of LESS parser
	 *
	 * @return \lessc
	 *
	 */
	protected function compiler() {
		if(!class_exists("\\lessc", false)) {
			require_once(dirname(__FILE__) . '/less-leafo-0.5.0/lessify.inc.php');
		}
		$less = new \lessc;
		return $less;
	}

	/**
	 * @param bool $reset
	 * @return \lessc|mixed
	 * 
	 */
	public function getCompiler($reset = false) {
		/** @var \lessc $compiler */
		$compiler = parent::getCompiler($reset);
		$importPaths = $this->getImportPaths();
		if(count($importPaths)) $compiler->setImportDir($importPaths);
		if($this->formatter) $compiler->setFormatter($this->formatter);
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
		
		$this->addImportDir(dirname($file) . '/');

		if(!empty($options['formatter'])) $this->formatter = $options['formatter'];
		if(!parent::___compile($file, $options)) return false;
		if(!$this->needsCompile($file)) return true;

		$procache = $this->wire('procache'); /** @var ProCache $procache */
		$timer = $procache && $procache->debugMode() ? Debug::timer('ProCacheCompileLESS') : null;

		$compiler = $this->getCompiler();
		$targetFile = $this->getTargetFile();
		$error = '';
		
		try {
			$css = $compiler->compileFile($file);
			if($targetFile) $css = $this->filePutContents($targetFile, $css);
		} catch(\Exception $e) {
			$procache->consoleError("ProCache LESS compile error", $e->getMessage());
			$error = $this->compileError('LESS', $file, $e->getMessage());
			$css = $error;
		}

		if($timer) {
			$timer = Debug::timer($timer);
			$basename = basename($file);
			if($error) $procache->consoleError($error);
			if($error) $error = "\n$error";
			$msg = "Compile LESS in $basename: {$timer}s ($procache->lessType)";
			$procache->consoleLog($msg);
			$procache->debugInfo("$msg$error");
		} else {
			$procache->consoleLog("Compile LESS in " . basename($file));
		}

		return $css;
	}

}