<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — Anmelde-Button in der Kopfzeile (Platz "im-header")
 *
 * Nur solange man sich anmelden kann, und nicht auf der Anmeldeseite selbst.
 */

$ball_ziel = ballAnmeldeseite();
if (ballAnmeldungOffen() && $ball_ziel->id && $page->id !== $ball_ziel->id) {
    $ball_text = ballZustand() === 'warteliste' ? 'Zur Warteliste' : 'Jetzt anmelden';
    echo '<a class="button ball-kopfbutton" href="' . $ball_ziel->url . '">' . $ball_text . '</a>';
}
