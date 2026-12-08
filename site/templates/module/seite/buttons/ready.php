<?php

namespace ProcessWire;

/**
 * Baustein "Buttons" — Link-Klassen sichtbar im Link-Dialog
 *
 * ProcessWire zeigt die Klassen ('link-klassen' in konfiguration.php) im
 * Reiter "Eigenschaften" des Link-Dialogs, den kaum jemand öffnet. Hier
 * wandern sie in den Reiter "Link", über "Link zu einer URL" — so
 * bleiben die Wege zum Ziel (URL, Seite, Unterseite, Datei) beisammen.
 * Seitenbaum, Anker und Dateien bleiben, wie sie sind.
 */

$wire->addHookAfter('ProcessPageEditLink::buildForm', function (HookEvent $e) {
    /** @var InputfieldForm $form */
    $form    = $e->return;
    $klassen = $form->getChildByName('link_class');
    $ziel    = $form->getChildByName('link_page_url');
    if (!$klassen || !$ziel) return;

    $klassen->getParent()->remove($klassen);
    $klassen->label       = 'Darstellung';
    $klassen->description = '';
    $klassen->icon        = 'hand-pointer-o';
    $klassen->columnWidth = 100;
    // vor die URL, unter den Linktext (falls der angezeigt wird)
    $ziel->getParent()->insertBefore($klassen, $ziel);
});
