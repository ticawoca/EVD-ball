<?php

/**
 * Seiten, auf die das Kit an vielen Stellen zugreift
 *
 * Fruehér standen hier feste IDs (1010, 1186, 1237, 1013, 1172). In jedem
 * Folgeprojekt sind das andere Zahlen, und bei einer falschen liefert
 * $pages->get() stillschweigend eine NullPage — die Seite bleibt dann
 * einfach leer, ohne Fehlermeldung.
 *
 * Die Datenbehaelter haben je ein eigenes Template, von dem es genau eine
 * Seite gibt; die findet man darueber zuverlaessig.
 *
 * Impressum und Datenschutz teilen sich das Template "basic-page" mit allen
 * anderen Unterseiten. Sie werden deshalb ueber den Seitennamen gesucht —
 * dasselbe Verfahren, das der Datenschutz-Hook in module/inhalt/formular/ready.php schon
 * benutzt. Wird eine Seite umbenannt, ist der Name hier anzupassen.
 */

/* Settings */              $settings = $pages->get("template=settings, include=all");
/* Settings Adresse */      $settings_address = $pages->get("template=settings-address, include=all");
/* Rückfall-Daten */        $default_data = $pages->get("template=settings-fallback, include=all");
/* Startseite */            $root = $pages->get(1); // in ProcessWire immer die Startseite
/* Template Pfad */         $template = $config->urls->templates;
/* Impressum */             $impressum = $pages->get("name=impressum, include=all");
/* Datenschutz */           $datenschutz = $pages->get("name=datenschutz, include=all");

$GLOBALS['settings'] = $settings;
$GLOBALS['settings_address'] = $settings_address;


/********************************************************************
 * Admin Passwort setzen
 */

/*
$u = $users->get('admin');
$u->of(false);
$u->pass = 'type-in-your-pass';
$u->save();
*/


?>
