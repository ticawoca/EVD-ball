<?php

namespace ProcessWire;

/**
 * Sitemap — was in /sitemap.xml steht
 *
 * Grundregel: alle Seiten ab der Startseite, die Gäste aufrufen dürfen.
 * Versteckte Seiten fehlen selbst, ihre Kinder aber nicht — eine
 * versteckte Übersicht kann so öffentliche Einträge haben. Seiten ohne
 * Template-Datei (Daten-Seiten, Team-Mitglieder) kann niemand aufrufen,
 * sie fehlen von selbst. Einzelne Seiten nimmt das Häkchen "Nicht in die
 * Sitemap" im SEO-Reiter heraus.
 */

return [

    /**
     * Templates, die nie in die Sitemap sollen, auch wenn ihre Seiten
     * aufrufbar sind. Ihre Unterseiten bleiben drin.
     *
     * Templates ohne Template-Datei (team-item, die Daten-Templates)
     * gehören nicht hierher: viewable() in ready.php lässt sie ohnehin weg.
     */
    'ohne-templates' => [],

];
