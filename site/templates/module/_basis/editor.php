<?php

namespace ProcessWire;

/**
 * Editor-Konfiguration für alle Editor-Felder (TinyMCE)
 *
 * Benutzung in einer migrate.php:
 *
 *   $editor = require __DIR__ . '/../../_basis/editor.php';
 *   $rm->createField('mein_text', textFeldtyp('FieldtypeTextarea'), array_merge(
 *       $editor['basis'],
 *       $editor['formate']['standard'],
 *       ['label' => 'Mein Text']
 *   ));
 *
 * Der Sinn: Beim Klicken im Backend müsste eine zusätzliche h6 in jedem
 * Feld einzeln nachgezogen werden. Deshalb hat man Felder oft geteilt,
 * obwohl sie der Sache nach getrennt gehören. Hier ist es eine Zeile im
 * passenden Formatsatz, egal wie viele Felder ihn benutzen.
 *
 * Mehrere Sätze, weil die Felder sich tatsächlich unterscheiden sollen:
 * "body" darf nur h2 und h3, "accordion_body" jede Ebene darunter. Das
 * ist eine gewollte Trennung — deshalb eigene Sätze und kein Kompromiss.
 *
 * Bis November 2026 war das CKEditor 4 (keine freien Sicherheitsupdates
 * mehr). Dessen Schlüssel (formatTags, contentsCss, customOptions …)
 * räumt site/migrate.php von den Feldern.
 *
 * ACHTUNG bei Ergänzungen: ProcessWire schreibt jeden Schlüssel ans Feld,
 * auch einen, den der Editor nie liest. Im Zweifel in
 * wire/modules/Inputfield/InputfieldTinyMCE nachsehen. Was nur
 * modulweit gilt (Inhalts-CSS, welche Einstellungen je Feld erlaubt
 * sind), setzt site/migrate.php am Modul InputfieldTinyMCE.
 */

// h1 im Fließtext nur, wenn das Headerbild keine ausgibt — siehe "ZUR h1"
$headerbild = bausteinKonfiguration('headerbild');
$h1_im_text = !bausteinPfad('headerbild') || ($headerbild['variante'] ?? '') !== 'bild-text';

/**
 * Eigene Absatzformate: Name => [Bezeichnung, TinyMCE-Format]
 *
 * "einleitung" ist ein Absatz mit größerer Schrift (Stil in
 * scss/basis/_typografie.scss und scss/editor.scss). Freigegeben wird
 * ein Format je Satz unten unter "formate".
 */
$eigeneFormate = [
    'einleitung' => ['Einleitung', ['block' => 'p', 'classes' => 'einleitung']],
];

// Bezeichnungen im Format-Menü für die Standard-Elemente
$bezeichnungen = ['p' => 'Absatz'];
foreach (range(1, 6) as $n) $bezeichnungen["h$n"] = "Überschrift $n";

/**
 * Weitere TinyMCE-Einstellungen, als JSON am Feld (settingsJSON)
 *
 * Die Fläche wächst mit dem Inhalt (Plugin autoresize), mindestens so
 * hoch wie min_height. Die Obergrenze (85 % der Fensterhöhe) setzt
 * module/_basis/admin-editor.js, sie hängt vom Fenster ab.
 */
$json = function (array $zusatz = []): string {
    return json_encode(array_merge([
        'min_height'               => 250,
        'autoresize_bottom_margin' => 20,
        // Format-Menü schlicht, ohne Vorschau der Schriftgrößen
        'preview_styles'           => false,
    ], $zusatz), JSON_UNESCAPED_UNICODE);
};

/**
 * Baut aus einer Liste erlaubter Formate die Einstellungen für das
 * Format-Menü (Knopf "blocks" in der Toolbar).
 *
 * Formate mit Klasse VOR ihrem schlichten Gegenstück: Das Menü zeigt das
 * erste passende, und "p" passt auch auf <p class="einleitung"> — die
 * Auswahl spränge sonst zurück.
 */
$formatSatz = function (array $formate) use ($eigeneFormate, $bezeichnungen, $json): array {
    $menue   = [];
    $zusatz  = [];
    foreach ($formate as $format) {
        if (isset($eigeneFormate[$format])) {
            [$titel, $definition] = $eigeneFormate[$format];
            $zusatz[$format] = $definition;
        } else {
            $titel = $bezeichnungen[$format];
        }
        $menue[] = "$titel=$format";
    }
    $einstellungen = ['block_formats' => implode('; ', $menue)];
    // add_formats ergänzt die Formate von ProcessWire, statt sie zu ersetzen
    if ($zusatz) $einstellungen['add_formats'] = $zusatz;
    return ['settingsJSON' => $json($einstellungen)];
};

