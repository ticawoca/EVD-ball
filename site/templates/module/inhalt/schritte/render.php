<?php

namespace ProcessWire;

/**
 * Baustein "Schritte" — Ausgabe
 */

if (!$path->schritte->count()) return;

$modul_section_klassen = 'bg-2 ball-wellen';

$ueberschrift = trim((string) $path->textarea_headline);
$stufe = empty($seite_hat_h1) ? 'h1' : 'h2';
if ($ueberschrift !== '') $seite_hat_h1 = true;

$zustand = function_exists('ballZustand') ? ballZustand() : 'offen';
$ziel    = function_exists('ballAnmeldeseite') ? ballAnmeldeseite() : new NullPage();
?>
<div class="schritte" id="so-gehts" data-nacheinander="1100">
    <?php if ($ueberschrift !== '') echo "<$stufe class=\"schritte-titel\">$ueberschrift</$stufe>"; ?>
    <ol>
        <?php
        // Ziffern als SVG, die sich beim Hereinscrollen nacheinander
        // „zeichnen“ (body-ende.php), jede erst, wenn sie zu sehen ist.
        $ziffern = require __DIR__ . '/ziffern.php';
        $nr = 0;
        foreach ($path->schritte as $s) {
            $nr++; ?>
            <li>
                <svg class="schritt-ziffer" data-zeichnen viewBox="0 0 60 60" aria-hidden="true" focusable="false">
                    <?php if (isset($ziffern['linie'][$nr])) { ?>
                        <defs><mask id="schritt-maske-<?php echo $nr; ?>" maskUnits="userSpaceOnUse" x="-5" y="-5" width="70" height="70"><path class="schritt-linie" pathLength="1" d="<?php echo $ziffern['linie'][$nr]; ?>"/></mask></defs>
                    <?php } ?>
                    <?php if (isset($ziffern['form'][$nr])) { ?>
                        <path class="schritt-zahl" d="<?php echo $ziffern['form'][$nr]; ?>"<?php if (isset($ziffern['linie'][$nr])) echo ' mask="url(#schritt-maske-' . $nr . ')"'; ?>/>
                    <?php } ?>
                    <circle class="schritt-kreis" cx="30" cy="30" r="28.5" pathLength="1"/>
                </svg>
                <h3><?php echo $s->schritt_titel; ?></h3><p><?php echo nl2br($s->schritt_text); ?></p>
            </li>
        <?php } ?>
    </ol>
    <?php if (in_array($zustand, ['knapp', 'warteliste'], true)) { ?>
        <p class="schritte-hinweis">Sind alle Plätze vergeben, kommen Sie auf die Warteliste. Wird ein Platz frei, melden wir uns bei Ihnen.</p>
    <?php } ?>
    <?php if ($ziel->id && function_exists('ballAnmeldungOffen') && ballAnmeldungOffen()) { ?>
        <p class="schritte-aktion"><a class="button" href="<?php echo $ziel->url; ?>"><?php echo $zustand === 'warteliste' ? 'Auf die Warteliste setzen' : 'Jetzt anmelden'; ?></a></p>
    <?php } ?>
</div>
