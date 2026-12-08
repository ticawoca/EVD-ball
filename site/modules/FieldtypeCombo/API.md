# FieldtypeCombo

Stores a combination of multiple typed subfields in a single ProcessWire field and database table.

---

## Value type

`ComboValueFormatted` when output formatting is on (default for front-end); `ComboValue` when
output formatting is off. Both extend `WireData`. Subfield values are accessed as properties of
the returned object.

---

## Getting and setting values

```php
// Access a subfield value
echo $page->combo_field->city;

// Cache the combo value object when accessing multiple subfields
$addr = $page->combo_field;
echo "$addr->city, $addr->state $addr->zip";

// Get unformatted value (required for modification and saving)
$addr = $page->getUnformatted('combo_field');
// …or turn off output formatting on the page:
$page->of(false);
$addr = $page->combo_field; // now a ComboValue

// Modify subfield values (output formatting must be off)
$page->of(false);
$page->combo_field->street = '123 Main St';
$page->combo_field->city   = 'Atlanta';
$page->save('combo_field');

// Datetime subfields accept any PHP-recognized date string or a Unix timestamp
$page->combo_field->arrival_date = '2025-06-01';
$page->combo_field->arrival_date = strtotime('next Monday');
$page->save('combo_field');
```

### ComboValue utility methods

```php
$combo = $page->combo_field;

// Get all subfield definitions (ComboSubfield objects, keyed by name)
$subfields = $combo->getSubfields();

// Get the label, description, or notes for a subfield (localized)
echo $combo->getLabel('city');           // label (default)
echo $combo->getDescription('city');     // description
echo $combo->getNotes('city');           // notes

// Get a subfield's settings as a ComboSubfield object
$subfield = $combo->getSubfieldSettings('city');
echo $subfield->type;   // e.g. 'Text'
echo $subfield->label;  // e.g. 'City'
```

---

## Selection subfields (Select, Radios, Checkboxes, AsmSelect, SelectMultiple)

When output formatting is **on** (`ComboValueFormatted`), single-selection subfields return a
`ComboSelectedValue` object. Multi-selection subfields return an array of `ComboSelectedValue`
objects. `ComboSelectedValue` casts to a string equal to the option's label in the current
user language.

```php
// Single-selection — string output is the label
echo $page->combo_field->country;          // e.g. "United States"

// Access value and label independently
echo $page->combo_field->country->value;   // e.g. "US"
echo $page->combo_field->country->label;   // e.g. "United States"
echo $page->combo_field->country->title;   // alias for ->label

// Multi-selection — array of ComboSelectedValue
foreach($page->combo_field->favorite_colors as $color) {
    echo "<li>$color</li>";                // outputs the label
}
```

When output formatting is **off** (`ComboValue`), single-selection subfields return a plain
string (the stored value), and multi-selection subfields return an array of strings.

```php
$page->of(false);
echo $page->combo_field->country;                         // e.g. "US"
echo implode(', ', $page->combo_field->favorite_colors);  // e.g. "blue, red"
```

---

## Page reference subfields

Page reference subfields return a `Page` (single) or `PageArray` (multiple) when output
formatting is on, matching the behavior of `FieldtypePage`.

```php
// Single page reference
echo $page->combo_field->related_page->title;

// Multiple page reference
foreach($page->combo_field->related_pages as $p) {
    echo $p->title;
}
```

---

## Multi-language subfields (TextLanguage, TextareaLanguage, CKEditorLanguage, TinyMCELanguage)

Multi-language subfields return a `ComboLanguagesValue` object. It casts to a string in the
current user's language (falling back to the default language if no translation exists).

```php
// Output in user's current language
echo $page->combo_field->description;

// Get a specific language value
$langValue = $page->combo_field->description;  // ComboLanguagesValue
echo $langValue->getLanguageValue($lang); // $lang is Language object, ID or name

// Set per-language when output formatting is off
$page->of(false);
$page->combo_field->description->setLanguageValue($lang, 'Translated text');
$page->save('combo_field');
```

---

## File and image subfields

