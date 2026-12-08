<?php namespace ProcessWire;

/**
 * ProcessWire Inputfield Form Processor
 *
 * #pw-headline FormBuilder: Processor
 * #pw-summary The FormBuilderProcessor class handles the rendering and processing of forms for Form Builder.
 * #pw-use-constants
 * #pw-breadcrumb FormBuilder
 * #pw-order-groups rendering,processing,entries,pages,email,auto-responder,spam,other-actions,output,success,errors,submit,form,session,settings,other
 * #pw-summary-save-flags Constants used to populate the `$saveFlags` property, which dictates what actions to take with submitted forms. There can be multiple saveFlags so they should be applied in bitwise fashion.
 * #pw-summary-form-flags Constants used to populate the `$formFlags` property, which maintains form toggle settings. There can be multiple saveFlags so they should be applied in bitwise fashion.
 * #pw-var $processor
 * #pw-body = 
 * This class also contains the most commonly hooked methods in FormBuilder. 
 * Please note that this is a class you typically wouldn't call methods from. Instead, most interactions
 * with this class are by hooking its methods. 
 * ~~~~~
 * $forms->addHook('FormBuilderProcessor::methodName', function(HookEvent $e) {
 *   $pro = $event->object; // get FormBuilderProcessor
 *   // ...hook code...
 * }); 
 * 
 * // Example
 * $forms->addHookBefore('FormBuilderProcessor::renderReady', function(HookEvent $event) {
 *   $pro = $event->object; // FormBuilderProcessor instance
 *   $form = $pro->getInputfieldForm();
 *   if($pro->formName == 'foo') {
 *     // do something for form named "foo"
 *   } else if($pro->formName == 'bar-baz') {
 *     // do something else for form named "bar-baz"
 *   }
 * }); 
 * ~~~~~
 * 
 * ### Where to place FormBuilder hooks?
 * 
 * Hooks can be added anywhere before a form is rendered, for instance in a template file. 
 * But depending on the embed method and version, these are common locations:
 * 
 * | File                                             | Description                                                              |
 * | ------------------------------------------------ | ------------------------------------------------------------------------ |
 * | `/site/ready.php`                                | Works anywhere and in any version                                        |
 * | `/site/templates/FormBuilder/hooks.php`          | Requires FormBuilder 0.5.7 or newer                                      |
 * | `/site/templates/FormBuilder/hooks-formName.php` | Requires FormBuilder 0.5.7 and newer                                     |
 * | `/site/templates/admin.php`                      | Useful if hooks needed in admin only, works in any version               |
 * | `/site/templates/_init.php`                      | Works only if already using an _init.php, hooks affect front-end only    |
 * | `/site/templates/form-builder.php`               | Placing hooks at the top of this file targets just embed methods A and B |
 * | `/site/templates/form-builder.inc`               | The original FormBuilder hooks file, supported by all versions           |
 * 
 * Using the `hooks.php` or `hooks-formName.php` (replacing formName with actual form name) is preferable when available, as they
 * are loaded only when a form will be rendered or processed.
 * 
 * ### Processor plugin modules
 * 
 * You can use or create [(FormBuilderProcessorAction)] modules to automatically plug-in to any part of the form life cycle. 
 * This is ideal if you want to add hook-like functionality that can easily be shared, configured and enabled/disabled
 * on a per-form basis. 
 * 
 * #pw-body
 *
 * Copyright (C) 2025 by Ryan Cramer Design, LLC
 *
 * PLEASE DO NOT DISTRIBUTE
 *
 * @todo: Add support for nested form fields to be definable into page fields. 
 * @todo: Add a unique "id" attribute to the <form> tag and make the "action" attribute reference it. 
 * <form action='./#my-form'>
 *
 * @property FormBuilder $forms FormBuilder API variable #pw-internal
 * @property int $id Form ID number #pw-group-settings
 * @property int $saveFlags Flags for saving form submission (default: self::saveFlagsDB) #pw-group-settings
 * @property bool $skipSessionKey Require a unique session key for each form submission (for security) #pw-group-settings
 * @property string $formName name of the form #pw-group-settings
 * @property string $submitText text that appears on the submit button #pw-group-output
 * @property string|array $honeypot name of field that, when populated, invalidates the form submission (or array of them) #pw-group-spam
 * @property array $turingTest array containing list of field names and required answers #pw-group-spam
 * @property array $spamWords Keywords that flag a form submission as spam. #pw-group-spam
 * @property int $spamFlags Spam flags #pw-group-spam
 * @property int $spamTimer Time required between render and submit for form to be considered valid #pw-group-spam
 * @property string $mailer Name of WireMail module to use for sending email, 'WireMail' for native PHP mail(), or blank for auto-detect. #pw-group-email
 * @property string $emailTo Email address to send form submissions to, may also be multiple (1 per line) or conditional (1 condition per line) #pw-group-email
 * @property string $emailFrom Email address (or field name where it resides) to use as the reply-to address for the email. #pw-group-email
 * @property string $emailFrom2 Email FROM address, if different the one specified in module settings and reply-to address. #pw-group-email
 * @property string $emailFromName Email from name #pw-group-email
 * @property string $emailSubject subject of email that gets sent #pw-group-email
 * @property string $responderTo field name (not email address) that WILL contain the submittor's email address (where the responder should be sent). CSV string for multiple. #pw-group-auto-responder
 * @property string $responderFrom Email address that the responder email should be from #pw-group-auto-responder
 * @property string $responderFromName Name responder should be from #pw-group-auto-responder
 * @property string $responderReplyTo Responder reply-to address #pw-group-auto-responder
 * @property string $responderSubject Subject line for the responder email #pw-group-auto-responder
 * @property string $responderBody Body for the responder email #pw-group-auto-responder
 * @property string $successUrl URL to redirect to on successful form submission #pw-group-success #pw-group-output
 * @property string $successMessage message to display on successful form submission, assuming no successUrl was set #pw-group-success #pw-group-output
 * @property string $errorMessage message to display when a form error occurred #pw-group-output #pw-group-errors
 * @property string $dupMessage message to display when form is already submitted / duplicate submission #pw-group-output 
 * @property string $action2 URL to send duplicate submission to #pw-group-other-actions
 * @property array $action2_add array of name=value to add to duplicate submission #pw-group-other-actions
 * @property array $action2_remove array of field names to remove from duplicate submission #pw-group-other-actions
 * @property array $action2_rename array of field names rename before duplicate submission #pw-group-other-actions
 * @property string $akismet CSV string containing field names of: "name,email,content" (in that order) #pw-group-spam
 * @property bool $allowPreset allow form field values to be pre-set from GET variables? #pw-group-settings
 * @property bool $useCookies Remember input values? #pw-group-settings
 * @property-read bool $showHidden Show input[type=hidden] as type=text instead? Option may only be modified in construct $options. (default=false) #pw-group-settings
 * @property bool $validateNumFields Validate quantity of fields present in form as part of the _submitKey? #pw-group-settings
 *
 * Settings specific to saving pages from submitted forms:
 * @property string $savePageParent ID of parent page for newly created pages #pw-group-pages
 * @property string $savePageTemplate Name of template for newly created pages #pw-group-pages
 * @property array $savePageFields array of [ 'processwire_field_id' => 'form_field_name' ] to map page fields to form fields #pw-group-pages
 * @property string $savePageSubfields Newline separated string in format: form_field_name=page_field_name.subfield #pw-group-pages
 * @property int $savePageStatus status of saved page (0 = don't save page now) #pw-group-pages
 * @property bool|int $savePageAdjustName Adjust page name as needed to ensure it is unique? (default=true) #pw-group-pages
 * 
 * @property string $framework Name of form framework to use #pw-group-settings
 * @property-read FormBuilderForm $fbForm #pw-internal
 * @property-read FormBuilderRender $fbRender #pw-internal
 * @property string $googleSpreadsheetUrl #pw-group-other-actions
 * @property array $googleSpreadsheetFields #pw-group-other-actions
 * @property string $googleSheetsResponseField Name of field to poulate with Google Sheets response (which indicates row and column) #pw-group-other-actions
 * @property string $embedVer #pw-internal
 * @property FormBuilderMaker $maker #pw-internal
 * @property FormBuilderEntries $entries #pw-internal
 * @property FormBuilderPartialEntries $partialEntries #pw-internal
 * @property array $pluginActions Array of FormBuilderProcessorAction module names used as plugins to add form processing actions #pw-group-settings
 * 
 * HOOKABLE METHODS
 * ================
 * @method InputfieldForm populate(array $data, $entryID) Populate $this->form with the [name=>value] data from the given associative array.
 * @method string render($id = 0) Render the form output, or follow-up success message. If $id is populated, it is the id of existing form entry.
 * @method string renderReady(InputfieldForm $form, $formFile = '', array $vars = array()) Called when ready to render, and returns rendered output. Note the $formFile and $vars arguments are only populated in embed method D. 
 * @method void renderOrProcessReady(InputfieldForm $form, $submitType) Called when form is ready to be rendered OR processed. (0.4.7+)
 * @method bool processInput($id, $submitType) Process input for submitted form. If $id is populated, it is the id of existing form entry. 
 * @method void processInputReady(InputfieldForm $form, $submitType) Called right before $form->processInput() is called.
 * @method void processInputDone(InputfieldForm $form) Called after $form->processInput() and spam filtering is completed. 
 * @method string processInputIsSpam(InputfieldForm $form, $processed) Checks for spam and returns name of spam filter that was triggered, or blank string if not spam.
 * @method void processInputSpammed(InputfieldForm $form, $spamType) Called when form process failed due to being spammed. 
 * @method int|bool saveForm(InputfieldForm $form, $id, $submitType) Save the form to the database entry, page, or email(s) per form action settings. If $id is populated, it is the id of an existing entry being saved.
 * @method void saveFormReady(InputfieldForm $form, array $entry, array $info) Hook called when form is about to be saved, has more info in arguments than saveForm() hook. Added 0.4.5
 * @method array formToEntry(InputfieldForm $form, $id = 0, $merge = false) Given InputfieldForm, convert to $entry array (as called by saveForm method). 
 * @method int saveEntry(array $data) Save a form entry where $data is the given entry. Existing entry should have populated id property. Returns id of saved entry.
 * @method array addEntryReady(array $data, InputfieldForm $form) Called when new entry is about to be added. Return value is entry data that will be saved. 
 * @method array addedEntry(array $data, InputfieldForm $form) Hook called after new entry has been added
 * @method array updateEntryReady(array $data, InputfieldForm $form) Hook called when existing entry is about to be updated
 * @method array updatedEntry(array $data, InputfieldForm $form) Hook called after existing entry has been updated
 * @method Page|null savePage(array $data, int $status = null, array $onlyFields = null) Save given entry $data to a Page. See method comments for additional details.
 * @method array savePageInit(array $data, $status, $onlyFields) Initialize saving of a Page, returns array of settings to use. 
 * @method bool savePageCheckName(Page $page) Hook called before $page->save() to validate that page name is allowed. Returns false if save should be aborted. 
 * @method bool allowSavePageField(Page $page, $pageFieldName, $formFieldName, $value, array $entry) Allow the given field info to be saved in Page?
 * @method bool savePageField(Page $page, $name, $value, $entry) Deprecated, use allowSavePageField() hook above instead. #pw-internal
 * @method int savePageFileField(Page $page, Field $field, array $filenames, $formFieldName) Save a files field for a Page (Added 0.4.7)
 * @method void savePageReady(Page $page, array $data) Hook called right before Page is about to be saved
 * @method array savePageDone(Page $page, array $data, $isNew, array $onlyFields = null) Hook called after a page has been saved. 
 * @method bool|int emailForm(InputfieldForm $form, array $data) Email the form result to the administrator(s). Returns true on success, false on fail, 1 on cancel.
 * @method bool emailFormReady(InputfieldForm $form, FormBuilderEmail $email) Called when $email object is ready, but message not yet sent.  
 * @method bool|int emailFormResponder(InputfieldForm $form, array $data) Send auto-responder email. Returns true on success, false on fail, 1 on cancel.
 * @method bool emailFormResponderReady(InputfieldForm $form, FormBuilderEmail $email) Called when $email object ready, but message not yet sent.
 * @method void emailFormPopulateSkipFields(FormBuilderEmail $email, InputfieldForm $form) Called for all emails to specify field names to skip sending in email, i.e. `$email->setSkipFieldName($name);`
 * @method bool postAction2(array $data) Sends data to external URL specified in action2_* form settings. 
 * @method bool|string postAction2Ready($http, array $data, $method, $url, array $headers) Called when ready to send to external URL. Returns response string or boolean false on fail.
 * @method formSubmitSuccess(InputfieldForm $form) Called when form has been successfully submitted and saved. 
 * @method formSubmitError(InputfieldForm $form, array $errors) Called when there were errors that prevented successful submission of form. 
 * @method formSubmitInvalid(InputfieldForm $form, array $errors) Called when invalid submit key received, like from previously cached form, bot submitted form or CSRF error. 
 * @method string renderSubmittedLandmark() Render a markup landmark that appears after any form submit (success or error), primarily for #anchor or JS scrolling to #pw-internal
 * @method string renderSuccess($message) Render the given success message or success action string. 
 * @method string renderSuccessMessage($message, $markupTemplate = '') Render succcess message string only (called by renderSuccess). 
 * @method string renderSuccessRedirect($url) Render or execute a redirect to given $url (called by renderSuccess). 
 * @method string renderErrors(array $errors = array(), $clear = false) Render error messages. 
 * @method array renderErrorsReady(array $errors) Called when errors ready to render, hooks can optionally modify $event->return array of errors.
 * @method string renderError($error, $errorTemplate = '') Render single error message into markup.
 * @method string wrapOutput($out) Wraps all FormBuilder output
 * @method bool saveGoogleSheets(InputfieldForm $form, array $data)
 * @method array saveGoogleSheetsReady(GoogleSheets $sheets, array $row, array $data)
 *
 */

