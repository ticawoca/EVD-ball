<?php namespace ProcessWire;

/**
 * FormBuilder Processor Action Plugin Module (base class)
 * 
 * #pw-headline FormBuilder: Processor Action module
 * #pw-breadcrumb FormBuilder
 * #pw-breadcrumb FormBuilderProcessor
 * #pw-summary A FormBuilder plugin module interface that enables you to easily hook into any step of form rendering or processing.
 * #pw-summary-implementation Methods that can be optionally implemented by the module and will be called automatically by FormBuilder. 
 * #pw-body =  
 * FormBuilderProcessorAction modules can be selected and enabled from any FormBuider form’s “Actions”
 * tab. Once enabled, they have various methods that will be called automatically by FormBuilder at the 
 * appropriate time during form rendering, processing or administration. These methods are outlined further down. 
 * 
 * The [Stripe Payments Processor](https://processwire.com/blog/posts/stripe-payment-processor-form-builder/)
 * is an example of a FormBuilderProcessorAction module. 
 * 
 * ### Creating an action module
 * 
 * To create a `FormBuilderProcessorAction` module, create a class named `FormBuilderProcessorHello`, 
 * optionally replacing “Hello” with the name of your action. The class should extend the `FormBuilderProcessorAction` 
 * class located in `/site/modules/FormBuilder/`. 
 * 
 * Your module class should implement one or more of the defined methods further down in the method reference, 
 * as needed, to accomplish whatever your action module is intended to do. 
 * 
 * These defined methods can also be used to add hooks anywhere in FormBuilder. So if you don’t see a 
 * specific method that you need, then any of the predefined methods can also be used to add hooks to any 
 * part of the process. The most commonly implemented methods are `actionReady()` and `formReady()`.
 * 
 * Your module should be placed in the file `FormBuilderProcessorHello.module.php` in the directory 
 * `/site/modules/FormBuilderProcessorHello/` (optionally replacing “Hello” with the name of your action). 
 * 
 * Below is an example of the code for a FormBuilderProcessorHello module: 
 * ~~~~~
 * // FormBuilder Processor Action: Hello World
 * // Displays a "hello world" or custom message above any rendered form
 * // that has this action selected on its “Actions” tab
 * 
 * class FormBuilderProcessorHello extends FormBuilderProcessorAction {
 *
 *   // define any config settings for this module
 *   public function __construct() {
 *     parent::__construct();
 *     $this->set('hello_text', 'Hello world'); // set default value
 *   }
 *
 *   // Called when form ready to be rendered
 *   // Display a hello world message above rendered form
 *   public function renderReady() {
 *     $text = $this->sanitizer->entities($this->hello_text);
 *     $this->form()->prependMarkup .= "<p>$text</p>";
 *   }
 *
 *   // Get configuration settings (allow changing the Hello World text)
 *   public function getConfigInputfields(InputfieldWrapper $inputfields) {
 *     parent::getConfigInputfields($inputfields);
 *     $f = $inputfields->InputfieldText;
 *     $f->attr('name', 'hello_text');
 *     $f->label = 'Hello world text';
 *     $f->val($this->hello_text);
 *     $inputfields->add($f);
 *   }
 * }
 * ~~~~~
 * You should also create a `FormBuilderProcessorHello.info.php` file
 * in the same directory that returns information about your module:
 * ~~~~~
 * $info = [
 *  'title' => 'Hello world action example',
 *  'version' => 1,
 *  'summary' => 'Example of a FormBuilderProcessor custom action',
 *  'icon' => 'smile-o',
 *  'requires' => 'FormBuilder>=0.4.5',
 * ];
 * ~~~~~
 * **Test it out!** 
 * In your admin, do a Modules > Refresh and then install your module. 
 * Edit a form and click the “Actions” tab. Check the box for your “Hello World”
 * action. It will open a text input where you can configure the Hello message. 
 * Save, and then Preview your form. 
 * 
 * ### Taking it further
 * Now let’s take the module a little bit further, adding an action
 * in the admin where form entries are listed. We’ll add a “Hello” button
 * that can be applied to any existing form entry. In this example, 
 * it will say "hello" to any checked entries. Silly I know, but 
 * hopefully hints at what might be possible. This would be added
 * to the class from our previous code example above. 
 * ~~~~~
 *   // List entries in admin
 *   // Adds a 'hello world' action button for entries admin checks boxes for
 *   public function adminListEntries() {
 *     $this->addHookAfter('ProcessFormBuilderEntries::getAllowedActions', function($e) {
 *       $actions = $e->return; // array
 *       $actions[] = [
 *         'name' => 'hello-world',
 *         'label' => $this->hello_text,
 *         'icon' => 'smile-o'
 *       ];
 *       $e->return = $actions;
 *     });
 *     $this->addHookAfter('ProcessFormBuilderEntries::processActionForEntry', function($e) {
 *       if($e->return) return; // true return value means it was already handled
 *       $action = $e->arguments(0); // array
 *       $entry = $e->arguments(1); // array
 *       if($action['name'] === 'hello-world') {
 *         $this->message("$this->hello_text for entry $entry[id]!");
 *         $e->return = true; // indicate we handled it
 *       }
 *     });
 *   }
 * ~~~~~
 *
 * 
 *
 * #pw-body
 * 
 * @property FormBuilderProcessor $processor The current FormBuilderProcessor instance
 * @property FormBuilderForm $fbForm The current FormBuilderForm instance
 * @property InputfieldForm $form The current InputfieldForm instance
 * @property string $formName Name of the current form 
 * 
 * @method void actionReady()
 * 
 */