File and image subfields return a `Pagefile` or `Pageimage` (single) or `Pagefiles`/`Pageimages`
(multiple) when output formatting is on, consistent with `FieldtypeFile` / `FieldtypeImage`.

```php
// Single image
$photo = $page->combo_field->photo;
echo "<img src='$photo->url' alt='$photo->description'>";

// Multiple files
foreach($page->combo_field->attachments as $file) {
    echo "<a href='$file->url'>$file->description</a>";
}
```

---

## Selectors

```php
// Match by a specific subfield value
$pages->find("combo_field.city=Atlanta");

// Search all text subfields at once (whole-field search)
$pages->find("combo_field=Atlanta");

// Partial text match on a specific subfield (uses FULLTEXT index for Text/Textarea)
$pages->find("combo_field.first_name*=Matt"); // Matt, Matthew, etc.

// Any-word match across all subfields
$pages->find("combo_field~|=Will William Bill Matt Matthew");

// Date subfield: any PHP-recognized date string is accepted
$pages->find("combo_field.arrival_date>=yesterday");
$pages->find("combo_field.arrival_date>=2024-01-01");

// Select/options subfield: search by stored value, not label
$pages->find("combo_field.state=ga"); // 'ga' is the value portion of 'ga=Georgia'

// Page reference subfield: by page ID or path
$pages->find("combo_field.country=1234");
$pages->find("combo_field.country=/countries/usa/");
$country = $pages->get('/countries/usa/');
$pages->find("combo_field.country=$country");

// Empty / non-empty
$pages->find("combo_field.city=''");
$pages->find("combo_field.city!=''");
```

> **Multi-language note**: Combo searches all language variants at once. This differs from
> ProcessWire's core multi-language fields, which search only the current user's language.

> **VARCHAR vs TEXT**: Subfields using a `VARCHAR` schema type are indexed for `=` (equals)
> matches. Subfields using `TEXT` / `MEDIUMTEXT` use a FULLTEXT index optimized for partial
> and word-matching operators. See the Advanced tab in the field editor to customize the schema.

---

## Output / markup

```php
// Render a simple label/value table of all subfields (development/debug aid)
echo $page->combo_field->render();

// Render a verbose table with name, type, value-type, and value columns
echo $page->combo_field->renderVerbose();

// Get a MarkupAdminDataTable object directly for customization
$table = $page->combo_field->table();
$table = $page->combo_field->table(['verbose' => true]);
echo $table->render();

// Date formatting: datetime subfields are always stored/returned in ISO-8601 format.
// Use wireDate() to reformat:
echo wireDate('m/d/Y', $page->combo_field->arrival_date);   // e.g. 06/01/2025
echo wireDate('relative', $page->combo_field->arrival_date); // e.g. "3 days ago"
```

---

## Accessing field configuration

```php
/** @var ComboField $field */
$field = $fields->get('combo_field');

// Number of configured subfields
$qty = $field->qty;

// Get a subfield definition by name or index number
$subfield = $field->getSubfield('city');   // by name
$subfield = $field->getSubfield(3);        // by index number

echo $subfield->name;        // 'city'
echo $subfield->type;        // 'Text'
echo $subfield->label;       // 'City'
echo $subfield->columnWidth; // 50 (percent)

// Get the database column name for a subfield
echo $field->colName('city');  // 'i3' or 'i3_city' if useColNames is enabled

// Get all subfield definitions (ComboSubfield[], keyed by name)
$subfields = $field->getComboSettings()->getSubfields();

// Get the per-field phpdoc block (useful for IDE integration)
echo $field->getComboSettings()->toPhpDoc();
```

## Creating new Combo fields

```php
// Create the field (ProcessWire 3.0.258+)
/** @var ComboField $field */
$field = $fields->new('Combo', 'mailing_address', 'Mailing Address');

// Earlier versions of ProcessWire:
$fieldtype = $modules->get('FieldtypeCombo');
$field = new ComboField();
$field->type = $fieldtype;
$field->name = 'mailing_address';
$field->label = 'Mailing Address';
$fields->save($field);
```

