<?php

namespace ProcessWire;

/**
 * Hanna-Code-Dialog im Editor (TinyMCE) — eingebunden über site/ready.php
 *
 * Ersatz für das Modul HannaCodeDialogTiny (0.1.2, nicht mehr gepflegt).
 * Das hat seine Einstellungen unter dem Namen des Eingabefelds gesucht,
 * der in Repeatern/Matrix "body_repeater1163" heißt — dort brach es das
 * Nachladen der Elemente.
 *
 * Hier hängt nichts am Namen: admin-hanna.js meldet sich über
 * InputfieldTinyMCE.onConfig/onSetup an, das gilt für jeden Editor,
 * auch für nachgeladene. Welcher Editor den Knopf bekommt, steht am
 * Feld selbst (Markierung unten).
 *
 *   - Knopf "Hanna-Code" am Ende der Toolbar: Liste der Codes, mit
 *     Attributen erst ein Dialog, sonst direkt eingefügt
 *   - Codes im Text farbig und nur als Ganzes löschbar;
 *     ein Klick darauf öffnet den Dialog zum Ändern
 *
 * Nur Felder, die TextformatterHannaCode benutzen — anderswo stünde der
 * Code als Rohtext auf der Seite. Codes mit "_" vorn bleiben aus der
 * Liste (interne Helfer).
 */

if (!$modules->isInstalled('TextformatterHannaCode')) return;
if (!in_array((string) $page->process, ['ProcessPageEdit', 'ProcessProfile'])) return;

// Codes und ihre Attribute (Vorgabewerte) für das Script
$hannaModul = $modules->get('TextformatterHannaCode');
$hannaCodes = [];
foreach ($hannaModul->hannaCodes()->getAll() as $code) {
    if (str_starts_with($code->name, '_')) continue;
    $hannaCodes[$code->name] = (object) $code->attrs();  // {} statt [] ohne Attribute
}
ksort($hannaCodes);
$hannaDaten = $modules->getModuleConfigData('TextformatterHannaCode');
$config->js('typHanna', [
    'auf'   => ($hannaDaten['openTag'] ?? '') ?: '[[',
    'zu'    => ($hannaDaten['closeTag'] ?? '') ?: ']]',
    'codes' => $hannaCodes,
]);

$hannaJs = 'module/_basis/admin-hanna.js';
$config->scripts->add($config->urls->templates . $hannaJs . '?v=' . filemtime($config->paths->templates . $hannaJs));

// Markierung am Editor-Feld: data-typ-hanna, wenn das Feld Hanna-Codes umsetzt
$wire->addHookAfter('InputfieldTinyMCE::renderReadyHook', function (HookEvent $e) {
    $feld = $e->object->hasField;
    if (!$feld instanceof Field) return;
    if (!in_array('TextformatterHannaCode', (array) $feld->textformatters)) return;
    $e->object->wrapAttr('data-typ-hanna', '1');
});
