<?php

namespace ProcessWire;

/**
 * Baustein "Zweispaltige Inhalte"
 *
 * Ein Sonderfall unter den Bausteinen: Er hat keinen eigenen Inhalt,
 * sondern stellt zwei Spalten bereit, die je eine contentmatrix tragen.
 * Was darin steht, kommt aus anderen Bausteinen.
 *
 * Deshalb hängt er an contentmatrix aus _basis — ohne die gibt es nichts
 * in die Spalten zu füllen.
 *
 * @var RockMigrations $rm
 */


/* ---------------------------------------------------------------------
 * Der Spalten-Repeater
 *
 * Genau zwei Spalten, nicht mehr und nicht weniger: repeaterMinItems und
 * repeaterMaxItems sind beide 2. Der Redakteur kann also keine dritte
 * Spalte anlegen, für die es kein Layout gäbe.
 *
 * parent_id und template_id stehen bewusst nicht hier — die verwaltet
 * ProcessWire selbst, und sie sind in jedem Projekt andere Zahlen.
 * ------------------------------------------------------------------ */

/**
 * Aufteilung der Spalten — welche angeboten werden, steht in
 * konfiguration.php. Die Kennungen sind fest (1 : 1 ist immer 1, 2 : 1
 * immer 2, 1 : 2 immer 3), damit das Streichen einer Aufteilung die Wahl
 * der anderen Zweispalter nicht verschiebt.
 *
 * Nur bei mehr als einer Aufteilung gibt es das Feld im Backend. Sonst
 * gilt in render.php immer die eine konfigurierte.
 */
$zweispalterKonfig = require __DIR__ . '/konfiguration.php';

$aufteilungKatalog = [
    '1-1' => [1, '1 : 1'],
    '2-1' => [2, '2 : 1 — links breit'],
    '1-2' => [3, '1 : 2 — rechts breit'],
];
$aufteilungOptionen = [];
foreach ($zweispalterKonfig['aufteilungen'] ?? ['1-1'] as $name) {
    if (!isset($aufteilungKatalog[$name])) {
        throw new WireException("Zweispalter: Aufteilung '$name' gibt es nicht (1-1, 2-1, 1-2)");
    }
    [$id, $titel] = $aufteilungKatalog[$name];
    $aufteilungOptionen[$id] = $titel;
}
$mitAufteilung = count($aufteilungOptionen) > 1;

if ($mitAufteilung) {
    $rm->createField('two_columns_aufteilung', 'FieldtypeOptions', [
        'label'           => 'Aufteilung',
        'icon'            => 'columns',
        'tags'            => 'Inhalt',
        'inputfieldClass' => 'InputfieldRadios',
        'optionColumns'   => 1,
        'required'        => 1,
        'defaultValue'    => array_key_first($aufteilungOptionen),
        'options'         => $aufteilungOptionen,
    ]);
}

$rm->createField('two_columns', 'FieldtypeRepeater', [
    'label'            => 'Spalten',
    'icon'             => 'columns',
    'tags'             => 'Inhalt',
    'repeaterTitle'    => '#n. Spalte',
    'repeaterAddLabel' => 'Neue Spalte',
    'repeaterCollapse' => 3,
    'repeaterLoading'  => 1,
    'repeaterMinItems' => 2,
    'repeaterMaxItems' => 2,
    'fields'           => ['contentmatrix'],
]);


/* ---------------------------------------------------------------------
 * Matrix-Typ
 *
 * "hintergrund" kommt aus _basis: Es bedeutet in jedem Baustein
 * dasselbe. Bis eben hieß es two_columns_hintergrund und gehörte diesem
 * Modul allein — mit dem Leistungen-Baustein gab es den zweiten
 * Benutzer, und damit war es nach der Prüfung in _basis ein geteiltes
 * Feld.
 * ------------------------------------------------------------------ */

$zweispalterFelder = [
    // Steht vorn: Der Haken entscheidet über das Aussehen des ganzen
    // Abschnitts, nicht über einen einzelnen Inhalt. Die Reihenfolge
    // dieser Liste ist die Reihenfolge im Backend.
    'hintergrund'       => $mitAufteilung ? ['columnWidth' => 50] : [],
];
if ($mitAufteilung) $zweispalterFelder['two_columns_aufteilung'] = ['columnWidth' => 50];
$zweispalterFelder += [
    'textarea_headline' => ['label' => 'optional: Überschrift'],
    'textarea_subline'  => ['label' => 'optional: Unter-Überschrift'],
    'two_columns'       => [],
];

matrixTyp($rm, 'matrix', 'matrix_two_columns', 10, [
    'label'  => 'zweispaltige Inhalte',
    'head'   => '{matrix_label} [• {matrix_summary}]',
    'fields' => $zweispalterFelder,
]);


/* ---------------------------------------------------------------------
 * Das abgelöste Feld entfernen
 *
 * two_columns_hintergrund war nur wenige Tage im Kit und ist überall
 * ohne Inhalt — geprüft im Preset und im ersten Folgeprojekt. Die Wache
 * darauf bleibt trotzdem: Läge irgendwo ein Häkchen, würde es hier
 * gefunden und das Feld bliebe stehen, statt den Wert stillschweigend
 * mitzunehmen.
 * ------------------------------------------------------------------ */

if (darfAufraeumen()) {
    $alt = $rm->getField('two_columns_hintergrund', true);  // still: meist schon weg

    if ($alt) {
        $inhalte = 0;
        try {
            $r = wire()->database
                ->query("SELECT SUM(data) AS s FROM field_two_columns_hintergrund")
                ->fetch(\PDO::FETCH_ASSOC);
            $inhalte = (int) $r['s'];
        } catch (\Exception $e) {
            // Keine Tabelle heißt: nichts zu verlieren.
        }

        if ($inhalte > 0) {
            $rm->log('two_columns_hintergrund behalten: es trägt noch ' . $inhalte . ' gesetzte Haken. Werte nach "hintergrund" uebernehmen, dann das Feld von Hand entfernen.');
        } else {
            wire()->fields->delete($alt);
            $rm->log('Feld two_columns_hintergrund entfernt, abgeloest durch das geteilte "hintergrund".');
        }
    }
}
