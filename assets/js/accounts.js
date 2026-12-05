/**
 * View: VPDL Accounts, Financial Ledger & VAT Reconciliation Scripts
 * File: assets/js/accounts.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlAccountsModule');
		if (!moduleContainer) return;

		// Toggle Expense Ingestion Box
		moduleContainer.querySelectorAll('[data-action="toggle-expense-box"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var box = document.getElementById('vpdlEntryBox');
				if (box) {
					var isHidden = box.style.display === 'none' || window.getComputedStyle(box).display === 'none';
					box.style.display = isHidden ? 'block' : 'none';
					if (isHidden) {
						box.scrollIntoView({ behavior: 'smooth' });
					}
				}
			});
		});

		// Live VAT Estimator
		var amountInput = document.getElementById('vpdl_entry_amount');
		if (amountInput) {
			amountInput.addEventListener('input', function() {
				var amt = parseFloat(amountInput.value) || 0;
				var vatField = document.getElementById('vpdl_entry_vat');
				if (vatField && vatField.value === '') {
					var vatRate = (typeof vpdlConfig !== 'undefined' && vpdlConfig.vat_rate) ? parseFloat(vpdlConfig.vat_rate) : 20.00;
					var estVat = (amt * (vatRate / (100 + vatRate)));
					vatField.placeholder = estVat.toFixed(2);
				}
			});
		}

		// Delete Confirmations
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				if (!window.confirm('Permanently remove this ledger record?')) {
					e.preventDefault();
				}
			});
		});
	});
})();