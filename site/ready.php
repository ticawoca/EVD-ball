<?php

/**
 * site/ready.php
 *
 * Hierhin gehören alle Hooks: ProcessWire lädt diese Datei garantiert einmal
 * pro Request. In Template-Dateien registrierte Hooks werden dagegen bei
 * jedem Rendern neu angemeldet — und sie fehlen ganz, wenn ein Request ohne
 * Seiten-Rendering läuft, etwa beim Verarbeiten eines FormBuilder-Formulars.
 *
 * Hooks, die zu einem Baustein gehören, stehen in dessen Ordner (unten).
 * Hier bleibt nur, was das ganze Projekt betrifft.
 */


/* ******************************************************************
 *  Platz "ready" — Hooks der Bausteine
 *
 *  Bausteine, die einen Hook brauchen, legen eine ready.php in ihren
 *  Modulordner — heute Formular und IBAN-Prüfung. Ordner weg, Hook weg.
 * ******************************************************************/

foreach (bausteinPlatz('ready') as $baustein) {
    include $baustein;
}


/* ******************************************************************
 *  Backend: eigenes CSS (module/_basis/admin.css) und Scripts
 *  (module/_basis/admin-*.js)
 *
 *  Heute: Vorschaubilder der Seiten-Inhalte direkt sichtbar, Editor,
 *  zwei Spalten nebeneinander, Speichern per Tastatur. Mit dem
 *  Änderungsdatum als Version, damit der Browser eine neue Fassung holt.
 *  Dazu die Helfer aus admin-werkzeuge.php (Ersatz für AdminOnSteroids)
 *  und der Hanna-Code-Dialog (hanna-dialog.php, admin-hanna.js).
 * ******************************************************************/

if ($page->template == 'admin') {
    $adminCss = 'module/_basis/admin.css';
    if (is_file($config->paths->templates . $adminCss)) {
        $config->styles->add($config->urls->templates . $adminCss . '?v=' . filemtime($config->paths->templates . $adminCss));
    }

    // admin-editor.js: TinyMCE-Höhe und Wörterbuch der Rechtschreibprüfung
    // admin-spalten.js: die zwei Spalten nebeneinander tauschen
    // admin-tastatur.js: Speichern mit Strg/Cmd+S
    $config->js('typEditor', ['sprache' => $config->standardsprache ?? 'de']);
    foreach (['module/_basis/admin-editor.js', 'module/_basis/admin-spalten.js', 'module/_basis/admin-tastatur.js'] as $adminJs) {
        if (is_file($config->paths->templates . $adminJs)) {
            $config->scripts->add($config->urls->templates . $adminJs . '?v=' . filemtime($config->paths->templates . $adminJs));
        }
    }

    // IDs im Seitenbaum, Links zu Feld/Template, Bilder herunterladen
    include $config->paths->templates . 'module/_basis/admin-werkzeuge.php';

    // Hanna-Codes im Editor einfügen und ändern (Ersatz für HannaCodeDialogTiny)
    include $config->paths->templates . 'module/_basis/hanna-dialog.php';
}


/* ******************************************************************
 *  Backend: Rechtschreibprüfung in der Standardsprache
 *
 *  Ohne Sprachpaket steht das Backend auf lang="en", der Browser prüft
 *  einfache Text- und Textfelder dann gegen das englische Wörterbuch.
 *  lang am Feld stellt auf die Standardsprache um ($config->
 *  standardsprache, site/init.php, sonst Deutsch). Nur InputfieldText und
 *  InputfieldTextarea selbst, nicht E-Mail, URL o. Ä. Die Editor-Felder
 *  regelt module/_basis/editor.php.
 * ******************************************************************/

$wire->addHookBefore('InputfieldText::render', function($event) {
    if (wire('page')->template != 'admin') return;
    $feld = $event->object;
    if (!in_array($feld->className(), ['InputfieldText', 'InputfieldTextarea'])) return;
    $feld->attr('lang', wire('config')->standardsprache ?? 'de');
    $feld->attr('spellcheck', 'true');
});


/* ******************************************************************
 *  Wartungssperre ($config->wartungssperre, siehe config-example.php)
 *
 *  Während eines Umzugs oder Core-Upgrades darf niemand außer den
 *  Superusern Inhalte ändern, sonst gehen sie beim Einspielen der
 *  Datenbank verloren. Die Website selbst bleibt öffentlich erreichbar.
 *  Eingeschaltet wird nur in der config.php des Servers.
 * ******************************************************************/

if ($config->wartungssperre) {
    // Login nur für Superuser
    $wire->addHookAfter('Session::allowLogin', function($event) {
        $name = $event->arguments(0);
        $u = $event->wire('users')->get('name=' . $event->wire('sanitizer')->selectorValue($name));
        if ($u->id && !$u->isSuperuser()) $event->return = false;
    });

    // Bereits eingeloggte Nicht-Superuser abmelden
    if ($user->isLoggedin() && !$user->isSuperuser()) $session->logout();
}