Add subfields with `newSubfield()` + `addSubfield()`. Multiple subfields can be added before
calling `$field->save()` once — that single save creates the DB table and all columns.

```php
$field->addSubfield($field->newSubfield('Text', 'street', 'Street'));
$field->addSubfield($field->newSubfield('Text', 'city', 'City'));
$field->addSubfield($field->newSubfield('Text', 'state', 'State'));
$field->addSubfield($field->newSubfield('Text', 'zip', 'ZIP'));
$field->save(); // creates field_mailing_address table with i1–i4 columns
```

`newSubfield($type, $name, $label)` returns a `ComboSubfield` whose properties can be
configured before passing it to `addSubfield()`:

```php
$subfield = $field->newSubfield('Select', 'state', 'State');
$subfield->options = "AL=Alabama\nAK=Alaska\nAZ=Arizona"; // newline-separated value=Label pairs
$subfield->required = true;
$subfield->columnWidth = 50; // percent of row width
$field->addSubfield($subfield);
$field->save();
```

`addSubfield()` throws a `WireException` if the name is missing, the type is missing, or a
subfield with that name already exists:

```php
try {
    $field->addSubfield($field->newSubfield('Text', 'city', 'City'));
} catch(WireException $e) {
    echo $e->getMessage(); // e.g. "Subfield already exists: city"
}
```

Add the field to a template after saving it:

```php
$template = $templates->get('my-template');
$template->fieldgroup->add($field);
$template->fieldgroup->save();
```

---

## Modifying existing Combo fields

All modification methods update settings in memory. Call `$field->save()` once after all
changes to persist them and update the database schema automatically.

```php
/** @var ComboField $field */
$field = $fields->get('mailing_address');

// Add a new subfield (adds a DB column on save)
$field->addSubfield($field->newSubfield('Text', 'country', 'Country'));
$field->save();

// Delete a subfield (drops the DB column on save)
$field->deleteSubfield('zip');
$field->save();

// Rename a subfield (renames the DB column on save)
$field->renameSubfield('street', 'address');
$field->save();

// Modify a subfield property — accepts subfield name, index number, or ComboSubfield object
$field->modifySubfield('city', 'columnWidth', 50);
$field->modifySubfield('city', 'required', true);
$field->modifySubfield($field->getSubfield('city'), 'label', 'City/Town');
$field->save();

// Batch multiple changes before a single save
$field->modifySubfield('city', 'columnWidth', 50);
$field->modifySubfield('state', 'columnWidth', 25);
$field->modifySubfield('zip', 'columnWidth', 25);
$field->addSubfield($field->newSubfield('Text', 'country', 'Country'));
$field->save(); // one save, one schema update
```

`renameSubfield()` throws a `WireException` if the subfield is not found, the new name is
already taken, or the new name is a reserved word:

```php
try {
    $field->renameSubfield('street', 'address');
} catch(WireException $e) {
    echo $e->getMessage();
}
```

---

## Notes

- The blank/default value is a `ComboValue` with all subfield values set to their type defaults
  (empty string for text, `0` for integer/float, `null` for page references, etc.).
- Database table: `field_{field_name}`. Columns are named `i{n}` by default (e.g. `i1`, `i2`),
  or `i{n}_{subfield_name}` (e.g. `i3_city`) when the "verbose column names" option is enabled.
- An additional `data` column holds a combined text index of all subfield values. It is used
  when searching the Combo field as a whole (without a subfield), and doubles as a backup.
  Enable the "use backup data column" option (`useDataCol`) to load values from `data` instead
  of individual columns — useful for recovering from incompatible schema changes.
- Multi-selection and page-reference subfields additionally use the `combo_lookup` secondary
  table for efficient search queries.
- Compatible with FormBuilder (use `InputfieldCombo` as the Inputfield type).
- Generated per-field phpdoc definitions are available via the Advanced tab in the field editor
  (or `$field->getComboSettings()->toPhpDoc()`). Paste into a site file and include it in your
  template files for full IDE code-assistance on your specific Combo field.
