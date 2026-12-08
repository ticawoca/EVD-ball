# FormBuilder Hooks

FormBuilder hookable methods are ProcessWire methods whose source method names
begin with `___`. Hook them without the three underscores.

```php
$forms->addHookBefore('FormBuilderProcessor::renderReady', function($event) {
  $processor = $event->object;
  $form = $event->arguments(0);
});
```

It is common to place hooks in `/site/ready.php` so they are available on both
the front-end and in the admin. For embed methods A and B, hooks that only apply
to rendered output may also be placed near the top of `/site/templates/form-builder.php`.

## Hook Targets

Use `addHookBefore()` when you need to modify arguments before FormBuilder runs
the method, `addHookAfter()` when you need to inspect or replace the return value,
and `addHook()` when either timing works for your use case.

## FormBuilderProcessor Hooks

`FormBuilderProcessor` handles rendering, submission processing, entry saving,
page saving, email, spam handling, success output, and errors. It is the primary
FormBuilder hook surface.

### Rendering

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::render($id = null)` | Render/process a form and return markup. |
| `FormBuilderProcessor::renderReady($form, $formFile = '', array $vars = array())` | Adjust the `InputfieldForm` before rendering. |
| `FormBuilderProcessor::renderOrProcessReady($form, $submitType)` | Adjust the form before either render or processing. |
| `FormBuilderProcessor::wrapOutput($out)` | Modify the final wrapped output. |

### Processing

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::populate(array $data, $entryID = 0)` | Populate form data before rendering or processing. |
| `FormBuilderProcessor::processInput($id, $submitType)` | Process submitted input. |
| `FormBuilderProcessor::processInputReady(InputfieldForm $form, $submitType)` | Modify the form immediately before input processing. |
| `FormBuilderProcessor::processInputDone(InputfieldForm $form)` | Inspect or adjust the processed form after input processing. |
| `FormBuilderProcessor::saveForm(InputfieldForm $form, $entry = 0, $submitType = null)` | Save a submitted form according to its configured actions. |
| `FormBuilderProcessor::saveFormReady(InputfieldForm $form, array $entry, array $info)` | Inspect or modify entry data and save information before save actions run. |

### Spam

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::processInputIsSpam(InputfieldForm $form, $processed)` | Determine whether a processed form submission is spam. |
| `FormBuilderProcessor::processInputSpammed(InputfieldForm $form, $spamType)` | React after a submission has been classified as spam. |

### Entries

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::formToEntry(InputfieldForm $form, $id = 0, $merge = false)` | Convert an `InputfieldForm` to an entry array. |
| `FormBuilderProcessor::saveEntry(array $data)` | Save an entry array. |
| `FormBuilderProcessor::addEntryReady(array $data, InputfieldForm $form)` | Modify a new entry before it is added. |
| `FormBuilderProcessor::updateEntryReady(array $data, InputfieldForm $form)` | Modify an existing entry before it is updated. |
| `FormBuilderProcessor::addedEntry(array $data, InputfieldForm $form)` | React after a new entry is added. |
| `FormBuilderProcessor::updatedEntry(array $data, InputfieldForm $form)` | React after an entry is updated. |

### Saving To Pages

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::savePageInit(array $data, $status, $onlyFields)` | Inspect save-to-page setup before page save work begins. |
| `FormBuilderProcessor::savePage(array $data, $status = null, $onlyFields = null)` | Save submitted data to a ProcessWire page. |
| `FormBuilderProcessor::savePageCheckName(Page $page)` | Adjust or validate the page name. |
| `FormBuilderProcessor::allowSavePageField(Page $page, $pageFieldName, $formFieldName, $value, $entry)` | Allow or deny saving one field value to a page field. |
| `FormBuilderProcessor::savePageFileField(Page $page, Field $field, array $filenames, $formFieldName)` | Customize saving uploaded files to a page field. |
| `FormBuilderProcessor::savePageReady(Page $page, array $data)` | Modify the page before it is saved. |
| `FormBuilderProcessor::savePageDone(Page $page, array $data, $isNew, $onlyFields)` | React after a page has been saved. |

## Email Hooks

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::emailForm(InputfieldForm $form, array $data, $emailTo = '')` | Send the administrator email. |
| `FormBuilderProcessor::emailFormReady(InputfieldForm $form, FormBuilderEmail $email)` | Modify administrator email before sending. |
| `FormBuilderProcessor::emailFormResponder(InputfieldForm $form, array $data)` | Send the auto-responder email. |
| `FormBuilderProcessor::emailFormResponderReady(InputfieldForm $form, FormBuilderEmail $email)` | Modify auto-responder email before sending. |
| `FormBuilderProcessor::emailFormPopulateSkipFields(FormBuilderEmail $email, InputfieldForm $form)` | Adjust which fields are skipped in email output. |

