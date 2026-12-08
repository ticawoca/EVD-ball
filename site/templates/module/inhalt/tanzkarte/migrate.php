<?php

namespace ProcessWire;

/**
 * Baustein "Tanzkarte" — Text links, rechts der Ablauf als Tanzkarte
 *
 *   Überschrift, Fließtext, Bibelzitat mit Quelle
 *   Tanzkarte: Titel (Schreibschrift) und Punkte mit je kurzer Erklärung
 *
 * Mit Sprungmarke #der-abend (Ziel des zweiten Buttons im Hero).
 *
 * @var RockMigrations $rm
 */

$editor = require __DIR__ . '/../../_basis/editor.php';

$rm->createField('tanzkarte_text', textFeldtyp('FieldtypeTextarea'), array_merge(
    $editor['basis'],
    $editor['formate']['einfach'],
    [
        'label'          => 'Text',
        'icon'           => 'align-left',
        'tags'           => 'Inhalt',
        'rows'           => 6,
        'textformatters' => ['TextformatterHannaCode'],
    ]
));

foreach ([
    'tanzkarte_zitat'   => ['Zitat', 'Optional, z. B. ein Bibelvers. Ohne Anführungszeichen eingeben.'],
    'tanzkarte_quelle'  => ['Quelle des Zitats', 'z. B. „Psalm 31,9“'],
    'tanzkarte_titel'   => ['Titel der Karte', 'In der Schreibschrift, z. B. „Tanzkarte“.'],
    'tanzkarte_punkt'   => ['Programmpunkt', ''],
    'tanzkarte_erklaerung' => ['Erklärung', 'Ein Satz.'],
] as $name => [$label, $notes]) {
    $rm->createField($name, textFeldtyp('FieldtypeText'), [
        'label' => $label, 'tags' => 'Inhalt', 'icon' => 'font',
        'textformatters' => ['TextformatterEntities'], 'notes' => $notes,
    ]);
}

$rm->createField('tanzkarte_punkte', 'FieldtypeRepeater', [
    'label'         => 'Punkte der Tanzkarte',
    'icon'          => 'list-ol',
    'tags'          => 'Inhalt',
    'repeaterTitle' => '#n {tanzkarte_punkt}',
    'fields'        => ['tanzkarte_punkt', 'tanzkarte_erklaerung'],
]);

matrixTyp($rm, 'matrix', 'matrix_tanzkarte', 3, [
    'label'  => 'Ball: Text mit Tanzkarte',
    'head'   => '{matrix_label} [• {textarea_headline}]',
    'fields' => [
        'textarea_headline' => ['label' => 'Überschrift'],
        'tanzkarte_text'    => [],
        'tanzkarte_zitat'   => ['columnWidth' => 70],
        'tanzkarte_quelle'  => ['columnWidth' => 30],
        'tanzkarte_titel'   => [],
        'tanzkarte_punkte'  => [],
    ],
]);
