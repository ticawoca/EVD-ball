<?php

/**
 * Gibt die Bausteine einer Seite aus
 *
 * Der Ordnername unter site/templates/module/inhalt/ ist der Typname ohne das
 * "matrix_"-Präfix: matrix_gallery sucht module/inhalt/gallery/render.php. Gibt
 * es den Ordner nicht, passiert nichts — kein Fehler. Ein Baustein
 * entfernen heißt deshalb: Ordner löschen, hier ist nichts zu ändern.
 */

if ($page->matrix == "") return;

/**
 * Hat die Seite schon eine Überschrift erster Ordnung?
 *
 * _basis/ueberschriften.php gibt die erste Baustein-Überschrift einer
 * Seite als h1 aus und jede weitere als h2. Einzige andere Quelle ist
 * das Headerbild in der Variante 'bild-text' (module/seite/headerbild).
 *
 * Ein h1 kann aber auch aus einem Fließtext kommen: Wer die erste
 * Überschrift leer lässt und sie stattdessen in den Text schreibt, soll
 * danach kein zweites h1 bekommen. Deshalb wird die gepufferte Ausgabe
 * jedes Bausteins darauf angesehen (siehe unten).
 */
// Nicht einfach false: Das Headerbild (Variante 'bild-text') kann das h1
// schon ausgegeben haben.
$seite_hat_h1 = !empty($seite_hat_h1);

foreach ($page->matrix as $matrix) {

    // Dekanatsball: Je nach Zustand (Anmeldung zu, nach dem Ball) fallen
    // ganze Bausteine weg — module/seite/ball/konfiguration.php
    if (function_exists('ballMatrixSichtbar') && !ballMatrixSichtbar((string) $matrix->type)) continue;

    $modul = bausteinPfad(substr($matrix->type, strlen('matrix_')));
    if (!$modul || !is_file($modul . 'render.php')) continue;
    $modul .= 'render.php';

    $path = $matrix;

    // Sagt dem Baustein, wo er steht: über die ganze Seitenbreite. Manche
    // geben dann anders aus — das Akkordeon z. B. zweispaltig.
    $modul_kontext = 'seite';

    /**
     * Zwei Stellschrauben, die ein Baustein vor seiner Ausgabe setzen darf.
     * Vor jedem Durchlauf zurückgesetzt, sonst wirkte die Einstellung des
     * einen Bausteins auf den nächsten weiter.
     *
     * $modul_section_klassen  zusätzliche Klassen am <section>. Damit kann
     *                         ein Baustein den ganzen Streifen einfärben —
     *                         "bg-1" etwa, siehe two_columns.
     *
     * $modul_wrapper          ob der Inhalt auf Wrapper-Breite eingefasst
     *                         wird. FALSE heißt randlos: der Baustein füllt
     *                         die volle Bildschirmbreite und bringt seine
     *                         Einfassung selbst mit, falls er eine braucht.
     */
    $modul_section_klassen = '';
    $modul_wrapper         = true;

    // Ausgabe einsammeln statt direkt schreiben: Ein Baustein ohne Inhalt
    // soll keinen leeren Abschnitt hinterlassen, die Klasse "abstand" gäbe
    // dem sonst bis zu 200px Höhe. Das Team etwa gibt nichts aus, wenn es
    // keine Mitglieder gibt.
    //
    // Der Puffer hat noch einen zweiten Zweck: Der Baustein läuft, BEVOR
    // das <section> geschrieben wird. Nur deshalb können die beiden
    // Stellschrauben oben überhaupt wirken.
    ob_start();
    include $modul;
    $inhalt = trim(ob_get_clean());

    if ($inhalt === "") continue;

    // Brachte der Baustein sein h1 im Fließtext mit, gilt die Seite als
    // versorgt — die nächste Baustein-Überschrift wird dann ein h2.
    if (!$seite_hat_h1 && stripos($inhalt, '<h1') !== false) {
        $seite_hat_h1 = true;
    }

    $section_klassen = trim('abstand ' . $modul_section_klassen);
    // "Gehört zum Abschnitt darüber" — halber Abstand nach oben
    if ($matrix->anschluss) $section_klassen .= ' anschluss';

    echo PHP_EOL;
    ?>
    <section class="<?php echo $section_klassen; ?>">
        <?php if ($modul_wrapper) { ?><div class="wrapper"><?php } ?>

        <?php echo $inhalt; ?>

        <?php if ($modul_wrapper) { ?></div><?php } ?>
    </section>
    <?php
    echo PHP_EOL;
}
