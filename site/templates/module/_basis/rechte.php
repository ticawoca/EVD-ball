<?php

namespace ProcessWire;

/**
 * Die Rolle "redakteur": ihre Berechtigungen und ihre Rechte je Template
 *
 * Eingebunden von site/migrate.php, nach allen Bausteinen — erst dann
 * gibt es alle Templates.
 *
 * Die Rechte je Template ergeben sich aus dem Namen (Schema siehe
 * Erinnerung "Template-Namen"):
 *
 *   home             ansehen, bearbeiten, Unterseiten anlegen
 *   basic-page, *-item mit Template-Datei
 *                    ansehen, bearbeiten, anlegen, Unterseiten anlegen
 *   *-overview       ansehen, bearbeiten, Unterseiten anlegen — nicht
 *                    anlegen, löschen, kopieren (es gibt je eine; die
 *                    Bausteine suchen sie über das Template). Verschieben
 *                    ja, etwa unter eine Seite "Aktuelles".
 *   *-item ohne Template-Datei (Team-Person, Logo)
 *                    ansehen, bearbeiten, anlegen
 *   *-folder         ansehen, bearbeiten, Unterseiten anlegen — nicht
 *                    löschen, verschieben, kopieren. Bearbeiten braucht
 *                    es fürs Sortieren der Kinder (Page::sortable()),
 *                    anlegen ginge auch ohne.
 *   settings-*       ansehen, bearbeiten — nicht löschen, verschieben,
 *                    kopieren
 *   alles andere     nichts (search, settings, form-builder, System)
 *
 * Abweichungen je Template stehen unten in $abweichungen. Der Code legt
 * die Rechte fest: Was im Backend für redakteur anders eingetragen ist,
 * setzt der nächste Lauf zurück. Andere Rollen fasst er nicht an.
 *
 * @var RockMigrations $rm
 */

$rolle = 'redakteur';

// Berechtigungen der Rolle; fehlt das Modul dazu (page-lister ohne
// Lister Pro), fällt sie weg
$berechtigungen = [
    'page-view', 'page-edit', 'page-clone', 'page-delete', 'page-edit-recent',
    'page-move', 'page-sort', 'page-lister',
];

// Abweichungen von der Regel: Template => [Rechte, entzogene Berechtigungen]
// Rechte: view, edit, create, add. Entzogen: was die Rolle hat, auf
// diesen Seiten aber nicht darf.
$abweichungen = [
    // Die Texte kommen über die Schnittstelle der IT-Recht Kanzlei
    'settings-it-recht' => [['view'], []],
];


/* ---------------------------------------------------------------------
 * Rolle und Berechtigungen
 * ------------------------------------------------------------------ */

$role = wire()->roles->get($rolle);
if (!$role->id) {
    $role = wire()->roles->add($rolle);
    $rm->log("Rolle angelegt: $rolle");
}
$role->of(false);
$neu = [];
foreach ($berechtigungen as $name) {
    $berechtigung = wire()->permissions->get($name);
    if (!$berechtigung->id || $role->hasPermission($berechtigung)) continue;
    $role->addPermission($berechtigung);
    $neu[] = $name;
}
if ($neu) {
    $role->save();
    $rm->log("Rolle $rolle: " . implode(', ', $neu));
}


/* ---------------------------------------------------------------------
 * Rechte je Template
 * ------------------------------------------------------------------ */

// Liefert [Rechte, entzogene Berechtigungen]
$regel = function (Template $template) use ($abweichungen): array {
    $name = $template->name;
    $fest = ['page-delete', 'page-move', 'page-clone'];
    if (isset($abweichungen[$name])) return $abweichungen[$name];
    if ($name === 'home') return [['view', 'edit', 'add'], []];
    if ($name === 'basic-page') return [['view', 'edit', 'create', 'add'], []];
    if (str_ends_with($name, '-overview')) return [['view', 'edit', 'add'], ['page-delete', 'page-clone']];
    if (str_ends_with($name, '-item')) {
        return [$template->filenameExists() ? ['view', 'edit', 'create', 'add'] : ['view', 'edit', 'create'], []];
    }
    if (str_ends_with($name, '-folder')) return [['view', 'edit', 'add'], $fest];
    if (str_starts_with($name, 'settings-')) return [['view', 'edit'], $fest];
    return [[], []];
};

// Recht => Eigenschaft am Template
$spalten = ['view' => 'roles', 'edit' => 'editRoles', 'create' => 'createRoles', 'add' => 'addRoles'];

foreach (wire()->templates as $template) {
    if ($template->flags & Template::flagSystem) continue;
    if (str_starts_with($template->name, 'repeater_')) continue;
    // Rechte verwaltet das Template selbst (Block davor in site/migrate.php)
    if (!$template->useRoles) continue;

    [$soll, $ohne] = $regel($template);
    $geaendert = [];

    foreach ($spalten as $recht => $spalte) {
        $wert = $template->get($spalte);
        $ids  = $wert instanceof PageArray ? $wert->explode('id') : array_map('intval', (array) $wert);
        $hat  = in_array($role->id, $ids);
        $will = in_array($recht, $soll);
        if ($hat === $will) continue;

        $ids = $will ? [...$ids, $role->id] : array_values(array_diff($ids, [$role->id]));
        $template->setRoles($ids, $recht);
        $geaendert[] = ($will ? '+' : '-') . $recht;
    }

    // Entzogene Berechtigungen, gespeichert als "-<id>"
    $rp = (array) $template->rolesPermissions;
    $sollRp = [];
    foreach ($soll ? $ohne : [] as $name) {
        $berechtigung = wire()->permissions->get($name);
        if ($berechtigung->id) $sollRp[] = '-' . $berechtigung->id;
    }
    $istRp = $rp[$role->id] ?? [];
    sort($sollRp);
    sort($istRp);
    if ($sollRp !== $istRp) {
        if ($sollRp) $rp[$role->id] = $sollRp;
        else unset($rp[$role->id]);
        $template->rolesPermissions = $rp;
        $geaendert[] = $sollRp ? 'ohne ' . implode(', ', $ohne) : 'Entzug aufgehoben';
    }

    if ($geaendert) {
        $template->save();
        $rm->log("Rechte $rolle an {$template->name}: " . implode(' ', $geaendert));
    }
}
