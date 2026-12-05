/**
 * View: Planning Design Management (PDM) Service Catalog & Booking Engine Scripts
 * File: assets/js/pdm.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlPdmModule');
		if (!moduleContainer) return;

		var vatRate = (typeof vpdlConfig !== 'undefined' && vpdlConfig.vat_rate) ? parseFloat(vpdlConfig.vat_rate) : 20.00;

		// Live Fee Calculation
		var codeSelector = document.getElementById('vpdlPdmCodeSelector');
		if (codeSelector) {
			codeSelector.addEventListener('change', function() {
				var opt   = codeSelector.options[codeSelector.selectedIndex];
				var fee   = opt ? (parseFloat(opt.getAttribute('data-fee')) || 0.00) : 0.00;
				var vat   = (fee * vatRate) / 100;
				var total = fee + vat;

				var dispNet   = document.getElementById('dispPdmNet');
				var dispVat   = document.getElementById('dispPdmVat');
				var dispTotal = document.getElementById('dispPdmTotal');

				if (dispNet) dispNet.textContent     = fee.toFixed(2);
				if (dispVat) dispVat.textContent     = vat.toFixed(2);
				if (dispTotal) dispTotal.textContent = total.toFixed(2);
			});
		}

		// Client Council Autofill
		var clientSelect = document.getElementById('vpdlPdmClientSelect');
		var councilField = document.getElementById('vpdlPdmCouncilField');
		if (clientSelect && councilField) {
			clientSelect.addEventListener('change', function() {
				var opt     = clientSelect.options[clientSelect.selectedIndex];
				var council = opt ? (opt.getAttribute('data-council') || '') : '';
				if (council) {
					councilField.value = council;
				}
			});
		}

		// Delete Confirmations
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				var itemType = form.getAttribute('data-type') || 'item';
				if (!window.confirm('Permanently remove this ' + itemType + '?')) {
					e.preventDefault();
				}
			});
		});
	});
})();