<body class="<?=$page->template?> <?=($page == $root)?'startseite':'contentseite';?>">

<?php include("sprunglink.php"); ?>

<?php
/**
 * Kopf der Seite: Headerbild und Kopfzeile, beide als Bausteine
 *
 *   module/seite/headerbild/keyvisual.php   das Headerbild
 *   module/seite/kopfzeile/kopfzeile.php    Logo, Navigation, Button
 *
 * Das Headerbild wird zuerst gerendert, aber noch nicht ausgegeben. Nur
 * so weiß die Kopfzeile schon vorher, ob überhaupt ein Bild da ist
 * ($img_set) — daran hängt bei 'ueber-bild', ob sie darauf liegen kann.
 *
 * Die Variablen, die beide nebenbei setzen ($keyvisual_slider für
 * body-ende.php, $header_klasse), bleiben von der Pufferung unberührt —
 * ob_start() fängt nur die Ausgabe ab.
 */
$keyvisual_html = '';
$img_set        = 0;

// Platz "header-ersatz": Ein Baustein mit eigenem Kopf für diese Seite
// (etwa eine Produktseite) gibt ihn als HTML zurück, null heißt "nicht
// zuständig". Dann entfällt das Headerbild. $header_ersatz_klasse kommt
// mit ans <header>. Das Template bekommt den Tag "EigenerKopf", dann
// hängt headerbild/migrate.php dort keine Headerbild-Felder an. Braucht
// der eigene Kopf welche davon, stehen sie in seiner konfiguration.php
// unter 'kopf-felder' — die bleiben.
$header_ersatz        = false;
$header_ersatz_klasse = '';
foreach (bausteinPlatz('header-ersatz') as $baustein) {
    $ersatz = include $baustein;
    if (is_string($ersatz)) {
        $keyvisual_html = $ersatz;
        $header_ersatz  = true;
        break;
    }
}

if (!$header_ersatz && $baustein = bausteinPfad('headerbild')) {
    ob_start();
    include $baustein . 'keyvisual.php';
    $keyvisual_html = ob_get_clean();
}

$kopfzeile_html = '';
$header_klasse  = '';
if ($baustein = bausteinPfad('kopfzeile')) {
    ob_start();
    include $baustein . 'kopfzeile.php';
    $kopfzeile_html = ob_get_clean();
}
if ($header_ersatz_klasse) $header_klasse = trim($header_klasse . ' ' . $header_ersatz_klasse);
?>

<header<?php echo $header_klasse ? ' class="' . $header_klasse . '"' : ''; ?>>
    <?php
    echo $kopfzeile_html;
    echo $keyvisual_html;
    ?>
</header>
