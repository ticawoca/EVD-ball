<?php

namespace ProcessWire;

/**
 * Schriftdateien, die head.php vorlädt
 *
 * Liegt in fonts/ neben den Schriftdateien und nicht in scss/: head.php
 * liest die Liste bei jedem Aufruf, scss/ dagegen braucht der Server
 * nicht und darf dort fehlen. Sie muss zu scss/einstellungen/
 * _schriften.scss passen: Hier nur Dateien eintragen, die dort per
 * @font-face eingebunden sind. Eine Datei, die es in fonts/ nicht gibt,
 * überspringt head.php.
 *
 * Nur die Schnitte, die oben auf der Seite wirklich vorkommen. Mehr als
 * zwei sind selten richtig: Jede Zeile hier drängelt sich vor die
 * anderen Dateien.
 */

return [
    'figtree-latin-400-normal.woff2',
    'figtree-latin-600-normal.woff2',
    'parisienne-latin-400-normal.woff2',
];
