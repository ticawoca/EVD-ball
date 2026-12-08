<?php

/**
 * diverse Zusatzfunktionen
 *
 * include_once und nicht include: die Datei deklariert Funktionen. Wird in
 * einem PHP-Prozess eine zweite Seite gerendert — Sitemap-Erzeugung,
 * Cache-Vorwärmung oder $page->render() einer anderen Seite —, bricht ein
 * zweites include mit "Cannot redeclare function" ab. Im normalen
 * Seitenaufruf fällt das nie auf.
 */
include_once ("_functions.php");

/**
 * management & konfiguriert die Seite
 *
 * Hier bewusst include und NICHT include_once: die Datei deklariert keine
 * Funktionen, sondern belegt seitenabhängige Variablen ($root, $settings,
 * $template, ...). Mit include_once liefe sie nur beim ersten Rendern; jede
 * weitere Seite bekäme falsche body-Klasse, leeren Titel, noindex und
 * kaputte CSS-Pfade. Bitte nicht "aufräumen".
 */
include ("_controller.php");

?><!DOCTYPE html>
<?php
// Sprache der Seite: für die Standardsprache $config->standardsprache
// (site/init.php, sonst Deutsch), sonst der Name der Sprache in
// ProcessWire (en, fr …) — wie bei hreflang weiter unten.
$standardsprache = $config->standardsprache ?? 'de';
$htmlPrefixLang  = $user->language->isDefault() ? $standardsprache : $user->language->name;
?>
<html prefix="og: http://ogp.me/ns#" lang="<?=$htmlPrefixLang?>">