class FormBuilderProcessor extends WireData {

	/**
	 * Used when form entries should be saved to database
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagDB = 1;

	/**
	 * Used when form entries should be sent via email to administrator
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagEmail = 2;

	/**
	 * Used when form entries should have a duplicate copy sent to a 3rd party service
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagAction2 = 4;

	/**
	 * Used when entries should be saved to new pages
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagPage = 8;

	/**
	 * Used when the form should submit somewhere else (rendering all other save options invalid)
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagExternal = 16;

	/**
	 * Used when form submissions should be screened for spam
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagFilterSpam = 32;

	/**
	 * Used when form submissions should include an auto-responder email
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagResponder = 64;

	/**
	 * Used when form submissions should also save to Google Sheets
	 * 
	 * #pw-group-save-flags
	 * 
	 */
	const saveFlagGoogleSheets = 128;
	
	/**
	 * Used when modal window for admin/editing should be disabled
	 * 
	 * #pw-group-form-flags
	 *
	 */
	const formFlagNoModal = 1;

	/**
	 * Used when for is intended as an include for other forms
	 * 
	 * #pw-group-form-flags
	 * 
	 */
	const formFlagInclude = 2;

	/**
	 * Used when form is disabled for accepting new entries
	 * 
	 * #pw-group-form-flags
	 * 
	 */
	const formFlagDisabled = 4;

	/**
	 * Used when uploaded files should be included as email attachments
	 * 
	 * #pw-group-form-flags
	 * 
	 */
	const formFlagEmailFiles = 256;

	/**
	 * Used when entry ID should be included in email subjects
	 * 
	 * #pw-group-form-flags
	 * 
	 */
	const formFlagEmailSubjectId = 512;

	/**
	 * Used when edit links should be shown in form preview (0.5.7+)
	 * 
	 * #pw-group-form-flags
	 * 
	 */
	const formFlagEditLinks = 1024;
	
	/**
	 * Specifies that default reporting should be used for spam
	 * 
	 * #pw-group-spam-flags
	 *
	 */
	const spamFlagNone = 0;

	/**
	 * Specifies that spam entries should be silently discarded
	 * 
	 * #pw-group-spam-flags
	 * 
	 */
	const spamFlagSilent = 2;

	/**
	 * Specifies that we should notify the persion submitting the form that spam was detected
	 * 
	 * #pw-group-spam-flags
	 * 
	 */
	const spamFlagVerbose = 4;

	/**
	 * Specifies that we should still save spam entries but flag them as spam
	 * 
	 * #pw-group-spam-flags
	 * 
	 */
	const spamFlagEntry = 8;

	/**
	 * When partial entries are used, specifies that they should save in the session
	 * 
	 * #pw-internal
	 *
	 */
	const partialEntrySession = 0;
	
	/**
	 * When partial entries are used, specifies that they should save in the database
	 * 
	 * #pw-internal
	 *
	 */
	const partialEntryDatabase = 1;

	/**
	 * Instance of InputfieldForm created by this class
	 * 
	 * @var InputfieldForm
 	 *
	 */
	protected $form; 

	/**
	 * Keeps track of whether or not the form was successfully submitted (see isSubmitted method)
	 *
	 */
	protected $submitted = false;
	

	/**
	 * Cache of our submitKey so we don't ever generate more than one per request
	 *
	 */
	protected $submitKey = '';
	
	/**
	 * Cached result of validSubmitKey method or null when not yet known
	 *
	 * @var null
	 *
	 */
	protected $validSubmitKey = null;

	/**
	 * Fatal error messages from FormBuilderProcessor (these prevent final submission)
	 *
	 */
	protected $errors = array();

	/**
	 * Non-fatal warnings (these do not prevent final submission, but can be shown to user)
	 *
	 */
	protected $warnings = array();

	/**
	 * Errors that may only be shown to admin
	 * 
	 * @var array
	 * 
	 */
	protected $adminErrors = array();

	/**
	 * ID of inserted entry, if entry was saved to entries DB
	 *
	 */
	protected $entryID = 0;

	/**
	 * Last saved entry
	 * 
	 * @var null|array
	 * 
	 */
	protected $entry = null;

	/**
	 * @var FormBuilder
	 * 
	 */
	protected $forms;

	/**
	 * @var FormBuilderPartialEntriesDatabase|FormBuilderPartialEntriesSession
	 * 
	 */
	protected $partialEntries;

	/**
	 * Markup to append to the form render
	 * 
	 * @var string
	 * 
	 */
	protected $appendMarkup = '';

	/**
	 * Initialization error messages
	 * 
	 * @var array
	 * 
	 */
	protected $initErrors = array();

	/**
	 * @var int|bool|null
	 * 
	 */
	protected $submitType = null;

	/**
	 * Non-false when spam was detected (either true or name of spam filter)
	 * 
	 * @var bool|string
	 * 
	 */
	protected $isSpam = false;
	
	/**
	 * @var FormBuilderMaker
	 *
	 */
	protected $maker;

	/**
	 * @var FormBuilderProcessorSavePage|null
	 * 
	 */
	protected $pageSaver = null;

	/**
	 * @var FormBuilderProcessorSpam|null
	 * 
	 */
	protected $spammer = null;

	/**
	 * Page that was created/saved when applicable
	 * 
	 * @var null|Page
	 * 
	 */
	protected $savePage = null;

	/**
	 * Construct the FormBuilderProcessor
	 *
	 * @param FormBuilderForm $fbForm
	 * @param array $options May be any property that is set in the init() method
	 *
	 */
	public function __construct(FormBuilderForm $fbForm, array $options = array()) {
		parent::__construct();

		$wire = $fbForm->forms->wire();
		$wire->wire($this);
		$this->forms = $wire->wire('forms');
		
		$path = __DIR__ . '/';
		require_once($path . 'FormBuilderMaker.php');
		require_once($path . 'FormBuilderPartialEntries.php');
		
		$this->maker = new FormBuilderMaker($this);
	
		if($fbForm->partialEntryType == self::partialEntryDatabase) {
			require_once($path . 'FormBuilderPartialEntriesDatabase.php');
			$this->partialEntries = new FormBuilderPartialEntriesDatabase($this);
		} else {
			require_once($path . 'FormBuilderPartialEntriesSession.php');
			$this->partialEntries = new FormBuilderPartialEntriesSession($this);
		}
		
		$this->init();
		if(!empty($options)) $this->setArray($options);	
		$this->setFbForm($fbForm);
	}

	/**
	 * Initialize the FormBuilderProcessor's configuration variables
	 *
	 */
	protected function init() {
		
		// show input[type=hidden] as type=text instead?
		$this->set('showHidden', false);

		// flags that indicate what actions should occur at form save time
		$this->set('saveFlags', self::saveFlagDB);

		// require a unique session key for each form submission (for security)
		$this->set('skipSessionKey', false); 

		// name of the form, used for auto generated email subject if needed
		$this->set('formName', ''); 

		// text that appears on the submit button
		$this->set('submitText', 'Submit');

		// name of field that, when populated, invalidates the form submission
		$this->set('honeypot', '');

		// array containing list of field names and required answers
		$this->set('turingTest', array());
		
		// keywords (1 per line) that flag a form submission as spam
		$this->set('spamWords', array()); 
	
		// seconds required between render and submit for form to be not-spam
		$this->set('spamTimer', 0); 
	
		// spam mode: 0=none, 2=silent, 4=verbose, 8=spam entry
		$this->set('spamFlags', 0); 
	
		// Name of WireMail module to use for sending, 'WireMail' for native PHP mail() or blank for auto-detect
		$this->set('mailer', $this->forms ? $this->forms->mailer : '');

		// email address to send form submissions to, may also be multiple (1 per line) or conditional (1 condition per line)
		$this->set('emailTo', ''); 		

		// email address (or field name where it resides) to use as the "reply-to" address
		$this->set('emailFrom', '');

		// The email "from" address (if different from $forms->fromEmail)
		$this->set('emailFrom2', ''); 
	
		// Email from "name", typically used only if populated and emailFrom is not a field
		$this->set('emailFromName', '');

		// subject of email that gets sent
		$this->set('emailSubject', 'Form Submission'); 
	
		// field name (not email address) that WILL contain the submittor's email address (where the responder should be sent)
		$this->set('responderTo', '');

		// Email address that the responder email should be from (if different from $forms->fromEmail)
		$this->set('responderFrom', '');
	
		// Responder from "name"
		$this->set('responderFromName', '');
		
		// Responder reply-to address
		$this->set('responderReplyTo', '');

		// Subject line for the responder email
		$this->set('responderSubject', '');

		// Body for the responder email
		$this->set('responderBody', '');

		// URL to redirect to on successful form submission
		$this->set('successUrl', ''); 

		// message to display on successful form submission, assuming no successUrl was set
		$this->set('successMessage', $this->_('Thank you, your form has been submitted.')); 

		// message to display when a form error occurred
		$this->set('errorMessage', $this->_('One or more errors prevented submission of the form. Please correct and try again.')); 
		
		$this->set('dupMessage', $this->_('This form was already submitted.')); 

		// URL to send duplicate submission to
		$this->set('action2', '');

		// array of name=value to add to duplicate submission
		$this->set('action2_add', array()); 

		// array of field names to remove from duplicate submission
		$this->set('action2_remove', array()); 

		// array of field names rename before duplicate submission
		$this->set('action2_rename', array()); 

		// CSV string containing field names of: "name,email,content" (in that order)
		$this->set('akismet', '');

		// allow form field values to be pre-set from GET variables?
		$this->set('allowPreset', false); 
	
		// remember input values?
		$this->set('useCookies', false);
		
		// embed key for matching request version to response
		$this->set('embedVer', $this->forms->getEmbedVersion());
		
		// validate quantity of fields as part of submitKey ?	
		$this->set('validateNumFields' , false);

		// settings specific to saving pages from submitted forms
		parent::set('savePageParent', 0); 	// id of parent page
		parent::set('savePageTemplate', ''); 	// name of template
		parent::set('savePageFields', array()); 	// array of 'pw_field_id' => 'form_field_name'
		parent::set('savePageSubfields', '');
		parent::set('savePageStatus', 0); 	// status of saved page (0 = don't save page now)
		parent::set('savePageAdjustName', true); // adjust page name as needed to make it unique?
	
		// settings to specific to saving fields in Google sheets	
		$this->set('googleSpreadsheetFields', array());
		$this->set('googleSpreadsheetUrl', '');
		$this->set('googleSheetsResponseField', '');
	
		// form framework, if in use
		parent::set('framework', ''); 
	
		// FormBuilerForm object, if set
		parent::set('fbForm', null);
		
		// FormBuilderRender object, if set
		parent::set('fbRender', null);
		
		parent::set('pluginActions', array()); 

		// most of the frameworks require this, those that don't (Legacy) set it manually in their constructor
		$config = $this->wire()->config;
		$config->inputfieldColumnWidthSpacing = 0;
	}

	/**
	 * Set form processor setting
	 * 
	 * #pw-internal
	 * 
	 * @param string $key
	 * @param mixed $value
	 * @return WireData
	 * 
	 */
	public function set($key, $value) {
		if($key === 'savePageParent' && !is_int($value)) {
			// something other than parent ID integer being set to savePageParent
			if(ctype_digit("$value")) {
				// works for string or Page object
				$value = (int) "$value"; 
			} else if(is_string($value) && strpos($value, '/') !== false) {
				// page path
				$value = $this->wire()->pages->get($value);
			}
		} else if($key === 'savePageTemplate' && (!is_string($value) || ctype_digit("$value"))) {
			// something other than template name being set to savePageTemplate
			if($value instanceof Template) {
				$value = $value->name;
			} else if(ctype_digit("$value")) {
				$value = $this->wire()->templates->get((int) "$value"); 
				$value = $value instanceof Template ? $value->name : '';
			}
		} 
		return parent::set($key, $value); 
	}

	/**
	 * Get property
	 * 
	 * #pw-internal
	 * 
	 * @param string $key
	 * @return mixed
	 * 
	 */
	public function get($key) {
		if($key === 'maker') return $this->maker;
		if($key === 'entries') return $this->entries();
		if($key === 'partialEntries') return $this->partialEntries;
		return parent::get($key);
	}

	/**
	 * Set the FormBuilderForm instance
	 * 
	 * #pw-internal
	 * 
	 * @param FormBuilderForm $fbForm
	 * 
	 */
	public function setFbForm(FormBuilderForm $fbForm) {
		$this->set('fbForm', $fbForm);
		$this->initForm($fbForm);
	}

	/**
	 * Initialize a FormBuilder form and create the associated InputfieldForm
	 * 
	 * @param FormBuilderForm $fbForm
	 * 
	 */
	protected function initForm(FormBuilderForm $fbForm) {

		$this->set('id', $fbForm->id);
		$this->set('formName', $fbForm->name);
		$this->set('skipSessionKey', $fbForm->skipSessionKey);
		$this->errors = array(); // ensure errors are clear
		$this->warnings = array();
	
		try {
			$fbRender = $fbForm->getFbRender();
			if($fbRender) $this->setFbRender($fbRender);

			$this->form = $this->maker->makeInputfieldForm($fbForm);
			
			if($this->maker->hasPagination()) {
				if($this->maker->getPageNumToRender() > $this->maker->getNumPaginations()) {
					throw new FormBuilderException($this->_('Requested pagination is out of bounds'));
				}
				$this->partialEntries->init();
				$this->form->addClass('FormBuilderPagination');
				//$this->partialEntries->submitData($this->maker->submitData(true));
			}
		} catch(FormBuilderException $e) {
			$this->initError($e->getMessage());
		}

		// load plugin actions
		$pluginActions = array();
		foreach($this->pluginActions as $moduleName) {
			/** @var FormBuilderProcessorAction $module */
			$module = $this->wire()->modules->getModule($moduleName);
			if(!$module instanceof FormBuilderProcessorAction) continue;
			$settings = $fbForm->get($moduleName);
			$module->processor($this);
			$module->form($this->form);
			$module->fbForm($fbForm);
			if(is_array($settings)) $module->setArray($settings);
			$pluginActions[$moduleName] = $module;
			if(!$module->isEnabled()) continue;
			if($this->entry) $module->entry($this->entry);
			$module->actionReady();
		}
		$this->pluginActions = $pluginActions;
		$this->executePluginActions('formReady');
	}
	
