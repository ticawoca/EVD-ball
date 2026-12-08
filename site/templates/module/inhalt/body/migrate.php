<?php

namespace ProcessWire;

/**
 * Baustein "Fließtext"
 *
 * Der einfachste Baustein: ein Editor-Feld, ausgegeben wie es ist.
 * Bedient beide Matrix-Felder.
 *
 * Das Feld "body" gehört diesem Modul — kein anderer Baustein benutzt es
 * (das Akkordeon hat sein eigenes accordion_body mit anderer
 * Konfiguration). Das Bilderfeld dagegen steht in _basis, weil es sich
 * dieser Baustein und der Bild-Baustein teilen.
 *
 * @var RockMigrations $rm
 */

$editor = require __DIR__ . '/../../_basis/editor.php';


/* ---------------------------------------------------------------------
 * Das Textfeld
 *
 * "image" unter imageFields ist die Quelle für Bilder, die im Editor in
 * den Text gesetzt werden — deshalb die Abhängigkeit auf _basis.
 * ------------------------------------------------------------------ */

$rm->createField('body', textFeldtyp('FieldtypeTextarea'), array_merge(
    $editor['basis'],
    $editor['formate']['standard'],
    [
        'label'             => 'Fließtext',
        'icon'              => 'align-left',
        'tags'              => 'Inhalt',
        'rows'              => 5,
        'imageFields'       => ['image'],
        'toolbar'           => 'blocks bold | pwlink unlink pwimage bullist numlist removeformat code',
        'toggles'           => [4, 8],
        // ohne TextformatterVideoEmbed: Videos nur über den Baustein youtube
        // (Zustimmung an einer Stelle, siehe youtube/funktionen.php)
        'textformatters'    => ['TextformatterHannaCode'],
    ]
));


/* ---------------------------------------------------------------------
 * Die beiden Matrix-Typen
 * ------------------------------------------------------------------ */

matrixTyp($rm, 'matrix', 'matrix_body', 90, [
    'label'  => 'Fließtext',
    'head'   => '{matrix_label} [• {matrix_summary}]',
    'fields' => ['body' => [], 'image' => []],
]);

matrixTyp($rm, 'contentmatrix', 'content_body', 10, [
    'label'  => 'Fließtext',
    'head'   => '{matrix_label}',
    'fields' => ['body' => [], 'image' => []],
]);
