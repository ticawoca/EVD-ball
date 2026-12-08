<?php

namespace ProcessWire;

/**
 * Seitenauswahl-Felder: welche Eingabearten zur Wahl stehen.
 * Zusätzlich zur Vorgabe: Autocomplete.
 */

return [
    'inputfieldClasses' => [
        'InputfieldSelect', 'InputfieldSelectMultiple', 'InputfieldCheckboxes',
        'InputfieldRadios', 'InputfieldAsmSelect', 'InputfieldPageListSelect',
        'InputfieldPageListSelectMultiple', 'InputfieldPageAutocomplete',
    ],
];