	/**
	 * Set the FormBuilderRender instance
	 * 
	 * #pw-internal
	 * 
	 * @param FormBuilderRender $renderer
	 * 
	 */
	public function setFbRender(FormBuilderRender $renderer) {
		$this->set('fbRender', $renderer);
	}
	
	/**
	 * Populate the form with the key=value data (or form entry) given in the array
	 * 
	 * #pw-group-entries
	 * 
	 * @param array $data key=value associative array or form entry
	 * @param int $entryID The id of the entry the data is from
	 * @return InputfieldForm Form that was populated
	 *
	 */
	public function ___populate(array $data, $entryID = 0) {
		$entryID = (int) $entryID; 
		$this->setEntry($data);
		$this->sessionSet('entryID', $entryID);
		$this->maker->populateForm($this->form, $data, $entryID);
		return $this->form;
	}

	
	/*****************************************************************************************************
	 * FORM RENDERING
	 *
	 */
	
	/**
	 * Return the rendered form output, whether an actual form or the success message after submitted.
	 * 
	 * #pw-group-rendering
	 *
	 * @param int|null $id Optional ID of entry, if it already exists 
	 * @return string
	 *
	 */
	public function ___render($id = null) {

		if($id === null) $id = $this->getEntryID();
		$entryID = $id;
		unset($id);
	
		$input = $this->wire()->input;
		$config = $this->wire()->config;
		$modules = $this->wire()->modules;
		$user = $this->wire()->user;
		$page = $this->wire()->page;

		$form = $this->form;
		$fbForm = $this->fbForm;
		$fileEmbedD = $config->paths->templates . "FormBuilder/form-$this->formName.php";
		$submitType = $this->getSubmitType();
		$isEditor = $user->hasPermission('form-builder');
		$inAdmin = $page->template->name === 'admin';
		$isPreview = $isEditor && ($input->get('preview') || $input->post('FormBuilderPreview'));
		$isExportD = $input->get('export_d') && $isEditor;
		$isEmbedD = !$isPreview && !$inAdmin && is_file($fileEmbedD);
		$isDisabled = $fbForm->hasFlag(self::formFlagDisabled);
		$framework = null;
		$out = $isEmbedD ? '' : "\n<!-- " . FormBuilderMain::RCD . " -->\n";
		
		$form->protectCSRF = !$this->skipSessionKey;
		$this->sessionSet('formID', $this->id); // @todo does anything still use this?

		if(!$this->forms->forms()->isValidLicense()) {
			$this->initError($this->_('No valid product key detected'));
		}

		if(!$fbForm->hasPermission('form-submit')) {
			$this->initError($this->_('This form is not available at your access level.'));
		}
		
		if($isDisabled && !$isPreview) {
			$this->initError($this->_('This form is disabled.'));
		}

		if($this->useCookies) {
			$form->addClass('FormBuilderUseCookies');
			/** @var JqueryCore $jQuery */
			$jQuery = $modules->get('JqueryCore');
			$jQuery->use('cookie');
		}
		
		// load the framework used for this form
		if(!$this->isAdmin()) {
			if($this->framework) $fbForm->framework = $this->framework;
			$framework = $this->forms->getFramework($fbForm);
			if($framework) {
				$framework->ready();
				$framework->load();
				$form->addClass($framework->className());
			}
		}
		
		if(count($this->initErrors)) {
			return $this->wrapOutput($this->renderErrors($this->initErrors));
		}
		
		if($submitType === FormBuilderMaker::submitTypeNone) {
			// the form was not submitted in this request
			$this->clearErrors();

		} else if($submitType === FormBuilderMaker::submitTypeInvalid) {
			// attempted but failed submit
			if(!count($this->errors)) $this->addError($this->_('Invalid form submission'));
			$this->formSubmitInvalid($form, $this->adminErrors);

		} else if($submitType) {
			// successful submit: final, next, prev or retry
			$out .= $this->renderSubmittedLandmark();
			// process submitted data
			$this->executePluginActions('processReady');
			$processInputResult = $this->processInput($entryID, $submitType);
			if($processInputResult === true) {
				// true: successful final submit (also sets $this->submitted === true)
				if(!$this->isSpam) $this->formSubmitSuccess($this->form);
				if($this->successUrl) {
					// if there is a success URL, redirect to it (not typically used)
					$this->wire()->session->location($this->successUrl);
				} else if($isEmbedD) {
					// control will be passed to the $formFile
				} else {
					// render success message
					return $this->wrapOutput($out . $this->renderSuccess($this->successMessage));
				}
				// note: processInput() method calls formSubmitError() for all error conditions
			} else if($processInputResult === false) {
				// false: form was submitted but there were errors
			} else if(is_int($processInputResult)) {
				// 0: no errors, but a non-final paginated submit
			} else if($processInputResult === null) {
				// null: errors occurred during form save
			}
			
			// these two can be changed when pagination is active, so get fresh copies
			$form = $this->getInputfieldsForm();
		}
	
		$errors = array_merge($this->getErrors(), $this->getWarnings());

		// give the form a unique & predictable ID attribute
		$form->attr('id', 'FormBuilder_' . $form->name);
		$form->addClass('FormBuilder'); 
		$form->addClass('InputfieldNoFocus');
		$form->appendMarkup .= $this->renderSubmitKey($isEmbedD ? '{submitKey}' : '') . $this->appendMarkup;
		
		if($isExportD) {
			// generate the embed method D file
			$formOut = $this->renderExportEmbedMethodD($form, $framework);
			
		} else if($isPreview) {
			// we are in preview mode with an admin/editor user
			if($isDisabled) $errors[] = $this->_('This form is disabled (shown only for admin preview purposes).');
			$this->executePluginActions('renderReady');
			$formOut = $this->renderPreview($form);

		} else if($isEmbedD) {
			// we are rendering from a custom markup file in /site/templates/FormBuilder/	
			$this->clearErrors();
			$this->executePluginActions('renderReady');
			$formOut = $this->renderEmbedMethodD($form, $fileEmbedD, $framework, $this->submitted, $errors);
			$errors = array();

		} else {
			// normal form render
			$this->executePluginActions('renderReady');
			$formOut = $this->renderReady($form);
		}

		$errors = array_unique(array_merge($errors, $this->getErrors(), $this->getWarnings()));
		if(count($errors)) $out .= $this->renderErrors($errors);
		$this->clearErrors();
		$out .= $formOut;

		if($this->saveFlags & self::saveFlagFilterSpam) $this->spammer()->rendered($out);

		return $this->wrapOutput($out);
	}

	/**
	 * Render the preview as used in the FormBuilder admin
	 * 
	 * @param InputfieldForm $form
	 * @return string
	 * 
	 */
	protected function renderPreview(InputfieldForm $form) {
		$out = $this->renderReady($form);
		
		// add a hidden input for JS detection to add edit links to form fields
		$p = $this->wire()->pages->get("template=admin, name=" . FormBuilderMain::name);
		if(!$p->id) return $out;


		if(!$this->fbForm->hasFlag(self::formFlagEditLinks)) return $out;
		$editLabel = $this->wire()->sanitizer->entities1($this->_('EDIT'));
		
		$out = str_replace(
			"</form>",
			"<input type='hidden' title='$editLabel' name='FormBuilderPreview' " . 
				"id='FormBuilderPreview' value='{$p->url}editField/?id=$this->id&name=' />" .
			"\n</form>",
			$out
		);
		
		return $out;
	}

	/**
	 * Render an embed method D form file
	 * 
	 * @param InputfieldForm $form
	 * @param string $formFile
	 * @param FormBuilderFramework|null $framework
	 * @param bool|int $submitType
	 * @param array $errors
	 * @return string
	 * 
	 */
	protected function renderEmbedMethodD(InputfieldForm $form, $formFile, $framework, $submitType, array $errors) {
		
		$values = array();
		$labels = array();
		$descriptions = array();
		$notes = array();
		$sanitizer = $this->wire()->sanitizer;
		$submitKey = $this->maker()->makeSubmitKey($this->form);
		$submitted = $submitType === true; 

		foreach($errors as $key => $error) {
			$errors[$key] = $sanitizer->entities($error);
		}

		foreach($form->getAll() as $inputfield) {
			/** @var Inputfield $inputfield */
			$name = $inputfield->attr('name');
			$value = $inputfield->attr('value');
			if(is_object($value)) $value = (string) $value;
			$values[$name] = $value;
			$labels[$name] = $sanitizer->entities($inputfield->label);
			$descriptions[$name] = $sanitizer->entities($inputfield->description);
			$notes[$name] = $sanitizer->entities($inputfield->notes);
			if($inputfield->className() == 'InputfieldSubmit') $labels[$name] = $sanitizer->entities($value);
		}

		$out = $this->renderReady($form, $formFile, array(
			'submitted' => $submitted,
			'errors' => $errors,
			'values' => $values,
			'labels' => $labels,
			'descriptions' => $descriptions,
			'notes' => $notes,
			'form' => $form,
			'fbForm' => $this->fbForm,
			'fbRender' => $this->fbRender,
			'processor' => $this,
			'framework' => $framework,
			'successMessage' => $submitted ? $sanitizer->entities($this->successMessage) : '',
			'submitKey' => $submitKey,
		));

		if(!strpos($out, $submitKey)) { 
			if(strpos($out, '_submitKey')) {
				$re = '!<input\s+type=["\']hidden["\']\s+name=["\']_submitKey["\']\s+value=["\'][^"\']+["\']\s?/?>!';
				$out = preg_replace($re, $this->renderSubmitKey($submitKey), $out);
			} else {
				$out = str_replace('</form>', $this->renderSubmitKey($submitKey) . '</form>', $out); 
			}
		}
		
		return $out;
	}

	/**
	 * Export an embed method D file (this is only used on the admin side)
	 * 
	 * @param InputfieldForm $form
	 * @param FormBuilderFramework|null $framework
	 * @return string
	 * 
	 */
	protected function renderExportEmbedMethodD(InputfieldForm $form, $framework) {
		
		$out = '';
		$formFile = null;
		$hasPagination = null;
		$texts = array(
			'labels' => array(), 
			'descriptions' => array(), 
			'notes' => array()
		);
		
		foreach($form->getAll() as $inputfield) {
			/** @var Inputfield $inputfield */
			$texts['labels'][$inputfield->name] = $inputfield->label;
			$texts['descriptions'][$inputfield->name] = $inputfield->description;
			$texts['notes'][$inputfield->name] = $inputfield->notes;
			if($inputfield->label) $inputfield->label = "{pwfb:labels:$inputfield->name}";
			if($inputfield->description) $inputfield->description = "{pwfb:descriptions:$inputfield->name}";
			if($inputfield->notes) $inputfield->notes = "{pwfb:notes:$inputfield->name}";
			if($inputfield->className() == 'InputfieldSubmit') {
				$texts['labels'][$inputfield->name] = $inputfield->attr('value');
				$inputfield->attr('value', "{pwfb:labels:$inputfield->name}");
			}
			if($inputfield->className() == 'InputfieldFormBuilderPageBreak') {
				$hasPagination = true;
			}
		}
		
		if($hasPagination) {
			$out = 
				"<h3>" . $this->_('Form export fail') . "</h3>" .
				$this->_('Forms with pagination cannot use embed method D. Please use embed A, B or C.'); 
		} else {
			$out .= $this->renderReady($this->form);
			include_once(__DIR__ . '/FormBuilderMarkup.php');
			$markup = new FormBuilderMarkup($out, $form, $framework, $texts);
			$cachePath = $this->wire()->config->paths->cache . 'FormBuilder/';
			$exportFile = $cachePath . "form-$this->formName.php";
			$markup->saveTo($exportFile);
			$out = 
				"<h3>" . $this->_('Form Markup Exported:') . "</h3>" .
				"<p>$exportFile</p>";
		}
		
		$out =
			"<div style='text-align:center;font-family:sans-serif;'>" .
			$out . 
			"<p><small>" . $this->_('You may close this window.') . "</small></p>" .
			"</div>";
		
		return $out;
	}

