<?php namespace ProcessWire;

/**
 * Form Builder Form
 * 
 * #pw-summary This stores all of the configuration data for a form and maintains FormBuilderField objects for the fields of the form.
 * #pw-summary-google-sheets To populate a Google Sheet you must have the GoogleClientAPI module installed.
 * #pw-summary-dup-submit Settings for sending a duplicate copy of the form submission to another URL.
 * #pw-summary-responder Settings for auto-responder email. 
 * #pw-summary-email Settings for administrator email. 
 * #pw-summary-flags For use with the FormBuilderProcessor class formFlag* constants. 
 * #pw-summary-pages These settings apply only if the form is configured to save form submissions to pages. 
 * #pw-body = 
 * It is also an intermediary between the a form array and an [(InputfieldForm)].
 * Please note that there are no hookable methods in this class. 
 * 
 * ~~~~~
 * // Loading a form
 * $form = $forms->load('form-name'); 
 * 
 * // Creating a form
 * $form = $forms->addForm('contact');
 * $form->addField('first_name', 'Text', 'First name');
 * $form->addField('last_name', 'Text', 'Last name');
 * $form->addField('email', 'Email', 'Your email');
 * $form->addField('message', 'Textarea', 'Message');
 * $form->save();
 * 
 * // Updating a form
 * $field = $form->getField('message'); 
 * $field->description = 'Please describe your needs';
 * $form->save();
 * 
 * // Removing a field
 * $form->removeField('last_name');
 * $form->save();
 * 
 * // Convert to an InputfieldForm
 * $inputfields = $form->getInputfield();
 * ~~~~~
 * #pw-body
 * 
 * Copyright (C) 2025 by Ryan Cramer Design, LLC
 * 
 * PLEASE DO NOT DISTRIBUTE
 * 
 * This file is commercially licensed, distributed and supported.
 * 
 * @property-read FormBuilderMain $forms #pw-internal
 * @property-read FormBuilderRender|null $fbRender #pw-internal
 * @property string $_styles Runtime property for frameworks to populate inline styles.  #pw-internal
 * @property int $mobilePx Mobile responsive breakpoint for this form (in pixels). 
 * @property int $id Form ID
 * @property string $name Form name
 * @property string $description Form description
 * @property string $type #pw-internal
 * @property int $flags Form flags, see the FormBuilderProcessor class formFlag* constants
 * @property int $formFlags Alias of $flags $pw-internal
 * @property string $action #pw-internal
 * @property string $method #pw-internal
 * @property string $target #pw-internal
 * @property array $roles Form roles for access control
 * @property string $theme Name of jQuery UI theme used by this form (if any)
 * @property string $framework Name of HTML/CSS framework used by this form 
 * @property int $numEntries Number of entries (form submissions) for this form
 * @property string $lastEntryDate Date of last submitted form entry
 * @property string $firstEntryDate Date of first submitted form entry
 * @property int $numFields Number of fields in this form
 * @property array $pluginActions Names of plugin actions enabled for this form
 * 
 * @property int $saveFlags Bitwise flags for save actions (see FormBuilderProcessor class saveFlag* constants)
 * @property bool|int $allowPreset Preset field values from GET variables? (default=false)
 * @property bool|int $skipSessionKey Disable session tracking and CSRF protection? (default=false)
 * @property bool|int $useCookies Remember form values in cookies? (default=false)
 * 
 * @property string|array $honeypot Name of field in form to be used as a honeypot (or array of them if you prefer) #pw-group-spam
 * @property string $turingTest #pw-internal
 * @property array|null $spamWords If any of these words are present in form submission, it is considered spam (if spam words enabled) #pw-group-spam
 * @property int|null $spamFlags Spam flags to dictate what should happen when spam is detected (0=none, 2=silent, 4=verbose, 8=save spam entry) #pw-group-spam
 * @property string $akismet CSV data for Akismet configuration #pw-group-spam
 * @property array $listFields Field names to show in entries list by default #pw-group-entries
 * @property int $entryDays Maximum days an entry is allowed to be saved in the system #pw-group-entries
 * 
 * @property string $emailTo Email address, addresses, or format string to send form admin results to #pw-group-email
 * @property string $emailFrom Email reply-to address (also used as from address if emailFrom2 not specified) #pw-group-email
 * @property string $emailFrom2 Email from address (if different from emailFrom) #pw-group-email
 * @property string $emailSubject Email subject line #pw-group-email
 * 
 * @property string $responderTo Field that will contain submitters email address (CSV string for multiple) #pw-group-responder
 * @property string $responderFrom Responder from address #pw-group-responder
 * @property string $responderFromName Responder from "name" #pw-group-responder
 * @property string $responderReplyTo Reply-to email address for auto-responder #pw-group-responder
 * @property string $responderSubject Subject of auto-responder #pw-group-responder
 * @property string $responderBody Body of auto-responder #pw-group-responder
 * 
 * @property string $action2 Duplicate submission URL #pw-group-dup-submit
 * @property string $action2_add Add fields to duplicate submission (textarea format string) #pw-group-dup-submit
 * @property string $action2_remove Newline separated field names to remove from duplicate submission #pw-group-dup-submit
 * @property string $action2_rename Key=value format string of fields to rename in duplicate submission, one per line.  #pw-group-dup-submit
 * 
 * @property string $submitText Default submit button text #pw-group-output
 * @property string $nextText Default “next” button text (for paginated forms only) #pw-group-output
 * @property string $backText Default “back” button text (for paginated forms only) #pw-group-output
 * @property string $successMessage Message to display on successful form submission #pw-group-output
 * @property string $errorMessage Message to display if form has errors #pw-group-output
 * 
 * @property int $savePageTemplate ID of page template when saving form entries to pages #pw-group-pages
 * @property int $savePageParent Parent ID of page when saving form entries to pages #pw-group-pages
 * @property array $savePageFields Map of [ 'page field ID' => 'form field name' ] to translate page fields to/from form fields. #pw-group-pages
 * @property string $savePageSubfields Multi-line text with form_field=page_field or form_field=page_field.subfield at one per line.  #pw-group-pages
 * @property int $savePageStatus Page status (int) to use for newly created pages. #pw-group-pages
 * 
 * @property string|null $googleSpreadsheetUrl Full URL of Google Sheet to populate submitted form entries to. #pw-group-google-sheets
 * @property array|null $googleSpreadsheetFields Names of form fields to populate into Google Sheet, in order. #pw-group-google-sheets
 * @property string $googleSheetsResponseField Optional name of form field to populate Google Sheets response into. #pw-group-google-sheets
 * 
 * @property bool|int submitNotify Notify user if they attempt to leave the form without submitting after making changes to it? (default=0) #pw-group-output
 * @property int $hLevel Headline level that is used above forms with pagination. 0=off, 1=H1, 2=H2, 3=H3, etc. #pw-group-pagination
 * @property int $showNav Use select nav above paginations? 0=off, 1=before headline, 2=after healdline, 3=after description #pw-group-pagination
 * 
 * @property int $partialEntryType Storage type to use for partial entries (0=session, 1=database) #pw-group-entries
 * @property int $partialEntryDays Maximum days to allow an incomplete/partial entry to exist in the system (default=14) #pw-group-entries
 * @property int $spamEntryDays Maximum days a spam entry is allowed to be saved in the system #pw-group-entries
 * 
 * @todo maintain created/modified dates and user for form
 * 
 * 
 */

