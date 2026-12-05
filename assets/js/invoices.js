/**
 * View: VPDL Official Invoicing Register & Billing Engine Scripts
 * File: assets/js/invoices.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	function copyToClipboardFallback(text, onSuccess) {
		var tempInput = document.createElement('textarea');
		tempInput.value = text;
		tempInput.setAttribute('readonly', '');
		tempInput.style.position = 'fixed';
		tempInput.style.opacity = '0';
		document.body.appendChild(tempInput);
		tempInput.select();

		try {
			var ok = document.execCommand('copy');
			document.body.removeChild(tempInput);
			if (ok) {
				onSuccess();
				return;
			}
		} catch (err) {
			document.body.removeChild(tempInput);
		}

		window.prompt('Copy: Ctrl+C, Enter', text);
	}

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlInvoicesModule');
		if (!moduleContainer) return;

		// Select All Checkbox
		var selectAllCb = document.getElementById('vpdlSelectAllInv');
		if (selectAllCb) {
			selectAllCb.addEventListener('change', function() {
				var checkboxes = moduleContainer.querySelectorAll('.vpdl-inv-checkbox');
				checkboxes.forEach(function(cb) {
					cb.checked = selectAllCb.checked;
				});
			});
		}

		// Calculation Engine (Direct Create / Edit Sub-Pages)
		function recalcDirectInvoiceRows() {
			var priceInputs = moduleContainer.querySelectorAll('.vpdl-item-price-input');
			var net = 0.00;
			priceInputs.forEach(function(inp) {
				var val = parseFloat(inp.value) || 0.00;
				net += val;
				var row = inp.closest('.vpdl-inv-item-row');
				if (row) {
					var lineTotal = row.querySelector('.vpdl-hidden-line-total');
					if (lineTotal) lineTotal.value = val.toFixed(2);
				}
			});

			var vatSelector = document.getElementById('vpdlVatTreatment');
			var vatRate = vatSelector ? (parseFloat(vatSelector.value) || 0.00) : 20.00;
			var vat = (net * vatRate) / 100;
			var gross = net + vat;

			var dispNet   = document.getElementById('dispDirectNet');
			var dispVat   = document.getElementById('dispDirectVat');
			var dispGross = document.getElementById('dispDirectGross');

			if (dispNet) dispNet.textContent     = net.toFixed(2);
			if (dispVat) dispVat.textContent     = vat.toFixed(2);
			if (dispGross) dispGross.textContent = gross.toFixed(2);
		}

		var vatSelector = document.getElementById('vpdlVatTreatment');
		if (vatSelector) {
			vatSelector.addEventListener('change', recalcDirectInvoiceRows);
		}

		// Add Invoice Line Item
		var addRowBtn = document.getElementById('vpdlAddInvoiceRowBtn');
		var container = document.getElementById('vpdlInvoiceItemsContainer');

		if (addRowBtn && container) {
			addRowBtn.addEventListener('click', function() {
				var rows = container.querySelectorAll('.vpdl-inv-item-row');
				var idx = rows.length;

				var row = document.createElement('div');
				row.className = 'vpdl-inv-item-row';
				row.setAttribute('data-index', idx);

				var descInput = document.createElement('input');
				descInput.type = 'text';
				descInput.name = 'items[' + idx + '][description]';
				descInput.placeholder = 'e.g. Structural Design & RSJ Calculations';
				descInput.required = true;
				descInput.className = 'vpdl-inv-input';
				descInput.style.flex = '3';

				var priceInput = document.createElement('input');
				priceInput.type = 'number';
				priceInput.step = '0.01';
				priceInput.min = '0';
				priceInput.name = 'items[' + idx + '][unit_price]';
				priceInput.placeholder = 'Net Price';
				priceInput.required = true;
				priceInput.className = 'vpdl-inv-input vpdl-item-price-input';
				priceInput.style.flex = '1';
				priceInput.style.fontFamily = 'monospace';

				var qtyHidden = document.createElement('input');
				qtyHidden.type = 'hidden';
				qtyHidden.name = 'items[' + idx + '][quantity]';
				qtyHidden.value = '1';

				var totalHidden = document.createElement('input');
				totalHidden.type = 'hidden';
				totalHidden.name = 'items[' + idx + '][total]';
				totalHidden.className = 'vpdl-hidden-line-total';
				totalHidden.value = '0.00';

				var removeBtn = document.createElement('button');
				removeBtn.type = 'button';
				removeBtn.className = 'vpdl-btn-remove-row';
				removeBtn.setAttribute('data-action', 'remove-row');
				removeBtn.textContent = '×';

				row.appendChild(descInput);
				row.appendChild(priceInput);
				row.appendChild(qtyHidden);
				row.appendChild(totalHidden);
				row.appendChild(removeBtn);

				container.appendChild(row);
			});
		}

		if (container) {
			container.addEventListener('input', function(e) {
				if (e.target && e.target.classList.contains('vpdl-item-price-input')) {
					recalcDirectInvoiceRows();
				}
			});

			container.addEventListener('click', function(e) {
				var btn = e.target.closest('[data-action="remove-row"]');
				if (btn) {
					var rows = container.querySelectorAll('.vpdl-inv-item-row');
					if (rows.length > 1) {
						btn.closest('.vpdl-inv-item-row').remove();
						container.querySelectorAll('.vpdl-inv-item-row').forEach(function(r, i) {
							var desc = r.querySelector('input[type="text"]');
							var prc  = r.querySelector('.vpdl-item-price-input');
							var qty  = r.querySelector('input[name*="[quantity]"]');
							var tot  = r.querySelector('.vpdl-hidden-line-total');
							if (desc) desc.name = 'items[' + i + '][description]';
							if (prc) prc.name   = 'items[' + i + '][unit_price]';
							if (qty) qty.name   = 'items[' + i + '][quantity]';
							if (tot) tot.name   = 'items[' + i + '][total]';
						});
						recalcDirectInvoiceRows();
					} else {
						window.alert('At least one item row is required.');
					}
				}
			});
		}

		// Live Search Filter
		var searchInput = document.getElementById('vpdlInvoiceSearch');
		var countDisplay = document.getElementById('vpdlInvoiceCountDisplay');
		if (searchInput) {
			searchInput.addEventListener('input', function() {
				var filter = searchInput.value.toLowerCase().trim();
				var rows   = moduleContainer.querySelectorAll('.vpdl-invoice-row');
				var visible = 0;

				rows.forEach(function(row) {
					var text = row.textContent.toLowerCase();
					var matches = text.indexOf(filter) > -1;
					row.style.display = matches ? '' : 'none';
					if (matches) visible++;
				});

				if (countDisplay) {
					countDisplay.textContent = filter === ''
						? 'Showing ' + rows.length + (rows.length === 1 ? ' invoice' : ' invoices')
						: 'Showing ' + visible + ' of ' + rows.length + (rows.length === 1 ? ' invoice' : ' invoices');
				}
			});
		}

		// Copy URL Link
		moduleContainer.querySelectorAll('[data-action="copy-url"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var url = btn.getAttribute('data-url');
				if (!url) return;

				var onCopied = function() {
					var span = btn.querySelector('span');
					if (span) {
						var old = span.textContent;
						span.textContent = 'Copied!';
						setTimeout(function() { span.textContent = old; }, 2000);
					}
				};

				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(url).then(onCopied).catch(function() {
						copyToClipboardFallback(url, onCopied);
					});
				} else {
					copyToClipboardFallback(url, onCopied);
				}
			});
		});

		// Status Auto-Submit
		moduleContainer.querySelectorAll('select[data-action="auto-submit"]').forEach(function(sel) {
			sel.addEventListener('change', function() {
				if (sel.form) sel.form.submit();
			});
		});

		// Delete Confirm
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"]').forEach(function(f) {
			f.addEventListener('submit', function(e) {
				var ref = f.getAttribute('data-ref') || '';
				if (!window.confirm('Permanently delete invoice ' + ref + '?')) {
					e.preventDefault();
				}
			});
		});

		// Print Window (Separate Invoice View Page)
		moduleContainer.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();