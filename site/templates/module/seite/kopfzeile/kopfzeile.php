<?php

namespace ProcessWire;

/**
 * Baustein "Kopfzeile" — Logo, Kontakt-Button, Platz "im-header"
 *
 * Wird von header.php eingebunden, NACHDEM das Headerbild gerendert ist:
 * Bei 'ueber-bild' hängt an $img_set, ob die Zeile auf dem Bild liegen
 * kann. Auf einer Seite ohne Keyvisual läge sie sonst über dem Inhalt.
 *
 * Setzt $header_klasse für das <header>, das header.php darum legt.
 */

$kopf_konfig = bausteinKonfiguration('kopfzeile');
$kopf_variante = $kopf_konfig['variante'] ?? 'ohne-button';

$ueber_bild = ($kopf_variante === 'ueber-bild') && !empty($img_set);
$mit_button = ($kopf_variante === 'mit-button');

$header_klasse = $ueber_bild ? 'logo-ueber-bild' : '';

// Fixe Zeile: body-ende.php lädt dann das Skript dazu
$kopfzeile_fix = !empty($kopf_konfig['fix']);
$logo_fix = $kopfzeile_fix ? ($kopf_konfig['logo-fix'] ?? '') : '';
$logo_alt = 'Logo ' . $settings_address->address->company;

/**
 * Zwei Ebenen, damit 'ueber-bild' überhaupt möglich ist: die äußere
 * spannt sich über die volle Breite und trägt die Positionierung, die
 * innere hält den Inhalt auf Wrapper-Breite. In den anderen beiden
 * Varianten bekommt .logo-line-outer keine einzige CSS-Regel und ist ein
 * gewöhnlicher Block.
 */
?>
<section class="logo-line-outer<?php echo $kopfzeile_fix ? ' fixierbar' : ''; ?>">
    <div class="wrapper logo-line<?php echo $mit_button ? ' mit-button' : ''; ?>">
        <a class="logo" href="<?php echo $root->url; ?>">
            <img class="logo-bild" src="<?php echo $template . versionsverwaltung('img/' . ($kopf_konfig['logo'] ?? 'logo.svg')); ?>" alt="<?php echo $logo_alt; ?>">
            <?php
            // Logo der fixen Zeile — gleicher alt-Text, sichtbar ist
            // immer nur eines (display: none liest kein Screenreader vor)
            if ($logo_fix) { ?>
            <img class="logo-bild-fix" src="<?php echo $template . versionsverwaltung('img/' . $logo_fix); ?>" alt="<?php echo $logo_alt; ?>">
            <?php } ?>
        </a>

        <?php
        /**
         * Kontakt-Button — nur in der Variante 'mit-button'.
         *
         * Mit ihm braucht die logo-line ein zweizeiliges Raster; dafür
         * steht die Klasse .mit-button oben. Beides hängt an derselben
         * Bedingung, ein leerer Button-Bereich im Raster kann also nicht
         * entstehen.
         */
        if ($mit_button) {
            echo email($settings_address->contact->email, 'button mail angebot-button', 'Angebot anfragen');
        }

        /**
         * Platz "im-header"
         *
         * Bausteine, die in die Kopfzeile gehören, legen eine
         * im-header.php in ihren Modulordner — heute die Navigation.
         * Ordner weg, Platz leer.
         */
        foreach (bausteinPlatz('im-header') as $baustein) {
            include $baustein;
        }
        ?>

    </div>
</section>
