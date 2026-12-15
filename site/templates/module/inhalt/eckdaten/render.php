<?php

namespace ProcessWire;

/**
 * Baustein "Eckdaten" — Ausgabe
 */

if (!$path->eckdaten->count()) return;

$modul_section_klassen = 'bg-1 ball-wellen';

// Zusammenhalten, was nicht umbrechen soll: „24. April 2027“, „Beginn 19.30 Uhr“, „45 €“
$zusammen = fn(string $t) => preg_replace(
    ['/(\d{1,2}\.) (\p{L}+) (\d{4})/u', '/(\d) (Uhr|€|&euro;)/u', '/(Einlass|Beginn|ab) (\d)/u'],
    ['$1&nbsp;$2&nbsp;$3', '$1&nbsp;$2', '$1&nbsp;$2'],
    $t
);
?>
<dl class="eckdaten" aria-label="Das Wichtigste auf einen Blick">
    <?php foreach ($path->eckdaten as $e) { ?>
        <div>
            <dt><?php echo $e->eckdaten_label; ?></dt>
            <dd><?php echo $zusammen((string) $e->eckdaten_wert); ?><?php if ($e->eckdaten_zusatz) { ?><span><?php echo $zusammen((string) $e->eckdaten_zusatz); ?></span><?php } ?></dd>
        </div>
    <?php } ?>
</dl>
