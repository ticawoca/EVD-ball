<?php
include ("head.php");
include ("header.php");
?>

<main id="inhalt" tabindex="-1">


    <?php
    /**
     * Feste Plätze im Seitenaufbau
     *
     * Bausteine, die kein Matrix-Typ sind, sondern immer an derselben
     * Stelle stehen, legen eine Datei mit dem Namen des Platzes in ihren
     * Modulordner. Ordner weg, Platz leer; hier ist dafür nichts zu
     * ändern.
     *
     *   nach-header.php   direkt unter dem Header — heute der Breadcrumb
     *   nach-matrix.php   direkt unter den Seiten-Inhalten — heute der
     *                     Zurück-Button der News
     *   vor-footer.php    am Ende des Inhalts — heute das CTA-Element
     *
     * Weitere Plätze außerhalb von <main>:
     *
     *   im-header.php     in der Kopfzeile (kopfzeile.php) — Navigation
     *   nav-ende.php      neben der waagerechten Navigation — Lupe der Suche
     *   burger-oben.php   im Burger über den Punkten — Suchfeld
     *   header-text.php   Text über dem Headerbild (keyvisual.php) — News, Termine
     *   im-footer.php     Spalte im Footer (footer.php) — Footer-Navi
     *   body-ende.php     ganz am Ende (footer.php) — Scroll-to-top
     *
     * Ein neuer Platz ist eine weitere Schleife an der gewünschten Stelle.
     */
    foreach (bausteinPlatz('nach-header') as $baustein) {
        include $baustein;
    }

    // Die Ausgabe der Inhalte bleibt als $seiten_inhalt greifbar: Das
    // JobPosting einer Stelle braucht den gerenderten Text (Karriere).
    ob_start();
    include ("matrix.php");
    $seiten_inhalt = ob_get_clean();
    echo $seiten_inhalt;

    foreach (bausteinPlatz('nach-matrix') as $baustein) {
        include $baustein;
    }

    foreach (bausteinPlatz('vor-footer') as $baustein) {
        include $baustein;
    }
    ?>

</main>

<?php include ("footer.php"); ?>
