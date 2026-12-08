<?php

namespace ProcessWire;

/**
 * Wo die Bausteine liegen (module/inhalt, module/seite) — die Funktionen
 * dafür stehen in module/_basis/bausteine.php und gelten ab hier überall.
 */
require_once wire()->config->paths->templates . 'module/_basis/bausteine.php';

/**
 * email(), emailsSchuetzen(), phone() — auch Hanna-Codes rufen sie auf,
 * und die laufen überall, wo ein Feld formatiert wird: Seitenaufbau,
 * Backend (Suchindex beim Speichern), Migrationen, Kommandozeile.
 */
require_once wire()->config->paths->templates . 'module/_basis/funktionen.php';

/**
 * Die SCSS-Dateien, die sich aus den Modulordnern ergeben, auf Stand
 * bringen: scss/erzeugt/_bausteine.scss (welche Bausteine es gibt) und
 * scss/erzeugt/_konfiguration.scss (ihre Werte).
 *
 * Eigener Schalter statt $config->debug: Debugging wird auch auf dem
 * Server mal eingeschaltet, und dort sollen keine Dateien im Repo
 * entstehen. Er steht nur in der lokalen config.php; fehlt er, passiert
 * nichts (siehe config-example.php).
 */
if (wire()->config->bausteineScss === true) {
    bausteineScssSchreiben();
}

/**
 * Alle PHP-Dateien der Bausteine und ihrer Helfer — für die Beobachtung
 * durch RockMigrations unten.
 */
$bausteinDateien = array_merge(
    glob(wire()->config->paths->templates . 'module/_basis/*.php'),
    // je Modul eine Datei (site/migrate.php: modulEinrichten)
    glob(wire()->config->paths->templates . 'module/_basis/module-einstellungen/*.php')
);
foreach (bausteinOrdner() as $bausteinPfad) {
    $bausteinDateien = array_merge($bausteinDateien, glob($bausteinPfad . '*.php'));
}

/**
 * Die Dateien der Bausteine unter Beobachtung stellen
 *
 * RockMigrations läuft nur, wenn eine Datei aus seiner Wachliste jünger
 * ist als der letzte Lauf. Von sich aus beobachtet es site/migrate.php
 * und die RockMigrations-Ordner installierter Module — von
 * site/templates/module/ weiß es nichts.
 *
 * Bis eben meldete site/migrate.php die Moduldateien selbst an. Das kam
 * zu spät und war ein Zirkel: Die Anmeldung passierte erst, WÄHREND die
 * Datei lief — und laufen tat sie nur, wenn sie selbst sich geändert
 * hatte. Wer eine Modul-migrate.php bearbeitete, löste also nichts aus;
 * die Änderung wurde stillschweigend nicht übernommen. Aufgefallen ist
 * das erst im ersten Folgeprojekt.
 *
 * Diese Datei ist die richtige Stelle: ProcessWire bindet site/init.php
 * ein, bevor die Module ihr ready() bekommen — und in genau dem baut
 * RockMigrations seine Wachliste auf und vergleicht die Dateidaten.
 *
 * Der zweite Parameter FALSE heißt: nur beobachten, nicht ausführen. Was
 * ausgeführt wird und in welcher Reihenfolge, entscheidet weiterhin
 * site/migrate.php — _basis zuerst.
 *
 * Beobachtet werden alle PHP-Dateien eines Moduls, nicht nur die
 * migrate.php: Sonst löste eine Änderung an konfiguration.php oder
 * katalog.php nichts aus, und man stellte eine Option um, ohne dass
 * etwas geschähe.
 */

$rm = wire()->modules->get('RockMigrations');

if ($rm) {
    foreach ($bausteinDateien as $modulDatei) {
        $rm->watch($modulDatei, false);
    }

    /**
     * Auch das Entfernen oder Hinzufuegen eines ganzen Modulordners muss einen
     * Lauf ausloesen. Von allein bemerkt RockMigrations das nicht: Es
     * vergleicht nur die Dateien, die es kennt - die Dateien eines geloeschten
     * Ordners fallen still aus der Liste, statt als Aenderung aufzufallen.
     * Ohne Lauf kommt aber auch das Aufraeumen in site/migrate.php nie zum
     * Zug: Der Baustein bliebe im Backend auswaehlbar, obwohl sein Ordner weg
     * ist (aufgefallen am Kontaktformular im Zweispalter).
     *
     * Deshalb eine Merkdatei mit den Namen der Modulordner. Weicht die Liste
     * ab, wird sie neu geschrieben, ist damit juenger als der letzte Lauf und
     * loest ihn aus - wie jede andere beobachtete Datei. Bleibt die Liste
     * gleich, bleibt auch die Datei unberuehrt; sonst liefe die Migration bei
     * jedem Aufruf.
     *
     * Sie liegt im Cache-Ordner (nicht versioniert) und wird nur geschrieben,
     * wenn RockMigrations ueberhaupt beobachtet (Superuser, Kommandozeile) -
     * normale Besucher schreiben nichts.
     *
     * Auf dem Server raeumt der ausgeloeste Lauf nichts weg: Dort fehlt
     * $config->rmAufraeumen = true. Dann bleibt der Typ stehen und muss im
     * Backend von Hand entfernt werden.
     */
    if ($rm->watchEnabled()) {
        $stand  = implode("\n", array_keys(bausteinOrdner())) . "\n";
        $merker = wire()->config->paths->cache . 'rockmigrations-modulordner.txt';
        if (!is_file($merker) || file_get_contents($merker) !== $stand) {
            wire()->files->filePutContents($merker, $stand);
        }
        $rm->watch($merker, false);

        /**
         * Beobachten allein genügt nicht. Eine geänderte Datei löst zwar
         * einen Lauf aus, ausgeführt wird darin aber nur, was sich selbst
         * geändert hat — und die Moduldateien wie die Merkdatei sind nur
         * beobachtet. site/migrate.php, die alles einbindet, blieb
         * unverändert und wurde mit "Skipping (no change)" übergangen.
         * Eine geänderte Modul-migrate.php bewirkte also nichts.
         *
         * Deshalb bekommt site/migrate.php ein neues Datum, sobald eine
         * beobachtete Datei jünger ist als der letzte Lauf. Danach ist der
         * Lauf jünger als alle Dateien, und es passiert nichts mehr.
         */
        $letzterLauf = (int) wire()->cache->get(RockMigrations::cachename);
        $siteMigrate = wire()->config->paths->site . 'migrate.php';
        $beobachtet  = $bausteinDateien;
        $beobachtet[] = $merker;
        foreach ($beobachtet as $datei) {
            if (filemtime($datei) > $letzterLauf) {
                touch($siteMigrate);
                break;
            }
        }
    }
}

/**
 * Sprache der Standardsprache: lang, hreflang, og:locale, inLanguage und
 * die Rechtschreibprüfung im Backend (Editor und Textfelder). ProcessWire
 * nennt sie nur "default" — welche Sprache das ist, steht hier. Für eine
 * englische Website 'en'.
 */
$config->standardsprache = 'de';

/**
 * Kundenkürzel, drei Buchstaben — so heißen z. B. die Datenbank-Backups
 * (Baustein datensicherung): ABC-2026-11-19.sql
 */
$config->kuerzel = 'TYP';
