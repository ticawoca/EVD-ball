<?php

namespace ProcessWire;

/**
 * _basis — was sich alle Module teilen
 *
 * Läuft vor allen anderen Modulen (siehe site/migrate.php).
 *
 * Hier stehen nur Felder, die mehrere Module wirklich gemeinsam benutzen.
 * Die Prüfung dafür, in dieser Reihenfolge:
 *
 *   1. Bedeutet es in beiden Modulen dasselbe?  Nein  -> eigenes Feld
 *   2. Bräuchte es einen anderen Feldtyp oder
 *      eine andere Grundkonfiguration?          Ja    -> eigenes Feld
 *   3. sonst                                          -> hierher
 *
 * Unterschiedliche Beschriftungen sind KEIN Grund für ein eigenes Feld —
 * die setzt jedes Modul über den Feld-Kontext je Matrix-Typ (siehe
 * gallery/migrate.php). Unterschiedliches Aussehen auch nicht: das Markup
 * kommt aus der render.php des jeweiligen Moduls.
 *
 * Ein Feld hier ändern heißt: für alle Module ändern. Ein modul-eigenes
 * Feld später hierher hochzustufen ist ein Verschieben der Deklaration.
 * Ein geteiltes Feld später aufzutrennen heißt umbenennen und Inhalte
 * umkopieren, in jedem Projekt einzeln. Deshalb im Zweifel modul-eigen
 * anfangen — nur bei Textfeldern siehe den Hinweis bei $editor.
 *
 * @var RockMigrations $rm
 */


/* ---------------------------------------------------------------------
 * Geteilte Felder
 * ------------------------------------------------------------------ */

// Überschrift und Unterüberschrift. Geteilt, weil sie in jedem Modul
// dasselbe bedeuten und dieselbe Konfiguration brauchen. Wie sie aussehen,
// entscheidet _basis/ueberschriften.php bzw. das jeweilige Modul.
$ueberschrift = [
    'tags'            => 'Inhalt',
    'inputfieldClass' => 'InputfieldTextarea',
    'rows'            => 1,
    'maxlength'       => 2048,
    'textformatters'  => [
        'TextformatterEntities',
        'TextformatterNewlineBR',
        'TextformatterHannaCode',
    ],
];

$rm->createField('textarea_headline', textFeldtyp('FieldtypeTextarea'), array_merge($ueberschrift, [
    'label' => 'Headline',
    'icon'  => 'header',
]));

$rm->createField('textarea_subline', textFeldtyp('FieldtypeTextarea'), array_merge($ueberschrift, [
    'label' => 'Subline',
    'icon'  => 'align-left',
]));

// Bilder im Fließtext. Geteilt, weil zwei Bausteine es benutzen: der
// Bild-Baustein als Inhalt, der Fließtext-Baustein als Quelle für Bilder
// im Text (siehe dessen imageFields).
$rm->createField('image', 'FieldtypeImage', [
    'label'           => 'Bilder im Fließtext',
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
    'gridMode'        => 'grid',
    'textformatters'  => ['TextformatterEntities'],
]);

// Hintergrundfläche eines Abschnitts. Geteilt, weil es in jedem Baustein
// dasselbe bedeutet: Der Abschnitt wird über die volle Bildschirmbreite
// eingefärbt, der Inhalt bleibt auf Textbreite. Heute benutzen es die
// zweispaltigen Inhalte und die Leistungen.
//
// Ein Schalter, kein Farbwähler: Ein Farbwähler im Backend ließe die
// Gestaltung über die Seiten hinweg auseinanderlaufen. WELCHE Fläche der
// Haken ergibt, entscheidet jeder Baustein in seiner konfiguration.php
// unter 'hintergrund-klasse' — die Spalten dürfen also eine andere
// bekommen als die Leistungen.
$rm->createField('hintergrund', 'FieldtypeCheckbox', [
    'label'       => 'Mit Hintergrundfläche',
    'description' => 'Legt den Abschnitt über die volle Bildschirmbreite farbig hinterlegt an. Der Inhalt bleibt auf Textbreite.',
    'icon'        => 'paint-brush',
    'tags'        => 'Inhalt',
]);


// Abschnitt gehört zum vorigen — halber Abstand nach oben. An jedem Typ
// der Seiten-Matrix, das hängt matrixTyp() in site/migrate.php an.
$rm->createField('anschluss', 'FieldtypeCheckbox', [
    'label'       => 'Gehört zum Abschnitt darüber',
    'description' => 'Kleinerer Abstand nach oben — halb so groß wie zwischen zwei eigenständigen Abschnitten.',
    'icon'        => 'compress',
    'tags'        => 'Inhalt',
]);


