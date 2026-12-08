<?php
/**
 * Platz "im-footer"
 *
 * Bausteine, die in den Footer gehören, legen eine im-footer.php in ihren
 * Modulordner — heute die Footer-Navigation und die Adresse (mit Social
 * Media). Jeder bringt seine eigenen Spalten mit (<div class="col
 * col-<name>">). Ordner weg, Spalte weg.
 *
 * Die Footer-Navigation zuerst: Sie steht neben dem Logo, und Vorlese-
 * und Tabulator-Reihenfolge sollen der sichtbaren folgen.
 */
?>
<footer>
    <section class="wrapper">
        <div class="footer-columns">
            <?php /* Der alt-Text ist der Name des Links: Er sagt, wohin es geht.
                     strip_tags, weil der Firmenname Zeilenumbrüche enthalten darf;
                     ohne Adress-Baustein der Name der Website aus head.php. */ ?>
            <a class="col col-logo" href="<?php echo $root->url; ?>">
                <img loading="lazy" src="<?php echo $template . versionsverwaltung('img/logo-negativ.svg'); ?>" alt="<?php echo strip_tags(($settings_address->address->company ?? '') ?: $site_name); ?> – zur Startseite">
            </a>

            <?php foreach (bausteinPlatz('im-footer', ['footer-navi']) as $baustein) include $baustein; ?>
        </div>
    </section>

</footer>

<?php script_once('min/script.js'); ?>

<?php
/**
 * Platz "body-ende" — ganz am Ende der Seite, nach script.js.
 * Hier laden Bausteine ihre Skripte (Galerie, Headerbild-Slider,
 * Navigation), dazu Matomo und der Knopf "nach oben".
 */
foreach (bausteinPlatz('body-ende') as $baustein) {
    include $baustein;
}
?>

</body>
</html>
