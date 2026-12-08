<?php

/**
 * Gibt einen Baustein innerhalb einer Spalte aus
 *
 * Der Ordnername unter site/templates/module/inhalt/ ist der Typname ohne das
 * "content_"-Präfix: content_image sucht module/inhalt/image/render.php. Gibt es
 * den Ordner nicht, passiert nichts — kein Fehler. Ein Baustein entfernen
 * heißt deshalb: Ordner löschen, hier ist nichts zu ändern.
 *
 * Erwartet $contentmatrix (das Matrix-Element).
 */

$modul = bausteinPfad(substr($contentmatrix->type, strlen('content_')));
if (!$modul || !is_file($modul . 'render.php')) return;
$modul .= 'render.php';

$path = $contentmatrix;

// Sagt dem Baustein, wo er steht: innerhalb einer Spalte. Das Akkordeon
// gibt hier einspaltig aus statt zweispaltig.
$modul_kontext = 'spalte';

// Ausgabe einsammeln statt direkt schreiben: Ein Baustein ohne Inhalt
// soll keinen leeren Block hinterlassen.
ob_start();
include $modul;
$inhalt = trim(ob_get_clean());

if ($inhalt === "") return;

?>
    <div class="content-elem">

        <?php echo $inhalt; ?>

    </div>
<?php
