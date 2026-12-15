<?php

namespace ProcessWire;

/**
 * Baustein "Ball-Hero" — Ausgabe
 *
 * Randlos: die violette Fläche läuft über die ganze Breite, die Welle
 * unten leitet in den nächsten Abschnitt über.
 */

$modul_wrapper = false;
$modul_section_klassen = 'ballhero-section';

$zustand = function_exists('ballZustand') ? ballZustand() : 'offen';
$danach  = $zustand === 'danach';
$titel   = trim((string) $path->ballhero_titel);
if ($titel === '') return;

$seite_hat_h1 = true; // der Titel ist das h1 der Seite

$bild = $path->ballhero_bild;
if ($bild instanceof WireArray) $bild = $bild->first();

$ziel = function_exists('ballAnmeldeseite') ? ballAnmeldeseite() : new NullPage();

// Sterne nur außerhalb der Mondscheibe (Mittelpunkt 200/200, Radius 150),
// wie auf dem Plakat: oben rechts und unten links
$sterne = [[408, 34, 1.3], [420, 104, .75], [28, 292, 1.2], [58, 344, .75], [6, 246, .6]];
?>
<div class="ballhero">
    <div class="wrapper">
        <?php if ($path->ballhero_absender) { ?><p class="ballhero-absender"><?php echo $path->ballhero_absender; ?></p><?php } ?>

        <div class="ballhero-bild">
            <svg class="ballhero-mond" viewBox="0 0 400 400" aria-hidden="true" focusable="false">
                <defs>
                    <radialGradient id="ballhero-mond" cx="40%" cy="35%" r="70%">
                        <stop offset="0" stop-color="#EDE7F4"/><stop offset="1" stop-color="#C9B9DC"/>
                    </radialGradient>
                </defs>
                <circle cx="200" cy="200" r="150" fill="url(#ballhero-mond)"/>
            </svg>
            <svg viewBox="0 0 400 400" aria-hidden="true" focusable="false">
                <defs>
                    <path id="ballhero-stern" d="M0-12C1.2-3 3-1.2 12 0 3 1.2 1.2 3 0 12-1.2 3-3 1.2-12 0-3-1.2-1.2-3 0-12Z"/>
                </defs>
                <?php foreach ($sterne as [$x, $y, $s]) { ?>
                    <g transform="translate(<?php echo "$x $y"; ?>) scale(<?php echo $s; ?>)"><use class="ballhero-stern" href="#ballhero-stern"/></g>
                <?php } ?>
            </svg>
            <?php
            // Ohne eigenes Bild im Backend: das Tanzpaar vom Plakat (img/tanzpaar.svg)
            if ($bild) { ?>
                <img class="ballhero-paar" src="<?php echo $bild->ext === 'svg' ? $bild->url : $bild->width(900)->url; ?>" alt="<?php echo $sanitizer->entities($bild->description); ?>">
            <?php } elseif (is_file($config->paths->templates . 'img/tanzpaar.svg')) { ?>
                <img class="ballhero-paar" src="<?php echo $template . versionsverwaltung('img/tanzpaar.svg'); ?>" alt="">
            <?php } ?>
        </div>

        <h1 class="ballhero-titel">
            <?php if ($path->ballhero_vortitel) { ?><span class="ballhero-vortitel"><?php echo $path->ballhero_vortitel; ?></span><?php } ?>
            <span class="ballhero-name"><?php echo $titel; ?></span>
        </h1>

        <?php if ($danach && $path->ballhero_danach) { ?>
            <p class="ballhero-untertitel"><?php echo $path->ballhero_danach; ?></p>
        <?php } elseif ($path->ballhero_untertitel) { ?>
            <p class="ballhero-untertitel"><?php echo $path->ballhero_untertitel; ?></p>
        <?php } ?>

        <?php if (!$danach) { ?>
            <?php if ($path->ballhero_datum || $path->ballhero_ort) { ?>
                <p class="ballhero-termin">
                    <?php if ($path->ballhero_datum) { ?><strong><?php echo preg_replace(['/(\d{1,2}\.) (\p{L}+) (\d{4})/u', '/(\d) (Uhr)/u', '/(Einlass|Beginn|ab) (\d)/u'], ['$1&nbsp;$2&nbsp;$3', '$1&nbsp;$2', '$1&nbsp;$2'], (string) $path->ballhero_datum); ?></strong><br><?php } ?>
                    <?php echo $path->ballhero_ort; ?>
                </p>
            <?php } ?>

            <?php
            $hinweise = [
                'knapp'       => 'Nur noch wenige Plätze frei',
                'warteliste'  => 'Alle Plätze sind vergeben – die Warteliste ist offen',
                'geschlossen' => 'Die Anmeldung ist geschlossen',
            ];
            if (isset($hinweise[$zustand])) { ?>
                <p class="ballhero-hinweis" role="status"><?php echo $hinweise[$zustand]; ?></p>
            <?php } ?>

            <div class="ballhero-aktionen">
                <?php if ($ziel->id && function_exists('ballAnmeldungOffen') && ballAnmeldungOffen()) { ?>
                    <a class="button ball-gold" href="<?php echo $ziel->url; ?>"><?php echo $zustand === 'warteliste' ? 'Auf die Warteliste setzen' : 'Jetzt anmelden'; ?></a>
                <?php } ?>
                <?php if ($path->ballhero_label && $path->ballhero_anker) { ?>
                    <a class="button ball-linie" href="<?php echo $sanitizer->entities($path->ballhero_anker); ?>"><?php echo $path->ballhero_label; ?></a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    <svg class="ball-welle" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 46C240 92 460 4 720 30s520 52 720 6v44H0Z"/></svg>
</div>