abstract class FormBuilderProcessorAction extends WireData implements Module {
	
	/**
	 * @var FormBuilderProcessor
	 * 
	 */
	protected $processor = null;
	
	/**
	 * @var FormBuilderForm
	 *
	 */
	protected $fbForm = null;

	/**
	 * @var InputfieldForm|null
	 * 
	 */
	protected $form = null;

	/**
	 * @var array|null
	 * 
	 */
	protected $entry = null;

	/**
	 * Construct
	 *
	 */
	public function __construct() {
		parent::__construct();
	}

	/**
	 * Called when this plugin action is ready and had its config data populated
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function ___actionReady() { }

	/**
	 * Called when form is ready to be rendered OR processed
	 * 
	 * At this stage the module has all required data and hooks can be added, etc.
	 * As a result, this is a good method for adding hooks that can apply
	 * to both form rendering and processing.
	 * ~~~~~
	 * // populate a logged-in user’s email address in the form
	 * $user = $this->wire()->user;
	 * if(!$user->isLoggedin()) return;
	 * $form = $this->form();
	 * $this->processor()->addHookBefore('renderReady', function($e) use($form, $user) {
	 *   $inputfield = $form->getByName('email');
	 *   if($inputfield) $inputfield->val($user->email);
	 * });
	 * ~~~~~
	 * #pw-group-implementation
	 * 
	 */
	public function formReady() { }

	/**
	 * Called when a form is ready to be rendered
	 * 
	 * Good for hooks that apply during rendering but not necessarily processing.
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function renderReady() { }

	/**
	 * Called when a form is ready to be processed
	 * 
	 * Good for hooks that apply during processing but not necessarily rendering.
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function processReady() { }

	/**
	 * Called when a form entry is being viewed in the admin
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function adminViewEntry() { }

	/**
	 * Called when a form entry is being edited in the admin
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function adminEditEntry() { }

	/**
	 * Called when entries are listed in the admin
	 * 
	 * #pw-group-implementation
	 * 
	 */
	public function adminListEntries() { }

	/**
	 * Get (or set) FormBuilderForm
	 * 
	 * #pw-group-tools
	 * 
	 * @param FormBuilderForm $fbForm
	 * @return FormBuilderForm|null
	 *
	 */
	public function fbForm($fbForm = null) {
		if($fbForm !== null) $this->fbForm = $fbForm;
		if(!$this->fbForm && $this->processor) $this->fbForm = $this->processor->getFbForm();
		return $this->fbForm;
	}

	/**
	 * Get (or set) the current InputfieldForm
	 * 
	 * #pw-group-tools
	 * 
	 * @param InputfieldForm $form
	 * @return null|InputfieldForm
	 * 
	 */
	public function form($form = null) {
		if($form !== null) $this->form = $form;
		if(!$this->form && $this->processor) $this->form = $this->processor->getInputfieldsForm();
		return $this->form;
	}

	/**
	 * Get the current FormBuilder module instance
	 * 
	 * #pw-group-tools
	 * 
	 * @return FormBuilder
	 * 
	 */
	public function forms() {
		return $this->wire('forms');
	}

	/**
	 * Get (or set) the FormBuilderProcessor instance
	 * 
	 * #pw-group-tools
	 * 
	 * @param FormBuilderProcessor|null
	 * @return null|FormBuilderProcessor
	 *
	 */
	public function processor($processor = null) {
		if($processor) $this->processor = $processor;
		if(!$this->processor && $this->fbForm) $this->processor = $this->fbForm->processor();
		return $this->processor;
	}

