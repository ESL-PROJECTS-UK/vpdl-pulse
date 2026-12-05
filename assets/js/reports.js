/**
 * View: VPDL Financial Performance Reports & Audit Statement Scripts
 * File: assets/js/reports.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlReportsModule');
		if (!moduleContainer) return;

		// Status Filter Select (Server-Side Query Navigation)
		var statusSelect = moduleContainer.querySelector('[data-action="apply-status-filter"]');
		if (statusSelect) {
			statusSelect.addEventListener('change', function() {
				var url = new URL(window.location.href);
				if (statusSelect.value) {
					url.searchParams.set('status_filter', statusSelect.value);
				} else {
					url.searchParams.delete('status_filter');
				}
				window.location.href = url.toString();
			});
		}

		// Print Trigger
		moduleContainer.querySelectorAll('[data-action="print-report"], [data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();