<?php

namespace ProcessWire;

/**
 * Baustein "Eckdaten" — Wann, Wo, Musik, Eintritt in einer Reihe
 *
 * Ein Repeater mit je Eintrag: Bezeichnung (klein), Wert (groß), Zusatz.
 * Dunkler Streifen (Nacht) mit Wellenkanten.
 *
 * @var RockMigrations $rm
 */

foreach ([
    'eckdaten_label'  => ['Bezeichnung', 'z. B. „Wann“'],
    'eckdaten_wert'   => ['Wert', 'z. B. „24. April 2027“'],
    'eckdaten_zusatz' => ['Zusatz', 'Kleiner darunter, z. B. „Samstag, Beginn [[beginn]]“. Hanna-Codes aus den Einstellungen: [[preis]], [[einlass]], [[beginn]].'],
] as $name => [$label, $notes]) {
    $rm->createField($name, textFeldtyp('FieldtypeText'), [
        'label'          => $label,
        'tags'           => 'Inhalt',
        'icon'           => 'font',
        // Hanna-Codes erlaubt, z. B. [[preis]] für den Eintritt
        'textformatters' => ['TextformatterEntities', 'TextformatterHannaCode'],
        'notes'          => $notes,
    ]);
}

$rm->createField('eckdaten', 'FieldtypeRepeater', [
    'label'         => 'Eckdaten',
    'icon'          => 'th-large',
    'tags'          => 'Inhalt',
    'repeaterTitle' => '{eckdaten_label}: {eckdaten_wert}',
    'fields'        => ['eckdaten_label', 'eckdaten_wert', 'eckdaten_zusatz'],
]);

matrixTyp($rm, 'matrix', 'matrix_eckdaten', 2, [
    'label'  => 'Ball: Eckdaten',
    'head'   => '{matrix_label}',
    'fields' => ['eckdaten' => []],
]);
