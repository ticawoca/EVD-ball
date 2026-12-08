<?php

namespace ProcessWire;

/**
 * Die Standardsprache: Deutsch, mit deutschem Backend
 *
 * Eingebunden von _basis/migrate.php. LanguageSupport installiert
 * module-einstellungen/LanguageSupport.php vorher.
 *
 * Die Übersetzungen des Backends liegen als JSON in _basis/sprachpaket/:
 * das deutsche Sprachpaket (github.com/jmartsch/pw-lang-de, Stand in
 * sprachpaket/VERSION), dazu für FormBuilder, Lister Pro und Jumplinks
 * Dateien aus github.com/daun/pw-lang-de-modules (Stand 2021, nur
 * teilweise übersetzt; Fehlendes bleibt englisch) und zwei eigene für
 * FormBuilder (formbuilderprocessor*). Hier landen sie in der
 * Standardsprache: Fehlt eine oder hat sie sich geändert, wird sie ersetzt.
 *
 * Übersetzungen des Cores (wire--), die nicht mehr im Ordner stehen,
 * kommen aus der Datenbank. Andere (site--, etwa eigene der Templates)
 * bleiben.
 *
 * Neues Sprachpaket nach einem Core-Update: die wire--*.json im Ordner
 * durch die des Pakets ersetzen, dazu dessen site--*.json und VERSION.
 *
 * @var RockMigrations $rm
 */

if (!wire()->languages) return;

$deutsch = wire()->languages->getDefault();
$deutsch->of(false);

// Im Site-Profil heißt sie "Default"
if (in_array((string) $deutsch->title, ['', 'Default'], true)) {
    $deutsch->title = 'Deutsch';
    $deutsch->save('title');
    $rm->log('Standardsprache heißt jetzt Deutsch');
}

// Übersetzungen für wire/ ins Core-Feld, für site/ (FormBuilder) ins Site-Feld
foreach (['language_files' => 'wire--', 'language_files_site' => 'site--'] as $feld => $praefix) {
    $dateien = $deutsch->getUnformatted($feld);
    $ersetzt = 0;
    foreach (glob(__DIR__ . "/sprachpaket/$praefix*.json") ?: [] as $pfad) {
        $vorhanden = $dateien->get(basename($pfad));
        if ($vorhanden && md5_file($vorhanden->filename) === md5_file($pfad)) continue;
        // Geänderte überschreiben: Löschen und neu anlegen ergäbe "-1" im
        // Namen, weil die alte Datei bis zum Speichern noch da ist
        if ($vorhanden) copy($pfad, $vorhanden->filename);
        else $dateien->add($pfad);
        $ersetzt++;
    }
    // Veraltete Core-Übersetzungen entfernen
    if ($praefix === 'wire--') {
        foreach ($dateien->find("basename^=wire--") as $datei) {
            if (is_file(__DIR__ . '/sprachpaket/' . $datei->basename)) continue;
            $dateien->delete($datei);
            $ersetzt++;
        }
    }
    if ($ersetzt) {
        $deutsch->save($feld);
        $rm->log("Sprachpaket ($feld): $ersetzt Datei(en) eingespielt oder entfernt");
    }
}

// Backend-Titel, die der Core nicht übersetzt: Er übersetzt nur die feste
// Liste in wire/templates-admin/default.php (Seiten, Verwaltung, Module …).
// Die übrigen stehen englisch in der Datenbank, so wie Core und Module sie
// anlegen. Nur ersetzen, solange noch der englische Titel drinsteht.
$adminTitel = [
    'Trash' => 'Papierkorb',
    'Profile' => 'Profil',
    'Search' => 'Suche',
    'Empty Trash' => 'Papierkorb leeren',
    'Insert Link' => 'Link einfügen',
    'Insert Image' => 'Bild einfügen',
    'Save Sort' => 'Sortierung speichern',
    'Clone' => 'Kopieren',
    'Upgrades' => 'Aktualisierungen',
    'DB Backups' => 'Datenbank-Sicherungen',
    'Language Translator' => 'Übersetzungen',
    'Import Pages CSV' => 'Seiten aus CSV importieren',
    'Import Pages From CSV' => 'Seiten aus CSV importieren',
    'Hanna Code' => 'Hanna-Codes',
    'Jumplinks' => 'Weiterleitungen',
    'Forms' => 'Formulare',
    'Export Site Profile' => 'Site-Profil exportieren',
];
$umbenannt = [];
foreach (wire()->pages->find('template=admin, include=all') as $seite) {
    $neu = $adminTitel[(string) $seite->title] ?? null;
    if (!$neu) continue;
    $umbenannt[] = "{$seite->title} → $neu";
    $seite->of(false);
    $seite->title = $neu;
    $seite->save('title', ['quiet' => true]);
}
if ($umbenannt) $rm->log('Backend-Titel deutsch: ' . implode(', ', $umbenannt));

// site-blank nennt die Startseite "Home"
$start = wire()->pages->get(1);
if ((string) $start->title === 'Home') {
    $start->of(false);
    $start->title = 'Start';
    $start->save('title');
    $rm->log('Startseite heißt jetzt Start');
}
