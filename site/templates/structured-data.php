<?php

namespace ProcessWire;

/**
 * Strukturierte Daten (JSON-LD)
 *
 * Nur auf der Startseite, je Sprache eine Ausgabe. Alles andere bleibt
 * ohne Markup: Strukturierte Daten sollen beschreiben, was auf der Seite
 * tatsächlich steht, nicht jede Seite dekorieren.
 *
 * Zwei Knoten, weil schema.org zwischen Website und Herausgeber trennt:
 *
 *   WebSite          die Website
 *     -> publisher   Organization = das Unternehmen
 *
 * Wozu das gut ist: Den Namen, den Google in der Suche über dem Treffer
 * anzeigt ("Site Name"), bestimmt Google selbst. Als stärkstes Signal
 * nennt Google die WebSite-Daten der Startseite, danach og:site_name und
 * den <title>. $site_name kommt aus head.php — beide Signale müssen
 * denselben Wert haben.
 *
 * ---------------------------------------------------------------------
 * JEDES FELD WIRD GEPRÜFT, BEVOR ES BENUTZT WIRD
 *
 * Das Adress-Modul ist von Projekt zu Projekt anders bestückt: Was es
 * gibt, steht in module/seite/adresse/konfiguration.php, und selbst ein
 * vorhandenes Feld kann leer sein. Das Modul kann auch ganz fehlen.
 *
 * Deshalb fragt dieses Skript erst die Konfiguration, ob es ein Feld
 * überhaupt gibt, und dann den Wert. Ein halb gefülltes Markup ist
 * schlechter als eines, das den Punkt weglässt: Google prüft die Angaben
 * gegen andere Quellen, und eine leere oder falsche Anschrift schadet
 * mehr, als sie nützt.
 *
 * Bei den Social-Media-Kanälen ist das besonders wichtig — der Katalog
 * kennt sieben, die wenigsten Projekte nutzen mehr als zwei.
 * ---------------------------------------------------------------------
 *
 * Anderswo: Die Brotkrumen-Navigation bringt ihr BreadcrumbList-Markup
 * selbst mit, in module/seite/breadcrumb/nach-header.php — direkt neben der
 * Schleife, die die sichtbare Spur baut. Das JobPosting einer Stelle
 * steht in module/inhalt/karriere/stellen-daten.php und nimmt die
 * Organisation von hier.
 *
 * Bewusst NICHT enthalten:
 * - Produkte und Leistungen: ohne Preise, Verfügbarkeit oder Bewertungen
 *   trägt Product/Service nichts bei, was Google nutzen könnte.
 * - LocalBusiness: passt zu Geschäften mit Publikumsverkehr und
 *   Öffnungszeiten. Für einen Zulieferer oder ein Büro ist Organization
 *   der ehrlichere Typ. Wer Ladengeschäft ist, kann hier umstellen.
 *
 * Prüfen: validator.schema.org
 *
 * Eingebunden aus head.php. Erwartet $site_name und $root.
 */

/* ---------------------------------------------------------------------
 * Was dieses Projekt an Adressdaten hat
 * ------------------------------------------------------------------ */

$sd_ordner        = bausteinPfad('adresse') ?? '/kein-adress-modul/';
$sd_konfig_datei  = $sd_ordner . 'konfiguration.php';
$sd_katalog_datei = $sd_ordner . 'katalog.php';

$sd_konfig  = is_file($sd_konfig_datei)  ? require $sd_konfig_datei  : [];
$sd_katalog = is_file($sd_katalog_datei) ? require $sd_katalog_datei : [];

// Ohne das Adress-Modul gibt es nur die Website selbst zu beschreiben.
$sd_adressen = (isset($settings_address) && $settings_address instanceof Page)
    ? $settings_address : null;

/**
 * Feldwerte für JSON aufbereiten: ProcessWire liefert Textfelder
 * HTML-formatiert ("&amp;"), im JSON gehört das Zeichen selbst hinein.
 */
