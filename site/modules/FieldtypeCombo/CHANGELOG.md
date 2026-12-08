# Combo changelog

## v18

- Added programmatic subfield API to `ComboField`: `newSubfield()`, `addSubfield()`, `deleteSubfield()`, `renameSubfield()`, and `modifySubfield()`. All methods update settings in memory; call `$field->save()` once to persist changes and update the database schema.

- Fixed bug in `ComboValue::getLabel()` where calling `$subfield->label()` / `$subfield->description()` / `$subfield->notes()` would throw because `ComboSubfield` exposes `getLabel()` / `getDescription()` / `getNotes()`. Now calls the correct getter methods.

- Added `API.md` with full developer reference documentation.

## v17

- Fix a few issues with file/image fields on newer PW versions. 

- Update to enable tracking of changed properties on ComboValue objects. 

- Normalize storage of datetime fields in ComboValue objects to ISO-8601.

## v15, v16

- Various fixes

## v14

- Updates for compatibility with PageEditChildren module. 

## v13

- Maintenance update with minor adjustments. 

## v12

- Updates for PHP 8, among other minor fixes and improvements.

## v10, v11

- Adds support for TinyMCE inputs. 

## v9

- Added support for File and Image fields. 

## v8

- Various minor bug fixes and optimizations.

## v7

- Updates to support usage with LoginRegisterPro. 

## v6

- Updates to support usage of InputfieldCombo with FormBuilder v50+.