<?php

/**
 * Baustein "Zweispaltige Inhalte" — Ausgabe
 *
 * Gibt zwei Spalten aus und überlässt den Inhalt der contentmatrix, also
 * anderen Bausteinen. Der Kontext für die darin liegenden Bausteine ist
 * damit "spalte" — das setzt contentmatrix.php.
 *
 * Erwartet $path (das Matrix-Element).
 */

// Hintergrundfläche, wenn im Backend angehakt. Welche Klasse das ergibt,
// steht in der konfiguration.php dieses Bausteins.
$konfiguration      = require __DIR__ . '/konfiguration.php';
$hintergrund_klasse = $konfiguration['hintergrund-klasse'];
include __DIR__ . '/../../_basis/hintergrund.php';

include __DIR__ . '/../../_basis/ueberschriften.php';
?>

<?php
/**
 * Aufteilung — angeboten wird, was in konfiguration.php unter
 * 'aufteilungen' steht. Gibt es das Feld (mehr als eine Aufteilung),
 * gilt die Wahl im Backend; sonst oder ohne Wahl die erste konfigurierte.
 *
 * $spalten_anteil geht an die Bausteine in der Spalte — image/render.php
 * rechnet damit die passende Bildgröße aus.
 */
$aufteilung_namen = [1 => '1-1', 2 => '2-1', 3 => '1-2'];
$aufteilung = $konfiguration['aufteilungen'][0] ?? '1-1';
if ($path->hasField('two_columns_aufteilung') && $path->two_columns_aufteilung && $path->two_columns_aufteilung->id) {
    $aufteilung = $aufteilung_namen[(int) $path->two_columns_aufteilung->id] ?? $aufteilung;
}
$anteile = ['1-1' => [1/2, 1/2], '2-1' => [2/3, 1/3], '1-2' => [1/3, 2/3]][$aufteilung] ?? [1/2, 1/2];
$aufteilung_klasse = ($aufteilung !== '1-1') ? ' aufteilung-' . $aufteilung : '';
?>

<div class="two-columns margin<?= $aufteilung_klasse ?>">
	<?php
	$spalte_nr = 0;
	foreach ($path->two_columns as $column) {
		$spalten_anteil = $anteile[$spalte_nr] ?? 1/2;
		// die schmale Spalte: Ansatzpunkt für eigenes Styling im Projekt
		$schmal = ($spalten_anteil < 1/2) ? ' schmal' : '';
		$spalte_nr++;
		?>
		<div class="column<?= $schmal ?>">
			<?php
			foreach ($column->contentmatrix as $contentmatrix) {
				include __DIR__ . '/../../../contentmatrix.php';
			}
			?>
		</div>
	<?php }
	unset($spalten_anteil); ?>
</div>
