<?php

namespace ProcessWire;

/**
 * Baustein "Bildergalerie"
 *
 * Ordnername = Name des Matrix-Typs ohne Präfix. "gallery" bedient also
 * matrix_gallery und, falls hier deklariert, auch content_gallery.
 *
 * Dieses Modul entfernen: Ordner löschen. In einem neuen Projekt entsteht der Typ
 * dann gar nicht erst.
 *
 * @var RockMigrations $rm
 */


/* ---------------------------------------------------------------------
 * Modul-eigenes Feld
 *
 * "gallery" gehört diesem Modul und stirbt mit ihm. Es steht bewusst
 * nicht in _basis: kein zweites Modul benutzt es, und ein Bilderfeld für
 * einen Lichtkasten ist etwas anderes als die Inhaltsbilder in "image"
 * (Rasteransicht statt Liste, keine Textformatter).
 * ------------------------------------------------------------------ */

$rm->createField('gallery', 'FieldtypeImage', [
    'label'           => 'Bildergalerie',
    'icon'            => 'picture-o',
    'tags'            => 'Inhalt',
    'inputfieldClass' => 'InputfieldImage',
    'extensions'      => 'gif jpg jpeg png',
    'maxWidth'        => 5000,
    'maxHeight'       => 5000,
    'maxReject'       => 1,
    'clientQuality'   => 90,
    'adminThumbs'     => 1,
    'defaultGrid'     => 1,
    'descriptionRows' => 1,
    'focusMode'       => 'on',
    'gridMode'        => 'list',
]);


/* ---------------------------------------------------------------------
 * Matrix-Typ
 *
 * Die Beschriftungen unter 'fields' gelten nur innerhalb dieses Typs
 * (ProcessWire nennt das Feld-Kontext). textarea_headline heißt hier
 * "optional: Überschrift", in einem anderen Baustein kann es anders
 * heißen — dasselbe Feld, andere Beschriftung.
 *
 * Die 20 ist die Position im "Typ hinzufügen"-Menü. Lücken lassen, damit
 * sich später etwas dazwischenschieben lässt.
 * ------------------------------------------------------------------ */

matrixTyp($rm, 'matrix', 'matrix_gallery', 20, [
    'label'  => 'Bildergalerie',
    'head'   => '{matrix_label} [• {matrix_summary}]',
    'fields' => [
        'textarea_headline' => ['label' => 'optional: Überschrift'],
        'textarea_subline'  => ['label' => 'optional: Unter-Überschrift'],
        'gallery'           => ['description' => 'Bitte Bilder zuweisen und Alt-Tag befüllen'],
    ],
]);