	/**
	 * Hook called right before form is rendered, and it returns the rendered form output
	 * 
	 * - Hook before this method to modify anything in the $form, such as populating field values. 
	 * - Hook after this method to directly modify the returned form output HTML. 
	 * 
	 * As an example, you might hook this method to pre-populate values for a form.
	 * In this example below, if a user is logged in, we'll pre-populate their email address in the
	 * appropriate field named "email":
	 * ~~~~~
	 * $forms->addHookBefore('FormBuilderProcessor::renderReady', function($event) {
	 *   $form = $event->arguments(0);
	 *   $user = $event->wire('user');
	 *   if(!$user->isLoggedIn()) return; // if not logged in, exit now
	 *   // see if there a field in the form named 'email'
	 *   $inputfield = $form->getChildByName('email');
	 *   // if there is an email field and it's empty, populate user's email
	 *   if($inputfield && $inputfield->isEmpty()) {
	 *     $inputfield->attr('value', $user->email);
	 *   }
	 * });
	 * ~~~~~
	 * 
	 * #pw-hooker
	 * #pw-group-rendering
	 *
	 * @param InputfieldForm $form Form to render
	 * @param string $formFile File to use to render form, only present for embed method D.
	 * @param array $vars Variables to provide to $formFile, only present for embed method D
	 * @return string
	 * 
	 */
	public function ___renderReady($form, $formFile = '', array $vars = array()) {
		
		$this->renderOrProcessReady($form, FormBuilderMaker::submitTypeNone);
		
		if($this->saveFlags & self::saveFlagFilterSpam) $this->spammer()->renderReady($form);

		if($formFile) {
			return wireRenderFile($formFile, $vars);
		} 

		if($form->children()->count() < 2) {
			$btn = $form->child();
			if($btn instanceof InputfieldSubmit) {
				$form->error($this->_('Form has no fields'));
				$form->remove($btn);
			}
		}
		
		$form->columnWidthSpacing = (int) $this->wire()->config->inputfieldColumnWidthSpacing;

		if(!$form->hasClass('InputfieldFormNoWidths')) {
			$classes = InputfieldWrapper::getClasses();
			$classes = explode(' ', $classes['form']);
			if(!in_array('InputfieldFormNoWidths', $classes)) $form->addClass('InputfieldFormWidths');
		}

		// Embed A/B/C: if current request doesn't use a trailing slash, specifically set the form action attribute
		$inputUrl = $this->wire()->input->url();
		if(substr($inputUrl, -1) !== '/') $form->attr('action', $inputUrl);
	
		if($this->partialEntries->active) {
			$this->partialEntries->renderReady($form);
		}
		
		return $form->render();
	}

	/**
	 * Hook called when form is ready to be rendered OR processed
	 * 
	 * Use this when you would otherwise hook both renderReady() and processInputReady()
	 * 
	 * #pw-hooker
	 * #pw-group-rendering
	 * 
	 * @param InputfieldForm $form
	 * @param int $submitType One of the FormBuilderMaker::submitType* constants
	 * @since 0.4.7
	 * @see renderReady(), processInputReady()
	 * 
	 */
	public function ___renderOrProcessReady($form, $submitType) { 
		if($submitType === FormBuilderMaker::submitTypePrev) {
			// required fields are not required if clicking to previous pagination
			foreach($form->getAll() as $f) {
				/** @var Inputfield $f */
				if($f->required) $f->required = false;
			}
		}
	}
	
	/**
	 * Wraps all FormBuilder output
	 * 
	 * #pw-group-rendering
	 *
	 * @param string $out Output to wrap
	 * @return string
	 *
	 */
	public function ___wrapOutput($out) {
		return "<div class='FormBuilder FormBuilder-$this->formName FormBuilder-$this->id'>\n$out\n</div><!--/.FormBuilder-->";
	}

	/** 
	 * Render the submitKey in a hidden form field, ready to be output
	 * 
	 * #pw-group-rendering
	 *
	 * @param string $submitKey Supply existing submitKey to only render the input for it
	 * @return string
	 *
	 */
	public function renderSubmitKey($submitKey = '') {
		if(empty($submitKey)) $submitKey = $this->maker->makeSubmitKey($this->form);
		return "<input type='hidden' name='_submitKey' value='$submitKey' />";
	}

	
	/*****************************************************************************************************
	 * PROCESS FORM INPUT
	 *
	 */

	/**
	 * Process the input for a submitted form
	 * 
	 * #pw-hooker
	 * #pw-group-processing
	 *
	 * @param int $id Optional id of entry, if it already exists
	 * @param int|bool $submitType Type of submission (true: final submit, 1=next pagination, -1=previous pagination)
	 * @return bool|int|null True on final submit success, false on errors preventing save, 0 on paginated submit, null on errors during save
	 *
	 */
	protected function ___processInput($id, $submitType) {

		$entryID = $id; 
		$isFinalSubmit = $submitType === FormBuilderMaker::submitTypeFinal;
		$partialEntries = $this->partialEntries;
		$maker = $this->maker;
		$hasPagination = $maker->hasPagination();
		$input = $this->wire()->input;
		$spamFlags = (int) $this->spamFlags;

		// check for spam before process input (used by honeypot filters)
		$spam = $this->processInputIsSpam($this->form, false);
		if($spam) {
			// check if we can exit early
			if(!($spamFlags & self::spamFlagEntry)) {
				if(!($spamFlags & self::spamFlagVerbose)) return true;
			}
		}	
		
		// let the form process itself
		$this->processInputReady($this->form, $submitType); 
		$this->form->processInput($input->post);

		if($isFinalSubmit) {
			$spam = $this->processInputIsSpam($this->form, true); 
			if($spam) {
				if($spamFlags & self::spamFlagEntry) {
					// save as entry but flagged as spam
				} else if(!count($this->getErrors())) {
					return true; // silent fail
				}
			}
		}

		$this->processInputDone($this->form);
		
		if($hasPagination) { 
			$submitType = $partialEntries->processPagination($this->form, $submitType);
			if($isFinalSubmit) $isFinalSubmit = $partialEntries->finishPagination($this->form);
		}
	
		if($submitType === FormBuilderMaker::submitTypeRetry) {
			$this->addError($this->_('The session may have expired so we have started new one - please try to submit this form again.'));
		} else if($submitType === FormBuilderMaker::submitTypeDuplicate) {
			$this->addError($this->dupMessage); 
		}
		
		$errors = $this->getErrors();
		
		// if errors occurred then trigger error hooks and return
		if(count($errors)) {
			// errors occurred
			$this->formSubmitError($this->form, $errors);
			return false;
		} else if($hasPagination && !$isFinalSubmit) {
			// no errors, but a pagination was submitted
			return 0;
		}

		// save the form
		$entryID = $this->saveForm($this->form, $entryID, $submitType);
		if(is_int($entryID)) $this->entryID = $entryID;

		// one more check for errors after saveForm()
		$errors = $this->getErrors(); 
		if(count($errors)) {
			$this->formSubmitError($this->form, $errors);
			return null;
		}

		return true; 
	}

	/**
	 * Hook called right before input is processed
	 * 
	 * #pw-hooker
	 * #pw-group-processing
	 * 
	 * @param InputfieldForm $form
	 * @param int $submitType One of the FormBuilderMaker::submitType* constants
	 * 
	 */
	protected function ___processInputReady(InputfieldForm $form, $submitType) { 
		$this->renderOrProcessReady($form, $submitType);
	}

	/**
	 * Hook called immediately after input is processed 
	 * 
	 * In the example below, we'll refuse subscriptions from hotmail.com since they've all
	 * been spam accounts lately:
	 * ~~~~~
	 * $forms->addHook('FormBuilderProcessor::processInputDone', function($e) {
	 *   $form = $e->arguments(0);
	 *   if($form->name != 'subscribe') return; // make it apply only to "subscribe" form
	 *   $field = $form->getChildByName('email');
	 *   $email = $field->attr('value');
	 *   if(stripos($email, '@hotmail.com')) {
	 *     $field->error('Please use a non-hotmail email address');
	 *   }
	 * });
	 * ~~~~~
	 * 
	 * #pw-hooker
	 * #pw-group-processing
	 * 
	 * @param InputfieldForm $form
	 * 
	 */	
	protected function ___processInputDone(InputfieldForm $form) { }

	/**
	 * Does given processed form contain spam?
	 * 
	 * - Returns name of spam filter that was triggered if yes. 
	 * - Returns blank string if no. 
	 * - This is called twice: once before input processed, once after.
	 * 
	 * Note: form will fail silently if spam is detected, unless spam filter adds $form->error().
	 * 
	 * #pw-hooker
	 * #pw-group-spam
	 * 
	 * @param InputfieldForm $form
	 * @param bool $processed Has input been processed yet?
	 * @return string
	 * @since 0.4.7
	 * 
	 */
	protected function ___processInputIsSpam(InputfieldForm $form, $processed) {
		$spam = '';
		if($this->saveFlags & self::saveFlagFilterSpam) {
			$spam = $this->spammer()->isSpam($form, $processed);
			if($spam) $this->processInputSpammed($form, $spam);
		}
		return $spam;
	}
	
	/**
	 * Hook called when processInput fails due to being spammed
	 * 
	 * #pw-hooker
	 * #pw-group-spam
	 *
	 * @param InputfieldForm $form
	 * @param string $spamType Name of spam filter that was triggered (i.e. honeypot, akismet, turingTest, keywords)
	 *
	 */
	public function ___processInputSpammed(InputfieldForm $form, $spamType) {
		$this->isSpam = $spamType ? $spamType : true;
		if($this->spamFlags & self::spamFlagVerbose) {
			$error = $this->_('Spam filter has been triggered');
			if($spamType && $this->wire()->user->isSuperuser()) $error .= " ($spamType)";
			$this->addError($error);
		}
	}

	/**
	 * Was posted submit key valid?
	 * 
	 * #pw-internal
	 * #pw-group-submit
	 *
	 * @param array $options
	 *  - `testOnly` (bool): Only test that the form name is present in submitKey? (default=false)
	 *  - `verbose` (bool): Be verbose with admin error messages (default=true)
	 *  - `getError` (bool): Return error message (string) rather than false when error occurs? (default=false)
	 *  - `getErrorName` (bool): Return error name (string) rather than false when error occurs? (default=false)
	 * @return bool|string
	 *
	 */
	public function validSubmitKey($options = array()) {

		$defaults = array(
			'testOnly' => false,
			'verbose' => true,
			'getError' => false,
			'getErrorName' => false,
		);

		if(!is_array($options)) $options = array('testOnly' => $options);
		$options = array_merge($defaults, $options);

		// return cached value if available
		if($this->validSubmitKey === true) return true;
		if($this->validSubmitKey === false && !$options['getError'] && !$options['getErrorName']) return false;

		// first check if form posted
		$submitKey = $this->wire()->input->post('_submitKey');
		$a = $this->maker->parseSubmitKey($submitKey);
		$sessionKeyLast = $this->sessionGet('sessionKey');
		$error = '';

		$errors = array(
			'key-missing' => 'Missing submit key',
			'key-short' => 'Submit key is too short',
			'wrong-form' => 'Wrong form name',
			'wrong-qty' => 'Number of fields in submit key does not match number in form',
			'missing-0' => 'Skip value "0" expected but not present in submit key',
			'duplicate' => 'One-time-use value in submit key duplicates previously used one',
			'wrong-key' => 'One-time-use value in session does not match one submitted with form',
		);

		if($submitKey === null || !strlen($submitKey)) {
			$error = 'key-missing';

		} else if($a['qty'] < 3) {
			$error = 'key-short';

		} else if($a['formName'] !== $this->formName) {
			$error = 'wrong-form';

		} else if($options['testOnly']) {
			// only testing for valid form name

		} else if($this->validateNumFields && $a['numFields'] != count($this->form->children)) {
			$error = 'wrong-qty';

		} else if($this->skipSessionKey) {
			// session key not in use, so a '0' is substituted
			// if($a['sessionKey'] != "0") $error = 'missing-0';
			if($this->form) $this->form->protectCSRF = false;

		} else if($a['sessionKey'] === $sessionKeyLast) {
			// SUCCESS session key matched
			$this->sessionRemove('sessionKey');
			$this->sessionSet('sessionKeyLast', $sessionKeyLast);

		} else if($a['sessionKey'] === $this->sessionGet('sessionKeyLast')) {
			// check if its a previous submit key, perhaps they just double submitted? 
			$this->addError($this->dupMessage, true);
			$error = 'duplicate';

		} else {
			if($this->wire()->user->isSuperuser()) $this->addError(print_r($a, true) . ' ... ' . $sessionKeyLast);
			$error = 'wrong-key';
		}

		if($error) {
			$this->validSubmitKey = false;
			$message = "$error: " . $errors[$error];
			if($options['verbose']) $this->adminError($message);
			if($options['getErrorName']) return $error;
			if($options['getError']) return $message;
		} else {
			$this->validSubmitKey = true;
		}

		return $this->validSubmitKey;
	}

	
	/*****************************************************************************************************
	 * SAVE FORM
	 *
	 */

