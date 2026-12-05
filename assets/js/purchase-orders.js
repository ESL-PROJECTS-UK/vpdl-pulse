/**
 * View Partial: Purchase Orders & Vendor Supply Chain Management Scripts
 * File: assets/js/purchase-orders.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlPoModule');
		if (!moduleContainer) return;

		var vatRate  = (typeof vpdlConfig !== 'undefined' && vpdlConfig.vat_rate) ? parseFloat(vpdlConfig.vat_rate) : 20.00;
		var currency = (typeof vpdlConfig !== 'undefined' && vpdlConfig.currency) ? vpdlConfig.currency : '£';

		var container      = document.getElementById('vpdlPoItemsContainer');
		var existingRows   = container ? container.querySelectorAll('.vpdl-po-item-row') : [];
		var itemIndex      = existingRows.length;

		// Calculation Engine
		function calculatePoTotals() {
			var subtotal = 0;
			var rows = moduleContainer.querySelectorAll('.vpdl-po-item-row');

			rows.forEach(function(row) {
				var qtyInput   = row.querySelector('.vpdl-calc-qty');
				var priceInput = row.querySelector('.vpdl-calc-price');
				var totalCell  = row.querySelector('.vpdl-po-item-total');
				var hiddenLine = row.querySelector('.vpdl-hidden-line-total');

				var qty       = parseFloat(qtyInput ? qtyInput.value : 0) || 0;
				var price     = parseFloat(priceInput ? priceInput.value : 0) || 0;
				var lineTotal = qty * price;

				subtotal += lineTotal;

				if (totalCell) {
					totalCell.textContent = currency + lineTotal.toFixed(2);
				}
				if (hiddenLine) {
					hiddenLine.value = lineTotal.toFixed(2);
				}
			});

			var vatAmount  = (subtotal * vatRate) / 100;
			var grandTotal = subtotal + vatAmount;

			var dispSub = document.getElementById('poDisplaySubtotal');
			var dispVat = document.getElementById('poDisplayVat');
			var dispGrd = document.getElementById('poDisplayGrand');
			var inptSub = document.getElementById('poInputSubtotal');

			if (dispSub) dispSub.textContent = currency + subtotal.toFixed(2);
			if (dispVat) dispVat.textContent = currency + vatAmount.toFixed(2);
			if (dispGrd) dispGrd.textContent = currency + grandTotal.toFixed(2);
			if (inptSub) inptSub.value       = subtotal.toFixed(2);
		}

		// Add Line Item Row
		var btnAddRow = document.getElementById('vpdlBtnAddPoRow');

		if (btnAddRow && container) {
			btnAddRow.addEventListener('click', function() {
				var row = document.createElement('div');
				row.className = 'vpdl-po-item-row';
				row.setAttribute('data-index', itemIndex);

				// Description Input
				var descInput = document.createElement('input');
				descInput.type = 'text';
				descInput.name = 'items[' + itemIndex + '][description]';
				descInput.placeholder = 'Item / Material Description';
				descInput.required = true;
				descInput.className = 'vpdl-po-input';

				// Qty Input
				var qtyInput = document.createElement('input');
				qtyInput.type = 'number';
				qtyInput.step = '1';
				qtyInput.min = '1';
				qtyInput.name = 'items[' + itemIndex + '][quantity]';
				qtyInput.value = '1';
				qtyInput.required = true;
				qtyInput.className = 'vpdl-po-input vpdl-calc-qty';

				// Price Input
				var priceInput = document.createElement('input');
				priceInput.type = 'number';
				priceInput.step = '0.01';
				priceInput.min = '0';
				priceInput.name = 'items[' + itemIndex + '][unit_price]';
				priceInput.value = '0.00';
				priceInput.required = true;
				priceInput.className = 'vpdl-po-input vpdl-calc-price';

				// Total Display
				var totalDiv = document.createElement('div');
				totalDiv.className = 'vpdl-po-item-total';
				totalDiv.textContent = currency + '0.00';

				// Hidden Total Input
				var hiddenTotal = document.createElement('input');
				hiddenTotal.type = 'hidden';
				hiddenTotal.name = 'items[' + itemIndex + '][total]';
				hiddenTotal.className = 'vpdl-hidden-line-total';
				hiddenTotal.value = '0.00';

				// Remove Button
				var removeBtn = document.createElement('button');
				removeBtn.type = 'button';
				removeBtn.className = 'vpdl-btn-remove-row';
				removeBtn.setAttribute('data-action', 'remove-row');
				removeBtn.title = 'Remove Row';
				removeBtn.textContent = '×';

				row.appendChild(descInput);
				row.appendChild(qtyInput);
				row.appendChild(priceInput);
				row.appendChild(totalDiv);
				row.appendChild(hiddenTotal);
				row.appendChild(removeBtn);

				container.appendChild(row);
				itemIndex++;

				calculatePoTotals();
			});
		}

		// Calculation & Row Event Delegation
		if (container) {
			container.addEventListener('input', function(e) {
				if (e.target.classList.contains('vpdl-calc-qty') || e.target.classList.contains('vpdl-calc-price')) {
					calculatePoTotals();
				}
			});

			container.addEventListener('click', function(e) {
				if (e.target && e.target.getAttribute('data-action') === 'remove-row') {
					var row = e.target.closest('.vpdl-po-item-row');
					if (row && container.querySelectorAll('.vpdl-po-item-row').length > 1) {
						row.remove();
						calculatePoTotals();
					}
				}
			});
		}

		// Live Table Search
		var searchInput  = document.getElementById('vpdlPoSearch');
		var countDisplay = document.getElementById('vpdlPoCountDisplay');
		var table        = document.getElementById('vpdlPoTable');

		if (searchInput && table) {
			var rows       = table.querySelectorAll('tbody tr.vpdl-po-row');
			var totalCount = rows.length;

			searchInput.addEventListener('input', function() {
				var term    = searchInput.value.toLowerCase().trim();
				var visible = 0;

				rows.forEach(function(r) {
					var text    = r.textContent.toLowerCase();
					var matches = text.indexOf(term) > -1;
					r.style.display = matches ? '' : 'none';
					if (matches) visible++;
				});

				if (countDisplay) {
					countDisplay.textContent = term === ''
						? 'Showing ' + totalCount + ' orders'
						: 'Showing ' + visible + ' of ' + totalCount + ' orders';
				}
			});
		}

		// Delete PO Confirmation
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"], form[data-action="delete-po"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				if (!window.confirm('Permanently delete this purchase order?')) {
					e.preventDefault();
				}
			});
		});

		// Print Window Trigger (Separate PO View Page)
		moduleContainer.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});

		// Initial Calculation on Load
		calculatePoTotals();
	});
})();