$sd_text = function ($wert) {
    $wert = preg_replace('/<(br|p|div|li)[^>]*>/i', ' ', (string) $wert);
    $wert = html_entity_decode(strip_tags($wert), ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $wert));
};

/**
 * Einen Wert holen - aber nur, wenn das Projekt das Feld überhaupt
 * vorsieht. $gruppe ist der Name aus konfiguration.php ("adresse",
 * "kontakt"), $behaelter das Unterfeld in ProcessWire.
 */
$sd_wert = function ($gruppe, $behaelter, $name) use ($sd_adressen, $sd_konfig, $sd_text) {
    if (!$sd_adressen) return '';
    if (!isset($sd_konfig[$gruppe]) || !in_array($name, $sd_konfig[$gruppe], true)) return '';
    $teil = $sd_adressen->get($behaelter);
    if (!$teil) return '';
    return $sd_text($teil->get($name));
};

/* ---------------------------------------------------------------------
 * Die Firma gibt es nur einmal
 *
 * Das @id ist der Name, unter dem schema.org ein Ding wiedererkennt.
 * Stünde hier die Adresse der jeweiligen Sprachfassung, gäbe es zwei
 * Firmen: eine unter "/#organization" und eine unter "/en/#organization".
 * Deshalb hängt die Organisation an der Wurzel der Standardsprache.
 *
 * Die WebSite bleibt je Sprache eine eigene - das sind tatsächlich zwei
 * Fassungen derselben Website, und inLanguage sagt, welche man vor sich
 * hat.
 * ------------------------------------------------------------------ */

$sd_home         = $root->httpUrl;
$sd_home_default = $sd_home;

if (isset($languages) && $languages && $languages->count() > 1) {
    $sd_standard = $languages->get('default');
    if ($sd_standard && $sd_standard->id) {
        $sd_home_default = $root->localHttpUrl($sd_standard);
    }
}

$sd_sprache = (isset($user) && $user->language && !$user->language->isDefault())
    ? $user->language->name
    : ($config->standardsprache ?? 'de');

$sd_website = [
    '@type'      => 'WebSite',
    '@id'        => $sd_home . '#website',
    'url'        => $sd_home,
    'name'       => $sd_text($site_name),
    'inLanguage' => $sd_sprache,
];

/* ---------------------------------------------------------------------
 * Die Organisation
 * ------------------------------------------------------------------ */

$sd_firma = $sd_wert('adresse', 'address', 'company');
if ($sd_firma === '') $sd_firma = $sd_text($site_name);

$sd_org = [
    '@type' => 'Organization',
    '@id'   => $sd_home_default . '#organization',
    'name'  => $sd_firma,
    'url'   => $sd_home_default,
];

/**
 * Logo: das Bild aus den Einstellungen, dasselbe wie für og:image.
 * Google erwartet eine Rastergrafik, ein SVG aus dem Template scheidet
 * damit aus.
 */
if ($settings->og_image) {
    $sd_org['logo'] = [
        '@type' => 'ImageObject',
        'url'   => $settings->og_image->httpUrl,
    ];
}

/**
 * Anschrift. Das Feld "city" enthält Postleitzahl und Ort in einer
 * Zeile; schema.org will beides getrennt. Passt das Muster nicht, bleibt
 * der ganze Wert als Ort stehen - lieber unvollständig als falsch
 * zerlegt.
 */
$sd_strasse = $sd_wert('adresse', 'address', 'street');
$sd_ort     = $sd_wert('adresse', 'address', 'city');

