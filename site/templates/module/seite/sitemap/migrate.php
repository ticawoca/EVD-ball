<?php

namespace ProcessWire;

/**
 * Baustein "Sitemap" — Ersatz für das Modul MarkupSitemap
 *
 * MarkupSitemap sucht einen neuen Betreuer, Updates gibt es keine mehr.
 * Was wir davon brauchten, kann dieser Baustein: /sitemap.xml mit allen
 * öffentlichen Seiten, mehrsprachig mit hreflang (ready.php), und ein
 * Häkchen je Seite, um sie herauszunehmen.
 *
 * Das Häkchen heißt sitemap_ignore, weil head.php es schon so abfragt:
 * Eine Seite mit Häkchen bekommt dort "noindex". Nicht in der Sitemap
 * heißt also auch: nicht in den Suchergebnissen.
 *
 * Ordner weg: Mit $config->rmAufraeumen nimmt site/migrate.php das Feld
 * wieder weg. Eine Sitemap gibt es dann nicht mehr.
 *
 * @var RockMigrations $rm
 */

$rm->createField('sitemap_ignore', 'FieldtypeCheckbox', [
    'label'       => 'Nicht in die Sitemap',
    'description' => 'Die Seite fehlt in sitemap.xml und bekommt "noindex": Suchmaschinen sollen sie nicht zeigen.',
    'icon'        => 'eye-slash',
    'tags'        => 'SEO',
]);

// In den SEO-Reiter, hinter den Description Tag
foreach (wire()->templates as $template) {
    if (!$template->hasTag('Seite') || $template->hasField('sitemap_ignore')) continue;
    $rm->addFieldToTemplate('sitemap_ignore', $template, $template->hasField('summary') ? 'summary' : null);
}


/* ---------------------------------------------------------------------
 * Umzug von MarkupSitemap
 *
 * Das Modul merkte sich ausgeschlossene Seiten in seiner Konfiguration
 * (o<Seiten-ID>). Hier werden daraus Häkchen, dann fliegt das Modul raus.
 * "Unterseiten ausschließen" gibt es nicht mehr — kam bei uns nicht vor;
 * eine Seite, bei der es gesetzt war, meldet der Lauf.
 * ------------------------------------------------------------------ */

if (wire()->modules->isInstalled('MarkupSitemap')) {
    foreach (wire()->modules->getConfig('MarkupSitemap') as $schluessel => $optionen) {
        if (!preg_match('/^o(\d+)$/', $schluessel, $treffer) || !is_array($optionen)) continue;
        $seite = wire()->pages->get((int) $treffer[1]);
        if (!$seite->id || !$seite->template->hasField('sitemap_ignore')) continue;
        if (!empty($optionen['excludes']['page']) && !$seite->sitemap_ignore) {
            $seite->setAndSave('sitemap_ignore', 1, ['quiet' => true]);
        }
        if (!empty($optionen['excludes']['children'])) {
            $rm->log("Sitemap: Bei {$seite->path} waren die Unterseiten ausgeschlossen — von Hand prüfen");
        }
    }
    $rm->uninstallModule('MarkupSitemap');
}
