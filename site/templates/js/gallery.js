// gallery.js – einfache Galerie(n), mehrfach-tauglich
document.addEventListener('DOMContentLoaded', function () {

  // Jeder Galerie-Container bekommt eine eigene Gruppe,
  // damit nebeneinanderliegende Galerien nicht zusammengeworfen werden.
  document.querySelectorAll('.gallery-container').forEach(function (container, i) {
	const group = 'gallery-' + i;
	container.querySelectorAll('a.glightbox').forEach(function (a) {
	  a.setAttribute('data-gallery', group);
	});
  });

  // Eine Initialisierung genügt – GLightbox trennt jetzt anhand von data-gallery
  GLightbox({ selector: '.glightbox', loop: true, touchNavigation: true });

});