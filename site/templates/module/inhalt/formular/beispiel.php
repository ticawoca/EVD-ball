<?php

namespace ProcessWire;

/**
 * Baustein "Kontaktformular" — Beispiel für die Testseite (_basis/beispiele.php)
 *
 * Das Formular "testformular" (alle Feldtypen, fürs Styling), sonst
 * "contact" — je nachdem, was in FormBuilder angelegt ist.
 */

$forms = wire()->modules->isInstalled("FormBuilder") ? wire("forms") : null;
$namen = $forms ? (array) $forms->getFormNames() : [];
$id    = (int) (array_search("testformular", $namen) ?: array_search("contact", $namen));

return $id ? ["spalte" => ["formular_id" => $id]] : [];
