/**
 * View Partial: Suppliers Directory & Vendor Management Scripts
 * File: assets/js/suppliers.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlSuppliersModule');
		if (!moduleContainer) {
			return;
		}

		// Live Search Filter
		var searchInput  = document.getElementById('vpdlSupplierSearch');
		var countDisplay = document.getElementById('vpdlSupplierCountDisplay');
		var table        = document.getElementById('vpdlSuppliersTable');

		if (searchInput && table) {
			var rows       = table.querySelectorAll('tbody tr.vpdl-supp-row');
			var totalCount = rows.length;

			searchInput.addEventListener('input', function() {
				var term         = searchInput.value.toLowerCase().trim();
				var visibleCount = 0;

				rows.forEach(function(row) {
					var text = row.textContent.toLowerCase();
					if (text.indexOf(term) > -1) {
						row.style.display = '';
						visibleCount++;
					} else {
						row.style.display = 'none';
					}
				});

				if (countDisplay) {
					if (term === '') {
						countDisplay.textContent = 'Showing ' + totalCount + ' vendors';
					} else {
						countDisplay.textContent = 'Showing ' + visibleCount + ' of ' + totalCount + ' vendors';
					}
				}
			});
		}

		// Confirm Supplier Deletion
		var deleteForms = moduleContainer.querySelectorAll('form[data-action="delete-supplier"], form[data-action="confirm-delete"]');
		deleteForms.forEach(function(form) {
			form.addEventListener('submit', function(e) {
				var confirmMsg = 'Permanently delete this supplier record?';
				if (!window.confirm(confirmMsg)) {
					e.preventDefault();
				}
			});
		});
	});
})();