// Datum und Teasertext einer Unterseite, die in einer Liste erscheint —
// heute News und Stellen (Karriere). Beschriftung je Template über den
// Feld-Kontext.
//
// "date" gibt es in manchen Projekten schon (etwa als Unterfeld der
// Schließtage) — dann bleibt es, wie es ist. Sonst wird es angelegt.
if (!wire()->fields->get('date')) {
    $rm->createField('date', 'FieldtypeDatetime', [
        'label'           => 'Datum',
        'icon'            => 'calendar',
        'tags'            => 'Inhalt',
        'dateInputFormat' => 'd.m.Y',
        'dateOutputFormat' => 'd.m.Y',
        'inputType'       => 'text',
        'datepicker'      => 3,
    ]);
}

$rm->createField('textarea_teasertext', textFeldtyp('FieldtypeTextarea'), [
    'label'           => 'Teasertext',
    'icon'            => 'align-left',
    'tags'            => 'Inhalt',
    'inputfieldClass' => 'InputfieldTextarea',
    'contentType'     => 0,
    'rows'            => 4,
    'maxlength'       => 500,
    'notes'           => 'Der kurze Text in der Liste (News, Stellen).',
    'textformatters'  => ['TextformatterEntities', 'TextformatterNewlineBR'],
]);


/* ---------------------------------------------------------------------
 * Die beiden Matrix-Felder
 *
 * Werden hier LEER angelegt. Welche Typen es gibt, bringen die Module
 * mit. Ein Projekt, dem ein Modulordner fehlt, bekommt den Typ gar nicht
 * erst — und muss hinterher nichts aufräumen.
 * ------------------------------------------------------------------ */

$rm->createField('matrix', 'FieldtypeRepeaterMatrix', [
    'label'            => 'Seiten-Inhalte',
    'icon'             => 'th-large',
    'tags'             => '-system',
    'repeaterAddLabel' => 'Neuer Seiten-Inhalt',
    'repeaterCollapse' =>  0,  // collapseExisting: vorhandene zu, neue offen
    'repeaterLoading'  => 1,
    // Hinzufügen per Vorschaubild mit Namen darunter. Die Bilder bringen
    // die Module als vorschau.svg mit, matrixTyp() trägt sie ein. Kleiner
    // als bei contentmatrix: Sie stehen dauerhaft unter der Liste
    // (module/_basis/admin.css).
    'addType'          => 2,
    'imageText'        => 1,
    'imageStyle'       => 'margin:4px; width:100px;',
]);

$rm->createField('contentmatrix', 'FieldtypeRepeaterMatrix', [
    'label'            => 'Spalten-Inhalte',
    'icon'             => 'th-large',
    'tags'             => '-system',
    'repeaterAddLabel' => 'Neuer Spalten-Inhalt',
    'repeaterCollapse' => 3,
    'repeaterLoading'  => 1,
    // Vorschaubilder wie bei "matrix"
    'addType'          => 2,
    'imageText'        => 1,
    'imageStyle'       => 'margin:8px; width:150px;',
    'allowChangeType'  => 2,
    'rememberOpen'     => 1,
]);


/* ---------------------------------------------------------------------
 * Seiten-Templates, SEO-Felder und Rechtstexte
 *
 * In einer eigenen Datei, siehe dort. Hier, weil "home" und "basic-page"
 * das Feld "matrix" von oben brauchen.
 * ------------------------------------------------------------------ */

$editor = require __DIR__ . '/editor.php';
require __DIR__ . '/seiten.php';

// Standardsprache Deutsch und das deutsche Backend
require __DIR__ . '/sprache.php';


/* ---------------------------------------------------------------------
 * Die Rückfall-Seite
 *
 * Ein Behälter für projektweite Voreinstellungen, auf die einzelne Seiten
 * zurückfallen, wenn sie selbst nichts eingetragen haben — heute für das
 * CTA-Element und das Keyvisual.
 *
 * _basis legt nur den Behälter an. Welche Felder darin stehen, bringen
 * die Module mit; das CTA-Modul hängt sein Feld hier an. So bleibt der
 * Behälter unabhängig davon, welche Module ein Projekt mitnimmt.
 *
 * Statt einer festen Seiten-ID (im _controller.php steht dafür noch die
 * 1237) findet man sie über das Template — davon gibt es genau eine.
 * ------------------------------------------------------------------ */

