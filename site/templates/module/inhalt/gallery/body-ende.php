<?php

namespace ProcessWire;

/**
 * Baustein "Galerie" — Skripte am Ende der Seite
 *
 * Wird von footer.php über den Platz "body-ende" eingebunden. Lädt
 * GLightbox nur, wenn auf der Seite eine Galerie steht (render.php
 * setzt $galerie_skript).
 */

if (empty($galerie_skript)) return;

script_once('min/glightbox-bundle.js');
script_once('min/gallery.js');
