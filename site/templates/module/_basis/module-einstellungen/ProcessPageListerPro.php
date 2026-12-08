<?php

namespace ProcessWire;

/**
 * Lister Pro (Seiten > Lister) — Lizenz und der Lister "SEO"
 *
 * Der Lister "seo" zeigt Titel, optionalen Titel und Beschreibung aller
 * Seiten, die an Besucher ausgeliefert werden, direkt bearbeitbar. Seine
 * Seite unter Admin > Seiten legt Lister Pro selbst an.
 *
 * Welche Templates das sind, wird bei jedem Migrationslauf bestimmt: mit
 * Template-Datei und SEO-Feld (summary). So kommen News, Termine, Stellen
 * dazu, sobald ihr Baustein da ist, und fallen weg, wenn er fehlt.
 */

$seoTemplates = [];
foreach (wire()->templates as $template) {
    if ($template->flags & Template::flagSystem) continue;
    if ($template->filenameExists() && $template->hasField('summary')) $seoTemplates[] = $template->name;
}
// Sortiert: Die Reihenfolge von $templates ändert sich im Lauf, sobald
// ein Template neu gespeichert wird — sonst wechselte der Selektor bei
// jedem Lauf und würde jedes Mal neu gespeichert
sort($seoTemplates);

return [
    'licenseKey'     => 'PWLP4.dev1004.789c37748c4f7f2d41ac69f76ad21431460794be',
    // Felder, die sich in der Liste direkt bearbeiten lassen
    'editFieldtypes' => [
        'FieldtypeCheckbox', 'FieldtypeDatetime', 'FieldtypeEmail', 'FieldtypeFile',
        'FieldtypeFloat', 'FieldtypeImage', 'FieldtypeInteger', 'FieldtypeModule',
        'FieldtypeOptions', 'FieldtypePage', 'FieldtypePageTitle', 'FieldtypeText',
        'FieldtypeTextarea', 'FieldtypeURL', 'FieldtypePageTitleLanguage',
        'FieldtypeTextareaLanguage', 'FieldtypeTextLanguage',
    ],
    // ohne passende Templates (erster Lauf auf site-blank): noch nicht setzen
    'settings'       => !$seoTemplates ? null : [
        'seo' => [
            'pagename'                    => 'seo',
            // 27 ist die 404-Seite, in jeder ProcessWire-Installation
            'initSelector'                => 'template=' . implode('|', $seoTemplates) . ', id!=27',
            'defaultSelector'             => '',
            'columns'                     => ['title', 'optional_title', 'summary'],
            'defaultSort'                 => 'sort',
            'useColumnLabels'             => '0',
            'editOption'                  => '2',
            'editColumns'                 => [],
            'editPreload'                 => 1,
            'parent'                      => 0,
            'allowActions'                => [],
            'imageWidth'                  => '',
            'imageHeight'                 => 100,
            'imageFirst'                  => '',
            'viewMode'                    => '0',
            'editMode'                    => '0',
            'toggles'                     => [],
            'limitFields'                 => [],
            'delimiters'                  => [],
            'InputfieldSelectorSettings'  => '',
        ],
    ],
];