class FormBuilderForm extends FormBuilderField {

	/**
	 * Reference to FormBuilderMain
	 *
	 * @var FormBuilderMain|null
	 *
	 */
	protected $forms = null;

	/**
	 * Reference to FormBuilderEntries instance, when cached.
	 *
	 * @var null|FormBuilderEntries
	 *
	 */
	protected $entries = null;

	/**
	 * Reference to FormBuilderProcessor instance, when cached.
	 *
	 * @var null|FormBuilderProcessor
	 *
	 */
	protected $processor = null;

	/**
	 * Reference to FormBuilderRender, when applicable
	 *
	 * @var null|FormBuilderRender
	 *
	 */
	protected $fbRender = null;

	/**
	 * Number of page breaks (paginations) present on this form
	 *
	 * @var int
	 *
	 */
	protected $numPaginations = 1;

	/**
	 * Form specific permission definitions
	 *
	 */
	protected $defaultRoles = array(
		'form-submit' => array('guest'),
		'form-list' => array(),
		'form-edit' => array(),
		'form-delete' => array(),
		'entries-list' => array(),
		'entries-edit' => array(),
		'entries-delete' => array(),
		'entries-page' => array(),
		'entries-resend' => array()
	);

	/**
	 * Construct the form and set initial values
	 *
	 * @param FormBuilderMain $forms
	 *
	 */
	public function __construct(FormBuilderMain $forms) {
		$this->forms = $forms;
		parent::__construct();

		$this->setWire($forms->wire());
		$this->set('id', 0);
		$this->set('type', 'Form');
		$this->set('action', './');
		$this->set('method', 'post');
		$this->set('roles', $this->defaultRoles);
		$this->set('flags', 0);
		$this->set('pluginActions', array());
		$this->set('description', '');

		// note that several other values may be set to the Form
		// like submitText, successMessage, etc. 
		// that are ultimately passed through to the FormBuilderProcessor
	}