$rm->createTemplate('settings-fallback', [
    'label'      => 'Rückfall-Daten',
    'tags'       => 'System',
    'noParents'  => -1,  // genau eine Seite dieser Art
    'noChildren' => 1,
    'fields'     => ['title'],
]);

if (!wire()->pages->get("template=settings-fallback, include=all")->id) {
    $rm->createPage(
        template: 'settings-fallback',
        parent: '/',
        name: 'rueckfall-daten',
        title: 'Rückfall-Daten',
        status: ['hidden'],
    );
}


/* ---------------------------------------------------------------------
 * Die Einstellungen (Template "settings")
 *
 * Favicons, Bild zum Teilen, Farbe und Technik. Template, Felder und die
 * Seite /einstellungen/ (site-blank hat sie nicht), damit sie in jedem
 * Projekt gleich sind.
 *
 * Beschreibungen stehen am Feld, nicht im Kontext des Templates: Vorher
 * überschrieb "settings" sie mit Größen, die nicht mehr galten.
 *
 * Je Feld ein Bild, ausdrücklich als Einzelbild ausgegeben: $settings->og_image
 * ist das Bild selbst oder null, ohne ->first().
 * ------------------------------------------------------------------ */

$einstellungsBild = [
    'tags'         => 'Einstellungen',
    'maxFiles'     => 1,
    'outputFormat' => FieldtypeFile::outputFormatSingle,
];

$rm->createField('favicon_small', 'FieldtypeImage', array_merge($einstellungsBild, [
    'label'       => 'Kleines Favicon',
    'icon'        => 'square-o',
    'extensions'  => 'png',
    'description' => 'PNG, quadratisch, 32 × 32 px — eigens für die kleine Größe gestaltet. Erscheint im Browser-Tab (16 und 32 px). Leer: Das große Favicon wird verkleinert.',
]));

$rm->createField('favicon_big', 'FieldtypeImage', array_merge($einstellungsBild, [
    'label'       => 'Großes Favicon',
    'icon'        => 'square-o',
    'extensions'  => 'png',
    'description' => 'PNG, quadratisch, 512 × 512 px, gern freigestellt (transparent). Für Android (192 px) und — ohne eigenes iOS-Bild — auch für iOS.',
]));

$rm->createField('favicon_ios', 'FieldtypeImage', array_merge($einstellungsBild, [
    'label'       => 'Favicon für iOS',
    'icon'        => 'apple',
    'extensions'  => 'png',
    'description' => 'PNG, quadratisch, 180 × 180 px, mit Hintergrund — iOS füllt Transparenz schwarz. Leer: Das große Favicon wird genommen.',
]));

$rm->createField('og_image', 'FieldtypeImage', array_merge($einstellungsBild, [
    'label'       => 'Bild zum Teilen',
    'icon'        => 'share-square-o',
    'extensions'  => 'jpg jpeg png',
    'description' => 'Erscheint, wenn eine Seite ohne eigenes Headerbild geteilt wird (Facebook, LinkedIn, Messenger), und als Logo in den strukturierten Daten. Meist das Logo mit Weißraum, 1200 × 630 px.',
]));

// Farbe der Browser-Leiste (theme-color) und Technik. Standen bis
// November 2026 nur in der Datenbank, die Werte sind unverändert.
$rm->createField('color', 'FieldtypeText', [
    'label'          => 'Farbwahl',
    'description'    => "z. B. #cccccc\noder transparent",
    'icon'           => 'paint-brush',
    'tags'           => 'Einstellungen',
    'maxlength'      => 2048,
    'textformatters' => ['TextformatterEntities'],
]);

