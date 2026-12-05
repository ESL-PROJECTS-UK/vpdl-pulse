/**
 * View: Structural Design Management (SDM) Service Catalog & Booking Engine Scripts
 * File: assets/js/sdm.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlSdmModule');
		if (!moduleContainer) return;

		var vatRate = (typeof vpdlConfig !== 'undefined' && vpdlConfig.vat_rate) ? parseFloat(vpdlConfig.vat_rate) : 20.00;

		// Live Fee Calculation & Sub-desc propagation
		var codeSelector = document.getElementById('vpdlSdmCodeSelector');
		if (codeSelector) {
			codeSelector.addEventListener('change', function() {
				var opt   = codeSelector.options[codeSelector.selectedIndex];
				var fee   = opt ? (parseFloat(opt.getAttribute('data-fee')) || 0.00) : 0.00;
				var desc  = opt ? (opt.getAttribute('data-desc') || '') : '';
				var vat   = (fee * vatRate) / 100;
				var total = fee + vat;

				var subDescField = document.getElementById('vpdlSdmSubDesc');
				if (subDescField) {
					subDescField.value = desc;
				}

				var dispNet   = document.getElementById('dispSdmNet');
				var dispVat   = document.getElementById('dispSdmVat');
				var dispTotal = document.getElementById('dispSdmTotal');

				if (dispNet) dispNet.textContent     = fee.toFixed(2);
				if (dispVat) dispVat.textContent     = vat.toFixed(2);
				if (dispTotal) dispTotal.textContent = total.toFixed(2);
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