	/**
	 * Set form name
	 *
	 * #pw-group-manipulation
	 *
	 * @param string $name
	 *
	 * @return self
	 *
	 */
	public function setName($name) {
		parent::setName($name);
		parent::allFields($this);
		return $this;
	}

	/**
	 * Create and add a new field by specifying name, type and label
	 * 
	 * You may also specify a [(FormBuilderField)] object for the first argument ($name),
	 * in which case all following arguments are optional.
	 * 
	 * Versions prior to 0.5.7 can use the [(FormBuilderForm::add())] method, but this
	 * method requires a FormBuilderField object.
	 *
	 * ~~~~~
	 * $form = $forms->addForm('contact'); 
	 * $form->addField('first_name', 'Text', 'First name');
	 * $form->addField('last_name', 'Text', 'Last name');
	 * $form->addField('email', 'Email', 'Your email'); 
	 * $form->addField('message', 'Textarea', 'Message'); 
	 * $form->save();
	 * ~~~~~
	 * 
	 * #pw-group-manipulation
	 *
	 * @param string|FormBuilderField $name Name of field (_a-zA-Z0-9) or a FormBuilderField object. 
	 * @param string $type Type of field, which is Inputfield name minus "Inputfield" prefix, i.e. "Text", "URL", "Select", etc. (default=Text)
	 * @param string $label Label for this field
	 * @param array $options Additional options
	 *  - `description` (string): Additional text that appears above input.
	 *  - `notes` (string):  Additional text that appears below input.
	 *  - `columnWidth` (int): Width of field as a percent between 10 and 100 (default=100)
	 *  - `required` (bool): Specify true to make field required (default=false)
	 *  - Additional Inputfield properties unique to each type may be added as well.
	 * @return FormBuilderField Returns the added FormBuilderField object
	 * @since 0.5.7
	 *
	 */
	public function addField($name, $type = '', $label = '', array $options = []) {
		return parent::addField($name, $type, $label, $options);
	}

	/**
	 * Add/append new or existing FormBuilderField to this form
	 *
	 * #pw-group-manipulation
	 *
	 * @param FormBuilderField $child
	 * @return self
	 *
	 */
	public function add(FormBuilderField $child) {
		if($child->type == 'FormBuilderPageBreak') $this->numPaginations++;
		return parent::add($child);
	}

	/**
	 * Save this form to the database
	 *
	 * #pw-group-manipulation
	 * 
	 * @return bool
	 *
	 */
	public function save() {
		return $this->forms->save($this);
	}

	/**
	 * Render this form’s output and/or process if it has been posted.
	 * 
	 * This is the same as calling `$form->processor()->render()`
	 *
	 * #pw-group-output
	 *
	 * @return string
	 *
	 */
	public function render() {
		return $this->processor()->render();
	}

	/**
	 * Get processor for this form (FormBuilderProcessor)
	 *
	 * #pw-group-tools
	 *
	 * @param array|bool $options Specify array of options or boolean for `reset` option. Available options:
	 *  - `reset` (bool): Set to true to return a new instance, otherwise uses existing instance, if present (default=false).
	 *  - `[any]` (mixed): Any option you want sent to processor (see properties in `FormBuilderProcessor` class).
	 * @return FormBuilderProcessor
	 *
	 */
	public function processor($options = array()) {
		$defaults = array(
			'reset' => is_bool($options) ? $options : false,
		);
		$options = is_array($options) ? array_merge($defaults, $options) : $defaults;
		if(!$this->processor || $options['reset']) {
			require_once(dirname(__FILE__) . '/FormBuilderProcessor.php');
			unset($options['reset']);
			$this->processor = new FormBuilderProcessor($this, $options);
		}
		if($this->fbRender) {
			$this->processor->setFbRender($this->fbRender);
		}
		return $this->processor;
	}

	/**
	 * Get this form’s entries instance (FormBuilderEntries)
	 *
	 * #pw-group-tools
	 * #pw-group-entries
	 *
	 * @return FormBuilderEntries
	 *
	 */
	public function entries() {
		if($this->entries) return $this->entries;
		require_once(dirname(__FILE__) . '/FormBuilderEntries.php');
		/** @var WireDatabasePDO $database */
		$database = $this->forms->getDatabase();
		$this->entries = new FormBuilderEntries($this, $database);
		return $this->entries;
	}

