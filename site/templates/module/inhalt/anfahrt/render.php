<?php

namespace ProcessWire;

/**
 * Baustein "Anfahrt" — Ausgabe
 */

$ueberschrift = trim((string) $path->textarea_headline);
$stufe = empty($seite_hat_h1) ? 'h1' : 'h2';
if ($ueberschrift !== '') $seite_hat_h1 = true;

$karte = $path->anfahrt_karte;
if ($karte instanceof WireArray) $karte = $karte->first();
$maps = $sanitizer->entities((string) $path->anfahrt_maps);
?>
<div class="anfahrt" id="anfahrt">
    <div>
        <?php if ($ueberschrift !== '') echo "<$stufe>$ueberschrift</$stufe>"; ?>
        <?php if ($path->anfahrt_adresse) { ?><address class="anfahrt-adresse"><?php echo $path->anfahrt_adresse; ?></address><?php } ?>
        <p class="anfahrt-links">
            <?php if ($path->anfahrt_link) { ?><a class="button" href="<?php echo $sanitizer->entities($path->anfahrt_link); ?>">Anfahrt beim Gasthaus</a><?php } ?>
            <?php if ($maps) { ?><a class="button ball-rand" href="<?php echo $maps; ?>">Route planen</a><?php } ?>
        </p>
    </div>
    <?php if ($karte) {
        $bild = '<img src="' . $karte->width(1000)->url . '" alt="' . $sanitizer->entities($karte->description ?: 'Lageplan') . '" loading="lazy">';
        ?>
        <figure class="anfahrt-karte">
            <?php echo $maps ? '<a href="' . $maps . '" aria-label="Lage in Google Maps öffnen">' . $bild . '</a>' : $bild; ?>
            <?php if ($karte->description) { ?><figcaption><?php echo $sanitizer->entities($karte->description); ?></figcaption><?php } ?>
        </figure>
    <?php } elseif ($maps && is_file($config->paths->templates . 'img/anfahrt-karte.png')) {
        // Ohne eigenes Kartenbild im Backend: der schematische Lageplan
        // (img/anfahrt-karte.png, Quelle img/anfahrt-karte.svg) ?>
        <figure class="anfahrt-karte">
            <a href="<?php echo $maps; ?>" aria-label="Lage des Gasthauses Stulberger in Google Maps öffnen"><img src="<?php echo $template . versionsverwaltung('img/anfahrt-karte.png'); ?>" alt="Schematischer Lageplan: Fraunberg mit dem Gasthaus Stulberger liegt nördlich von Erding, zwischen Freising, Moosburg, Taufkirchen (Vils) und Dorfen." width="1600" height="1200" loading="lazy"></a>
        </figure>
    <?php } elseif ($maps) { ?>
        <a class="anfahrt-karte anfahrt-ohne-bild" href="<?php echo $maps; ?>"><span>Lage in Google Maps öffnen</span></a>
    <?php } ?>
</div>
