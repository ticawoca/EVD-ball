<?php

namespace ProcessWire;

/**
 * Baustein "Akkordeon"
 *
 * Bedient beide Matrix-Felder: matrix_accordion (ganze Seitenbreite,
 * zweispaltig) und content_accordion (innerhalb einer Spalte, einspaltig).
 * Ein Baustein, zwei Einsatzorte — der Unterschied steckt in render.php,
 * nicht in zwei Dateien.
 *
 * @var RockMigrations $rm
 */

$editor        = require __DIR__ . '/../../_basis/editor.php';
$konfiguration = require __DIR__ . '/konfiguration.php';


/* ---------------------------------------------------------------------
 * Felder innerhalb eines Akkordeon-Elements
 * ------------------------------------------------------------------ */

$rm->createField('accordion_label', textFeldtyp('FieldtypeTextarea'), [
    'label'           => 'Überschrift',
    'icon'            => 'header',
    'tags'            => 'Inhalt',
    'inputfieldClass' => 'InputfieldTextarea',
    'rows'            => 1,
    // Wie textarea_headline (_basis/migrate.php): Hanna Codes sind in der
    // Überschrift erlaubt, ebenso ein Zeilenumbruch.
    'textformatters'  => [
        'TextformatterEntities',
        'TextformatterNewlineBR',
        'TextformatterHannaCode',
    ],
]);

// Bewusst NICHT die Konfiguration von "body": hier ist jede
// Überschriftenebene unter h1 erlaubt und es gibt kein Bild-Plugin. Ein
// Akkordeon bringt eigene Gliederung mit, ein Fließtext-Absatz nicht.
//
// Der Knopf "blocks" (Format-Menü) gehört deshalb in die Toolbar. Ohne
// ihn stünden die erlaubten Ebenen zwar am Feld, wären im Editor aber
// nicht erreichbar —
// genau so war es hier, und der Formatsatz lief ins Leere.
$rm->createField('accordion_body', textFeldtyp('FieldtypeTextarea'), array_merge(
    $editor['basis'],
    $editor['formate']['voll'],
    [
        'label'          => 'Fließtext',
        'icon'           => 'align-justify',
        'tags'           => 'Inhalt',
        'rows'           => 10,
        'toolbar'        => 'blocks bold | pwlink unlink bullist numlist removeformat code',
        'toggles'        => [2, 4, 8],
        'htmlOptions'    => [2, 4, 8, 16],
        'textformatters' => ['TextformatterHannaCode'],
    ]
));


/* ---------------------------------------------------------------------
 * Der Repeater, der die Elemente hält
 * ------------------------------------------------------------------ */

$rm->createField('accordion', 'FieldtypeRepeater', [
    'label'         => 'Akkordeon',
    'icon'          => 'list',
    'tags'          => 'Inhalt',
    'repeaterTitle' => '#n Akkordeon | {accordion_label}',
    // Im Backend nur ein Eintrag offen: Öffnen schließt die anderen
    'accordionMode' => 1,
    'fields'        => ['accordion_label', 'accordion_body'],
]);


/* ---------------------------------------------------------------------
 * Keine Auszeichnung für Suchmaschinen
 *
 * Bis Juli 2026 bekam jedes Akkordeon fest schema.org/FAQPage. Das ist
 * ersatzlos entfallen, und zwar aus zwei Gründen:
 *
 * 1. Es war oft schlicht falsch. Ein Akkordeon mit Leistungen oder
 *    Ablaufschritten ist keine Frage-Antwort-Sammlung.
 * 2. Google hat FAQ-Rich-Results am 07.05.2026 abgeschaltet — sie
 *    erscheinen gar nicht mehr in der Suche, die Berichte in der Search
 *    Console sind weg, die Doku-Seite gelöscht. Begründung von Google:
 *    FAQ-Markup war außer Kontrolle geraten, weil es an fast jede Seite
 *    geheftet wurde, ob der Inhalt es hergab oder nicht.
 *
 * Es blieb also eine Entscheidung im Backend übrig, von der nichts mehr
 * abhing. Braucht ein Projekt strukturierte Daten für Termine, ist das
 * ein eigener Baustein mit echten Feldern (Beginn, Ort) — schema.org/Event
 * zeigt Google weiterhin an, aber nur mit diesen Pflichtangaben.
 * ------------------------------------------------------------------ */


/* ---------------------------------------------------------------------
 * Die beiden Matrix-Typen
 * ------------------------------------------------------------------ */

// Ganze Seitenbreite, mit Überschriften, zweispaltig
if (in_array('matrix', $konfiguration['felder'], true)) {
    matrixTyp($rm, 'matrix', 'matrix_accordion', 40, [
        'label'  => 'Akkordeon',
        'head'   => '{matrix_label} [• {matrix_summary}]',
        'fields' => [
            'textarea_headline' => ['label' => 'optional: Überschrift'],
            'textarea_subline'  => ['label' => 'optional: Unter-Überschrift'],
            'accordion'         => [],
        ],
    ]);
}

// Innerhalb einer Spalte, ohne Überschriften, einspaltig
if (in_array('contentmatrix', $konfiguration['felder'], true)) {
    matrixTyp($rm, 'contentmatrix', 'content_accordion', 30, [
        'label'  => 'Akkordeon',
        'head'   => '{matrix_label} [• {matrix_summary}]',
        'fields' => [
            'accordion' => [],
        ],
    ]);
}