	/**
	 * Was the form submitted?
	 *
	 * #pw-group-tools
	 *
	 * @return bool
	 *
	 */
	public function isSubmitted() {
		return $this->processor()->isSubmitted();
	}

	/**
	 * Return a list of errors that occurred, if submitted.
	 *
	 * #pw-group-tools
	 *
	 * @return array
	 *
	 */
	public function getErrors() {
		return $this->processor()->getErrors();
	}

	/**
	 * Ensure that direct access to 'processor' or 'entries' goes to the right place
	 *
	 * #pw-internal
	 *
	 * @param string $key
	 * @return mixed
	 *
	 */
	public function get($key) {
		if($key === 'formFlags') $key = 'flags'; // alias
		switch($key) {
			case 'form':
			case 'fbForm':
				$value = $this;
				break;
			case 'forms':
				$value = $this->forms;
				break;
			case 'fbRender':
				$value = $this->fbRender;
				break;
			case 'processor':
				$value = $this->processor();
				break;
			case 'entries':
				$value = $this->entries();
				break;
			case 'numEntries':
				$value = $this->entries()->getTotal();
				break;
			case 'numFields':
				$value = count($this->getChildrenFlat());
				break;
			case 'lastEntryDate':
				$value = $this->entries()->getLastEntryDate();
				break;
			case 'firstEntryDate':
				$value = $this->entries()->getLastEntryDate(true);
				break;
			case 'allFieldsQty':
				$value = count(parent::allFields());
				break;

			default:
				$value = parent::get($key);
		}
		return $value;
	}

	/**
	 * Set property value
	 *
	 * #pw-internal
	 *
	 * @param string $key
	 * @param mixed $value
	 *
	 * @return FormBuilderData|FormBuilderField
	 *
	 */
	public function set($key, $value) {
		if($key === 'formFlags') {
			$key = 'flags'; // alias
		}
		if($key === 'roles') {
			if(!is_array($value)) $value = array();
			$value = array_merge($this->defaultRoles, $value);
		} else if($key === 'emailFiles') {
			// emailFiles is legacy property moved to flags in FormBuilder v50
			$method = (int) $value ? 'addFlag' : 'removeFlag';
			$this->$method(256); // FormBuilderProcessor::formFlagEmailFiles
			return $this;
		}
		return parent::set($key, $value);
	}

	/**
	 * Does current user have requested permission to this form?
	 *
	 * #pw-group-tools
	 *
	 * @param string $name
	 * @return bool
	 *
	 */
	public function hasPermission($name) {
		$forms = wire('forms');
		/** @var FormBuilder $forms */
		return $forms->hasPermission($name, $this);
	}

	/**
	 * Get HTML/CSS framework used by this form
	 *
	 * #pw-group-tools
	 *
	 * @return null|FormBuilderFramework
	 *
	 */
	public function getFramework() {
		return $this->forms->getFramework($this);
	}

	/**
	 * Set the FormBuilderRender
	 *
	 * #pw-internal
	 *
	 * @param FormBuilderRender $fbRender
	 *
	 */
	public function setFbRender(FormBuilderRender $fbRender) {
		$this->fbRender = $fbRender;
	}

	/**
	 * Get the renderer used by this form (when available)
	 *
	 * #pw-internal
	 *
	 * @return FormBuilderRender|null
	 *
	 */
	public function getFbRender() {
		return $this->fbRender;
	}

	/**
	 * Get array of fields having type `FormBuilderPageBreak`, indexed by page number
	 *
	 * Returns empty array if there are no page breaks
	 *
	 * #pw-group-pagination
	 *
	 * @return array
	 * @since 0.4.0
	 *
	 */
	public function getPageBreakFields() {
		if($this->numPaginations < 2) return array();
		$items = array();
		$pageNum = 0;
		foreach($this->children() as $child) {
			if($child->type != 'FormBuilderPageBreak') continue;
			$items[++$pageNum] = $child;
		}
		return $items;
	}

	/**
	 * Return quantity of paginations found in form
	 *
	 * #pw-group-pagination
	 *
	 * @return int
	 * @since 0.4.0
	 *
	 */
	public function getNumPaginations() {
		return $this->numPaginations;
	}

	/**
	 * Does form having a field with given nane?
	 *
	 * #pw-group-fields
	 *
	 * @param string $name
	 * @return bool
	 * @since 0.4.4
	 *
	 */
	public function hasField($name) {
		$field = $this->getFieldByName($name);
		return $field ? true : false;
	}

