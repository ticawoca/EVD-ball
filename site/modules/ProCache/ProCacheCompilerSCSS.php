<?php namespace ProcessWire;

/**
 * ProcessWire ProCache: Front-end to SCSSPHP SCSS compiler
 *
 * #pw-headline ProCache SCSS compiler 
 * #pw-breadcrumb ProCache
 * #pw-summary Front-end interface to SCSSPHP SCSS compiler
 * #pw-body = 
 * #pw-body
 *
 * @method string|bool compile($file, array $options = array())
 *
 */

class ProCacheCompilerSCSS extends ProCacheCompiler {
	
	protected $formatter = '';
	
	protected $compilerFile = '';

	/**
	 * #pw-internal
	 * 
	 * @param $formatter
	 * 
	 */
	public function setFormatter($formatter) {
		$this->formatter = $formatter;
	}

	/**
	 * Get new instance of SCSS compiler
	 *
	 * @return \ScssPhp\ScssPhp\Compiler
	 *
	 */
	protected function compiler() {
	
		if(!class_exists('\ScssPhp\ScssPhp\Compiler', false)) {
			$procache = $this->procache;
			$scssType = $procache->scssType;
			$fallbackFile = __DIR__ . '/scss-leafo-1.12.1/scss.inc.php';
			$scssFile = __DIR__ . "/scss-$scssType/scss.inc.php"; 
			if(!is_file($scssFile)) $scssFile = $fallbackFile;
			list(,$this->compilerFile) = explode('/modules/', $scssFile, 2);
			require_once($scssFile);
		}
		
		$scss = new \ScssPhp\ScssPhp\Compiler();
		
		return $scss;
	}

	/**
	 * Get SCSS compiler
	 * 
	 * @param bool $reset
	 * @return \ScssPhp\ScssPhp\Compiler
	 *
	 */
	public function getCompiler($reset = false) {
		/** @var \ScssPhp\ScssPhp\Compiler $compiler */
		$compiler = parent::getCompiler($reset);
		$importPaths = $this->getImportPaths();
		if(count($importPaths)) $compiler->setImportPaths($importPaths);
		if($this->formatter) $compiler->setFormatter($this->formatter);
		return $compiler;
	}

	/**
	 * Compile SCSS file
	 *
	 * @param string $file
	 * @param array $options
	 * @return bool|string
	 *
	 */
	public function ___compile($file, array $options = array()) {

		// $this->force = true;
		$this->addImportDir(dirname($file) . '/'); 
		if(!empty($options['formatter'])) $this->setFormatter($options['formatter']);
		if(!parent::___compile($file, $options)) return false;
		if(!$this->needsCompile($file)) return true;
	
		$procache = $this->wire('procache'); /** @var ProCache $procache */
		$timer = $procache && $procache->debugMode() ? Debug::timer('ProCacheCompileSCSS') : null;

		$compiler = $this->getCompiler();
		$targetFile = $this->getTargetFile();
		$error = '';

		try {
			$css = $compiler->compileFile($file)->getCss();
			if($targetFile) $css = $this->filePutContents($targetFile, $css);
		} catch(\Exception $e) {
			$message = $e->getMessage() . " [$this->compilerFile]";
			$procache->consoleError('ProCache SCSS compile error:', $message);
			$error = $this->compileError('SCSS', $file, $message);
			$css = $error;
		}

		if($timer) {
			$basename = basename($file);
			$timer = Debug::timer($timer);
			if($error) $error = "\n$error";
			$msg = "Compile SCSS in $basename: {$timer}s ($procache->scssType)";
			$procache->consoleLog($msg);
			$procache->debugInfo("$msg$error");
		} else {
			$procache->consoleLog("Compile SCSS in " . basename($file));
		}

		return $css;
	}

}