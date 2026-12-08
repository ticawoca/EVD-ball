<?php

namespace ProcessWire;

/**
 * Baustein "Anfahrt" — Adresse, Links und ein Kartenbild
 *
 * Bewusst keine eingebettete Karte: Das Kartenbild ist ein Foto des
 * Ausschnitts und verlinkt auf Google Maps. So lädt die Seite nichts von
 * Google, und es braucht keine Einwilligung.
 *
 * @var RockMigrations $rm
 */

$rm->createField('anfahrt_adresse', textFeldtyp('FieldtypeTextarea'), [
    'label'          => 'Adresse',
    'icon'           => 'map-marker',
    'tags'           => 'Inhalt',
    'rows'           => 3,
    'textformatters' => ['TextformatterEntities', 'TextformatterNewlineBR'],
]);

$rm->createField('anfahrt_maps', 'FieldtypeURL', [
    'label'       => 'Link zu Google Maps',
    'icon'        => 'map',
    'tags'        => 'Inhalt',
    'columnWidth' => 50,
    'notes'       => 'Ziel des Kartenbilds und des Buttons „Route planen“.',
]);

$rm->createField('anfahrt_link', 'FieldtypeURL', [
    'label'       => 'Link zur Anfahrtsbeschreibung',
    'icon'        => 'link',
    'tags'        => 'Inhalt',
    'columnWidth' => 50,
    'notes'       => 'Optional, z. B. die Anfahrtsseite des Gasthauses.',
]);

$rm->createField('anfahrt_karte', 'FieldtypeImage', [
    'label'           => 'Kartenbild',
    'icon'            => 'picture-o',
    'tags'            => 'Inhalt',
    'extensions'      => 'jpg jpeg png webp',
    'maxFiles'        => 1,
    'descriptionRows' => 1,
    'notes'           => 'Leer lassen: Es erscheint der schematische Lageplan (site/templates/img/anfahrt-karte.png). Nur für eine andere Karte ein Bild hochladen, etwa 4:3; Quelle beachten (z. B. „© OpenStreetMap-Mitwirkende“ in die Beschreibung).',
]);

matrixTyp($rm, 'matrix', 'matrix_anfahrt', 6, [
    'label'  => 'Ball: Anfahrt',
    'head'   => '{matrix_label} [• {textarea_headline}]',
    'fields' => [
        'textarea_headline' => ['label' => 'Überschrift'],
        'anfahrt_adresse'   => [],
        'anfahrt_maps'      => ['columnWidth' => 50],
        'anfahrt_link'      => ['columnWidth' => 50],
        'anfahrt_karte'     => [],
    ],
]);
