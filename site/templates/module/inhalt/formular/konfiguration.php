<?php

namespace ProcessWire;

/**
 * Formular-Baustein
 *
 * 'formular': Voreinstellung, welches FormBuilder-Formular ausgegeben wird.
 * Im Backend wählt der Redakteur das Formular je Baustein aus — die
 * Auswahlliste liest ready.php live aus FormBuilder. Diese Zeile greift
 * nur dort, wo nichts gewählt wurde oder das gewählte Formular in
 * FormBuilder gelöscht ist.
 *
 * Standard ist leer: ohne gültige Auswahl erscheint nichts, statt dass
 * stillschweigend ein anderes Formular einspringt. Gibt es das genannte
 * Formular nicht, erscheint ebenfalls nichts.
 */

return [

    // Name des Formulars in FormBuilder, z. B. 'contact'; leer = kein Rückfall
    'formular' => '',

    /**
     * Einverständnis-Häkchen: In dessen Text wird das genannte Wort auf die
     * Datenschutzseite verlinkt (ready.php). Gilt für jedes Formular mit
     * einem Häkchen dieses Namens. Wort leer lassen = kein Link.
     */
    'datenschutz-feld' => 'datenschutz',
    'datenschutz-wort' => '',

    /**
     * Eigener Pfeil, eine SVG-Datei aus img/ (nach rechts zeigend).
     * null: $pfeil aus scss/einstellungen/_design.scss.
     */
    'pfeil' => null,

];
