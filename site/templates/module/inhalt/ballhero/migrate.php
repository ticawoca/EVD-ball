<?php

namespace ProcessWire;

/**
 * Baustein "Ball-Hero" — der Kopf der Startseite wie auf dem Plakat
 *
 *   Absender        „Das Evang.-Luth. Dekanat Freising lädt ein“
 *   Vortitel        „Zum“
 *   Titel           „Dekanatsball“ — in der Schreibschrift
 *   Untertitel      „Ein Galaabend für uns alle.“
 *   Nach dem Ball   ersetzt den Untertitel, wenn der Ball vorbei ist
 *   Datum, Ort      zwei Zeilen unter dem Titel
 *   Bild            das Tanzpaar im Mond (SVG oder freigestelltes PNG)
 *   Zweiter Button  Beschriftung und Sprungziel, z. B. „Mehr zum Abend“ → #der-abend
 *
 * Der erste Button führt zur Anmeldeseite (Baustein seite/ball) und
 * richtet sich nach dem Zustand: anmelden, Warteliste, nichts.
 *
 * @var RockMigrations $rm
 */

$einzeilig = fn(string $label, string $notes = '') => [
    'label'          => $label,
    'tags'           => 'Inhalt',
    'icon'           => 'font',
    'textformatters' => ['TextformatterEntities'],
    'notes'          => $notes,
];

$rm->createField('ballhero_absender', textFeldtyp('FieldtypeText'), $einzeilig('Absender'));
$rm->createField('ballhero_vortitel', textFeldtyp('FieldtypeText'), $einzeilig('Vortitel', 'Klein vor dem Titel, z. B. „Zum“.'));
$rm->createField('ballhero_titel', textFeldtyp('FieldtypeText'), array_merge($einzeilig('Titel', 'In der Schreibschrift. Zugleich die Hauptüberschrift (h1) der Seite. Hanna-Codes erlaubt, z. B. [[shy]] als Trennstelle: Dekanats[[shy]]ball.'), [
    'textformatters' => ['TextformatterEntities', 'TextformatterHannaCode'],
]));
$rm->createField('ballhero_untertitel', textFeldtyp('FieldtypeText'), $einzeilig('Untertitel'));
$rm->createField('ballhero_danach', textFeldtyp('FieldtypeText'), $einzeilig('Untertitel nach dem Ball', 'Erscheint statt des Untertitels und ohne Datum und Buttons, wenn unter Einstellungen > Ball „Nach dem Ball“ gewählt ist.'));
$rm->createField('ballhero_datum', textFeldtyp('FieldtypeText'), array_merge($einzeilig('Datum', 'Erste Zeile unter dem Titel, hervorgehoben. Hanna-Codes erlaubt, z. B. [[einlass]] und [[beginn]].'), [
    'textformatters' => ['TextformatterEntities', 'TextformatterHannaCode'],
]));
$rm->createField('ballhero_ort', textFeldtyp('FieldtypeText'), $einzeilig('Ort'));
$rm->createField('ballhero_label', textFeldtyp('FieldtypeText'), $einzeilig('Zweiter Button: Beschriftung', 'Leer: kein zweiter Button.'));
$rm->createField('ballhero_anker', textFeldtyp('FieldtypeText'), $einzeilig('Zweiter Button: Ziel', 'Sprungmarke eines Abschnitts mit #, z. B. #der-abend.'));

$rm->createField('ballhero_bild', 'FieldtypeImage', [
    'label'           => 'Anderes Bild im Mond',
    'icon'            => 'picture-o',
    'tags'            => 'Inhalt',
    'extensions'      => 'svg png',
    'maxFiles'        => 1,
    'descriptionRows' => 1,
    'notes'           => 'Leer lassen: Im Mond steht das Tanzpaar vom Plakat (site/templates/img/tanzpaar.svg). Nur für ein anderes Motiv ein Bild hochladen, als SVG oder als PNG mit transparentem Hintergrund (mindestens 1200 px).',
]);

matrixTyp($rm, 'matrix', 'matrix_ballhero', 1, [
    'label'  => 'Ball: Kopf der Startseite',
    'head'   => '{matrix_label} [• {ballhero_titel}]',
    'fields' => [
        'ballhero_absender'   => ['columnWidth' => 50],
        'ballhero_vortitel'   => ['columnWidth' => 15],
        'ballhero_titel'      => ['columnWidth' => 35],
        'ballhero_untertitel' => ['columnWidth' => 50],
        'ballhero_danach'     => ['columnWidth' => 50],
        'ballhero_datum'      => ['columnWidth' => 50],
        'ballhero_ort'        => ['columnWidth' => 50],
        'ballhero_label'      => ['columnWidth' => 50],
        'ballhero_anker'      => ['columnWidth' => 50],
        'ballhero_bild'       => [],
    ],
]);
