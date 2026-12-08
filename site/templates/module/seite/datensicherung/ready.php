<?php

namespace ProcessWire;

/**
 * Baustein "Datensicherung" — automatische Backups der Datenbank
 *
 * Ersatz für das Modul CronjobDatabaseBackup. Gesichert wird immer die
 * ganze Datenbank: Eine Liste einzelner Tabellen veraltet mit jedem neuen
 * Feld, und ein Backup ohne dessen Tabelle lässt sich nicht einspielen.
 * Ausnahmen gibt es nur umgekehrt: 'ohne-inhalt' in konfiguration.php
 * sichert eine Tabelle leer, statt sie wegzulassen.
 *
 * Die Dateien landen in site/assets/backups/database/, wie bei Setup >
 * Datenbank-Backups (ProcessDatabaseBackups). Dort lassen sie sich
 * herunterladen und wiederherstellen.
 *
 * Gelöscht wird nach Alter, egal wie die Datei heißt: jedes .sql-Backup
 * im Ordner, das älter ist als 'aufbewahren-tage' — auch von Hand angelegte.
 * Ausnahme: das Schutzwort im Dateinamen.
 */

$sicherung = bausteinKonfiguration('datensicherung');

// Einmal am Tag: Ist das letzte Backup 'alle-tage' alt, ein neues
$wire->addHookAfter('LazyCron::everyDay', function () use ($sicherung) {
    $tage = max(1, (int) ($sicherung['alle-tage'] ?? 2));
    // ein paar Stunden Spielraum, LazyCron läuft nicht auf die Minute
    if (time() - datensicherungLetzte() < $tage * 86400 - 6 * 3600) return;
    datensicherungAnlegen($sicherung);
    datensicherungAufraeumen($sicherung);
});

/**
 * Zeitpunkt des letzten automatischen Backups (Kürzel-Datum…), 0 = keins
 */
function datensicherungLetzte(): int
{
    $backup  = wire()->database->backups();
    $kuerzel = preg_quote(wire()->config->kuerzel ?: 'BACKUP', '/');
    $letzte  = 0;
    foreach ($backup->getFiles() as $datei) {
        if (!preg_match("/^$kuerzel-\\d{4}-\\d{2}-\\d{2}(-\\d+)?\\.sql$/", $datei)) continue;
        $letzte = max($letzte, (int) filemtime($backup->getPath() . $datei));
    }
    return $letzte;
}

/**
 * Legt ein Backup an und gibt den Pfad zurück (leer bei Fehler)
 */
function datensicherungAnlegen(array $sicherung, string $beschreibung = 'Automatisch (Baustein datensicherung)'): string
{
    $backup  = wire()->database->backups();
    $ordner  = $backup->getPath();
    $kuerzel = wire()->config->kuerzel ?: 'BACKUP';
    $name    = $kuerzel . '-' . date('Y-m-d');
    // Zweites Backup am selben Tag: -2, -3 …
    for ($n = 2, $datei = $name; is_file("$ordner$datei.sql"); $n++) $datei = "$name-$n";

    ignore_user_abort(true);
    $pfad = $backup->backup([
        'filename'            => "$datei.sql",
        'description'         => $beschreibung,
        'maxSeconds'          => 120,
        // Tabelle anlegen, Zeilen weglassen (konfiguration.php)
        'excludeExportTables' => $sicherung['ohne-inhalt'] ?? [],
    ]);
    if ($pfad) {
        wire()->log->save('datensicherung', 'Angelegt: ' . basename($pfad));
    } else {
        wire()->log->error('Datensicherung fehlgeschlagen: ' . implode(' ', $backup->errors()));
    }
    return (string) $pfad;
}

/**
 * Löscht alle Backups, die älter sind als 'aufbewahren-tage', außer denen mit
 * dem Schutzwort im Namen
 */
function datensicherungAufraeumen(array $sicherung): void
{
    $tage = (int) ($sicherung['aufbewahren-tage'] ?? 365);
    if ($tage < 1) return;  // 0: nie löschen
    $grenze = time() - $tage * 86400;
    $schutz  = $sicherung['schutzwort'] ?? 'protected';
    $backup  = wire()->database->backups();

    foreach ($backup->getFiles() as $datei) {
        if (strtolower(pathinfo($datei, PATHINFO_EXTENSION)) !== 'sql') continue;
        if ($schutz && stripos($datei, $schutz) !== false) continue;
        if (filemtime($backup->getPath() . $datei) >= $grenze) continue;
        if (wire()->files->unlink($backup->getPath() . $datei)) {
            wire()->log->save('datensicherung', "Gelöscht (älter als $tage Tage): $datei");
        }
    }
}
