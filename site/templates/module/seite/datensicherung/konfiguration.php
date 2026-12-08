<?php

namespace ProcessWire;

/**
 * Datensicherung — wie oft und wie lange
 *
 * Der Dateiname kommt aus $config->kuerzel (site/init.php):
 * ABC-2026-11-19.sql, am selben Tag ein zweites ABC-2026-11-19-2.sql.
 */

return [

    /**
     * Alle wie viele Tage ein Backup. Geprüft wird einmal am Tag, beim
     * ersten Besuch der Website (LazyCron) — auf die Stunde genau ist
     * es also nicht.
     */
    'alle-tage' => 2,

    // Backups löschen, die älter sind als so viele Tage — alle im Ordner.
    // 0: nie löschen
    'aufbewahren-tage' => 365,

    /**
     * Steht dieses Wort im Dateinamen, bleibt das Backup für immer —
     * z. B. "ABC-2026-11-19-protected.sql". Zum Aufheben also umbenennen.
     */
    'schutzwort' => 'protected',

    /**
     * Tabellen ohne Inhalt sichern: Die Tabelle selbst steht im Backup
     * (es lässt sich also einspielen), ihre Zeilen nicht. Für Daten, die
     * sich neu aufbauen oder verzichtbar sind.
     *
     *   caches                 Cache, baut ProcessWire neu auf
     *   process_jumplinks_nf   404-Log von Jumplinks, wächst ohne Grenze
     *
     * Nicht vorhandene Tabellen stören nicht.
     */
    'ohne-inhalt' => ['caches', 'process_jumplinks_nf'],

];
