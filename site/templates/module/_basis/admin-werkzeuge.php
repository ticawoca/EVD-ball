<?php

namespace ProcessWire;

/**
 * Kleine Backend-Helfer, Ersatz für AdminOnSteroids
 *
 * Eingebunden von site/ready.php, nur im Backend. Nur das, was wir an
 * AOS wirklich benutzt haben; alles über Core-Hooks, ohne fremdes Modul:
 *
 *   - Seitenbaum: ID hochgestellt hinter dem Titel (nur Superuser)
 *   - Seiteneditor: Menü an jedem Feld mit Links zu Feld, Feld im
 *     Template-Kontext und Template (nur Superuser)
 *   - Bilder: Knopf "Herunterladen" am Bild und beim Bearbeiten
 *   - SEO-Liste (Lister Pro) in der Reihenfolge des Seitenbaums
 *
 * Speichern mit Strg/Cmd+S steht in admin-tastatur.js.
 */

$user = wire()->user;


/* ---------------------------------------------------------------------
 * Seitenbaum: ID hochgestellt hinter dem Titel
 * ------------------------------------------------------------------ */

if ($user->isSuperuser()) {
    wire()->addHookAfter('ProcessPageListRender::getPageLabel', function (HookEvent $e) {
        $seite = $e->arguments(0);
        $optionen = $e->arguments(1) ?: [];
        // Ohne Markup (z. B. Seitenauswahl in Feldern): nichts anhängen
        if (!empty($optionen['noTags'])) return;
        $e->return .= "<sup class='typ-seiten-id'>{$seite->id}</sup>";
    });
}


/* ---------------------------------------------------------------------
 * Seiteneditor: Links zu Feld und Template
 *
 * Als Header-Aktion des Cores (Menü am Feldkopf, wie das Zahnrad bei
 * Repeatern), daher auch in nachgeladenen Repeater- und Matrix-
 * Elementen. In einem Repeater-Element ist das Template ein internes
 * (repeater_…); verlinkt wird dann das der bearbeiteten Seite.
 * ------------------------------------------------------------------ */

if ($user->isSuperuser()) {
    wire()->addHookAfter('Inputfield::renderReadyHook', function (HookEvent $e) {
        /** @var Inputfield $if */
        $if = $e->object;
        $feld = $if->hasField;
        $seite = $if->hasPage;
        if (!$feld instanceof Field || !$seite instanceof Page || !$seite->id) return;
        if (!wire()->process instanceof ProcessPageEdit) return;
        if ($if->getSetting('typLinks')) return;  // kann mehrfach laufen
        $if->set('typLinks', true);

        $setup = wire()->config->urls->admin . 'setup/';
        $template = $seite instanceof RepeaterPage ? $seite->getForPageRoot()->template : $seite->template;
        $eintraege = [[
            'label'  => "Feld „{$feld->name}“",
            'icon'   => 'cube',
            'href'   => "{$setup}field/edit?id={$feld->id}",
            'target' => '_blank',
        ]];
        if (!$seite instanceof RepeaterPage) {
            $eintraege[] = [
                'label'  => "Feld im Template „{$template->name}“",
                'icon'   => 'cubes',
                'href'   => "{$setup}field/edit?id={$feld->id}&fieldgroup_id={$template->fieldgroup->id}",
                'target' => '_blank',
            ];
        }
        $eintraege[] = [
            'label'  => "Template „{$template->name}“",
            'icon'   => 'cogs',
            'href'   => "{$setup}template/edit?id={$template->id}",
            'target' => '_blank',
        ];

        $if->addHeaderAction([
            'name'       => 'typ-links',
            'icon'       => 'fa-wrench',
            'tooltip'    => 'Feld und Template bearbeiten',
            'menuAction' => 'click',
            'menuItems'  => $eintraege,
        ]);
    });
}


/* ---------------------------------------------------------------------
 * Bilder herunterladen
 *
 * Umsortieren per Ziehen kann das Bildfeld selbst. Das Herunterladen
 * fehlt: Ein Klick aufs Bild öffnet es nur zum Ansehen.
 * ------------------------------------------------------------------ */

$herunterladen = function (Pageimage $bild, string $klasse, bool $mitText): string {
    $titel = 'Herunterladen';
    $text = wireIconMarkup('download') . ($mitText ? " $titel" : '');
    return "<a href='{$bild->url}' download='{$bild->basename}' class='$klasse' title='$titel'>$text</a>";
};

// Symbol am Vorschaubild (erscheint beim Überfahren)
wire()->addHookAfter('InputfieldImage::getImageThumbnailActions', function (HookEvent $e) use ($herunterladen) {
    $aktionen = $e->return;
    $aktionen['typ-download'] = $herunterladen($e->arguments(0), $e->arguments(3), false);
    $e->return = $aktionen;
});

// Knopf neben Zuschneiden, Fokus, Varianten
wire()->addHookAfter('InputfieldImage::getImageEditButtons', function (HookEvent $e) use ($herunterladen) {
    $knoepfe = $e->return;
    $knoepfe['typ-download'] = $herunterladen($e->arguments(0), $e->arguments(3), true);
    $e->return = $knoepfe;
});


/* ---------------------------------------------------------------------
 * SEO-Liste (Lister "seo", module-einstellungen/ProcessPageListerPro.php)
 * in der Reihenfolge des Seitenbaums
 *
 * Ein Selektor kann das nicht: Der Baum ist verschachtelt (Seite, dann
 * ihre Kinder, dann die nächste Seite). Deshalb alle Treffer holen, nach
 * der Kette der Sortier-Positionen ordnen und erst dann die Seite der
 * Liste herausschneiden. Die Liste ist klein (nur Seiten mit SEO-Reiter).
 *
 * Nur bei der Standard-Sortierung: Klickt man eine Spalte an, gilt die.
 * ------------------------------------------------------------------ */

wire()->addHookAfter('ProcessPageLister::findResults', function (HookEvent $e) {
    if (wire()->page->name !== 'seo') return;
    $selektor = (string) $e->arguments(0);
    if (preg_match('/\bsort=(?!sort\b)/', $selektor)) return;

    $start = preg_match('/\bstart=(\d+)/', $selektor, $m) ? (int) $m[1] : 0;
    $limit = preg_match('/\blimit=(\d+)/', $selektor, $m) ? (int) $m[1] : 0;
    $ohne  = trim(preg_replace('/\b(start|limit|sort|get_total)=[^,]*,?\s*/', '', $selektor), ', ');
    $alle  = wire()->pages->find($ohne, ['allowCustom' => true]);

    // Schlüssel: Positionen von oben nach unten, die Startseite zuerst
    $schluessel = [];
    foreach ($alle as $seite) {
        $kette = [];
        foreach ($seite->parents('id!=1')->add($seite) as $glied) {
            if ($glied->id !== 1) $kette[] = sprintf('%05d', $glied->sort);
        }
        $schluessel[$seite->id] = implode('.', $kette);
    }
    asort($schluessel, SORT_STRING);

    $ergebnis = wire()->pages->newPageArray();
    $ids = array_keys($schluessel);
    foreach ($limit ? array_slice($ids, $start, $limit) : $ids as $id) $ergebnis->add($alle->get("id=$id"));
    $ergebnis->setTotal(count($ids));
    $ergebnis->setStart($start);
    $ergebnis->setLimit($limit);
    $e->return = $ergebnis;
});
