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
<div class="schritte" id="so-gehts">
    <?php if ($ueberschrift !== '') echo "<$stufe class=\"schritte-titel\">$ueberschrift</$stufe>"; ?>
    <ol>
        <?php foreach ($path->schritte as $s) { ?>
            <li><h3><?php echo $s->schritt_titel; ?></h3><p><?php echo nl2br($s->schritt_text); ?></p></li>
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
