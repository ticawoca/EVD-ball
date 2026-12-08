<?php

/**
 * Baustein "Kontaktformular" — Ausgabe
 *
 * Das im Backend gewählte Formular, sonst der Standard aus
 * konfiguration.php, falls dort einer eingetragen ist. Sonst nichts.
 *
 * Erwartet $path (das Matrix-Element).
 */

$konfiguration = require __DIR__ . '/konfiguration.php';

// Gespeichert ist die FormBuilder-ID; zu einer geloeschten ID gibt es keinen Namen
$name = $path->formular_id ? (string) $forms->getFormNames((int) $path->formular_id) : '';
if ($name === '') $name = $konfiguration['formular'];

// Formular fehlt in FormBuilder (geloescht, umbenannt, nie angelegt): nichts ausgeben,
// sonst wirft render() eine Exception und die ganze Seite bricht ab
if ($name === '' || !$forms->isForm($name)) return;

/**
 * Erst rendern, dann nach dem Sprungwunsch sehen.
 *
 * Der Hook in ready.php (dieser Ordner) feuert waehrend $forms->render() — beim
 * Verarbeiten der Eingabe. Vorher gefragt, waere der Wert noch nicht da.
 */
$formular_html = $forms->render($name);

$springen = ($session->get('jumpToForm') === $name);
if ($springen) $session->remove('jumpToForm');
?>
<div id="formular-<?=$sanitizer->pageName($name)?>"<?php if ($springen) echo ' data-jump-to'; ?>>
    <?php echo $formular_html; ?>
</div>
