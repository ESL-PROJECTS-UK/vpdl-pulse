/**
 * View: VPDL Quotations & Scope Proposals Engine Scripts
 * File: assets/js/quotes.js
 * @version 1.2.0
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
		var moduleContainer = document.getElementById('vpdlQuotesModule');
		if (!moduleContainer) {
			return;
		}

		// Inline Status Select Dropdown (Server-Side Routing)
		moduleContainer.querySelectorAll('select[data-action="status-select"]').forEach(function(select) {
			select.addEventListener('change', function() {
				if (select.value) {
					window.location.href = select.value;
				}
			});
		});

		// Copy Share Link via Clipboard API
		moduleContainer.querySelectorAll('[data-action="copy-share-link"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var url = btn.getAttribute('data-url');
				if (!url) {
					var targetId = btn.getAttribute('data-target');
					if (targetId) {
						var targetEl = document.getElementById(targetId);
						if (targetEl) {
							url = targetEl.value || targetEl.textContent || '';
						}
					}
				}
				if (!url) return;

				var onCopied = function() {
					var span = btn.querySelector('span');
					if (span) {
						var prev = span.textContent;
						span.textContent = 'Copied!';
						setTimeout(function() {
							span.textContent = prev;
						}, 2000);
					} else {
						window.alert('Client proposal link copied!');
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

		// WhatsApp Quote / Estimate Dispatch
		moduleContainer.querySelectorAll('[data-action="send-whatsapp"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var waUrl = btn.getAttribute('data-wa-url');
				if (!waUrl) return;

				var win = window.open(waUrl, '_blank', 'noopener,noreferrer');
				if (!win) {
					window.location.href = waUrl;
				}
			});
		});

		// Test / Direct Quote Email Form Prompt Guard
		moduleContainer.querySelectorAll('form[data-action="quote-email-form"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				var emailInput = form.querySelector('input[name="recipient_email"]');
				if (emailInput && !emailInput.value.trim()) {
					var entered = window.prompt('Enter recipient or test email address:', '');
					if (entered === null || !entered.trim()) {
						e.preventDefault();
						return;
					}
					emailInput.value = entered.trim();
				}
			});
		});

		// Invoice Conversion Confirmation
		moduleContainer.querySelectorAll('[data-action="confirm-invoice"]').forEach(function(el) {
			el.addEventListener('click', function(e) {
				if (!window.confirm('Generate an official tax invoice from this quote?')) {
					e.preventDefault();
				}
			});
		});

		// Delete Quote Confirmation
		moduleContainer.querySelectorAll('[data-action="confirm-delete"]').forEach(function(el) {
			var ref = el.getAttribute('data-ref') || '';
			var msg = ref ? 'Permanently delete quotation ' + ref + '?' : 'Permanently delete this quotation?';

			if (el.tagName === 'FORM') {
				el.addEventListener('submit', function(e) {
					if (!window.confirm(msg)) {
						e.preventDefault();
					}
				});
			} else {
				el.addEventListener('click', function(e) {
					if (!window.confirm(msg)) {
						e.preventDefault();
					}
				});
			}
		});

		// Print Window Trigger
		moduleContainer.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();