	/**
	 * Save the form to the database entry, page, or email(s) per form action settings
	 * 
	 * #pw-hooker
	 * #pw-group-processing
	 *
	 * @param InputfieldForm $form
	 * @param int|array $entry Optional id of entry (or entry array), if it already exists, 0 if not
	 * @param int|bool $submitType Submit type (default=null, which makes it ask from getSubmitType() method in this class)
	 * @return int ID of inserted entry (if saving to entries database) or boolean true if not.
	 *
	 */
	public function ___saveForm(InputfieldForm $form, $entry = 0, $submitType = null) {
		
		$entryID = 0;
		$hasPagination = $this->maker->hasPagination();
		$formPaginated = null;
		$saveFlags = $this->saveFlags;
		$hasEntry = false;

		if($submitType === null) $submitType = $this->getSubmitType();

		if(is_array($entry) && !empty($entry)) {
			$id = isset($entry['id']) ? (int) $entry['id'] : 0;
			$data = $entry;
		} else {
			$id = is_array($entry) ? 0 : (int) $entry;
			$data = $this->formToEntry($form, $id, $id > 0);
		}
		unset($entry);
		
		$this->saveFormReady($form, $data, array(
			'hasPagination' => $hasPagination, 
			'saveFlags' => $saveFlags, 
			'entryID' => $id, 
			'submitType' => $submitType,
			'isFinalSubmit' => ($submitType === FormBuilderMaker::submitTypeFinal),
		));
		
		// save the form to a page (when no pagination)
		if(($saveFlags & self::saveFlagPage) && !$hasPagination && !$this->isSpam) {
			$data['_savePage'] = (int) ((string) $this->savePage($data));
			if($data['_savePage']) $data['_savePageTime'] = time();
		}

		// save the form to the DB
		if($this->saveFlags & self::saveFlagDB) {
			if($this->isSpam) {
				$entryFlags = isset($data['entryFlags']) ? $data['entryFlags'] : 0;
				$entryFlags = $entryFlags | FormBuilderEntries::flagSpam;
				$data['entryFlags'] = $entryFlags;
			}
			if($hasPagination) {
				// final pagination save
				$this->entry = $this->partialEntries->save($form, $data, true);  // !!!
				if($this->entry) $entryID = $this->entry['id'];
				$saveFlags = $saveFlags & ~self::saveFlagDB;
			} else {
				// regular entry save (saveEntry populates $this->entry)
				$entryID = $this->saveEntry($data);
			}
			$data = $this->entry;
			$hasEntry = true;
		}

		// early exit when spam detected (only save spam entry)
		if($this->isSpam) return $entryID; 
	
		// get entire form for use in all remaining actions
		if($hasPagination && $hasEntry && $saveFlags) {
			$formPaginated = $form;
			$form = $this->maker()->makeInputfieldForm($this->fbForm, -1); // -1=all paginations
			$this->maker()->populateForm($form, $data, $entryID);
			$this->setInputfieldsForm($form);
		}
		
		// save the form to a page (when pagination present)
		if(($saveFlags & self::saveFlagPage) && $hasPagination) {
			$data['_savePage'] = (int) ((string) $this->savePage($data));
			if($data['_savePage']) {
				$data['_savePageTime'] = time();
				if(!empty($data['id'])) $this->saveEntry($data); // update already saved entry
			}
		}

		// entryID is not saved in DB and only used by some hooks (same as $data['id'])
		$data['entryID'] = $entryID; 
		
		// Email the form to recipient(s) if applicable
		if($this->saveFlags & self::saveFlagEmail) {
			$emailResult = $this->emailForm($form, $data);
			if($emailResult === true) {
				// success
			} else if($emailResult === 1) {
				// cancelled (by hook or missing emailTo address)
			} else if($emailResult === 0) {
				// no email address to send to
			} else if($emailResult === false) {
				// failed
				$this->addWarning(
					$this->_('Unable to verify successful email delivery of this form submission.')
				);
			} 
		}			

		// Send an auto-responder if applicable
		if($this->saveFlags & self::saveFlagResponder) {
			$emailResult = $this->emailFormResponder($form, $data);
			if($emailResult === true) {
				// success
			} else if($emailResult === false) {
				// fail
			} else if($emailResult === 0) {
				// no email address to send to
			} else if($emailResult === 1) {
				// cancel
			}
		}
	
		// if there is a secondary action, then initiate a duplicate post
		if(($this->saveFlags & self::saveFlagAction2) && $this->action2) {
			$this->postAction2($data);
		}
		
		// google sheets
		if(($this->saveFlags & self::saveFlagGoogleSheets) && $this->googleSpreadsheetUrl) {
			$this->saveGoogleSheets($form, $data);
		}
	
		// restore partial/paginated form if any errors were present and it will be re-rendered
		if($formPaginated && count($this->getErrors())) {
			$this->setInputfieldsForm($formPaginated);
		}

		return $entryID;
	}

	/**
	 * Hook called when form is about to be saved
	 * 
	 * This hook can be more useful than the saveForm() one because more info is available when this is called.
	 * 
	 * #pw-hooker
	 * #pw-group-processing
	 * 
	 * @param InputfieldForm $form
	 * @param array $entry Form converted to entry array
	 * @param array $info Additional information (see call in saveForm method)
	 * @since 0.4.5
	 * 
	 */
	protected function ___saveFormReady(InputfieldForm $form, array $entry, array $info) { }

	
	/*****************************************************************************************************
	 * FORM ENTRIES
	 *
	 */
	
	/**
	 * Get the FormBuilderEntries object for the current form
	 * 
	 * #pw-group-entries
	 *
	 * @return FormBuilderEntries
	 *
	 */
	public function entries() {
		/** @var FormBuilderForm $fbForm */
		$fbForm = $this->get('fbForm');
		if($fbForm) {
			return $fbForm->entries();
		} else {
			// not likely, but just in case
			return $this->forms->get($this->formName)->entries();
		}
	}

	/**
	 * Get the FormBuilderEntries object for the current form (legacy alias)
	 * 
	 * #pw-internal
	 *
	 * @return FormBuilderEntries
	 * @deprecated
	 *
	 */
	public function getEntries() {
		return $this->entries();
	}

	/**
	 * Converts the submitted InputfieldForm object to an entry data array
	 * 
	 * Called by saveForm()
	 * 
	 * #pw-hooker
	 * #pw-group-entries
	 * 
	 * @param InputfieldForm $form
	 * @param int $id
	 * @param bool $merge Merge with any existing entry already loaded?
	 * @return array
	 *
	 */
	public function ___formToEntry(InputfieldForm $form, $id = 0, $merge = false) {
		$data = empty($this->entry) || !$merge ? array() : $this->entry;
		// prepare a $data array that is used by DB or action2 saves
		foreach($form->getAll() as $f) {
			/** @var Inputfield $f */
			if($f instanceof InputfieldWrapper) continue;
			if($f instanceof InputfieldSubmit) continue;
			if($f->className() === 'InputfieldFormBuilderPageBreak') continue;
			$value = $f->attr('value');
			if(is_object($value)) $value = (string) $value;
			$data[$f->name] = $value;
		}
		if($this->saveFlags & self::saveFlagDB) {
			$data['id'] = $id;
		}
		return $data;
	}

	/**
	 * Load entry by ID or name and populate to form
	 * 
	 * #pw-group-entries
	 *
	 * @param int|string|array $entryID Populate entry by entry ID, name, or array of data
	 * @return InputfieldForm
	 * @since 0.4.5
	 *
	 */
	public function loadEntry($entryID) {
		if(is_array($entryID)) {
			$entry = $entryID;
		} else if(is_int($entryID) || ctype_digit("$entryID")) {
			$entry = $this->entries()->getById((int) $entryID);
		} else if(is_string($entryID)) {
			$entry = $this->entries()->getByName($entryID);
		} else {
			$entry = array();
		}
		$entryID = isset($entry['id']) ? (int) $entry['id'] : 0;
		if($entryID) {
			$this->setEntry($entry);
			$this->entryID = $entryID;
		}
		return $this->populate($entry, $entryID);
	}

	/**
	 * Save or update a form entry
	 * 
	 * If updating an existing entry, a non-zero `id` property must appear in the given `$data` array.
	 * If the `id` is 0 or not present, then a new entry will be created. 
	 * 
	 * ~~~~~
	 * $forms->addHookBefore('FormBuilderProcessor::saveEntry', function($e) {
	 *   $data = $e->arguments(0); // array of form values indexed by field name
	 *   // populate field named "foo" with value "bar", before it gets saved as an entry
	 *   $data['foo'] = 'bar';
	 *   // populate the argument back so it reflects the new value
	 *   $e->arguments(0, $data);
	 * });
	 * ~~~~~
	 * 
	 * #pw-group-entries
	 * 
	 * @param array $data Entry data, array indexed by field name
	 * @return int Entry ID that was added or updated
	 * 
	 */
	public function ___saveEntry(array $data) {
		
		require_once(dirname(__FILE__) . '/FormBuilderEntries.php');
		
		$entries = $this->entries();
		$isNew = empty($data['id']); 
	
		if($isNew) {
			$data = $this->addEntryReady($data, $this->form); 
		} else {
			$data = $this->updateEntryReady($data, $this->form);
		}
		
		$entryID = (int) $entries->save($data); // returns entry ID
		$data['id'] = $entryID;
		$this->entryID = $entryID;
		
		if($isNew) {
			$entry = $this->addedEntry($data, $this->form); 
		} else {
			$entry = $this->updatedEntry($data, $this->form);
		}
		
		if($entry !== $data) {
			// entry changed in added or updated hook, so re-save with changes
			$entries->save($entry);
		}
		
		$this->setEntry($entry);
		
		return $entryID;
	}

	/**
	 * Hook called when new entry is about to be added
	 * 
	 * #pw-hooker
	 * #pw-group-entries
	 * 
	 * @param array $data Entry data
	 * @param InputfieldForm $form
	 * @return array Entry data (optionally modified)
	 * @since 0.3.10
	 * 
	 */
	protected function ___addEntryReady(array $data, InputfieldForm $form) {
		return $data;
	}

	/**
	 * Hook called when an existing entry is about to be updated
	 * 
	 * #pw-hooker
	 * #pw-group-entries
	 *
	 * @param array $data Entry data
	 * @param InputfieldForm $form
	 * @return array Entry data (optionally modified)
	 * @since 0.3.10
	 *
	 */
	protected function ___updateEntryReady(array $data, InputfieldForm $form) {
		return $data;
	}
	
	/**
	 * Hook called after a new entry has been added
	 * 
	 * If returned $data differs from given $data in any way, it will be re-saved after this function, but this
	 * hook will not be called a second time. 
	 * 
	 * #pw-hooker
	 * #pw-group-entries
	 * 
	 * @param array $data
	 * @param InputfieldForm $form
	 * @return array
	 * 
	 */
	protected function ___addedEntry(array $data, InputfieldForm $form) {
		return $data;
	}

	/**
	 * Hook called when an existing entry has been added
	 *
	 * If returned $data differs from given $data in any way, it will be re-saved after this function, but this
	 * hook will not be called a second time.
	 * 
	 * #pw-group-entries
	 * #pw-hooker
	 *
	 * @param array $data
	 * @param InputfieldForm $form
	 * @return array
	 *
	 */
	protected function ___updatedEntry(array $data, InputfieldForm $form) {
		return $data;
	}

	/**
	 * Get the current entry ID, or 0 if not present
	 * 
	 * #pw-group-entries
	 *
	 * @return int
	 *
	 */
	public function getEntryID() {
		return $this->entryID;
	}

	/**
	 * Set current entry data
	 * 
	 * #pw-group-entries
	 *
	 * @param array $data
	 *
	 */
	public function setEntry(array $data) {
		$this->entry = $data;
		if(!empty($data['id'])) $this->entryID = $data['id'];
	}

	/**
	 * Get the current form entry, or null if not present
	 * 
	 * #pw-group-entries
	 *
	 * @param int $id Optional ID of entry to get (default=current entry)
	 * @return array|null
	 *
	 */
	public function getEntry($id = 0) {
		if($this->entry) {
			if(!$id || $id == $this->entry['id']) return $this->entry;
		}
		if(empty($id)) {
			$id = (int) $this->entryID;
		}
		return $id > 0 ? $this->entries()->getById((int) $id) : null;
	}

	/**
	 * Get page that was saved 
	 * 
	 * #pw-group-pages
	 * 
	 * @return NullPage|Page
	 * @since 0.5.2
	 * 
	 */
	public function getSavePage() {
		$pages = $this->wire()->pages;
		$page = $this->savePage;
		if(!$page) {
			$entry = $this->getEntry();
			if($entry && !empty($entry['_savePage'])) {
				$page = $pages->get((int) $entry['_savePage']); 	
			}
		}
		if(!$page) {
			$page = $this->wire()->pages->newNullPage();
		}
		return $page;
	}
	
	/*****************************************************************************************************
	 * ACTION: SAVE PAGE
	 * 
	 */

	/**
	 * Get settings for saving a page (for hooks)
	 * 
	 * #pw-hooker
	 * #pw-group-pages 
	 * 
	 * @param array $data
	 * @param null|int $status
	 * @param null|array $onlyFields
	 * @return array
	 * 
	 */
	public function ___savePageInit(array $data, $status, $onlyFields) {
		return $this->pageSaver()->savePageInit($data, $status, $onlyFields);
	}

	/**
	 * Save the form entry to a Page
	 * 
	 * - If saving an existing page, the ID of that page will be in `$data['_savePage']`
	 * - If `$status` omitted or null, it is determined automatically from form settings (most common call). 
	 * - If `$onlyFields` is an array, only the field names specified will be saved. 
	 * 
	 * #pw-group-pages
	 * #pw-hooker
	 *
	 * @param array $data Form data to send to page
	 * @param int $status Status of created pages
	 * @param array|null $onlyFields Save field names present in this array. If omitted, save all field names. Names are form field names.
	 * @return Page|null Created page or null on failure
	 *
	 */
	public function ___savePage(array $data, $status = null, $onlyFields = null) {
		return $this->pageSaver()->savePage($data, $status, $onlyFields);
	}

	/**
	 * Check and update page name as needed for uniqueness (for hooks)
	 * 
	 * #pw-hooker
	 * #pw-group-pages
	 * 
	 * @param Page $page
	 * @return bool Return true on success, or false if save should be aborted
	 * 
	 */
	public function ___savePageCheckName(Page $page) {
		return $this->pageSaver()->savePageCheckName($page);
	}
	
	/**
	 * Returns true if given value should be saved, false if not (for hooks)
	 * 
	 * #pw-hooker
	 * #pw-group-pages
	 *
	 * @param Page $page Page being saved
	 * @param string $pageFieldName Name of Page field being saved. Can also be "field.subfield"
	 * @param string $formFieldName Name of form field the value came from
	 * @param string $value Value of field
	 * @param array $entry The entire original entry data (in case you need anything from it)
	 * @return bool
	 *
	 */
	public function ___allowSavePageField(Page $page, $pageFieldName, $formFieldName, $value, $entry) {
		// support deprecated call for now
		if($formFieldName) {} // ignore
		if($this->savePageField($page, $pageFieldName, $value, $entry) === false) return false;
		return true;
	}

	/**
	 * Returns true if given value should be saved, false if not (DEPRECATED)
	 * 
	 * #pw-internal
	 * 
	 * @param Page $page
	 * @param string $name
	 * @param string $value
	 * @param array $entry The entire entry (in case you need anything from it)
	 * @return bool
	 * @deprecated Hook into allowSavePageField instead
	 *
	 */
	public function ___savePageField(Page $page, $name, $value, $entry) { 
		return true;
	}
	