	/**
	 * Get (or set) the form’s entry data, when available
	 * 
	 * #pw-group-tools
	 * 
	 * @param array|null $entry
	 * @return array|null
	 * 
	 */
	public function entry($entry = null) {
		if(is_array($entry)) $this->entry = $entry;
		return $this->entry;
	}
	
	/**
	 * Set a config value for this action/module here and in the FormBuilder form
	 * 
	 * #pw-group-config
	 *
	 * @param string $name Name of configuration property to set
	 * @param string|array|int|float $value Value of configuration property 
	 * @param bool $saveNow Also save to the database now? (default=false)
	 * @return self
	 *
	 */
	public function setConfigValue($name, $value, $saveNow = false) {
		$this->set($name, $value);
		$fbForm = $this->fbForm();
		$ns = $this->className();
		$settings = $fbForm->get($ns);
		if(!is_array($settings)) $settings = array();
		$settings[$name] = $value;
		$fbForm->set($ns, $settings);
		if($saveNow) $this->forms()->save($fbForm);
		return $this;
	}

	/**
	 * Set and save to DB a config value for this action/module here and in the FormBuilder form
	 * 
	 * This is the same as calling `setConfigValue()` with the 3rd argument as true.
	 * 
	 * #pw-group-config
	 *
	 * @param string $name Name of configuration property to set
	 * @param string|array|int|float $value Value of configuration property
	 * @return self
	 *
	 */
	public function saveConfigValue($name, $value) {
		return $this->setConfigValue($name, $value, true); 
	}

	/**
	 * Populate Inputfields to configure this action (if configurable)
	 * 
	 * ~~~~~
	 * // Example
	 * public function getConfigInputfields(InputfieldWrapper $inputfields) {
	 *   parent::getConfigInputfields($inputfields);
	 *   $f = $inputfields->InputfieldText;
	 *   $f->attr('name', 'hello_text');
	 *   $f->label = 'Hello world text';
	 *   $f->val($this->hello_text);
	 *   $inputfields->add($f);
	 * }
	 * ~~~~~
	 * 
	 * #pw-group-config
	 * 
	 * @param InputfieldWrapper $inputfields
	 * 
	 */
	public function getConfigInputfields(InputfieldWrapper $inputfields) { }

	/**
	 * Get property from module 
	 * 
	 * #pw-internal
	 * 
	 * @param object|string $key
	 * @return mixed|null|FormBuilderForm|FormBuilderProcessor|InputfieldForm
	 * 
	 */
	public function get($key) {
		if($key === 'processor') return $this->processor();
		if($key === 'form') return $this->form();
		if($key === 'formName') return $this->fbForm()->name;
		if($key === 'forms') return $this->forms();
		if($key === 'fbForm') return $this->fbForm();
		return parent::get($key);
	}

	/**
	 * Is this plugin action enabled? (recommended true)
	 * 
	 * #pw-internal
	 * 
	 * @return bool
	 * 
	 */
	public function isEnabled() {
		return true;
	}

	/**
	 * Is autoload module? (recommended false)
	 * 
	 * #pw-internal
	 * 
	 * @return bool
	 * 
	 */
	public function isAutoload() {
		return false;
	}

	/**
	 * Is singular module? (recommended false)
	 * 
	 * #pw-internal
	 * 
	 * @return bool
	 * 
	 */
	public function isSingular() {
		return false;
	}

	/**
	 * Record an error message 
	 *
	 * @param string|array|Wire $text Text to include in the notice
	 * @param int|bool|string $flags Optional flags to alter default behavior:
	 * @return $this
	 * @see Wire::errors(), Wire::message(), Wire::warning()
	 *
	 */
	public function error($text, $flags = 0) {
		if($flags === true || $flags & Notice::log || $flags & Notice::logOnly) $this->log($text);
		if(is_int($flags) && $flags > 0) {
			if($flags & Notice::logOnly) return $this;
			if($flags & Notice::login) if(!$this->wire()->user->isLoggedin()) return $this;
			if($flags & Notice::superuser) if(!$this->wire()->user->isSuperuser()) return $this;
			if($flags & Notice::admin) if(!$this->wire()->config->admin) return $this;
			if($flags & Notice::debug && !$this->wire()->config->debug) return $this;
		} else if(is_string($flags)) {
			return parent::error($text, $flags);
		}
		$processor = $this->processor();
		if(!$processor) return parent::error($text, $flags); 
		$processor->addError($text);
		return $this;
	}
	
}