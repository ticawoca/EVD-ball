<?php

namespace ProcessWire;

/**
 * Baustein "Eckdaten" — Ausgabe
 */

if (!$path->eckdaten->count()) return;

$modul_section_klassen = 'bg-1 ball-wellen';
?>
<dl class="eckdaten" aria-label="Das Wichtigste auf einen Blick">
    <?php foreach ($path->eckdaten as $e) { ?>
        <div>
            <dt><?php echo $e->eckdaten_label; ?></dt>
            <dd><?php echo $e->eckdaten_wert; ?><?php if ($e->eckdaten_zusatz) { ?><span><?php echo $e->eckdaten_zusatz; ?></span><?php } ?></dd>
        </div>
    <?php } ?>
</dl>
