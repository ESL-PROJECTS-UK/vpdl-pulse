/**
 * View: VPDL Minimal Numeric Matrix Dashboard Scripts
 * File: assets/js/dashboard.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var app = document.getElementById('vpdlDashboardApp');
		if (!app) {
			return;
		}

		// Interactive tile keyboard navigation (Space & Enter support for non-link tiles)
		var tiles = app.querySelectorAll('.vpdl-matrix-tile');
		tiles.forEach(function(tile) {
			tile.addEventListener('keydown', function(e) {
				if (e.key === ' ' || e.key === 'Spacebar') {
					e.preventDefault();
					tile.click();
				} else if (e.key === 'Enter' && tile.tagName !== 'A' && tile.tagName !== 'BUTTON') {
					e.preventDefault();
					tile.click();
				}
			});
		});

		// Page Print Trigger
		app.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();