$rm->createField('tec', 'FieldtypeCombo', [
    'label'       => 'Technik',
    'icon'        => 'cogs',
    'tags'        => 'Einstellungen',
    'comboFields' => [
        'app_name' => [
            'label'          => 'App-Name',
            'type'           => 'Text',
            'icon'           => 'window-maximize',
            'notes'          => 'Name bei Hinzufügen der Website zum Homescreen.',
            'maxlength'      => 2048,
            'columnWidth'    => 25,
            'textformatters' => ['TextformatterEntities'],
        ],
        'matomo_id' => [
            'label'          => 'Matomo-ID',
            'type'           => 'Text',
            'icon'           => 'line-chart',
            'notes'          => 'Hier bitte die Seiten-ID von Matomo eintragen.',
            'maxlength'      => 2048,
            'columnWidth'    => 25,
            'textformatters' => ['TextformatterEntities'],
        ],
        'google_verification' => [
            'label'          => 'Google Site Verification',
            'type'           => 'Text',
            'icon'           => 'line-chart',
            'maxlength'      => 2048,
            'columnWidth'    => 25,
            'textformatters' => ['TextformatterEntities'],
        ],
        'site_index' => [
            'label'        => 'Seite indexieren',
            'type'         => 'Checkbox',
            'description'  => 'setzt "noindex,nofollow" bzw. "index,follow"-Metatag',
            'icon'         => 'check',
            'checkedValue' => '1',
            'columnWidth'  => 25,
        ],
    ],
]);

$rm->createTemplate('settings', [
    'label'      => 'Einstellungen',
    'tags'       => 'System',
    'noParents'  => -1,  // genau eine Seite dieser Art
    'noChildren' => 1,
    'fields'     => [
        'title',
        // Reihe 1: die drei Favicons, Reihe 2: Bild zum Teilen und Farbe
        'favicon_small' => ['columnWidth' => 33],
        'favicon_big'   => ['columnWidth' => 33],
        'favicon_ios'   => ['columnWidth' => 34],
        'og_image'      => ['columnWidth' => 66],
        'color'         => ['columnWidth' => 34],
        'tec',
    ],
]);

if (!wire()->pages->get("template=settings, include=all")->id) {
    $rm->createPage(
        template: 'settings',
        parent: '/',
        name: 'einstellungen',
        title: 'Einstellungen',
        status: ['hidden'],
    );
}

// Alte Überschreibungen im Kontext entfernen, die Breiten bleiben
$einstellungen = wire()->templates->get('settings');
foreach (['favicon_small', 'favicon_big'] as $name) {
    $feld    = wire()->fields->get($name);
    $kontext = $einstellungen->fieldgroup->getFieldContextArray($feld->id);
    unset($kontext['label'], $kontext['description'], $kontext['notes']);
    $einstellungen->fieldgroup->setFieldContextArray($feld->id, $kontext);
}
$einstellungen->fieldgroup->saveContext();

/**
 * Bisher war das Bild zum Teilen das Feld "image" — dasselbe wie für die
 * Bilder im Fließtext, im Kontext umbenannt in "Logo mit Weißraum". Das
 * Bild wandert einmalig nach og_image. "image" verlässt das Template erst,
 * wenn nichts verloren geht, und nur mit rmAufraeumen.
 */
$einstellungsSeite = wire()->pages->get('template=settings, include=all');
if ($einstellungsSeite->id && $einstellungen->hasField('image')) {
    $einstellungsSeite->of(false);
    $altbild = $einstellungsSeite->image->first();
    if ($altbild && !$einstellungsSeite->og_image->count()) {
        $einstellungsSeite->og_image->add($altbild->filename);
        $einstellungsSeite->og_image->last()->description = $altbild->description;
        $einstellungsSeite->save('og_image');
    }
    if (darfAufraeumen() && ($einstellungsSeite->og_image->count() || !$altbild)) {
        $rm->removeFieldFromTemplate('image', 'settings');
    }
}


/* ---------------------------------------------------------------------
 * Hanna-Helfer für den Satz
 *
 * Für Stellen, an denen der Editor ein Zeichen nicht sichtbar einfügen
 * kann. Bis November 2026 nur in der Datenbank. Verbrauchend wie damals:
 * Steht der Code allein im Absatz, fällt das <p> weg.
 *
 *   [[nbsp]]         geschütztes Leerzeichen (kein Umbruch: "10[[nbsp]]kg")
 *   [[shy]]          weiche Trennstelle (Trennstrich nur bei Umbruch)
 *   [[wbr]]          mögliche Umbruchstelle ohne Trennstrich (in URLs)
 *   [[nobr_hyphen]]  Bindestrich ohne Umbruch ("E[[nobr_hyphen]]Mail")
 * ------------------------------------------------------------------ */

foreach ([
    'nbsp'        => '&nbsp;',
    'shy'         => '&shy;',
    'wbr'         => '<wbr>',
    'nobr_hyphen' => '&#8209;',
] as $name => $zeichen) {
    hannaSetzen($name, $zeichen, [], true, true);
}
