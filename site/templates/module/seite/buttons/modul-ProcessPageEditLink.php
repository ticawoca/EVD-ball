<?php

namespace ProcessWire;

/**
 * Link-Dialog: Klassen aus 'link-klassen' (konfiguration.php), je eine
 * Zeile. ready.php zeigt sie im Reiter "Link" unter "Darstellung".
 *
 * Die Einstellung wird ganz ersetzt: Was in konfiguration.php nicht
 * steht, ist danach auch im Link-Dialog nicht mehr wählbar. Wird der
 * Ordner gelöscht, leert site/migrate.php sie (nur mit
 * $config->rmAufraeumen = true).
 */

$konfiguration = require __DIR__ . '/konfiguration.php';

return [
    'classOptions' => implode("\n", $konfiguration['link-klassen'] ?? []),
];
