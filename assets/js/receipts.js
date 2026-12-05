/**
 * View Partial: Client Paid Invoices & Official Payment Receipts Scripts
 * File: assets/js/receipts.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlReceiptsModule');
		if (!moduleContainer) return;

		var searchInput  = document.getElementById('vpdlReceiptsSearch');
		var countDisplay = document.getElementById('vpdlReceiptsCountDisplay');
		var table        = document.getElementById('vpdlReceiptsTable');

		// Live Search Filter
		if (searchInput && table) {
			var rows       = table.querySelectorAll('tbody tr.vpdl-receipts-row');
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
					countDisplay.textContent = term === ''
						? 'Showing ' + totalCount + ' cleared receipts'
						: 'Showing ' + visible + ' of ' + totalCount + ' cleared receipts';
				}
			});
		}

		// Print Trigger (Separate Receipt View / Edit Pages)
		moduleContainer.querySelectorAll('[data-action="print-receipt"], [data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();