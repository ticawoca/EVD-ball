<?php

namespace ProcessWire;

/**
 * Die Seiten-Templates aus dem Site-Profil und ihre SEO-Felder
 *
 * Standen bis November 2026 nur in der Datenbank ("Start-Set"): so, wie
 * das Site-Profil sie anlegte und wie man sie danach von Hand geändert
 * hat. Hier stehen sie jetzt im Code, mit den Werten, die sie damals
 * hatten — der erste Lauf auf einer bestehenden Datenbank ändert nichts.
 *
 * Eingebunden von _basis/migrate.php, nach den Matrix-Feldern: "home"
 * und "basic-page" brauchen "matrix". Vor allen Bausteinen, denn die bauen
 * darauf auf — headerbild und cta hängen ihre Felder an alles mit dem Tag
 * "Seite", news, termine und karriere übernehmen die Felder von
 * "basic-page".
 *
 * Felder an einem Template ergänzt RockMigrations nur und lässt die
 * übrigen stehen, in ihrer Reihenfolge. Was die Bausteine dazuhängen
 * (Headerbild hinter dem Titel, CTA am Ende), bleibt also, wo es ist.
 * Ebenso search_index: Das Feld gehört dem Modul SearchEngine und steht
 * deshalb hier nicht.
 *
 * Nicht hier: Zugriffsrechte der Templates (site/migrate.php und
 * _basis/rechte.php), die Seiten Impressum und Datenschutz (beispiele.php)
 * und die Rechtstexte — die sind ein eigener Baustein, module/seite/it-recht.
 *
 * @var RockMigrations $rm
 * @var array          $editor  aus _basis/editor.php
 */


/* ---------------------------------------------------------------------
 * SEO: Reiter, Title Tag und Description Tag
 *
 * Google kürzt nach Breite, nicht nach Zeichen: Titel bei etwa 600 px
 * (rund 50–60 Zeichen), Beschreibungen bei etwa 920 px auf dem Desktop
 * (rund 150–160 Zeichen), am Handy oft schon nach etwa 120.
 *
 * head.php nimmt optional_title als vollständigen Titel, ohne angehängten
 * Website-Namen. Leer: "Seitentitel · Title Tag der Startseite".
 * ------------------------------------------------------------------ */

// Legt das schließende SEO_END mit an
$rm->createField('SEO', 'FieldtypeFieldsetTabOpen', [
    'label' => 'SEO',
    'icon'  => 'folder-open',
    'tags'  => 'SEO',
]);
$rm->setFieldData('SEO_END', ['tags' => 'SEO']);

$seoText = [
    'inputfieldClass' => 'InputfieldTextarea',
    'icon'            => 'line-chart',
    'tags'            => 'SEO',
    'showCount'       => 1,
    'stripTags'       => 1,
];

$rm->createField('optional_title', textFeldtyp('FieldtypeTextarea'), array_merge($seoText, [
    'label'          => 'Title Tag',
    'rows'           => 1,
    'maxlength'      => 60,
    'maxchars'       => 60,
    'notes'          => 'Bis 60 Zeichen, längere Titel kürzt Google. Leer lassen: Seitentitel · Title Tag der Startseite.',
    'textformatters' => ['TextformatterEntities', 'TextformatterHannaCode'],
]));

$rm->createField('summary', textFeldtyp('FieldtypeTextarea'), array_merge($seoText, [
    'label'          => 'Description Tag',
    'rows'           => 2,
    'maxlength'      => 160,
    'maxchars'       => 160,
    'notes'          => 'Bis 160 Zeichen, am Handy sind oft nur rund 120 sichtbar — das Wichtigste nach vorn. Leer lassen: Description Tag der Startseite.',
    'textformatters' => ['TextformatterEntities'],
]));


/* ---------------------------------------------------------------------
 * Die Seiten-Templates
 *
 * Beide werden über template.php ausgegeben (altFilename). Das Tag
 * "Seite" ist die Verabredung mit den Bausteinen, siehe oben.
 * ------------------------------------------------------------------ */

$seitenFelder = ['title', 'SEO', 'optional_title', 'summary', 'SEO_END', 'matrix'];

$rm->createTemplate('home', [
    'label'          => 'Startseite',
    'tags'           => 'Seite',
    'altFilename'    => 'template',
    'pageLabelField' => 'fa-home title',
    'noParents'      => -1,  // genau eine Seite dieser Art
    'fields'         => $seitenFelder,
]);

$rm->createTemplate('basic-page', [
    'label'          => 'Unterseite',
    'tags'           => 'Seite',
    'altFilename'    => 'template',
    'pageLabelField' => 'fa-file-text title',
    'fields'         => $seitenFelder,
]);
