<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — Bedingungen im Anmeldeformular (Platz "body-ende")
 *
 * FormBuilder blendet Felder mit "showIf" per JavaScript ein und aus. Das
 * Kit lädt dessen Skripte nicht, deshalb hier ein kleiner Ersatz für die
 * Felder "Vor- und Nachname der n. Person" (showIf: anzahl>=n). Geprüft
 * wird serverseitig ohnehin (requiredIf) — ohne JavaScript stehen einfach
 * alle Felder da.
 */

if ($page->name !== ballKonfig('anmeldeseite')) return;
?>
<script>
{
  const form = document.getElementById('FormBuilder_<?php echo ballKonfig('formular'); ?>');
  const felder = form ? [...form.querySelectorAll('[data-show-if]')] : [];
  const pruefen = (bedingung) => {
    const m = /^(\w+)\s*(>=|<=|!=|>|<|=)\s*(.+)$/.exec(bedingung);
    if (!m) return true;
    const quelle = form.querySelector('[name="' + m[1] + '"]');
    if (!quelle) return true;
    const a = parseFloat(quelle.value), b = parseFloat(m[3]);
    switch (m[2]) {
      case '>=': return a >= b;
      case '<=': return a <= b;
      case '>':  return a > b;
      case '<':  return a < b;
      case '!=': return quelle.value != m[3];
      default:   return quelle.value == m[3];
    }
  };
  const aktualisieren = () => felder.forEach((f) => {
    const sichtbar = pruefen(f.dataset.showIf);
    f.hidden = !sichtbar;
    f.querySelectorAll('input, select, textarea').forEach((e) => { e.disabled = !sichtbar; });
  });
  if (felder.length) {
    form.addEventListener('change', aktualisieren);
    aktualisieren();
  }
}
</script>
