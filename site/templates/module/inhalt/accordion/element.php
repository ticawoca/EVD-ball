<?php

/**
 * Ein einzelnes Akkordeon-Element
 *
 * Diese Zeilen standen bis zum Umbau wortgleich in modul_akkordeon.php und
 * modul_akkordeon2.php. Der einzige Unterschied zwischen den beiden war
 * der äußere Rahmen (ein- oder zweispaltig) — das Element selbst nicht.
 *
 * Die ARIA-Angaben sind der wertvolle Teil: Sie sagen Screenreadern, dass
 * der Schalter einen Bereich auf- und zuklappt. Sie bleiben.
 *
 * Erwartet:
 *   $acc         das Repeater-Element
 *   $button_id   ID des Schalters
 *   $panel_id    ID des Inhaltsbereichs
 */

?>
<div class="accordion">
    <button
        id="<?php echo $button_id; ?>"
        class="acc-label"
        aria-expanded="false"
        aria-controls="<?php echo $panel_id; ?>">
        <?php echo $acc->accordion_label; ?>
    </button>
    <div
        id="<?php echo $panel_id; ?>"
        class="accordion-content"
        role="region"
        aria-labelledby="<?php echo $button_id; ?>"
        hidden>
        <?php /* Zwei Ebenen, weil die Hoehe ueber grid-template-rows
                 animiert wird: .acc-inner faengt den Ueberlauf,
                 .acc-body traegt die Innenabstaende. Laegen die aussen,
                 bliebe im zugeklappten Zustand eine Restzeile stehen. */ ?>
        <div class="acc-inner">
            <div class="acc-body">
                <?php echo $acc->accordion_body; ?>
            </div>
        </div>
    </div>
</div>