	/**
	 * Does this form have the given flag?
	 *
	 * #pw-group-flags
	 *
	 * @param int $flag
	 * @param string $property
	 * @return int
	 * @since 0.4.0
	 *
	 */
	public function hasFlag($flag, $property = 'flags') {
		$flag = (int) $flag;
		$flags = (int) $this->getSetting($property);
		return $flags & $flag;
	}

	/**
	 * Add flag to form
	 *
	 * #pw-group-flags
	 *
	 * @param $flag
	 * @param string $property
	 * @since 0.4.0
	 *
	 */
	public function addFlag($flag, $property = 'flags') {
		$flag = (int) $flag;
		if($this->hasFlag($flag, $property)) return;
		$flags = (int) $this->getSetting($property);
		$this->set($property, $flags | $flag);
	}

	/**
	 * Remove flag from form
	 *
	 * #pw-group-flags
	 *
	 * @param $flag
	 * @param string $property
	 * @since 0.4.0
	 *
	 */
	public function removeFlag($flag, $property = 'flags') {
		if(!$this->hasFlag($flag)) return;
		$flags = (int) $this->getSetting($property);
		$this->set($property, $flags & ~$flag);
	}

	/**
	 * Get new InputfieldForm for this FormBuilderForm
	 *
	 * #pw-group-tools
	 *
	 * Please note:
	 *  - Returns a new InputfieldForm instance on every call.
	 *  - This method is very similar to `FormBuilderMaker::makeInputfieldForm()` and should mirror most of what it does,
	 *    but the context is different enough that they need to be separate methods. The context of this method
	 *    is more specific to public API usage or other cases where an InputfieldForm is needed, but we are not in a
	 *    case where an entire form will be rendered or processed.
	 *
	 * @param array $options
	 *  - `language` (Language|int|string): Optionally get for this non-default language
	 * @return InputfieldForm
	 * @since 0.4.4
	 *
	 */
	public function getInputfield(array $options = array()) {
		// $options['type'] = 'InputfieldForm';
		$f = parent::getInputfield($options);
		return $f;
	}

	/**
	 * Remove the given field from this form
	 * 
	 * Since this function was added in 0.5.7, prior versions can instead use `remove($name)`
	 *
	 * #pw-group-manipulation
	 *
	 * @param FormBuilderField|string The actual field or its name
	 * @return self
	 * @since 0.5.7
	 *
	 */
	public function removeField($key) {
		return parent::remove($key);
	}

	/**
	 * Return array of all direct children (fields)
	 *
	 * #pw-group-retrieval
	 *
	 * @return FormBuilderField[]
	 * @see FormBuilderForm::getChildrenFlat()
	 *
	 */
	public function children() {
		return parent::children();
	}

	/**
	 * Return a flattened (non structured) array of all fields in the form
	 *
	 * Fieldset structure is instead represented by an opening fieldset which is
	 * closed with a field of the same name with `_END` appended to it.
	 *
	 * This function also sets a 'level' (integer) and 'parent' (FormBuilderField)
	 * to each child, for convenience.
	 * 
	 * #pw-group-retrieval
	 *
	 * @param array $options Options to modify return value:
	 *  - `includeNestedForms` (bool): Include fields from nested FormBuilderForm fields? (default=false)
	 *  - `skipTypes` (array): Skip fields having these types (default=[])
	 *  - `level` (int): For internal recursion use
	 *
	 * @return array Associative array indexed by field name
	 *
	 */
	public function getChildrenFlat(array $options = array()) {
		return parent::getChildrenFlat($options);
	}

	/**
	 * Get a field by name (within entire form)
	 * 
	 * Since this function was added in 0.5.7, prior versions can instead use `getFieldByName($name)` 
	 *
	 * #pw-group-retrieval
	 *
	 * @param string $name
	 * @return FormBuilderField|null
	 * @since 0.5.7
	 *
	 */
	public function getField($name) {
		return $this->getFieldByName($name);
	}
	
	/**
	 * Get a field by name (alias of getField)
	 *
	 * #pw-group-retrieval
	 *
	 * @param string $name
	 * @return FormBuilderField|null
	 * @since 0.4.4
	 *
	 */
	public function getFieldByName($name) {
		return parent::getFieldByName($name);
	}

	/**
	 * Does field with this name exist in the form?
	 *
	 * #pw-group-retrieval
	 *
	 * @param string $name
	 * @return bool 
	 * @since 0.5.7
	 *
	 */
	public function exists($name) {
		return parent::exists($name);
	}
}