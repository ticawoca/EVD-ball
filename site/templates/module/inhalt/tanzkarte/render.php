<?php

namespace ProcessWire;

/**
 * Baustein "Tanzkarte" — Ausgabe
 */

$ueberschrift = trim((string) $path->textarea_headline);
$stufe = empty($seite_hat_h1) ? 'h1' : 'h2';
if ($ueberschrift !== '') $seite_hat_h1 = true;
?>
<div class="tanzkarte-raster" id="der-abend">
    <div class="tanzkarte-text">
        <?php if ($ueberschrift !== '') echo "<$stufe>$ueberschrift</$stufe>"; ?>
        <?php echo $path->tanzkarte_text; ?>
        <?php if ($path->tanzkarte_zitat) { ?>
            <blockquote class="tanzkarte-zitat">„<?php echo $path->tanzkarte_zitat; ?>“
                <?php if ($path->tanzkarte_quelle) { ?><cite><?php echo $path->tanzkarte_quelle; ?></cite><?php } ?>
            </blockquote>
        <?php } ?>
    </div>

    <?php if ($path->tanzkarte_punkte->count()) { ?>
        <aside class="tanzkarte" aria-label="<?php echo $sanitizer->entities($path->getUnformatted('tanzkarte_titel') ?: 'Ablauf'); ?>">
            <?php if ($path->tanzkarte_titel) { ?><p class="tanzkarte-titel" aria-hidden="true"><?php echo $path->tanzkarte_titel; ?></p><?php } ?>
            <ol>
                <?php foreach ($path->tanzkarte_punkte as $p) { ?>
                    <li><div><?php echo $p->tanzkarte_punkt; ?><?php if ($p->tanzkarte_erklaerung) { ?><small><?php echo $p->tanzkarte_erklaerung; ?></small><?php } ?></div></li>
                <?php } ?>
            </ol>
        </aside>
    <?php } ?>
</div>
