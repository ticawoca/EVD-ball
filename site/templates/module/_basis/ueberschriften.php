<?php

/**
 * Überschrift und Unterüberschrift eines Bausteins
 *
 * Bis jetzt standen diese vier Zeilen wortgleich in modul_gallery.php,
 * modul_akkordeon2.php, modul_two_columns.php und modul_team.php. Damit
 * war die Entscheidung "h2/h3" viermal getroffen und musste viermal
 * geändert werden.
 *
 * Ein Modul, das ausscheren will, bindet diese Datei einfach nicht ein
 * und gibt sein eigenes Markup aus.
 *
 * Erwartet $path (das Matrix-Element).
 *
 * ---------------------------------------------------------------------
 * DIE ERSTE ÜBERSCHRIFT EINER SEITE IST EIN h1
 *
 * Der Seitentitel wird nicht als Überschrift gerendert. Ohne das
 * Headerbild in der Variante 'bild-text' (h1 im Bild) kämen Seiten sonst
 * ganz ohne Überschrift erster Ordnung aus — für Suchmaschinen und
 * Vorleseprogramme ein Mangel. Hat das Headerbild das h1 schon
 * vergeben, steht $seite_hat_h1 bereits auf true.
 *
 * Deshalb wird hier mitgezählt: Die erste Überschrift einer Seite kommt
 * als h1, jede weitere als h2. Die Unterüberschrift bleibt immer h3, sie
 * steht ja unter ihrer eigenen Überschrift.
 *
 * $seite_hat_h1 lebt im Geltungsbereich von matrix.php und überdauert
 * damit alle Bausteine einer Seite. Dort wird es auch gesetzt, wenn ein
 * Baustein sein h1 im Fließtext mitbringt — ein two_columns ohne
 * ausgefüllte Überschrift etwa, dessen Redakteur die Seitenüberschrift
 * in den Text geschrieben hat. Die nächste Baustein-Überschrift ist dann
 * folgerichtig ein h2.
 *
 * Zwei h1 entstehen nur, wenn ein und derselbe Baustein BEIDES mitbringt
 * — eine ausgefüllte Überschrift und ein h1 im eigenen Fließtext. Das
 * lässt sich hier nicht sehen: Der Fließtext wird erst nach dieser Datei
 * gerendert.
 */

if ($path->textarea_headline != "") {

    $stufe = empty($seite_hat_h1) ? 'h1' : 'h2';
    $seite_hat_h1 = true;
    ?>
    <<?php echo $stufe; ?>><?php echo $path->textarea_headline; ?></<?php echo $stufe; ?>>
<?php }

if ($path->textarea_subline != "") { ?>
    <h3><?php echo $path->textarea_subline; ?></h3>
<?php }
