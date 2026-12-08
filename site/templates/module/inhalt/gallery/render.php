<?php

/**
 * Baustein "Bildergalerie" — Ausgabe
 *
 * Der äußere Rahmen (<section class="wrapper abstand">) kommt von
 * matrix.php, weil er vom Ort abhängt und nicht vom Baustein: derselbe
 * Baustein in einer Spalte braucht einen anderen Rahmen. Hier steht nur
 * der Inhalt.
 *
 * Erwartet $path (das Matrix-Element).
 */

include __DIR__ . '/../../_basis/ueberschriften.php';
?>

<?php
    /**
     * Kein ImageGallery/ImageObject-Markup: Google zeigt dafuer keine
     * eigene Darstellung, und die Auszeichnung stand in der alten
     * http-Schreibweise da. Was GLightbox braucht, ist die Klasse am Link.
     */
    ?>
<div class="gallery-container margin">
    <?php
    $count = 0;
    $total = $path->gallery->count();

    /**
     * Quadratische Vorschaubilder im Raster aus _gallery.scss: vier
     * Spalten, bis 1000px drei, bis 700px zwei, bis 400px eine; Lücke
     * überall 10px. Breite je Bild = (Wrapperbreite minus Lücken)
     * / Spalten; Wrapper min(1400px, 94vw), bis 600px 90vw. Kleinste
     * Anzeige gut 175px (zwei Spalten knapp über 400px), größte 360px
     * (eine Spalte bei 400px) - bei dreifacher Pixeldichte die 900er-Stufe.
     */
    $img_srcset = array(
        200 => 200,
        300 => 300,
        450 => 450,
        600 => 600,
        900 => 900
    );
    $img_sizes = array(
        '400px'  => '90vw',
        '600px'  => 'calc(45vw - 5px)',
        '700px'  => 'calc(47vw - 5px)',
        '900px'  => 'calc(31.33vw - 7px)',
        '1000px' => 'calc(31.33vw - 7px)',
        '1490px' => 'calc(23.5vw - 8px)',
        'all'    => '343px'
    );

    foreach ($path->gallery as $img) {
        $count++;

        /**
         * Das Bild für den Lichtkasten. Als WebP, wie die Vorschaubilder
         * auch: Es sind die größten Einzeldateien der Seite, und als JPEG
         * waren sie rund doppelt so schwer.
         */
        $img_big = $img->width(1400);
        $img_description = $img->description;
        if ($img_description == '') {
            $add_arguments = ' aria-hidden="true"';
        } else {
            $add_arguments = '';
        }
        $add_arguments .= ' loading="lazy"'; ?>
        <figure class="thumbnail">
            <?php // class="glightbox" ist der Haken, an dem GLightbox sich festmacht.
            // Ohne ihn findet die Bibliothek nichts und der Lichtkasten bleibt tot. ?>
            <a class="glightbox" href="<?=$img_big->webp->url; ?>"
            aria-label="Foto vergrößern, <?= $count; ?> von <?= $total; ?>">
                <?php
                echo ImageResponsive($img,$img_srcset,$img_sizes,$img_description,'','',$add_arguments);
                ?>
            </a>
            <figcaption class="hidden"><?=$img_description ?></figcaption>
        </figure>
    <?php } ?>

</div>

<?php
// Sagt body-ende.php, dass GLightbox und gallery.js gebraucht werden
$galerie_skript = true;
