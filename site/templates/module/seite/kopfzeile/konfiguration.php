<?php

namespace ProcessWire;

/**
 * Wie die Kopfzeile mit Logo, Kontakt-Button und Navigation aussieht
 *
 * Hier wird alles entschieden: Markup (kopfzeile.php) und CSS
 * (_kopfzeile.scss bindet nur die Teile der gewählten Variante ein).
 *
 * Der Ordner gehört zu jedem Projekt — ohne ihn gibt es keine
 * Kopfzeile, nur noch das Headerbild.
 */

return [

    /**
     * 'ohne-button'  die logo-line steht über dem Headerbild im
     *                Textfluss: Logo links, Navigation rechts
     *
     * 'mit-button'   dasselbe, rechts zusätzlich der Kontakt-Button
     *                ("Angebot anfragen")
     *
     * 'ueber-bild'   die logo-line liegt auf dem Headerbild, das Bild
     *                beginnt ganz oben an der Seite. Ebenfalls ohne
     *                Kontakt-Button. Unterhalb von $logoline-umbruch
     *                (scss/einstellungen/_design.scss) rutscht sie
     *                wieder in den Fluss und bekommt einen Hintergrund —
     *                sonst stünde das Logo auf schmalen Schirmen im
     *                Bildmotiv.
     *
     *                Auf einer Seite ohne Headerbild gibt es nichts,
     *                worüber die Zeile liegen könnte. kopfzeile.php
     *                erkennt das und gibt sie dort im Fluss aus.
     */
    'variante' => 'ohne-button',

    /**
     * Logo-Datei in site/templates/img/. Bei 'ueber-bild' steht das Logo
     * auf dem Bild — meist ist dann 'logo-white.svg' die richtige Datei.
     */
    'logo' => 'logo.svg',

    /**
     * true = die logo-line heftet sich oben an, sobald Kopfzeile und
     * Headerbild aus dem Bild gescrollt sind: kompakter, mit Hintergrund,
     * Navigation und Burger bleiben bedienbar. Beim Zurückscrollen steht
     * sie wieder an ihrem Platz. Logogröße und Abstand der fixen Zeile in
     * $kopfzeile-fix (scss/einstellungen/_design.scss).
     */
    'fix' => false,

    /**
     * Eigenes Logo für die fixe Zeile, z. B. ein kleines Signet oder bei
     * 'ueber-bild' die dunkle Fassung (die fixe Zeile hat einen hellen
     * Hintergrund). Leer = dasselbe Logo, nur kleiner.
     */
    'logo-fix' => '',

];
