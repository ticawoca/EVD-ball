<?php

namespace ProcessWire;

/**
 * Baustein "Band" — Ausgabe
 */

$modul_section_klassen = 'bg-3';

$ueberschrift = trim((string) $path->textarea_headline);
$stufe = empty($seite_hat_h1) ? 'h1' : 'h2';
if ($ueberschrift !== '') $seite_hat_h1 = true;

$logo = $path->band_logo;
if ($logo instanceof WireArray) $logo = $logo->first();
?>
<div class="band-raster">
    <?php if ($logo) { ?>
        <div class="band-logo"><img src="<?php echo $logo->ext === 'svg' ? $logo->url : $logo->width(600)->url; ?>" alt="<?php echo $sanitizer->entities($logo->description); ?>" loading="lazy"></div>
    <?php } ?>
    <div>
        <?php if ($ueberschrift !== '') echo "<$stufe>$ueberschrift</$stufe>"; ?>
        <?php echo $path->band_text; ?>
        <?php if ($path->band_link) { ?>
            <p><a class="button ball-rand" href="<?php echo $sanitizer->entities($path->band_link); ?>"><?php echo $path->band_label ?: 'Zur Website'; ?></a></p>
        <?php } ?>
    </div>
</div>
