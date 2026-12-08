<?php

namespace ProcessWire;

/**
 * Baustein "Ball-Schluss" — Zeile, Name in Schreibschrift, Anmelde-Button
 *
 * Der Button richtet sich nach dem Zustand (seite/ball). Ist keine
 * Anmeldung mehr möglich, verschwindet der ganze Block.
 *
 * @var RockMigrations $rm
 */

foreach (['ballschluss_text' => 'Zeile darüber', 'ballschluss_name' => 'Schriftzug'] as $name => $label) {
    $rm->createField($name, textFeldtyp('FieldtypeText'), [
        'label' => $label, 'tags' => 'Inhalt', 'icon' => 'font', 'columnWidth' => 50,
        'textformatters' => ['TextformatterEntities'],
    ]);
}

matrixTyp($rm, 'matrix', 'matrix_ballschluss', 9, [
    'label'  => 'Ball: Schluss mit Anmelde-Button',
    'head'   => '{matrix_label} [• {ballschluss_name}]',
    'fields' => ['ballschluss_text' => ['columnWidth' => 50], 'ballschluss_name' => ['columnWidth' => 50]],
]);