return [

    // Gilt für jedes Editor-Feld
    'basis' => [
        'inputfieldClass' => 'InputfieldTinyMCE',
        'contentType'     => 1,
        // spellcheck: Rechtschreibprüfung des Browsers. Das Wörterbuch der
        // Standardsprache ($config->standardsprache, site/init.php) wählt
        // admin-editor.js über lang an der Editorfläche.
        'features'        => ['toolbar', 'stickybars', 'spellcheck', 'purifier', 'imgUpload', 'imgResize', 'pasteFilter'],
        'plugins'         => [
            'autolink', 'autoresize', 'charmap', 'code', 'link', 'lists',
            'nonbreaking', 'pwimage', 'pwlink', 'visualchars',
        ],
        'settingsJSON'    => $json(),
    ],

    // Für die kleinen Felder, die nur "fett" können (Teaser, Bild + Text)
    'klein' => [
        'features'     => ['toolbar', 'spellcheck', 'purifier', 'pasteFilter'],
        'plugins'      => ['autoresize'],
        'toolbar'      => 'bold removeformat',
        'settingsJSON' => $json(['min_height' => 120]),
    ],

    /**
     * Erlaubte Absatzformate. Ein Feld wählt einen Satz aus.
     *
     * Der Satz füllt das Format-Menü im Editor (block_formats) — es ist
     * die einzige Stelle, an der die erlaubten Ebenen wirklich stehen.
     * Ohne den Knopf "blocks" in der Toolbar des Feldes bleibt der Satz
     * allerdings unsichtbar; beides gehört zusammen.
     *
     * ZUR h1: Jede Seite braucht genau eine. Woher sie kommt, entscheidet
     * die Variante des Headerbilds (module/seite/headerbild/konfiguration.php):
     *
     *   'bild-text'  Das Headerbild gibt sie aus — die eigene Headline
     *                oder sonst den Seitentitel (slide-text.php). Im
     *                Fließtext fehlt h1 dann im Format-Menü; eine zweite
     *                wäre falsch.
     *   'bild'       (oder gar kein Headerbild) Das Kit gibt sonst
     *                nirgends eine h1 aus. Der Fließtext ist die einzige
     *                Quelle, h1 steht deshalb im Satz "standard". Nimmt
     *                man sie dort heraus, hat die Seite keine — das ist
     *                einem Folgeprojekt schon passiert.
     *
     * Die Formate stehen am Feld. Nach dem Umstellen der Variante also
     * die Migrationen laufen lassen (site/migrate.php anfassen). Schon
     * eingegebene h1 bleiben im Text, lassen sich aber nicht mehr wählen.
     * Templates mit eigenem Kopf (Tag "EigenerKopf") teilen sich "body"
     * mit allen anderen — ihr Kopf sollte die h1 deshalb selbst ausgeben.
     *
     * In den Bausteinen mit eigener Gliederung (Akkordeon, Leistungen)
     * bleibt h1 immer draußen. Dort wäre sie falsch: Diese Blöcke stehen
     * unter der Seitenüberschrift, nicht an ihrer Stelle.
     */
    'formate' => [

        // Fließtext im Seiteninhalt — h1 nur ohne Text im Headerbild
        'standard' => $formatSatz($h1_im_text
            ? ['einleitung', 'p', 'h1', 'h2', 'h3']
            : ['einleitung', 'p', 'h2', 'h3']),

        // Wie "standard", nur ohne Einleitung und nie mit h1 (News)
        'einfach' => $formatSatz(['p', 'h2', 'h3']),

        // Jede Ebene unter h1 — für Texte in Bausteinen, die eigene
        // Gliederung mitbringen
        'voll' => $formatSatz(['p', 'h2', 'h3', 'h4', 'h5', 'h6']),

        // Alle Ebenen samt h1 — nur für die importierten Rechtstexte
        // (Baustein seite/it-recht), die ihre Gliederung fertig mitbringen
        'recht' => $formatSatz(['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6']),

    ],

];
