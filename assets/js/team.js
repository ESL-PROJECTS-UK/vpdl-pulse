/**
 * View: VPDL Team, Role Switcher & Access Governance Scripts
 * File: assets/js/team.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var moduleContainer = document.getElementById('vpdlTeamModule');
		if (!moduleContainer) return;

		// Live Search Filter (Directory / Matrix Table)
		var searchInput = document.getElementById('vpdlTeamSearch');
		var countDisplay = document.getElementById('vpdlTeamCountDisplay');

		if (searchInput) {
			searchInput.addEventListener('input', function() {
				var filter = searchInput.value.toLowerCase().trim();
				var rows = moduleContainer.querySelectorAll('.vpdl-team-row');
				var visibleCount = 0;

				rows.forEach(function(row) {
					var text = row.textContent.toLowerCase();
					var matches = text.indexOf(filter) > -1;
					row.style.display = matches ? '' : 'none';
					if (matches) visibleCount++;
				});

				if (countDisplay) {
					countDisplay.textContent = 'Showing ' + visibleCount + (visibleCount === 1 ? ' member' : ' members');
				}
			});
		}

		// Auto Submit Role Dropdown
		moduleContainer.querySelectorAll('select[data-action="auto-submit"]').forEach(function(sel) {
			sel.addEventListener('change', function() {
				if (sel.form) sel.form.submit();
			});
		});

		// Role Radio Card Selectors (Edit & Create Sub-Pages)
		moduleContainer.querySelectorAll('input[data-action="select-role"], input[data-action="select-create-role"]').forEach(function(radio) {
			radio.addEventListener('change', function() {
				moduleContainer.querySelectorAll('.vpdl-role-radio-card').forEach(function(c) {
					c.classList.remove('selected');
				});

				var closestCard = radio.closest('.vpdl-role-radio-card');
				if (closestCard) {
					closestCard.classList.add('selected');
					return;
				}

				var key = radio.getAttribute('data-key');
				var editLabel = document.getElementById('label_role_' + key);
				var createLabel = document.getElementById('create_role_' + key);
				if (editLabel) editLabel.classList.add('selected');
				if (createLabel) createLabel.classList.add('selected');
			});
		});

		// Delete Confirmations
		moduleContainer.querySelectorAll('form[data-action="confirm-delete"], form[onsubmit*="confirm"]').forEach(function(form) {
			form.addEventListener('submit', function(e) {
				if (!window.confirm('Revoke access and permanently delete this account?')) {
					e.preventDefault();
				}
			});
		});
	});
})();