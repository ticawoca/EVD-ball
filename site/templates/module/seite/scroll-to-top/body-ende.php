<?php

namespace ProcessWire;

/**
 * Baustein "Scroll-to-top" — Ausgabe am Ende der Seite
 *
 * Wird von footer.php über den Platz "body-ende" eingebunden. Das Skript
 * liegt als scroll-to-top.js in diesem Ordner, CodeKit baut es nach
 * min/. Die Scrollhöhe bekommt es über data-ab.
 */

$stt_konfig = bausteinKonfiguration('scroll-to-top');
$stt_ab     = (int) ($stt_konfig['ab'] ?? 600);
?>
<button type="button" class="back-to-top" aria-label="Nach oben scrollen" data-ab="<?php echo $stt_ab; ?>"></button>
<?php
script_once('min/scroll-to-top.js');
