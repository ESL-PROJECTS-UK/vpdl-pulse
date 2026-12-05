/**
 * View Partial: Consultant Job, Fee & Performance Reports Scripts
 * File: assets/js/consultant-reports.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlConsultantReportsModule');
		if (!moduleContainer) return;

		// Auto Filter Dropdowns (Server-Side Query Navigation)
		moduleContainer.querySelectorAll('select[data-action="auto-filter"]').forEach(function(select) {
			select.addEventListener('change', function() {
				if (select.form) {
					select.form.submit();
				}
			});
		});

		// Print Report Handler
		moduleContainer.querySelectorAll('[data-action="print-report"], [data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});

		// Live Client-Side Search Filter
		var searchInput  = document.getElementById('vpdlConsultantSearch');
		var countDisplay = document.getElementById('vpdlConsultantCountDisplay');
		var table        = document.getElementById('vpdlConsultantTable');

		if (searchInput && table) {
			var rows       = table.querySelectorAll('tbody tr.vpdl-reports-row');
			var totalCount = rows.length;

			searchInput.addEventListener('input', function() {
				var term    = searchInput.value.toLowerCase().trim();
				var visible = 0;

				rows.forEach(function(row) {
					var text    = row.textContent.toLowerCase();
					var matches = text.indexOf(term) > -1;
					row.style.display = matches ? '' : 'none';
					if (matches) visible++;
				});

				if (countDisplay) {
					if (term === '') {
						countDisplay.textContent = 'Showing ' + totalCount + ' assigned jobs';
					} else {
						countDisplay.textContent = 'Showing ' + visible + ' of ' + totalCount + ' assigned jobs';
					}
				}
			});
		}
	});
})();