if ($sd_strasse !== '' || $sd_ort !== '') {
    $sd_adresse = ['@type' => 'PostalAddress'];

    if ($sd_strasse !== '') $sd_adresse['streetAddress'] = $sd_strasse;

    if (preg_match('/^(\d{4,5})\s+(.+)$/u', $sd_ort, $sd_treffer)) {
        $sd_adresse['postalCode']      = $sd_treffer[1];
        $sd_adresse['addressLocality'] = $sd_treffer[2];
    } elseif ($sd_ort !== '') {
        $sd_adresse['addressLocality'] = $sd_ort;
    }

    /**
     * addressCountry erwartet das Länderkürzel nach ISO 3166-1, nicht den
     * ausgeschriebenen Namen. Der Katalog kennt kein Länderfeld; legt ein
     * Projekt eines an ("country"), wird es hier übersetzt. Steht dort
     * etwas Unbekanntes, wandert der Wert unverändert hinein - lieber ein
     * ungewöhnlicher Eintrag als ein falsches Land.
     */
    $sd_laender = [
        'deutschland' => 'DE', 'germany' => 'DE', 'de' => 'DE',
        'österreich'  => 'AT', 'oesterreich' => 'AT', 'austria' => 'AT', 'at' => 'AT',
        'schweiz'     => 'CH', 'switzerland' => 'CH', 'ch' => 'CH',
    ];
    $sd_land = $sd_wert('adresse', 'address', 'country');
    if ($sd_land !== '') {
        $sd_adresse['addressCountry'] = $sd_laender[mb_strtolower($sd_land, 'UTF-8')] ?? $sd_land;
    }

    $sd_org['address'] = $sd_adresse;
}

$sd_telefon = $sd_wert('kontakt', 'contact', 'phone');
if ($sd_telefon !== '') $sd_org['telephone'] = $sd_telefon;

// Keine E-Mail-Adresse: Hier stünde sie im Klartext und machte den
// Schutz durch email() (_basis/funktionen.php) wertlos. Google braucht
// sie für den Firmeneintrag nicht; Telefon und Adresse genügen.

/**
 * sameAs verweist auf dasselbe Unternehmen anderswo im Netz.
 *
 * Die Schleife geht über die Netzwerke, die dieses Projekt vorsieht, in
 * der Reihenfolge aus konfiguration.php - dieselbe Quelle wie der Footer.
 * Ein Netzwerk kommt nur mit, wenn es konfiguriert ist UND ein Wert
 * darinsteht, der nach einer Adresse aussieht. Ein "facebook.de/…" ohne
 * http wäre für schema.org kein Verweis, sondern Text.
 */
$sd_profile = [];

if ($sd_adressen && !empty($sd_konfig['socialmedia']) && !empty($sd_katalog['socialmedia'])) {
    $sd_kanaele = $sd_adressen->get('socialmedia');

    if ($sd_kanaele) {
        foreach ($sd_konfig['socialmedia'] as $sd_netzwerk) {
            $sd_eintrag = $sd_katalog['socialmedia'][$sd_netzwerk] ?? null;
            if (!$sd_eintrag) continue;

            $sd_url = trim((string) $sd_kanaele->get($sd_eintrag['feld']));
            if ($sd_url === '' || !preg_match('#^https?://#i', $sd_url)) continue;

            $sd_profile[] = $sd_url;
        }
    }
}

if ($sd_profile) $sd_org['sameAs'] = $sd_profile;

/* ---------------------------------------------------------------------
 * Ausgabe
 *
 * publisher erst hier, damit die Organisation vollständig ist.
 * ------------------------------------------------------------------ */

/**
 * Ins Markup nur auf der Startseite. Berechnet wird die Organisation aber
 * überall: Das JobPosting einer Stelle braucht sie ausgeschrieben
 * (module/inhalt/karriere/stellen-daten.php).
 */
if ($page->id !== $root->id) return;

$sd_website['publisher'] = ['@id' => $sd_org['@id']];

$sd_daten = [
    '@context' => 'https://schema.org',
    '@graph'   => [$sd_website, $sd_org],
];

echo "\n    " . '<script type="application/ld+json">'
   . json_encode($sd_daten, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
   . '</script>' . PHP_EOL;
