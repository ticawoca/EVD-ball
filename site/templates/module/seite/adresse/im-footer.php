<?php

namespace ProcessWire;

/**
 * Baustein "Adresse" — Ausgabe im Footer
 *
 * Wird von footer.php über den Platz "im-footer" eingebunden und bringt
 * zwei Spalten mit: .col-address (je Gruppe ein Absatz) und
 * .col-socialmedia. Ins Raster setzt sie scss/basis/_footer.scss, das
 * Aussehen steht in _adresse.scss.
 *
 * Impressum und Datenschutz stehen in der Adress-Spalte. Ohne diesen
 * Baustein braucht der Footer dafür einen anderen Ort.
 */
?>
<address class="col col-address">
    <p>
        <strong><?php echo $settings_address->address->company; ?></strong><br />
        <?php /* Wahrheitswert statt !== '': Ist "owner" in
                 module/seite/adresse/konfiguration.php nicht vorgesehen,
                 liefert das Unterfeld null — und null !== '' ist true,
                 die Zeile käme also ohne Namen. */
        if ($settings_address->address->owner) {
            echo "Geschäftsführer: " . $settings_address->address->owner . "<br />\n";
        } ?>
        <?php echo $settings_address->address->street; ?><br />
        <?php echo $settings_address->address->city; ?>
    </p>

    <p>
        <?php echo phone($settings_address->contact->phone, "", "Tel. " . $settings_address->contact->phone); ?><br />
        <?php /* Fax nur, wenn eingetragen — und nur, wenn das Adress-Modul
                 es vorsieht (sonst ist der Wert null). Kein Link: Ein
                 Faxanschluss lässt sich nicht antippen. */
        if ($settings_address->contact->fax) {
            echo "Fax " . $settings_address->contact->fax . "<br />\n";
        } ?>
        <?php /* Linktext = die Adresse selbst. Im HTML steht sie trotzdem
                 nicht: script.js setzt sie nach dem Entschlüsseln ein. */
        echo email($settings_address->contact->email, "", "", true); ?>
    </p>

    <?php /* Öffnungszeiten gibt es nur, wenn das Adress-Modul sie
             vorsieht (module/seite/adresse/konfiguration.php). Fehlt das
             Feld, ist der Wert null und der Block entfällt. */
    if ($settings_address->oeffnungszeiten && $settings_address->oeffnungszeiten->count()) { ?>
        <div>
            <strong>Öffnungszeiten:</strong>
            <div class="oeffnungszeiten">
                <?php foreach($settings_address->oeffnungszeiten as $zeit) {
                    echo '<div>' . $zeit->tage . '</div>';
                    echo '<div>' . $zeit->zeiten . '</div>';
                } ?>
            </div>
        </div>
    <?php } ?>

    <?php /* Dekanatsball: Die Rechtstexte stehen auf der Dekanatsseite */ ?>
    <p><small><a href="https://www.dekanat-freising.de/impressum">Impressum</a> · <a href="https://www.dekanat-freising.de/vkdatenschutz">Datenschutzerklärung</a> · <a href="https://www.dekanat-freising.de/barrierefreiheit">Barrierefreiheit</a></small></p>
</address>

<div class="col col-socialmedia">
    <?php
    /**
     * Die Netzwerke, die module/seite/adresse/konfiguration.php
     * vorsieht, in der dort festgelegten Reihenfolge.
     */
    $adress_katalog = require __DIR__ . '/katalog.php';
    // Die Icons liegen im Adress-Modul (icons/), Pfad ab templates/
    $adress_icons   = substr(__DIR__ . '/', strlen($config->paths->templates)) . 'icons/';
    $adress_konfig  = bausteinKonfiguration('adresse');

    foreach ($adress_konfig['socialmedia'] as $netzwerk) {
        $n = $adress_katalog['socialmedia'][$netzwerk] ?? null;
        if (!$n) continue;

        $url = $settings_address->socialmedia->{$n['feld']};
        if (!$url) continue;
        ?>
        <?php
        /**
         * Kein title: Es wiederholte nur den alt-Text des Icons,
         * Vorleseprogramme lesen den Namen dann zweimal.
         *
         * rel="noopener": Die neue Seite bekommt keinen Zugriff
         * auf diese hier. Browser setzen das bei target="_blank"
         * heute selbst, geschrieben ist es sauberer.
         */
        ?>
        <a href="<?php echo $url; ?>" target="_blank" rel="noopener">
            <img loading="lazy" width="54" height="54" src="<?php echo $template . versionsverwaltung($adress_icons . $n['icon']); ?>" alt="<?php echo $n['titel']; ?>">
        </a>
    <?php } ?>
</div>