	/**
	 * Save an individual files field to a Page (for hooks)
	 * 
	 * #pw-hooker
	 * #pw-group-pages
	 *
	 * @param Page $page Page that has files field
	 * @param Field $field ProcessWire field instance representing files field
	 * @param array $filenames Names of files to add (full paths included)
	 * @param string $formFieldName Name of the form field being saved
	 * @return int Number of files added
	 * @since 0.4.7
	 *
	 */
	public function ___savePageFileField(Page $page, Field $field, array $filenames, $formFieldName) {
		return $this->pageSaver()->savePageFileField($page, $field, $filenames, $formFieldName);
	}
	
	/**
	 * Hook called right before a Page is about to be saved
	 * 
	 * The given $data array is for convenience, but cannot be modified. You can modify $page though. 
	 * 
	 * #pw-hooker
	 * #pw-group-pages
	 * 
	 * @param Page $page
	 * @param array $data Entry data (cannot be modified)
	 * 
	 */
	public function ___savePageReady(Page $page, array $data) { }

	/**
	 * Hook called right after a page is saved
	 * 
	 * #pw-hooker
	 * #pw-group-pages
	 * 
	 * @param Page $page Page that was saved
	 * @param array $data Entry data that was populated to page
	 * @param bool $isNew Was it a new page before it was saved?
	 * @param null|array $onlyFields Saved field names present in this array. If omitted, all mapped field names were saved. Names are form field names.
	 * @return array Return entry data (probably not useful)
	 * 
	 */
	public function ___savePageDone(Page $page, array $data, $isNew, $onlyFields) { 
		$this->savePage = $page;
		return $data; 
	}

	
	/*****************************************************************************************************
	 * ACTION: EMAIL
	 *
	 */

	/**
	 * Email the form result to the administrator(s)
	 * 
	 * #pw-group-email
	 * #pw-hooker
	 *
	 * @param InputfieldForm $form 
	 * @param array $data Entry data
	 * @param string $emailTo Alternate "to" email address, if something different than what’s defined in form settings. 
	 * @return bool|int False if there was a failed send, and true if successful or 0.5.3+ integer 1 if cancelled, 0 if no email to send to
	 *
	 */
	public function ___emailForm(InputfieldForm $form, array $data, $emailTo = '') {
		
		$fbForm = $this->getFbForm();
		$subject = $this->emailSubject; // @todo populate placeholders so we can do page titles
		$fromEmail = $this->emailFrom2; // Email "from" defined with form as 1st choice
		$fromName = $this->emailFromName;
		
		if(!strlen($emailTo)) $emailTo = $this->emailTo;
		if(!strlen($emailTo)) return 0;		

		require_once(dirname(__FILE__) . '/FormBuilderEmail.php');
		
		if(empty($fromEmail) && $this->forms->fromEmail) {
			// try module-defined global default
			$fromEmail = $this->forms->fromEmail; 
		}
		
		if(empty($fromEmail)) {
			// fallback to reply-to if no other option
			$fromEmail = $this->emailFrom; 
		}
		
		// if subject not modified by hooks then allow placeholder variables
		$allowSubjectPlaceholders = $subject === $fbForm->emailSubject;
		
		if(empty($data['entryID'])) {
			$data['entryID'] = isset($data['id']) ? $data['id'] : $this->getEntryID();
		}
		
		if($fbForm->hasFlag(FormBuilderProcessor::formFlagEmailSubjectId)) {
			$entryID = (int) $data['entryID'];
			if(empty($entryID)) $entryID = time();
			$subject = trim($subject) . " (#$entryID)";
		}
	
		// create the email
		$email = new FormBuilderEmail($form);
		$email->to = $emailTo;
		$email->replyTo = $this->emailFrom;
		$email->from = $fromEmail;
		$email->subject = $subject;
		$email->setMailer($this->mailer); 
		$email->setRawFormData($data); 
		$email->setUseFileAttachments($fbForm->hasFlag(FormBuilderProcessor::formFlagEmailFiles));
		$email->setAllowSubjectPlaceholders($allowSubjectPlaceholders);
		if($fromName) $email->fromName = $fromName;

		$this->emailFormPopulateSkipFields($email, $form);
		if(!$this->emailFormReady($form, $email)) return 1;

		return $email->send('email-administrator');
	}
	
	/**
	 * Hook called before email is sent to administrator
	 * 
	 * Change return false to false to skip send (0.5.3+)
	 * 
	 * #pw-hooker
	 * #pw-group-email
	 *
	 * @param InputfieldForm $form
	 * @param FormBuilderEmail $email
	 * @return bool
	 *
	 */
	protected function ___emailFormReady(InputfieldForm $form, FormBuilderEmail $email) { 
		$email->setTemplateVar('viewEntryUrl',
			$this->wire()->config->urls('httpAdmin') . 'setup/form-builder/viewEntry/?id=' . $this->getEntryID()
		);
		return true;
	}

	/**
	 * Email the form result to the sender (auto-responder)
	 * 
	 * In this example, we have configured the auto-responder feature on the form’s actions
	 * tab, but rather than sending an auto-responder to everyone, we want to send it to
	 * just users that have clicked a “Yes” option on a field named `send_me_an_email`,
	 * which is a radios field having options “Yes” and “No”. In this hook, we check if
	 * the user as NOT clicked the “Yes” option, then we prevent the method we’ve hooked
	 * from being called by using `$event->replace = true;`
	 * ~~~~~
	 * // Example of conditional auto-responder
	 * $forms->addHookBefore('FormBuilderProcessor::emailFormResponder', function($event) {
	 *   $form = $event->arguments(0);
	 *   $field = $form->getChildByName('send_me_an_email');
	 *   if(!$field) return;
	 *   if($field->attr('value') != 'Yes') {
	 *     // tell PW not to call the method we hooked
	 *     // which will prevent the auto-responder from sending
	 *     $event->replace = true;
	 *   }
	 * });
	 * ~~~~~
	 * 
	 * #pw-group-auto-responder
	 * #pw-hooker
	 *
	 * @param InputfieldForm $form 
	 * @param array $data
	 * @return bool False on fail, true on success, and 0.5.3+ int 1 on cancel, 0 if no email to send to
	 *
	 */
	public function ___emailFormResponder(InputfieldForm $form, array $data) {

		$sanitizer = $this->wire()->sanitizer;
		
		if(!strlen($this->responderTo)) {
			$this->saveLog("Auto-responder enabled but no field defined to get email from");
			return 0;
		}
		
		require_once(dirname(__FILE__) . '/FormBuilderEmail.php');
		
		$fromEmail = $this->responderFrom; 
		if(empty($fromEmail)) $fromEmail = $this->forms->fromEmail;
		
		if(empty($data['entryID'])) {
			$data['entryID'] = isset($data['id']) ? $data['id'] : $this->getEntryID();
		}

		$email = new FormBuilderEmail($form);
		$email->setMailer($this->mailer);
		$email->from = $fromEmail;
		$email->subject = $this->responderSubject;
		$email->body = $this->responderBody;
		$email->setRawFormData($data);
	
		if($this->responderFromName) $email->fromName = $this->responderFromName;
		if($this->responderReplyTo) $email->replyTo = $this->responderReplyTo;

		$this->emailFormPopulateSkipFields($email, $form);
		if(!$this->emailFormResponderReady($form, $email)) {
			$this->saveLog("Auto-responder cancelled by emailFormResponderReady hook");
			return 1;
		}
		
		$numSent = 0;
		$numTotal = 0;
		
		foreach(explode(',', $this->responderTo) as $fieldName) {
			$field = $form->getChildByName(trim($fieldName));
			if(!$field) {
				$this->saveLog("Auto-responder error - cannot find email field: $fieldName"); 
				continue;
			}
			$emailValue = $field->attr('value');
			$responderTo = $sanitizer->email($emailValue);
			if(!strlen($responderTo)) {
				$this->saveLog("Auto-responder error - email empty or failed validation: $emailValue"); 
				continue;
			}
			$email->to = $responderTo;
			$email->setTemplateVar('emailField', $fieldName);
			if($email->send('email-autoresponder')) $numSent++;
			$numTotal++;
		}

		return $numSent == $numTotal;
	}

	/**
	 * Hook called before email is sent to autoresponder, see details for example
	 * 
	 * Example of hooking this method and adding a file attachment to an auto-responder email.
	 * In this case, a user subscribes to a list and receives a bonus article PDF file in
	 * their confirmation email:
	 *
	 * ~~~~~
	 * $forms->addHook('FormBuilderProcessor::emailFormResponderReady', function($e) {
	 *   $form = $e->arguments(0); // or arguments('form')
	 *   $mailer = $e->arguments(1); // or arguments('email')
	 *   if($form->name == 'subscribe') {
	 *     $mailer->addFileAttachment('/path/to/bonus-article.pdf');
	 *   }
	 * });
	 * ~~~~~
	 *
	 * #pw-hooker
	 * #pw-group-auto-responder
	 *
	 * @param InputfieldForm $form
	 * @param FormBuilderEmail $email
	 * @return bool Set to false to cancel responder (0.5.3+)
	 *
	 */
	protected function ___emailFormResponderReady(InputfieldForm $form, FormBuilderEmail $email) { 
		return true;
	}

	/**
	 * Hookable method for populating fields that should be skipped in an email
	 * 
	 * #pw-hooker
	 * #pw-group-email
	 * 
	 * @param FormBuilderEmail $email
	 * @param InputfieldForm $form
	 * 
	 */
	protected function ___emailFormPopulateSkipFields(FormBuilderEmail $email, InputfieldForm $form) {
		$honeypots = $this->honeypot;
		if(!empty($honeypots)) {
			if(!is_array($honeypots)) $honeypots = array($honeypots); 
			foreach($honeypots as $honeypot) {
				$email->setSkipFieldName(trim($honeypot));
			}
		}
	}

	
	/*****************************************************************************************************
	 * ACTION: POST COPY TO 3RD PARTY URL
	 *
	 */

	/**
	 * Post a duplicate copy of the form submission/entry to another URL
	 * 
	 * #pw-group-other-actions
	 * #pw-hooker
	 *
	 * @param array $data
	 * @return bool True on success, false on fail
	 * 
	 */
	protected function ___postAction2(array $data) {

		unset($data['id'], $data[$this->formName . '_submit']); 

		// remove fields
		foreach($this->action2_remove as $name) {
			unset($data[$name]); 
		}	
		// add fields
		foreach($this->action2_add as $name => $value) {
			$data[$name] = $value; 
		}
		// rename fields
		foreach($this->action2_rename as $name => $newName) {
			if(!array_key_exists($name, $data)) continue; 
			$value = $data[$name]; 
			unset($data[$name]); 
			$data[$newName] = $value; 
		}

		$url = $this->action2;
		$method = 'post';

		// allow for specifying the method as part of the URL
		// i.e. GET:http://www.domain.com/ (default is POST)
		if(preg_match('/^(GET|POST):(.+)$/i', $url, $matches)) {
			$url = $matches[2]; 
			$method = strtolower($matches[1]);
		}
		
		$headers = array(
			'referer' => $this->wire()->page->httpUrl(), 
			'User-Agent' => 'ProcessWire FormBuilder/5 (+https://processwire.com)'
		);

		// post the data
		$http = new WireHttp();
		$response = $this->postAction2Ready($http, $data, $method, $url, $headers);
		
		if($response === false) {
			$this->forms->formLog($this->form, "Failed HTTP $method to $url - " . $http->getError());
		}

		return $response !== false;
	}

	/**
	 * Called right before we send a duplicate copy to another URL
	 * 
	 * - You can hook BEFORE this to modify the arguments before they are used in the HTTP request.
	 * - You can hook AFTER this to analyze or modify the returned response.
	 * 
	 * #pw-hooker
	 * #pw-group-other-actions
	 * 
	 * @param WireHttp $http 
	 * @param array $data Array of data that is being sent
	 * @param string $method Send method of either "get" or "post"
	 * @param string $url URL that data is being sent to
	 * @param array $headers Additional HTTP headers to include in the request
	 * @return bool|string Returns response string on success or boolean false on fail
	 * 
	 */
	protected function ___postAction2Ready($http, array $data, $method, $url, array $headers) {
		
		foreach($headers as $name => $value) {
			$http->setHeader($name, $value);
		}
		
		if(strtolower($method) == 'get') {
			$response = $http->get($url, $data);
		} else {
			$response = $http->post($url, $data);
		}
		
		return $response;
	}

	
	/*****************************************************************************************************
	 * ACTION: GOOGLE SHEETS
	 *
	 */

