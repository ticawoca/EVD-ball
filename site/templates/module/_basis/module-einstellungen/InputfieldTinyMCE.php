<?php

namespace ProcessWire;

/**
 * Editor (TinyMCE, Core) — was nur am Modul einstellbar ist
 *
 * Was je Feld gilt (Toolbar, Formate, Höhe), steht in
 * module/_basis/editor.php. Hier:
 *
 *   content_css   Vorschau im Editor wie auf der Seite (scss/editor.scss,
 *                 von CodeKit nach min/editor.css)
 *   optionals     Einstellungen, die je Feld gelten dürfen. Ohne Eintrag
 *                 verwirft TinyMCE den Wert am Feld still.
 *                 settingsJSON: Format-Menü und Höhe (editor.php),
 *                 imageFields: Bilderfeld für Drag & Drop (body)
 *   menubar …     schlanke Menüs: keine Schriftart, -größe, -farbe
 */

return [
    'content_css'       => 'custom',
    'content_css_url'   => '/site/templates/min/editor.css',
    'optionals'         => ['settingsJSON', 'imageFields'],
    'imageFields'       => ['image'],
    'contextmenu'       => 'pwlink unlink pwimage lists removeformat codesample',
    'menubar'           => '',
    'removed_menuitems' => 'newdocument fontfamily fontsize lineheight forecolor backcolor hr italic underline strikethrough superscript subscript pre blockquote',
    'invalid_styles'    => 'font-size font-family line-height table|tr|td=height blockquote pre',
    'lang_default'      => 'de',
];
