/**
 * View: VPDL Client Directory & Lead Intelligence Registry Scripts
 * File: assets/js/customers.js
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

		window.prompt('Copy to clipboard: Ctrl+C, Enter', text);
	}

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlCustomersModule');
		if (!moduleContainer) {
			return;
		}

		// Live Search Filter
		var searchInput  = document.getElementById('vpdlCustomerSearch');
		var countDisplay = document.getElementById('vpdlCustomerCountDisplay');

		if (searchInput) {
			var allRows    = moduleContainer.querySelectorAll('.vpdl-cust-row');
			var totalCount = allRows.length;

			searchInput.addEventListener('input', function() {
				var filter  = searchInput.value.toLowerCase().trim();
				var visible = 0;

				allRows.forEach(function(row) {
					var text    = row.textContent.toLowerCase();
					var matches = text.indexOf(filter) > -1;
					row.style.display = matches ? '' : 'none';
					if (matches) visible++;
				});

				if (countDisplay) {
					countDisplay.textContent = filter === ''
						? 'Showing ' + totalCount + (totalCount === 1 ? ' client' : ' clients')
						: 'Showing ' + visible + ' of ' + totalCount + (totalCount === 1 ? ' client' : ' clients');
				}
			});
		}

		// Copy Proposal Link via Clipboard API
		var copyButtons = moduleContainer.querySelectorAll('[data-action="copy-quote-link"]');
		copyButtons.forEach(function(copyBtn) {
			copyBtn.addEventListener('click', function() {
				var url = copyBtn.getAttribute('data-url');
				if (!url) return;

				var onCopied = function() {
					var label = copyBtn.querySelector('span');
					if (label) {
						var prev = label.textContent;
						label.textContent = 'Copied!';
						setTimeout(function() {
							label.textContent = prev;
						}, 2000);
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

		// Confirm Customer Deletion
		var deleteForms = moduleContainer.querySelectorAll('form[data-action="delete-customer"], form[data-action="confirm-delete"]');
		deleteForms.forEach(function(form) {
			form.addEventListener('submit', function(e) {
				var confirmMsg = 'Permanently remove this customer record and their dossier?';
				if (!window.confirm(confirmMsg)) {
					e.preventDefault();
				}
			});
		});

		// Print Window (Separate Customer View Page)
		moduleContainer.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();