<head>
    <?php /* Zuerst: Der Browser muss die Kodierung kennen, bevor das erste
             Nicht-ASCII-Zeichen kommt — im Titel steht schon "·". */ ?>
    <meta charset="UTF-8">
    <!-- Konzeption, Layout & Programmierung von der typneun Designagentur -->
    <?php
    /**
     * SEO Description
     */
    if ($page->summary != ""){
        $description = $page->summary;
    } else {
        $description = $root->summary;
    }

    /**
     * Indexieren
     */
    if ($settings->tec->site_index === 1 and $page->sitemap_ignore == 0){
        $indexieren = 'index,follow';
    } else {
        $indexieren = 'noindex,nofollow';
    }

    /**
     * App Name
     */
    $appname = $settings->tec->app_name;

    /**
     * Name der Website (og:site_name)
     *
     * Den Namen, den Google in den Suchergebnissen ueber der Adresse zeigt,
     * bestimmt Google selbst - unter anderem aus og:site_name. Der Tag hing
     * bisher an $settings->subline, einem Feld, das es im Kit nicht gibt; er
     * wurde deshalb nie ausgegeben (in EDS aufgefallen und dort behoben).
     *
     * Reihenfolge wie in EDS: ein im Backend bewusst gesetzter App-Name geht
     * vor, sonst der Firmenname aus den Adressdaten - dieselbe Quelle wie das
     * Logo-alt -, sonst der Titel der Startseite. Steht im Firmennamen die
     * Rechtsform ("... GmbH"), den gewuenschten Namen als App-Name eintragen.
     */
    if ($appname != "") {
        $site_name = $appname;
    } elseif ($settings_address->address && $settings_address->address->company != "") {
        $site_name = $settings_address->address->company;
    } else {
        $site_name = $root->title;
    }

    /**
     * Der Firmenname darf im Backend Zeilenumbrueche enthalten (LOG:
     * "LOGITEX<br />Reinstmedientechnik GmbH"). In einem meta-Inhalt haette
     * das als "&lt;br /&gt;" mitten im Namen gestanden.
     */
    $site_name = html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>/i', ' ', $site_name)), ENT_QUOTES, 'UTF-8');
    $site_name = trim(preg_replace('/\s+/u', ' ', $site_name));

    /**
     * SEO
     * title + meta property="og:title"
     *
     * Ohne eigenen Seitentitel: Seitenname · Zusatz. Der Zusatz ist der
     * optionale Titel der Startseite, sonst der Name der Website. Vorher
     * stand bei leerem Zusatz ein " · " am Ende jedes Titels.
     */
    if ($page->optional_title != "") {
        $title = $page->optional_title;
    } elseif ($page->id === $root->id && $site_name !== "") {
        // Die Startseite ohne eigenen Titel heißt nur wie die Website — ihr
        // Seitenname ("start", "Home") gehört nicht in den Titel
        $title = $site_name;
    } else {
        $title_zusatz = $root->optional_title != "" ? $root->optional_title : $site_name;
        $title = $title_zusatz !== "" ? $page->title . " · " . $title_zusatz : $page->title;
    }
    ?>

    <?php
    /**
     * Texte aus dem Backend maskiert: Ein Anführungszeichen in der
     * Beschreibung beendete sonst das Attribut. entities1 kodiert nichts
     * doppelt, ein vorhandenes &amp; bleibt also eines.
     */
    $title_html       = $sanitizer->entities1($title);
    $description_html = $sanitizer->entities1(trim((string) $description));
    $site_name_html   = $sanitizer->entities1($site_name);
    ?>
    <title><?=$title_html?></title>
    <meta property="og:title" content="<?=$title_html?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php /* Leere Beschreibung: lieber gar keine, dann wählt die Suchmaschine selbst */
    if ($description_html !== "") { ?>
    <meta name="description" content="<?=$description_html?>">
    <meta property="og:description" content="<?=$description_html?>" />
    <?php } ?>
    <meta name="robots" content="<?=$indexieren?>">
    <meta property="og:url" content="<?php echo $page->httpUrl; ?>" />
    <?php
    /**
     * og:type — News und Stellen sind Artikel, alles andere die Website.
     * Das Template der Stelle kommt aus der Konfiguration des
     * Karriere-Moduls, falls es das Modul gibt.
     */
    $og_artikel = ['news-item'];
    if (bausteinPfad('karriere')) $og_artikel[] = bausteinKonfiguration('karriere')['vorlage-stelle'] ?? 'job-item';
    $og_type = in_array($page->template->name, $og_artikel, true) ? 'article' : 'website';

    /**
     * og:locale — Sprache und Land der Seite, dazu die übrigen
     * Sprachfassungen als og:locale:alternate. Das Land steht in
     * ProcessWire nirgends; die Tabelle legt es je Sprache fest, sonst
     * Sprache = Land (fr -> fr_FR). Heißt die Sprache in ProcessWire
     * schon "en-us", gilt das.
     */
    $og_locale = function ($sprache) use ($standardsprache) {
        $name = $sprache->isDefault() ? $standardsprache : strtolower($sprache->name);
        if (preg_match('/^([a-z]{2})[-_]([a-z]{2})$/', $name, $m)) return $m[1] . '_' . strtoupper($m[2]);
        $tabelle = ['de' => 'de_DE', 'en' => 'en_GB'];
        return $tabelle[$name] ?? $name . '_' . strtoupper($name);
    };
    ?>
    <meta property="og:type" content="<?php echo $og_type; ?>" />
    <meta property="og:locale" content="<?php echo $og_locale($user->language); ?>" />
    <?php if (isset($languages) && $languages && $languages->count() > 1) {
        foreach ($languages as $sprache) {
            if ($sprache->id == $user->language->id || !$page->viewable($sprache)) continue; ?>
    <meta property="og:locale:alternate" content="<?php echo $og_locale($sprache); ?>" />
        <?php }
    } ?>
    <?php /* App Name */ if ($appname != ""){?>    <meta name="application-name" content="<?=$sanitizer->entities1($appname) ?>"><?php echo PHP_EOL; } ?>
    <?php /* App Name */ if ($appname != ""){?>    <meta name="apple-mobile-web-app-title" content="<?=$sanitizer->entities1($appname)?>"><?php echo PHP_EOL; } ?>
    <?php /* Corporate Color */ if ($settings->color != ""){?>    <meta name="theme-color" content="<?=$settings->color; ?>"><?php echo PHP_EOL; } ?>
    <?php /* Open Graph */ if ($site_name != ""){?>    <meta property="og:site_name" content="<?=$site_name_html; ?>" /><?php echo PHP_EOL; } ?>

    <?php

    /**
     * Favicons
     *
     * Nur noch, was Browser heute lesen:
     *   16 und 32 px   Browser-Tab, aus "favicon_small"
     *   192 px         Android (Startbildschirm), aus "favicon_big"
     *   180 px         iOS (apple-touch-icon), aus "favicon_ios", sonst
     *                  "favicon_big"
     *
     * Entfallen sind die Windows-Kacheln (msapplication-*, Windows 8 und
     * IE), apple-touch-icon-precomposed (bis iOS 6) und die Zwischengrößen:
     * Browser und iOS rechnen aus der nächstgrößeren selbst herunter.
     *
     * Fehlt das kleine oder große Bild, springt das andere ein. Die Größen
     * zum Hochladen stehen an den Feldern (module/_basis/migrate.php).
     */
    $fav_klein = $settings->favicon_small ?: $settings->favicon_big;
    $fav_gross = $settings->favicon_big ?: $settings->favicon_small;

    if ($fav_klein) {
        foreach ([16, 32] as $px) { ?>
    <link rel="icon" type="image/png" sizes="<?php echo "{$px}x{$px}"; ?>" href="<?php echo $fav_klein->size($px, $px)->url; ?>">
        <?php }
    }
    if ($fav_gross) { ?>
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo $fav_gross->size(192, 192)->url; ?>">
    <?php }
    // iOS: eigenes Bild mit Hintergrund, sonst das große
    $fav_ios = $settings->favicon_ios ?: $fav_gross;
    if ($fav_ios) { ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $fav_ios->size(180, 180)->url; ?>">
    <?php }

    /**
     * Das Bild fuers Teilen (og:image) - das Headerbild der Seite
     *
     * Hier stand frueher $page->keyvisual: ein Feld, das es nicht gibt. Die
     * Bedingung war damit immer falsch, und jede Seite zeigte beim Teilen
     * denselben Rueckfall. In LOG ist das ein halbes Jahr niemandem
     * aufgefallen, weil ein Bild ja erscheint - nur eben ueberall dasselbe.
     *
     * Gesucht wie im Headerbild selbst, mit keyvisualQuelle() aus
     * module/seite/headerbild/funktionen.php: eigenes Bild, sonst das der
     * Eltern. Ohne Bilderpool — dessen Bild wird zufällig gewählt und
     * stimmte mit dem Headerbild ohnehin selten überein. Genommen wird das
     * erste Bild. Ohne den Baustein gleich der Rückfall unten.
     */
    $og_bild = null;

    if ($og_headerbild = bausteinPfad('headerbild')) {
        include_once $og_headerbild . 'funktionen.php';
        $og_seite = keyvisualQuelle($page);

        if ($og_seite) {
            foreach ($og_seite->get(keyvisualFeld($og_seite)) as $og_eintrag) {
                if ($og_eintrag->keyvisual_image && $og_eintrag->keyvisual_image->count()) {
                    $og_bild = $og_eintrag->keyvisual_image->first;
                    break;
                }
            }
        }
    }

    // Rueckfall: das Bild zum Teilen aus den Einstellungen, meist das Logo.
    if (!$og_bild && $settings->og_image) $og_bild = $settings->og_image;

    if ($og_bild) {
        $og_fassung = $og_bild->size(1200, 630);
        ?>
        <link rel="image_src" href="<?php echo $og_fassung->httpUrl; ?>">
        <meta property="og:image" content="<?php echo $og_fassung->httpUrl; ?>"/>
        <?php
        // MIME-Typ: "jpg" ist keiner, richtig ist image/jpeg
        $og_typen = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
        $og_typ   = $og_typen[strtolower($og_fassung->ext)] ?? '';
        if ($og_typ) { ?>
        <meta property="og:image:type" content="<?php echo $og_typ; ?>"/>
        <?php } ?>
        <meta property="og:image:width" content="1200"/>
        <meta property="og:image:height" content="630"/>
        <meta property="og:image:alt" content="<?php echo $og_bild->description ? $sanitizer->entities1($og_bild->description) : $site_name_html; ?>"/>
        <?php /* X, LinkedIn & Co.: Vorschau mit großem Bild statt Briefmarke */ ?>
        <meta name="twitter:card" content="summary_large_image" />
        <?php
    }
    ?>

    <?php /* Canonical Tag */ ?><link rel="canonical" href="<?php echo $page->httpUrl; ?>" />
    <?php
    /**
     * Sprachfassungen verknüpfen (hreflang)
     *
     * Ohne diese Zeilen sind zwei Sprachfassungen für Google zwei fremde
     * Seiten mit demselben Inhalt. Mit ihnen weiß es, dass es dieselbe
     * Seite in zwei Sprachen ist, und zeigt dem Leser die passende.
     *
     * Drei Regeln, an denen es sonst scheitert:
     * - Jede Fassung listet ALLE auf, sich selbst eingeschlossen.
     * - Die Verweise müssen gegenseitig sein. Zeigt die englische Seite
     *   auf die deutsche, aber nicht umgekehrt, ignoriert Google beide.
     * - Absolute Adressen, keine relativen.
     *
     * x-default ist die Fassung für alle, auf die keine Sprache passt —
     * hier die Standardsprache.
     *
     * viewable() statt einer festen Liste: Eine Seite kann im Backend je
     * Sprache abgeschaltet sein. Auf eine Adresse zu verweisen, die dann
     * 404 liefert, wäre schlimmer als gar kein Verweis.
     *
     * Bei einsprachigen Projekten gibt der Block nichts aus.
     */
    if (isset($languages) && $languages && $languages->count() > 1) {
        foreach ($languages as $sprache) {
            if (!$page->viewable($sprache)) continue;
            $hreflang = $sprache->isDefault() ? $standardsprache : $sprache->name;
            ?>
    <link rel="alternate" hreflang="<?php echo $hreflang; ?>" href="<?php echo $page->localHttpUrl($sprache); ?>" />
            <?php if ($sprache->isDefault()) { ?>
    <link rel="alternate" hreflang="x-default" href="<?php echo $page->localHttpUrl($sprache); ?>" />
            <?php }
        }
    }

    /* Strukturierte Daten - gibt nur auf der Startseite etwas aus */
    include("structured-data.php");
    ?>
    <?php /* Dem HTML-Tag die Klasse "js" hinzufügen — nicht ersetzen,
             sonst gingen andere Klassen am <html> verloren */ ?><script>document.documentElement.classList.add("js")</script>
    <?php /* Webmaster Tools */ if ($settings->tec->google_verification != "") { ?><meta name="google-site-verification" content="<?php echo $settings->tec->google_verification ?>" /><?php } ?>

    <?php
    /**
     * Schriften vorladen
     *
     * Ohne diese Zeilen entdeckt der Browser die Schriften erst, wenn er
     * das CSS gelesen hat — eine Runde zu spät. Welche Dateien, steht in
     * fonts/vorladen.php, neben den Schriftdateien.
     *
     * crossorigin ist Pflicht, auch bei Dateien vom eigenen Server:
     * Schriften werden immer im anonymen Modus geladen. Fehlt es, lädt
     * der Browser sie ein zweites Mal — der Preload wäre dann schädlich
     * statt nützlich.
     */
    $vorladen = require __DIR__ . '/fonts/vorladen.php';
    foreach ($vorladen as $schrift) {
        if (!is_file(__DIR__ . '/fonts/' . $schrift)) continue;
        ?>
    <link rel="preload" href="<?php echo $template; ?>fonts/<?php echo $schrift; ?>" as="font" type="font/woff2" crossorigin>
    <?php } ?>

    <?php /* CSS */ ?><link rel="stylesheet" href="<?php echo $template; ?><?=versionsverwaltung ('min/style.css')?>">


</head>