### Other Actions

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::postAction2(array $data)` | Send duplicate submission data to another URL. |
| `FormBuilderProcessor::postAction2Ready($http, array $data, $method, $url, array $headers)` | Modify duplicate-submission request data before it is sent. |
| `FormBuilderProcessor::saveGoogleSheets($form, array $data)` | Save submitted data to Google Sheets. |
| `FormBuilderProcessor::saveGoogleSheetsReady($sheets, array $row, array $data)` | Modify the row sent to Google Sheets. |

### Success And Error Output

| Hook | When to use |
| --- | --- |
| `FormBuilderProcessor::formSubmitSuccess(InputfieldForm $form)` | React to a successful form submission. |
| `FormBuilderProcessor::formSubmitError(InputfieldForm $form, array $errors)` | React to a form submission with errors. |
| `FormBuilderProcessor::formSubmitInvalid(InputfieldForm $form, array $errors)` | React to an invalid form submission. |
| `FormBuilderProcessor::renderSuccess($message)` | Customize success output. |
| `FormBuilderProcessor::renderSuccessMessage($message, $markupTemplate = '')` | Customize success message markup. |
| `FormBuilderProcessor::renderSuccessRedirect($url)` | Customize success redirect output. |
| `FormBuilderProcessor::renderErrors($errors = array(), $clear = false)` | Customize rendered error output. |
| `FormBuilderProcessor::renderErrorsReady(array $errors)` | Modify errors before they are rendered. |
| `FormBuilderProcessor::renderError($error, $errorTemplate = '')` | Customize one rendered error. |

## FormBuilder Hooks

| Hook | When to use |
| --- | --- |
| `FormBuilder::load($id)` | Modify form loading. |
| `FormBuilder::save(FormBuilderForm $form)` | React before or after a form is saved. |
| `FormBuilder::addNew($formName)` | Customize new form creation. |
| `FormBuilder::delete(FormBuilderForm $form)` | React before or after a form is deleted. |
| `FormBuilder::clone(FormBuilderForm $form, $newFormName = '')` | Customize form cloning. |
| `FormBuilder::embed($formName, array $vars = null)` | Customize iframe embed markup. |
| `FormBuilder::getFilesPath($tmp = false, $create = true)` | Customize where FormBuilder stores uploaded files. |
| `FormBuilder::render($form, $vars = array())` | Customize top-level form rendering. |

## FormBuilderEntries Hooks

| Hook | When to use |
| --- | --- |
| `FormBuilderEntries::importCSV($filename, array $options = array())` | Customize CSV import. |
| `FormBuilderEntries::exportCSV(FormBuilderForm $form, $selectorString, array $options = array())` | Customize CSV export. |
| `FormBuilderEntries::exportCSV_formatValue(FormBuilderForm $form, $field, $value, $entry)` | Format one value during CSV export. |
| `FormBuilderEntries::exportCSV_formatValueArray(FormBuilderForm $form, $field, array $value)` | Format an array value during CSV export. |
| `FormBuilderEntries::save(array $entry)` | React before or after an entry is saved. |
| `FormBuilderEntries::saveField($id, $name, $value)` | React before or after one entry field value is saved. |
| `FormBuilderEntries::delete($id)` | React before or after one entry is deleted. |
| `FormBuilderEntries::deleteAll()` | React before or after all entries for a form are deleted. |
| `FormBuilderEntries::deleteOlderThan($age, $ageType = 'DAYS', $dateColumn = 'created', $flags = null)` | Customize deletion of old entries. |
| `FormBuilderEntries::deleted(array $entryIDs)` | React after one or more entries have been deleted. |
| `FormBuilderEntries::getFilesPath($entryID = 0, $create = true, $formID = 0)` | Customize entry file storage paths. |

## Examples

### Pre-populate A Field

```php
$forms->addHookBefore('FormBuilderProcessor::renderReady', function($event) {
  $form = $event->arguments(0);
  $user = $event->wire('user');
  if(!$user->isLoggedin()) return;

  $email = $form->getChildByName('email');
  if($email && $email->isEmpty()) {
    $email->attr('value', $user->email);
  }
});
```

### Modify Entry Data Before Save

```php
$forms->addHookBefore('FormBuilderProcessor::saveEntry', function($event) {
  $data = $event->arguments(0);
  $data['source'] = 'website';
  $event->arguments(0, $data);
});
```

### Add An Auto-responder Attachment

```php
$forms->addHookAfter('FormBuilderProcessor::emailFormResponderReady', function($event) {
  $form = $event->arguments(0);
  $email = $event->arguments(1);

  if($form->name === 'subscribe') {
    $email->addFileAttachment('/path/to/bonus.pdf');
  }
});
```
