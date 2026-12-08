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
<div class="schritte" id="so-gehts" data-zeichnen>
    <?php if ($ueberschrift !== '') echo "<$stufe class=\"schritte-titel\">$ueberschrift</$stufe>"; ?>
    <ol>
        <?php
        // Ziffern als SVG, die sich beim Hereinscrollen nacheinander
        // „zeichnen“ (body-ende.php). --i staffelt die Verzögerung.
        $ziffern = require __DIR__ . '/ziffern.php';
        $nr = 0;
        foreach ($path->schritte as $s) {
            $nr++; ?>
            <li style="--i: <?php echo $nr - 1; ?>">
                <svg class="schritt-ziffer" viewBox="0 0 60 60" aria-hidden="true" focusable="false">
                    <?php if (isset($ziffern['linie'][$nr])) { ?>
                        <defs><mask id="schritt-maske-<?php echo $nr; ?>" maskUnits="userSpaceOnUse" x="-5" y="-5" width="70" height="70"><path class="schritt-linie" pathLength="1" d="<?php echo $ziffern['linie'][$nr]; ?>"/></mask></defs>
                    <?php } ?>
                    <?php if (isset($ziffern['form'][$nr])) { ?>
                        <path class="schritt-zahl" d="<?php echo $ziffern['form'][$nr]; ?>"<?php if (isset($ziffern['linie'][$nr])) echo ' mask="url(#schritt-maske-' . $nr . ')"'; ?>/>
                    <?php } ?>
                    <path class="schritt-kreis" pathLength="1" d="<?php echo $ziffern['kreis']; ?>"/>
                </svg>
                <h3><?php echo $s->schritt_titel; ?></h3><p><?php echo nl2br($s->schritt_text); ?></p>
            </li>
        <?php } ?>
    </ol>
    <?php
    // Bankverbindung aus Einstellungen > Ball — nur solange man regulär
    // anmelden kann (auf der Warteliste soll niemand überweisen)
    $iban = function_exists('ballIbanLesbar') ? ballIbanLesbar() : '';
    if ($iban !== '' && in_array($zustand, ['offen', 'knapp'], true)) { ?>
        <dl class="schritte-konto">
            <div><dt>Empfänger</dt><dd><?php echo $sanitizer->entities((string) ballEinstellung('ball_empfaenger')); ?></dd></div>
            <div><dt>IBAN</dt><dd><?php echo $sanitizer->entities($iban); ?></dd></div>
            <div><dt>Verwendungszweck</dt><dd><?php echo $sanitizer->entities((string) ballKonfig('zweck')); ?>, Name der teilnehmenden Person(en)</dd></div>
        </dl>
    <?php } ?>
    <?php if (in_array($zustand, ['knapp', 'warteliste'], true)) { ?>
        <p class="schritte-hinweis">Sind alle Plätze vergeben, kommen Sie auf die Warteliste. Wird ein Platz frei, melden wir uns bei Ihnen.</p>
    <?php } ?>
    <?php if ($ziel->id && function_exists('ballAnmeldungOffen') && ballAnmeldungOffen()) { ?>
        <p class="schritte-aktion"><a class="button" href="<?php echo $ziel->url; ?>"><?php echo $zustand === 'warteliste' ? 'Auf die Warteliste setzen' : 'Jetzt anmelden'; ?></a></p>
    <?php } ?>
</div>
