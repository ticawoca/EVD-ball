<?php

namespace ProcessWire;

/**
 * Baustein "Schritte" — „So kommen Sie auf die Gästeliste“
 *
 * Überschrift und nummerierte Schritte (Titel, Text). Darunter der
 * Anmelde-Button, wenn man sich anmelden kann. Violetter Streifen.
 * Verschwindet, wenn die Anmeldung geschlossen ist (seite/ball).
 *
 * @var RockMigrations $rm
 */

foreach (['schritt_titel' => 'Titel', 'schritt_text' => 'Text'] as $name => $label) {
    $rm->createField($name, textFeldtyp($name === 'schritt_text' ? 'FieldtypeTextarea' : 'FieldtypeText'), [
        'label' => $label, 'tags' => 'Inhalt', 'icon' => 'font',
        // Hanna-Codes erlaubt, z. B. [[preis]] für den Eintritt
        'textformatters' => ['TextformatterEntities', 'TextformatterHannaCode'],
    ]);
}

$rm->createField('schritte', 'FieldtypeRepeater', [
    'label'         => 'Schritte',
    'icon'          => 'list-ol',
    'tags'          => 'Inhalt',
    'repeaterTitle' => '#n {schritt_titel}',
    'fields'        => ['schritt_titel', 'schritt_text'],
]);

matrixTyp($rm, 'matrix', 'matrix_schritte', 5, [
    'label'  => 'Ball: Schritte zur Anmeldung',
    'head'   => '{matrix_label} [• {textarea_headline}]',
    'fields' => [
        'textarea_headline' => ['label' => 'Überschrift'],
        'schritte'          => [],
    ],
]);
