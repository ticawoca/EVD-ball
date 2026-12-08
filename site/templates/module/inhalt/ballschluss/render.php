<?php

namespace ProcessWire;

/**
 * Baustein "Ball-Schluss" — Ausgabe
 */

if (!function_exists('ballAnmeldungOffen') || !ballAnmeldungOffen()) return;
$ziel = ballAnmeldeseite();
if (!$ziel->id) return;

$modul_section_klassen = 'bg-2 ball-wellen ballschluss-section';
?>
<div class="ballschluss">
    <?php if ($path->ballschluss_text) { ?><p class="ballschluss-text"><?php echo $path->ballschluss_text; ?></p><?php } ?>
    <?php if ($path->ballschluss_name) { ?><p class="ballschluss-name" aria-hidden="true"><?php echo $path->ballschluss_name; ?></p><?php } ?>
    <a class="button" href="<?php echo $ziel->url; ?>"><?php echo ballZustand() === 'warteliste' ? 'Auf die Warteliste setzen' : 'Jetzt anmelden'; ?></a>
</div>
