<?php

namespace ProcessWire;

/**
 * Tracy Debugger — Leiste unten für Superuser
 *
 * Wenige Panels mit Beschriftung. Weitere schaltet man je Sitzung über
 * den Panel Selector dazu; bd()-Ausgaben erscheinen ohnehin im Panel
 * "Dumps". Ersetzt seit November 2026 ProcessDiagnostics: Panels
 * "Diagnostics" (Rechte, Datenbank) und "PHP Info".
 */

$grund = ['tracyExceptions', 'processwireLogs', 'tracyLogs', 'debugMode', 'panelSelector', 'tracyToggler'];

return [
    'superuserForceDevelopment' => 1,
    'showPanelLabels'           => 1,
    // Backend: prüfen und aufräumen
    'backendPanels'             => array_merge(['diagnostics', 'phpInfo', 'processwireInfo', 'processwireVersion', 'adminer'], $grund),
    // Frontend: Fehlersuche im Template
    'frontendPanels'            => array_merge(['requestInfo', 'templateResources', 'processwireInfo'], $grund),
    'requestInfoPanelSections'  => [
        'moduleSettings', 'templateSettings', 'fieldSettings', 'pageInfo', 'redirectInfo',
        'pagePermissions', 'languageInfo', 'templateInfo', 'fieldsListValues', 'serverRequest',
        'inputGet', 'inputPost', 'inputCookie', 'session', 'editLinks',
    ],
    'numLogEntries'             => 10,
];