	/**
	 * Save to Google Sheets
	 * 
	 * #pw-group-other-actions
	 * #pw-hooker
	 *
	 * @param InputfieldForm $form
	 * @param array $data
	 * @return bool
	 * 
	 */
	protected function ___saveGoogleSheets($form, array $data) {
		
		if(!strlen($this->googleSpreadsheetUrl)) return false;
		if(!count($this->googleSpreadsheetFields)) return false;
		if($form) {} // ignore
		
		$page = $this->wire()->page;
		$user = $this->wire()->user;

		/** @var GoogleClientAPI $google */
		$google = $this->wire()->modules->get('GoogleClientAPI');
		if(!$google) return false;
		
		$sheets = $google->sheets();
		$sheets->setSpreadsheetUrl($this->googleSpreadsheetUrl);
		
		$systemFields = array(
			'created' => date('Y-m-d H:i:s'),
			'entryID' => $this->getEntryID(), 
			'_savePage' => (isset($data['_savePage']) ? $data['_savePage'] : 0), 
			'_formName' => $this->formName,
			'_pageTitle' => $page->title,
			'_pageName' => $page->name,
			'_pageURL' => $page->httpUrl,
			'_pageID' => $page->id, 
			'_userID' => $user->id, 
			'_userName' => $user->name, 
			'_userIP' => $this->wire()->session->getIP(), 
		);
		
		$row = array();
		$blank = ' ';
		$result = false;
		
		foreach($this->googleSpreadsheetFields as $fieldName) {
			if(isset($data[$fieldName])) {
				$value = $data[$fieldName];
			} else if(isset($systemFields[$fieldName])) {
				$value = $systemFields[$fieldName];
			} else {
				$value = $blank;
			}
			$row[$fieldName] = $value; 
		}

		try {
			$row = $this->saveGoogleSheetsReady($sheets, $row, $data); 
			foreach($row as $key => $value) {
				if(is_array($value)) {
					$row[$key] = implode("\n", $value);
				} else if($value === null) {
					$row[$key] = '';
				}
			}
			if(!empty($row)) $result = $sheets->appendRow(array_values($row));
		} catch(\Exception $e) {
			$this->saveLog("Error saving entry for $this->formName to Google sheet: " . $e->getMessage()); 
			$result = false;
		}
		
		if(!$result) return $result;
		
		if($this->googleSheetsResponseField && !empty($data['entryID'])) {
			$this->fbForm->entries()->saveField(
				$data['entryID'], 
				$this->googleSheetsResponseField, 
				$result->getUpdates()->getUpdatedRange()
			); 
		}
		
		return $result;
	}

	/**
	 * Hook called before spreadsheet row saved, can optionally modify $event->return (spreadsheet row)
	 * 
	 * Hook example: Convert values before storage in spreadsheet.
	 * When sending entries to Google Sheets, some types of values won't be recognized
	 * by Google Sheets and may need conversion before they are sent to the spreadsheet.
	 *
	 * **A.** Demonstrates converting a multi-value field (whether Checkboxes, SelectMultiple,
	 * AsmSelect, etc.) named 'favorite_colors' to a comma-separated string (CSV) for
	 * storage in one column.
	 *
	 * **B.** Demonstrates converting a single selection Page field (represented by an ID
	 * integer) named 'country' to a Page title for storage in one column.
	 *
	 * **C.** Demonstrates converting a multi-value selection Page field (represented by an
	 * array of page IDs) named 'categories' to newline-separated string of Page titles.
	 *
	 * ~~~~~
	 * $wire->addHookAfter('FormBuilderProcessor::saveGoogleSheetsReady', function($event) {
	 *   $row = $event->return; // spreadsheet row (array) that will be saved
	 *   $entry = $event->arguments(2); // entry (array) that row is based upon
	 *   foreach($row as $name => $value) {
	 *     if($name === 'favorite_colors' && is_array($value)) {
	 *       // A. convert check box array values to CSV string
	 *       $value = implode(', ', $value);
	 *     } else if($name === 'country' && ctype_digit("$value")) {
	 *       // B. convert page ID to page title
	 *       $value = $value ? $event->wire()->pages->get((int) $value)->title : '';
	 *     } else if($name === 'categories' && is_array($value)) {
	 *       // C. convert array of page IDs to newline-separated page titles
	 *       $value = count($value) ? $event-wire()->pages->getByID($value) : null;
	 *       $value = $value ? $value->implode("\n", "title") : '';
	 *     }
	 *     $row[$name] = $value;
	 *   }
	 *   $event->return = $row;
	 * }
	 * ~~~~~
	 * 
	 * #pw-hooker
	 * #pw-group-other-actions
	 * 
	 * @param GoogleSheets $sheets
	 * @param array $row Spreadsheet row that will be saved
	 * @param array $data FormBuilder entry data
	 * @return array Returns row of data that will be saved to Google sheets or empty if it should not be saved
	 * 
	 */
	protected function ___saveGoogleSheetsReady($sheets, array $row, array $data) {
		if($sheets && $data) {} // ignore
		return $row;
	}

	
	/*****************************************************************************************************
	 * ERRORS, WARNINGS, SUCCESSES
	 *
	 */
	
	/**
	 * Return an array of errors that occurred (strings)
	 * 
	 * #pw-group-errors
	 *
	 * @param bool $all When true, all errors are included. When false, field-specific errors (displayed inline) are excluded. (default=true)
	 * @param bool $clear Clear out all errors? (default=false) added 0.4.0
	 * @return array Will be blank if no errors.
	 * @todo provide option for errors indexed by field name
	 *
	 */
	public function getErrors($all = true, $clear = false) {
		if($all) {
			$errors = $this->form->getErrors($clear);
		} else {
			$errors = array();
		}
		// prepend any self generated errors
		foreach($this->errors as $error) {
			array_unshift($errors, $error);
		}

		if($clear) $this->errors = array();

		return $errors;
	}

	/**
	 * Are there any errors present on form or in this processor?
	 * 
	 * #pw-group-errors
	 *
	 * @return bool
	 * @since 0.4.5
	 *
	 */
	public function hasErrors() {
		if(count($this->errors)) return true;
		if($this->form && count($this->form->getErrors())) return true;
		return false;
	}

	/**
	 * Add an error message that is shown to the user
	 * 
	 * #pw-group-errors
	 *
	 * @param string $text
	 * @param bool $prepend
	 * @since 0.3.10
	 *
	 */
	public function addError($text, $prepend = false) {
		if(in_array($text, $this->errors, true)) return;
		if($prepend) {
			array_unshift($this->errors, $text);
		} else {
			$this->errors[] = $text;
		}
	}

	/**
	 * Clear all errors and warnings
	 * 
	 * #pw-group-errors
	 *
	 * @param bool $all
	 * @since 0.4.5
	 *
	 */
	public function clearErrors($all = true) {
		if($all) $this->form->getErrors(true);
		$this->errors = array();
		$this->warnings = array();
	}

	/**
	 * Return an array of warnings that occurred (strings)
	 * 
	 * #pw-group-errors
	 *
	 * @param bool $clear Clear out all warnings? (default=false)
	 * @return array Will be blank if no warnings.
	 * @since 0.4.3
	 *
	 */
	public function getWarnings($clear = false) {
		$warnings = $this->warnings;
		if($clear) $this->warnings = array();
		return $warnings;
	}

	/**
	 * Add a warning that can be shown to user but does not prevent form submission
	 * 
	 * #pw-group-errors
	 *
	 * @param string $text
	 * @param bool $prepend
	 * @since 0.4.3
	 *
	 */
	public function addWarning($text, $prepend = false) {
		if(in_array($text, $this->warnings)) return;
		if($prepend) {
			array_unshift($this->warnings, $text);
		} else {
			$this->warnings[] = $text;
		}
	}

	/**
	 * Add an error message that is ony shown if user has form-builder permission
	 * 
	 * #pw-group-errors
	 *
	 * @param string $text
	 *
	 */
	public function adminError($text) {
		$user = $this->wire()->user;
		$this->adminErrors[] = $text;
		if(!$user->isLoggedin() || !$user->hasPermission('form-builder')) return;
		$this->errors[] = $text . ' ' . $this->_('(This message appears to admin users only)');
	}

	/**
	 * Add an initialization error, must be called during initialization to be shown
	 * 
	 * #pw-internal
	 *
	 * @param string $text
	 * @since 0.4.5
	 *
	 */
	public function initError($text) {
		$this->initErrors[] = $text;
	}

	
	/**
	 * Called upon successful form submission
	 *
	 * Intended for hooks to listen to. 
	 * 
	 * #pw-hooker
	 * #pw-group-success
	 *
	 * @param InputfieldForm $form
	 *
	 */
	protected function ___formSubmitSuccess(InputfieldForm $form) {
		$this->submitted = true;
	}

	/**
	 * Called upon a form submission error, for hooks to listen to.
	 * 
	 * #pw-hooker
	 * #pw-group-errors
	 *
	 * @param InputfieldForm $form
	 * @param array $errors Array of errors that occurred (strings)
	 *
	 */
	protected function ___formSubmitError(InputfieldForm $form, array $errors) {
		$this->submitted = false;
	}

	/**
	 * Called when an invalid form submission is received that prevented it from being processed
	 * 
	 * - Invalid submit key received, like from previously cached form or CSRF.
	 * - User receives error message that says "Invalid form submission". 
	 * - Note that the formSubmitError() method is not called since form did not reach processing state.
	 * - Form has not been processed and will not be. Submitted input can only be retrieved
	 *   from POST vars directly at this point.
	 * 
	 * #pw-hooker
	 * #pw-group-errors
	 * 
	 * @param InputfieldForm $form The form that was not processed. 
	 * @param array $errors Note these errors are for admin eyes only, it has details about what was missing from submit key.
	 * @since 0.4.5
	 * 
	 */
	protected function ___formSubmitInvalid(InputfieldForm $form, array $errors) {
		$this->saveLog("Invalid form submit - " . implode(', ', $errors));
	}

	/**
	 * Render the given success message for output
	 * 
	 * #pw-hooker
	 * #pw-group-success
	 * #pw-group-output
	 *
	 * @param string $message
	 * @return string
	 *
	 */
	protected function ___renderSuccess($message) {
	
		$message = trim($message);
		$successUrl = '';
		$fallback = $this->_('Thank you, form has been submitted.'); // fallback success message is rules produce empty success message
		$out = $fallback;

		if(ctype_digit("$message")) {
			$page = $this->pages->get((int) $message);
			if($page->id && $page->viewable()) $successUrl = $page->url;
			
		} else if(stripos($message, 'http:' . '//') === 0 || stripos($message, 'https://') === 0) {
			$successUrl = $this->wire()->sanitizer->url($message);

		} else if(strpos($message, 'markdown:') === 0 || strpos($message, 'html:') === 0 || strpos($message, 'text:') === 0) {
			$out = $this->renderSuccessMessage($message);

		} else {
			
			// With the regex below, we are sifting through the success message to determine if it is just text, a URL or a URL:field
			// Variable Positions: 1 ........... 2 . 3 ................. 4 .....
			if(!preg_match('{^(/[-_a-z0-9/]+|\d+)(:?)((?:[_a-zA-Z0-9]+)?)(\?.*)?$}', $message, $matches)) {
				// if not a path then populate a simple text success message
				$out = $this->renderSuccessMessage($message);
				
			} else if(strlen($matches[2]) && strlen($matches[3])) {
				// we have matched a $message is in the format: /path/to/page/ or /path/to/page/:field or 123:field
				// pull the field from /path/to/page
				$page = $this->pages->get($matches[1]); 
				$value = '';
				if($page->viewable(false)) {
					$field = $matches[3];
					$value = $page->get($field);
				}
				if(empty($value)) $value = $fallback;
				$out = "<div class='InputfieldMarkup'><div class='InputfieldContent'>$value</div></div>";
				
			} else {
				// just a redirect URL
				$successUrl = $matches[1]; 
				// page path
				if(strpos($successUrl, '?') === false) {
					// attempt to tie the path to page, in case site is running from subdir, path can start non-subdir
					$page = $this->pages->get($successUrl); 
					if($page->id && $page->viewable()) $successUrl = $page->url; 
				}
				if(isset($matches[4])) $successUrl .= $matches[4]; // opitonal query string
			}
		}

		if($successUrl) {
			// JS redirect required since we will be redirecting the parent window
			$out = $this->renderSuccessRedirect($successUrl);
			
		} else if(count($this->warnings)) {
			$out = $this->renderErrors($this->warnings) . $out;
		}

		return $out;
	}

	/**
	 * Render a success message
	 * 
	 * #pw-hooker
	 * #pw-group-success
	 * #pw-group-output
	 * 
	 * @param string $message Message to render
	 * @param string $markupTemplate Optional markup template containing {out} placeholder where message is inserted
	 * @return string
	 * 
	 */
	protected function ___renderSuccessMessage($message, $markupTemplate = '') {
		if(empty($markupTemplate)) {
			$markup = InputfieldWrapper::getMarkup();
			$markupTemplate = isset($markup['success']) ? $markup['success'] : '';
			if(empty($markupTemplate)) $markupTemplate = "<div>{out}</div>";
		}
		
		if(strpos($message, 'markdown:') === 0) {
			$format = 'markdown';
		} else if(strpos($message, 'html:') === 0) {
			$format = 'html';
		} else if(strpos($message, 'text:') === 0) {
			$format = 'text';
		} else {
			$format = '';
		}
		
		$isOriginal = $message == $this->successMessage;
	
		if($format) {
			list(,$message) = explode("$format:", $message, 2);
		}
		
		if($isOriginal && $format === 'html') {
			// leave as-is
			$out = str_replace('{out}', $message, $markupTemplate); 
		} else if($isOriginal && $format === 'markdown') {
			$message = $this->wire()->sanitizer->entitiesMarkdown($message, true);
			$out = str_replace('{out}', $message, $markupTemplate); 
		} else {
			$message = htmlentities($message, ENT_QUOTES, "UTF-8");
			$out = nl2br(str_replace('{out}', $message, $markupTemplate)); 
		}
		
		return $out;
	}

