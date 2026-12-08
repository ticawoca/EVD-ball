/**
 * Common JS used by form-builder template file.
 *
 */

var FormBuilder = {

	addHeight: 0,
	resizeTimer: null,

	/**
	 * Do any forms use iframes?
	 *
	 */
	useIframes: false,

	/**
	 * Size viewport to match form height (embed A or B)
	 *
	 */
	sizeViewport: function() {
		if(!this.useIframes) return;
		var $ = jQuery;
		var formName = $("form.InputfieldForm[id^=FormBuilder_]").attr('name');
		if(!formName) formName = $("#FormBuilderSubmitted").attr('data-name');
		var viewport = parent.document.getElementById('FormBuilderViewport_' + formName);
		if(typeof viewport !== 'undefined' && viewport) {
			var $viewport = $(viewport);
			// optional data-pad-bottom attribute that can be specified with the viewport
			// to reduce or increase the amount of default bottom padding (to prevent scrollbars or hidden content)
			// var bottom = $viewport.attr('data-pad-bottom');
			var targetHeight = $("#content").height() + this.addHeight;
			var viewportHeight = $viewport.height();
			if(Math.abs(targetHeight - viewportHeight) > 2 || Math.abs(viewportHeight - targetHeight) > 2) {
				$(viewport).height(targetHeight);
			}
			$(viewport).attr('scrolling', 'no');
		}
	},

	resized: function(ms) {
		if(typeof ms === 'undefined') ms = 100;
		if(!this.useIframes) return;
		if(this.resizeTimer) clearTimeout(this.resizeTimer);
		this.resizeTimer = setTimeout(function() {
			FormBuilder.sizeViewport();
		}, ms);
	},

	/**
	 * Setup edit links in FormBuilder preview
	 *
	 */
	setupEditLinks: function() {
		var $ = jQuery;
		var $preview = $("#FormBuilderPreview");
		if(!$preview.length) return;
		var url = $preview.val();
		var editLabel = $preview.attr('title');
		$(".Inputfield").each(function() {
			var $inputfield = $(this);
			var $label = $inputfield.children("label.ui-widget-header[for], label.InputfieldHeader[for]").eq(0);
			var forID = $label.length ? $label.attr('for') : '';
			if(!forID.length) {
				forID = $inputfield.attr('id');
				if(!forID) return;
			}
			if(forID.indexOf('-') > -1) forID = forID.substring(0, forID.indexOf('-'));
			var name = forID.replace('wrap_Inputfield_', '').replace('Inputfield_', '');
			if(typeof name == "undefined" || !name) return;
			if(name.indexOf('[') > 0) name = name.substring(0, name.indexOf('['));
			var $edit = $('<a></a>')
				.text(editLabel)
				.addClass('FormBuilderEditField')
				.attr('href', url + name)
				.attr('style', "margin-left: 5px; font-size:12px; font-weight:bold")
				.on('click', function(e) {
					e.stopPropagation();
					window.top.location.href = $edit.attr('href');
					return false;
				});
			$label.append($edit);
		});
	},

	/**
	 * Smooth-scroll the given window to a Y position
	 *
	 */
	scrollWindowTo: function(win, y) {
		if(!win || y <= 0) return;
		if(typeof win.scrollTo !== 'function') return;

		try {
			win.scrollTo({
				top: y,
				left: win.pageXOffset || 0,
				behavior: 'smooth'
			});
		} catch(e) {
			win.scrollTo(win.pageXOffset || 0, y);
		}
	},

	/**
	 * Scroll to the top of the form
	 *
	 */
	scrollToForm: function() {
		var formName = '';

		var $submitted = jQuery("#FormBuilderSubmitted");
		var $form = jQuery("form.InputfieldForm[id^=FormBuilder_]");
		var y1 = -1; // this window Y (embed C/D)
		var y2 = -1; // parent window Y (embed A/B)

		if($submitted.length) {
			formName = $("#FormBuilderSubmitted").attr('data-name');
			y1 = $submitted.offset().top;
		}

		if(!formName && $form.length) {
			formName = $form.attr('name');
			y1 = $form.offset().top;
		}

		if(window.parent.jQuery) {
			// embed A or B
			var $parentViewport = window.parent.jQuery('#FormBuilderViewport_' + formName);
			var $parentSubmitted = window.parent.jQuery('#FormBuilderSubmitted');

			if($parentViewport.length) {
				y2 = $parentViewport.offset().top;
			} else if($parentSubmitted.length) {
				y2 = $parentSubmitted.offset().top;
			}
		}

		if(y2 > 0) {
			this.scrollWindowTo(window.parent, y2);
		} else if(y1 > 0) {
			this.scrollWindowTo(window, y1);
		}
	},

	/**
	 * When form submitted, scroll to its place in the page
	 *
	 */
	setupSubmitted: function() {
		this.scrollToForm();
	},

	/**
	 * Initialize legacy framework
	 *
	 */
	initLegacy: function() {
		if(this.useIframes) {
			jQuery(".Inputfields > .Inputfield > .ui-widget-header").on('click', function() {
				// resize the viewport when they open/collapse fields
				FormBuilder.resized(250);
			});

			jQuery("select.asmSelect").on('change', function() {
				// resize when items are added to an asmSelect, which adjusts the form height
				FormBuilder.resized(50);
			});

			// size the viewport at the beginning of the request
			FormBuilder.resized(100);

			jQuery(window).on('resize', function(e) {
				FormBuilder.resized(250);
			});
		}
	},

	/**
	 * Initialize form cookies
	 *
	 */
	initCookies: function() {
		var $ = jQuery;

		function populateForm($form, cookieVal) {
			for(var inputId in cookieVal) {
				var inputVal = cookieVal[inputId];
				var $input = $form.find('#' + inputId);
				if(!$input.length) continue;
				if($input.attr('type') === 'file') continue;
				if(inputVal === true || inputVal === false) {
					$input.prop('checked', inputVal); // checkbox
				} else {
					$input.val(inputVal);
				}
				$input.trigger('change');
			}
			return cookieVal;
		}

		function inputfieldChange($inputfield, cookieVal) {
			$inputfield.find(':input').each(function() {
				var $input = $(this);
				var inputId = $input.attr('id');
				var inputType = $input.attr('type');
				var inputVal = $input.val();
				if(typeof inputType == 'undefined') inputType = $input.tagName;
				if(inputType == 'checkbox' || inputType == 'radio') {
					inputVal = $input.is(':checked') ? true : false;
				}
				cookieVal[inputId] = inputVal;
			});
			return cookieVal;
		}

		$('.FormBuilderUseCookies:not(.FormBuilderInitCookies)').each(function() {
			var $form = $(this);
			var formId = $form.attr('id');
			var cookieVal = $.cookie(formId);
			cookieVal = cookieVal ? populateForm($form, cookieVal) : {};
			$form.on('change', ':input', function() {
				inputfieldChange($(this).closest('.Inputfield'), cookieVal);
				// @todo add support for expires setting for cookie
				$.cookie(formId, cookieVal, { path: '/' });
			}).addClass('FormBuilderInitCookies');
		});
	},

	/**
	 * Initialize change tracking
	 *
	 */
	initChangeTracking: function() {
		jQuery(document).on('change', 'form.FormBuilder :input, form.FormBuilder .Inputfield', function() {
			var $this = jQuery(this);
			if($this.hasClass('Inputfield')) {
				// an .Inputfield element
				if(!$this.hasClass('InputfieldIgnoreChanges')) $this.addClass('InputfieldStateChanged');
				return false;
			} else {
				// an :input element
				if($this.hasClass('InputfieldIgnoreChanges') || $this.closest('.InputfieldIgnoreChanges').length) return false;
				$this.closest('.Inputfield').addClass('InputfieldStateChanged');
			}
		});
	},

	/**
	 * Initialize forms with pagination navigation
	 *
	 */
	initPagination: function() {
		var $select = jQuery('.InputfieldFormBuilderPageBreakNav').find('select');
		if($select.length) {
			jQuery(document).on('change', '.InputfieldFormBuilderPageBreakNav', function() {
				var pageNum = $select.val();
				var url = $select.attr('data-url') + '&page_num=' + pageNum;

				// if label item or current pagination, do nothing
				if(pageNum === '0' || pageNum === '') return;

				$select.next('button').val(pageNum).trigger('click');
				$select.closest('form').trigger('submit');
			});
		}

		// submit event to capture and remember fields not shown
		// applicable only when showSummary option is used with a PageBreak field
		var $noshows = jQuery('#_pwfb_noshows');
		if($noshows.length) {
			jQuery('form.FormBuilder').on('submit', function() {
				var $form = jQuery(this);
				var $hiddens = $form.find('.InputfieldStateShowIf.InputfieldStateHidden');
				var a = [];

				$hiddens.each(function() {
					var name = jQuery(this).attr('id').replace('wrap_Inputfield_', '');
					a.push(name);
				});

				$noshows.val(a.join(','));
			});
		}
	},

	/**
	 * Initialize text tags inputs to adjust embed A or B viewport height for dropdown
	 *
	 */
	initTextTags: function($form) {
		// selectize text tags
		jQuery(".InputfieldTextTags input", $form).on('focus blur', function(e) {
			var $t = jQuery(this);
			setTimeout(function() {
				if(e.type === 'focus') {
					FormBuilder.addHeight = $t.closest('.InputfieldContent').find('.selectize-dropdown').height();
				} else if(e.type === 'blur') {
					FormBuilder.addHeight = 0;
				}
				FormBuilder.resized(50);
			}, 300);
		});
	},

	/**
	 * Initialize given form
	 *
	 * Can be called more than once per request
	 *
	 * @param $form
	 *
	 */
	initForm: function($form) {
		var $ = jQuery;

		if($form.hasClass('pwfb-init')) return;

		if(this.useIframes) {
			// resize the viewport when they open/collapse fields
			$('.Inputfields > .Inputfield > .InputfieldHeader', $form).on('click', function() {
				FormBuilder.resized(250);
			});

			// resize when items are added to an asmSelect, which adjusts the form height
			$('select.asmSelect', $form).on('change', function() {
				FormBuilder.resized(100);
			});

			if($('.InputfieldTextTags', $form).length) {
				FormBuilder.initTextTags($form);
			}

			// prevent layout shifts caused by preview images
			$('.InputfieldFormBuilderFileUpload input:file', $form).change(function() {
				FormBuilder.resized(100);
			});
		}

		// monitor how long it takes to fill out the form
		$('.pwfb-st', $form).each(function() {
			var $f = $(this);
			var $form = $(this).closest('form');
			$f.val($f.val() + Math.floor(Date.now() / 1000));
			$form.on('submit', function() {
				$f.val($f.val() + ':' + Math.floor(Date.now() / 1000));
			});
		});

		$form.addClass('pwfb-init');

		if(typeof $.cookie !== 'undefined') {
			this.initCookies();
		}
	},

	/**
	 * Initialize Forms for non-legacy frameworks
	 *
	 * Called once per request
	 *
	 */
	initForms: function() {
		var $ = jQuery;

		$('form.FormBuilder').each(function() {
			FormBuilder.initForm($(this));
		});

		// size the viewport at the beginning of the request
		FormBuilder.resized(100);

		$(window).on('resize', function(e) {
			FormBuilder.resized(100);
		});

		// resize iframe if body resized (via @RobinS)
		new ResizeObserver(() => { FormBuilder.resized(100); }).observe(document.body);
	},

	/**
	 * Initialize FormBuilder
	 *
	 * Called once per request
	 *
	 */
	init: function() {
		var $ = jQuery;

		if(window.parent) {
			if(window.parent.document.getElementsByClassName('FormBuilderViewport').length) {
				this.useIframes = true;
			}
		}

		if($('.FormBuilderFrameworkLegacy').length) {
			this.initLegacy();
		} else {
			this.initForms();
		}

		if($('#FormBuilderPreview').length) {
			this.setupEditLinks();
		}

		this.initChangeTracking();
		this.initPagination();

		if($('#FormBuilderSubmitted').length) {
			this.setupSubmitted();
		}
	}

};

jQuery(document).ready(function($) {
	FormBuilder.init();
});

// remapped legacy functions
function sizeFormBuilderViewport() { FormBuilder.sizeViewport(); }
function setupFormBuilderEditLinks() { FormBuilder.setupEditLinks(); }
function setupFormBuilderSubmitted($) { FormBuilder.setupSubmitted(); }
function initFormBuilderLegacy($) { FormBuilder.initLegacy(); }
function initFormBuilderCookies() { FormBuilder.initCookies(); }
function initFormBuilderChangeTracking() { FormBuilder.initChangeTracking(); }
function initFormBuilderPagination() { FormBuilder.initPagination(); }
function initFormBuilder($) { FormBuilder.init(); }
