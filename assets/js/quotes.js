/**
 * View: VPDL Quotations & Scope Proposals Engine Scripts
 * File: assets/js/quotes.js
 * @version 1.4.2
 */

(function() {
	'use strict';

	var isInitialized = false;
	var lastWaOpenAt = 0;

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

	function getModuleRoot() {
		return document.getElementById('vpdlQuotesRouter') || document.getElementById('vpdlQuotesModule') || document;
	}

	function isSafeWhatsappUrl(url) {
		if (!url || typeof url !== 'string') {
			return false;
		}
		var trimmed = url.trim();
		return /^https:\/\/(wa\.me|api\.whatsapp\.com)\//i.test(trimmed);
	}

	function openInNewTab(url) {
		var now = Date.now();
		if (now - lastWaOpenAt < 600) {
			return;
		}
		lastWaOpenAt = now;

		var win = window.open(url, '_blank', 'noopener,noreferrer');
		if (!win) {
			window.alert('Please allow pop-ups in your browser to open WhatsApp in a new tab.');
		}
	}

	function initQuotesModule() {
		if (isInitialized) {
			return;
		}
		isInitialized = true;

		var root = getModuleRoot();

		// Live Search Filter on Quotations Table
		var searchInput = document.getElementById('vpdlQuoteSearch');
		var countDisplay = document.getElementById('vpdlQuoteCountDisplay');
		var tableEl = document.getElementById('vpdlQuotesTable');

		if (searchInput && tableEl) {
			searchInput.addEventListener('input', function() {
				var query = searchInput.value.toLowerCase().trim();
				var rows = tableEl.querySelectorAll('tbody tr.vpdl-quotes-row');
				var visibleCount = 0;

				rows.forEach(function(row) {
					var text = (row.textContent || '').toLowerCase();
					var match = !query || text.indexOf(query) !== -1;
					row.style.display = match ? '' : 'none';
					if (match) {
						visibleCount++;
					}
				});

				if (countDisplay) {
					countDisplay.textContent = visibleCount + (visibleCount === 1 ? ' Quotation' : ' Quotations');
				}
			});
		}

		// Inline Status Select Dropdown (Server-Side Routing)
		root.querySelectorAll('select[data-action="status-select"]').forEach(function(select) {
			select.addEventListener('change', function() {
				if (select.value) {
					window.location.href = select.value;
				}
			});
		});

		// Delegated Click Actions (WhatsApp, Copy Link, Print, Confirmations)
		document.addEventListener('click', function(e) {
			// 1. WhatsApp Quote / Estimate Dispatch (Single New Tab Only)
			var waBtn = e.target.closest('[data-action="send-whatsapp"]');
			if (waBtn) {
				e.preventDefault();
				e.stopPropagation();
				var waUrl = (waBtn.getAttribute('data-wa-url') || '').trim();
				if (!isSafeWhatsappUrl(waUrl)) {
					window.alert('Valid WhatsApp link is not available for this quotation.');
					return;
				}
				openInNewTab(waUrl);
				return;
			}

			// 2. Copy Share Link via Clipboard API
			var copyBtn = e.target.closest('[data-action="copy-share-link"]');
			if (copyBtn) {
				e.preventDefault();
				var url = copyBtn.getAttribute('data-url') || '';
				if (!url) {
					var targetId = copyBtn.getAttribute('data-target');
					if (targetId) {
						var targetEl = document.getElementById(targetId);
						if (targetEl) {
							url = targetEl.value || targetEl.textContent || '';
						}
					}
				}
				if (!url) {
					return;
				}

				var onCopied = function() {
					var span = copyBtn.querySelector('span');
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
				return;
			}

			// 3. Invoice Conversion Confirmation
			var invLink = e.target.closest('[data-action="confirm-invoice"]');
			if (invLink) {
				if (!window.confirm('Generate an official tax invoice from this quote?')) {
					e.preventDefault();
				}
				return;
			}

			// 4. Delete Quote Confirmation (Link / Button)
			var delEl = e.target.closest('[data-action="confirm-delete"]');
			if (delEl && delEl.tagName !== 'FORM') {
				var ref = delEl.getAttribute('data-ref') || '';
				var msg = ref ? 'Permanently delete quotation ' + ref + '?' : 'Permanently delete this quotation?';
				if (!window.confirm(msg)) {
					e.preventDefault();
				}
				return;
			}

			// 5. Print Window Trigger
			var printBtn = e.target.closest('[data-action="print-window"]');
			if (printBtn) {
				e.preventDefault();
				window.print();
			}
		});

		// Delegated Submit Actions (Email Form & Delete Form)
		document.addEventListener('submit', function(e) {
			var emailForm = e.target.closest('form[data-action="quote-email-form"]');
			if (emailForm) {
				var emailInput = emailForm.querySelector('input[name="recipient_email"]');
				if (emailInput && !emailInput.value.trim()) {
					var entered = window.prompt('Enter recipient or test email address:', '');
					if (entered === null || !entered.trim()) {
						e.preventDefault();
						return;
					}
					emailInput.value = entered.trim();
				}

				var submitBtn = emailForm.querySelector('button[type="submit"]');
				if (submitBtn) {
					var originalText = submitBtn.textContent;
					submitBtn.disabled = true;
					submitBtn.textContent = 'Sending...';
					setTimeout(function() {
						submitBtn.disabled = false;
						submitBtn.textContent = originalText;
					}, 6000);
				}
				return;
			}

			var delForm = e.target.closest('form[data-action="confirm-delete"]');
			if (delForm) {
				var ref = delForm.getAttribute('data-ref') || '';
				var msg = ref ? 'Permanently delete quotation ' + ref + '?' : 'Permanently delete this quotation?';
				if (!window.confirm(msg)) {
					e.preventDefault();
				}
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initQuotesModule);
	} else {
		initQuotesModule();
	}
})();