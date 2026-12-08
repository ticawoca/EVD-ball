<?php

namespace ProcessWire;

/**
 * Buttons — Aussehen von .button und die Klassen für Links im Textfeld
 *
 * Das Aussehen steht in _buttons.scss. Die Klasse .button benutzen auch
 * andere Bausteine (Kontakt-Button, Teaser, Bildtext, Headerbild-Text,
 * Absendeknopf der Formulare). Wer den Ordner löscht, nimmt ihnen das
 * Aussehen mit.
 */

return [

    /**
     * Klassen, die im Link-Dialog der Textfelder zur Wahl stehen, je eine
     * Checkbox mit dem Klassennamen. modul-ProcessPageEditLink.php trägt sie in
     * ProcessPageEditLink ein ("Class select options"), ready.php zeigt
     * sie im Reiter "Link" unter "Darstellung" statt versteckt unter
     * "Eigenschaften".
     *
     * Weitere Varianten ergänzen, z. B. 'button-hell', und das Aussehen
     * dazu in _buttons.scss schreiben. Mehrere Klassen lassen sich
     * kombinieren.
     */
    'link-klassen' => ['button'],

];
