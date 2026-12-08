<?php namespace ProcessWire;

/**
 * ProcessWire ProCache: Front-end to ProcessWire Less module (also Wikimedia based)
 * 
 * #pw-breadcrumb ProCache
 * #pw-headline ProCache Wikimedia LESS provided by external Less module
 * #pw-summary Front-end interface to Wikimedia LESS module when LESS is provided by the external Less module.
 * #pw-body = 
 * This requires the external [Less](https://github.com/ryancramerdesign/less) module to be installed. 
 * #pw-body
 *
 */

require_once(__DIR__ . '/ProCacheCompilerWikimediaLESS.php');

class ProCacheCompilerModuleLESS extends ProCacheCompilerWikimediaLESS {

	/**
	 * Get new instance of LESS parser
	 *
	 * @return \Less_Parser
	 *
	 */
	protected function compiler() {
		$modules = $this->wire()->modules;
		if($modules->isInstalled('Less')) {
			// use version installed with Less module when present
			$less = $modules->get('Less');
			$parser = $less->parser(array('compress' => $this->compress));
		} else {
			$parser = parent::compiler();
		}
		return $parser;
	}
}