	/**
	 * Render a success redirect
	 * 
	 * #pw-hooker
	 * #pw-group-success
	 * #pw-group-output
	 * 
	 * @param string $url URL to redirect to
	 * @return string By default returns a JS script tag to perform redirect
	 * 
	 */
	protected function ___renderSuccessRedirect($url) {
		$url = (string) $url;
		$urlJS = json_encode($url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
		$urlHTML = $this->wire()->sanitizer->entities($url);
		
		return
			"<script type='text/javascript'>window.top.location.href=$urlJS;</script>" .
			"<noscript><a href='$urlHTML'>$urlHTML</a></noscript>";
	}

	/**
	 * Render the given error messages for output
	 * 
	 * #pw-hooker
	 * #pw-group-errors
	 * $pw-group-output
	 *
	 * @param array|bool $errors Errors to render (default=auto detect), or specify true for $clear argument
	 * @param bool $clear Clear internal errors after rendering? (default=false) Added 0.4.5
	 * @return string
	 * @since 0.4.0 went from protected to public
	 *
	 */
	public function ___renderErrors($errors = array(), $clear = false) {

		$markup = InputfieldWrapper::getMarkup();
		$clear = $errors === true || $clear === true;
		$out = '';
		
		if($errors === true) $errors = array();
		
		// prepend our standard error message to the top
		if(empty($errors)) {
			$errors = $this->getErrors();
			if(count($errors)) array_unshift($errors, $this->errorMessage);
		}
		
		$errors = $this->renderErrorsReady($errors); 
	
		foreach($errors as $error) {
			$errorTemplate = isset($markup['error']) ? $markup['error'] : '';
			$out .= $this->renderError($error, $errorTemplate);
		}
		
		if(strlen($out)) {
			$out = "<div class='FormBuilderErrors'>$out</div>";
		}
		
		if($clear) $this->clearErrors();

		return $out; 
	}

	/**
	 * Called when errors about to be rendered
	 * 
	 * Hooks can optionally modify the $errors by modifying the $event->return value
	 * 
	 * #pw-hooker
	 * #pw-group-errors
	 * 
	 * @param array $errors
	 * @return array
	 * 
	 */
	protected function ___renderErrorsReady(array $errors) {
		return $errors;
	}

	/**
	 * Render an error message into markup
	 * 
	 * #pw-hooker
	 * #pw-group-errors
	 * #pw-group-output
	 * 
	 * @param string $error Error message to render
	 * @param string $errorTemplate Markup template for error, has {out} where error message is inserted. Omit to use module setting.
	 * @return string
	 * 
	 */
	protected function ___renderError($error, $errorTemplate = '') {
		if(empty($errorTemplate)) {
			$markup = InputfieldWrapper::getMarkup();
			$errorTemplate = isset($markup['error']) ? $markup['error'] : '';
			if(empty($errorTemplate)) $errorTemplate = "<div>{out}</div>";
		}
		$error = htmlentities($error, ENT_QUOTES, "UTF-8");
		$out = str_replace('{out}', $error, $errorTemplate);
		return $out;
	}

	/**
	 * Render a markup landmark that indicates form was submitted (whether successfully or with errors)
	 * 
	 * #pw-internal
	 * 
	 * @return string
	 * 
	 */
	protected function ___renderSubmittedLandmark() {
		// note: JS looks for #FormBuilderSubmitted for in-page scrolling
		return "<div id='FormBuilderSubmitted' data-name='$this->formName'></div>\n";
	}

	
	/*****************************************************************************************************
	 * GENERAL
	 *
	 */

	/**
	 * Get an array of all values from this form
	 *
	 * Should be called only after successful form submission, see isSubmitted() method
	 * 
	 * #pw-group-submit
	 *
	 * @return array Values indexed by inputfield 'name' attribute
	 *
	 */
	public function getValues() {

		$values = array();
		$skipTypes = array(
			'InputfieldMarkup',
			'InputfieldWrapper',
			'InputfieldSubmit',
		);

		$inputfields = $this->form->getAll();

		foreach($inputfields as $f) {
			/** @var Inputfield $f */
			$skip = false;
			foreach($skipTypes as $type) {
				if(wireInstanceOf($f, $type)) $skip = true;
			}
			if($skip) continue; 
			$name = $f->attr('name'); 
			$value = $f->attr('value'); 
			$values[$name] = $value; 
		}

		return $values; 
	}

	/**
	 * Was the form successfully submitted? (for public API)
	 * 
	 * #pw-group-submit
	 *
	 * @return bool
	 *
	 */
	public function isSubmitted() {
		return $this->submitted; 
	}

	/**
	 * Get current FormBuilderForm object
	 * 
	 * #pw-group-form
	 * 
	 * @return FormBuilderForm
	 * @since 0.4.0
	 * 
	 */
	public function getFbForm() {
		return $this->fbForm;
	}

	/**
	 * Get the constructed form
	 * 
	 * #pw-group-form
	 *
	 * @return InputfieldForm
	 *
	 */
	public function getInputfieldsForm() {
		return $this->form; 
	}

	/**
	 * Get the constructed form (alias of getInputfieldsForm)
	 * 
	 * #pw-group-form
	 * 
	 * @return InputfieldForm
	 * @since 0.5.4
	 * 
	 */
	public function getInputfieldForm() {
		return $this->form;
	}

	/**
	 * Get Inputfield from form by field name
	 * 
	 * #pw-group-form
	 * 
	 * @param string $name Form field name
	 * @return Inputfield|null
	 * @since 0.5.6
	 * 
	 */
	public function getInputfield($name) {
		return $this->form->getChildByName($name);
	}

	/**
	 * Set the InputfieldForm
	 * 
	 * #pw-group-form
	 * 
	 * @param InputfieldForm $form
	 * 
	 */
	public function setInputfieldsForm(InputfieldForm $form) {
		$this->form = $form;
	}

	/**
	 * Get the form submit type
	 * 
	 * #pw-group-submit
	 * 
	 * Returns one of the following:
	 *  - `true` (bool): Final form submission (FormBuilderMaker::submitTypeFinal)
	 *  - `false` (bool): Form was not submitted (FormBuilderMaker::submitTypeNone)
	 *  - `0` (int): Invalid form submission (FormBuilderMaker::submitTypeInvalid)
	 *  - `1` (int): The "next" button was clicked in a paginated form (FormBuilderMaker::submitTypeNext)
	 *  - `-1` (int): The "previous" button was clicked in a paginated form (FormBuilderMaker::submitTypePrev)
	 *  - `2` (int): Another pagination was jumped to (FormBuilderMaker::submitTypeJump)
	 *  - `4` (int): Error occurred and we should retry (FormBuilderMaker::submitTypeRetry)
	 *  - `5` (int): Duplicate (FormBuilderMaker::submitTypeDuplicate)
	 * 
	 * @return bool|int|null
	 * @since 0.4.0
	 * 
	 */
	public function getSubmitType() {
		if($this->submitType !== null) return $this->submitType;
		return $this->maker->getSubmitType();
	}

	/**
	 * Set the form submit type
	 * 
	 * Specify one of the following:
	 *  - `true` (bool): Final form submission (FormBuilderMaker::submitTypeFinal)
	 *  - `false` (bool): Form was not submitted (FormBuilderMaker::submitTypeNone)
	 *  - `0` (int): Invalid form submission (FormBuilderMaker::submitTypeInvalid)
	 *  - `1` (int): The "next" button was clicked in a paginated form (FormBuilderMaker::submitTypeNext)
	 *  - `-1` (int): The "previous" button was clicked in a paginated form (FormBuilderMaker::submitTypePrev)
	 *  - `2` (int): Another pagination was jumped to (FormBuilderMaker::submitTypeJump)
	 *  - `4` (int): Error occurred and we should retry (FormBuilderMaker::submitTypeRetry)
	 *  - `5` (int): Duplicate (FormBuilderMaker::submitTypeDuplicate)
	 * 
	 * #pw-group-submit
	 * 
	 * @param bool|int $submitType
	 * @since 0.4.0
	 * 
	 */
	public function setSubmitType($submitType) {
		$this->submitType = $submitType; // overrides the one detected by maker
	}

	/**
	 * Get the array of data for the form being processed
	 * 
	 * #pw-internal
	 *
	 * @return array
	 * @deprecated
	 *
	 */
	public function getFormArray() {
		return $this->fbForm->getArray();
	}
	
	/**
	 * Get the URL for the given form
	 * 
	 * #pw-group-other
	 *
	 * @param array $options
	 *  - `pageNum` (int): Pagination number (optional)
	 * @return string
	 * @since 0.4.0
	 * @todo include #fragment in form URL
	 *
	 */
	public function getFormUrl(array $options = array()) {
		
		$defaults = array(
			'pageNum' => 0,
		);

		$options = array_merge($defaults, $options);
		$inputUrl = $this->wire()->input->url;

		if(substr($inputUrl, -1) !== '/') {
			$url = $inputUrl;
		} else {
			$url = './';
		}

		if($this->maker->hasPagination()) {
			$url = $this->partialEntries->updateFormUrl($url, $options);
		}
		
		// if($this->form) $url .= '#FormBuilder_' . $this->formName;

		return $url;
	}

	/**
	 * Save a log entry to the form-builder log
	 * 
	 * #pw-group-other
	 * 
	 * @param string $message
	 * 
	 */
	public function saveLog($message) {
		$this->forms->formLog($this->fbForm ? $this->fbForm : $this->form, $message);
	}

	/**
	 * Set a session value unique for this form
	 * 
	 * #pw-group-session
	 * 
	 * @param string $key
	 * @param mixed $value
	 * 
	 */
	public function sessionSet($key, $value) {
		$this->wire()->session->setFor("FormBuilder_$this->formName", $key, $value);
	}

	/**
	 * Get a session value unique for this form
	 * 
	 * #pw-group-session
	 * 
	 * @param string $key
	 * @param array|int|string|null $default
	 * @return mixed|null
	 * 
	 */
	public function sessionGet($key, $default = null) {
		$value = $this->wire()->session->getFor("FormBuilder_$this->formName", $key);
		if($value === null && $default !== null) $value = $default;
		return $value;
	}

	/**
	 * Remove a session value unique for this form
	 * 
	 * #pw-group-session
	 * 
	 * @param string $key
	 * 
	 */
	public function sessionRemove($key) {
		$this->wire()->session->removeFor("FormBuilder_$this->formName", $key);
	}

	/**
	 * Add markup to append to the form
	 * 
	 * #pw-group-output
	 * 
	 * @param string $markup
	 * 
	 */
	public function appendMarkup($markup) {
		$this->appendMarkup .= $markup;
	}

	/**
	 * Returns name of triggered spam filter when entry detected as spam
	 * 
	 * #pw-group-submit
	 * #pw-group-spam
	 * 
	 * @return bool|string
	 * 
	 */
	public function isSpam() {
		return $this->isSpam;
	}

	/**
	 * Are we currently in the FormBuilder admin?
	 * 
	 * #pw-group-other
	 * 
	 * @return bool
	 * 
	 */
	public function isAdmin() {
		return $this->wire()->process == 'ProcessFormBuilder'; 
	}

	/**
	 * Run a method on all FormBuilderProcessorAction (pluginAction) modules
	 * 
	 * #pw-internal
	 * 
	 * @param string $methodName
	 * @param array|null $data Optional associative array of data to send to method
	 * @return array Array of plugin return values (if any) indexed by plugin name
	 * 
	 */
	public function executePluginActions($methodName, $data = null) {
		$returnValues = array();
		foreach($this->pluginActions as $pluginName => $pluginModule) {
			/** @var FormBuilderProcessorAction $pluginModule */
			if(!is_object($pluginModule)) continue;
			if(!$pluginModule->isEnabled()) continue;
			try {
				if($this->entry) $pluginModule->entry($this->entry);
				if(is_array($data)) {
					$returnValues[$pluginName] = $pluginModule->$methodName($data);
				} else {
					$returnValues[$pluginName] = $pluginModule->$methodName();
				}
			} catch(\Throwable $e) {
				$error = "Error with action: $pluginName";
				if($this->wire()->user->isSuperuser()) {
					$error = "$error - " . $e->getMessage();
				} else {
					$this->saveLog("$error - " . $e->getMessage());
				}
				$this->addError($error);
			}
		}
		return $returnValues;
	}

	/**
	 * Get array (or csv string) of text labels for given saveFlags 
	 * 
	 * #pw-group-save-flags
	 * 
	 * @param int|null $saveFlags Flags value or omit (or null) to return all. (default=null)
	 * @param bool $getString Get a CSV string rather than array? (default=false)
	 * @return array|string When returning an array, it is indexed by saveFlag
	 * 
	 */
	static public function saveFlagsLabels($saveFlags = null, $getString = false) {
		$flags = array(
			self::saveFlagDB => __('Save entries in database', __FILE__),
			self::saveFlagEmail => __('Send emails to admin', __FILE__),
			self::saveFlagAction2 => __('Send copy to URL', __FILE__),
			self::saveFlagPage => __('Send to pages', __FILE__),
			self::saveFlagExternal => __('Send to external URL only', __FILE__),
			self::saveFlagFilterSpam => __('Filter for spam'),
			self::saveFlagResponder => __('Send auto-responder emails', __FILE__),
		);
		if($saveFlags === null) {
			$labels = $flags;
		} else {
			$labels = array();
			foreach($flags as $flag => $label) {
				if($saveFlags & $flag) $labels[$flag] = $label;
			}
		}
		if($getString) $labels = implode(', ', $labels);
		return $labels;	
	}

	
	/*****************************************************************************************************
	 * SUPPORTING INSTANCES
	 *
	 */

	/**
	 * @return FormBuilderMaker
	 * 
	 * #pw-internal
	 *
	 */
	public function maker() {
		return $this->maker;
	}

	/**
	 * @return FormBuilderProcessorSpam
	 * 
	 * #pw-internal
	 * 
	 */
	public function spammer() {
		if($this->spammer) return $this->spammer;
		require_once(__DIR__ . '/FormBuilderProcessorSpam.php');
		$this->spammer = new FormBuilderProcessorSpam($this);
		return $this->spammer;
	}

	/**
	 * @return FormBuilderProcessorSavePage
	 * 
	 * #pw-internal
	 * 
	 */
	public function pageSaver() {
		if($this->pageSaver) return $this->pageSaver;
		require_once(__DIR__ . '/FormBuilderProcessorSavePage.php');
		$this->pageSaver = new FormBuilderProcessorSavePage($this);
		return $this->pageSaver;
	}
}
