/**
 * View: VPDL Enterprise Service Rates & Fee Catalog Manager Scripts
 * File: assets/js/services.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlServicesModule');
		if (!moduleContainer) return;

		// Filter Tariff Tables (supports both legacy tab panes and separate sub-page containers)
		moduleContainer.querySelectorAll('[data-action="filter-tariff"]').forEach(function(input) {
			input.addEventListener('input', function() {
				var tabKey = (input.getAttribute('data-tab') || '').toUpperCase();
				var filter = input.value.toLowerCase().trim();
				var scope  = (tabKey && document.getElementById('vpdlServiceTabPane' + tabKey)) || moduleContainer;

				var rows = scope.querySelectorAll('.vpdl-tariff-item-row, .vpdl-srv-row');
				rows.forEach(function(row) {
					var text = row.textContent.toLowerCase();
					row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
				});
			});
		});

		// CSV Export (supports active tab pane or current sub-page table)
		var exportBtn = moduleContainer.querySelector('[data-action="export-csv"]');
		if (exportBtn) {
			exportBtn.addEventListener('click', function() {
				var activeScope = moduleContainer.querySelector('.vpdl-srv-tab-pane.is-active') || moduleContainer;
				var table = activeScope.querySelector('table');
				if (!table) return;

				var csv = [];
				var rows = table.querySelectorAll('tr');

				rows.forEach(function(row) {
					if (row.style.display === 'none') return;
					var cols = row.querySelectorAll('td, th');
					var data = [];
					cols.forEach(function(col, idx) {
						if (idx < 3) {
							data.push('"' + col.textContent.replace(/"/g, '""').trim() + '"');
						}
					});
					if (data.length > 0) {
						csv.push(data.join(','));
					}
				});

				var csvFile = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
				var downloadLink = document.createElement('a');
				downloadLink.download = 'vpdl-tariff-catalog.csv';
				downloadLink.href = window.URL.createObjectURL(csvFile);
				downloadLink.style.display = 'none';
				document.body.appendChild(downloadLink);
				downloadLink.click();
				document.body.removeChild(downloadLink);
				window.URL.revokeObjectURL(downloadLink.href);
			});
		}

		// Delete Confirmations
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				var type = form.getAttribute('data-type') || 'item';
				if (!window.confirm('Permanently remove this ' + type + '?')) {
					e.preventDefault();
				}
			});
		});
	});
})();