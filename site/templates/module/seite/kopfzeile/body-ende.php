<?php

namespace ProcessWire;

/**
 * Baustein "Kopfzeile" — Skript für die fixe Zeile ('fix' => true)
 *
 * Wird von footer.php über den Platz "body-ende" eingebunden.
 * kopfzeile.php setzt $kopfzeile_fix. Das Skript liegt als kopfzeile.js
 * in diesem Ordner, CodeKit baut es nach min/.
 */

if (empty($kopfzeile_fix)) return;

script_once('min/kopfzeile.js');
