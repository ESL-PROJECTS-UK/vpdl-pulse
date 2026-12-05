/**
 * View: VPDL Practice Operating Pipeline Scripts
 * File: assets/js/pipeline.js
 * @version 1.1.0
 */

(function() {
	'use strict';

	document.addEventListener('DOMContentLoaded', function() {
		var searchInput = document.getElementById('vpdlPipelineSearch');
		var stageSelect = document.getElementById('vpdlStageSelect');

		// Search & Filter Logic
		function filterPipeline() {
			var search      = searchInput ? searchInput.value.toLowerCase().trim() : '';
			var stageKey    = stageSelect ? stageSelect.value : 'all';
			var rows        = document.querySelectorAll('#vpdlPipelineTable tbody tr.vpdl-pipe-row');
			var visibleRows = 0;

			rows.forEach(function(row) {
				var text         = row.textContent.toLowerCase();
				var rowStage     = row.getAttribute('data-stage') || '';
				var matchesText  = !search || text.indexOf(search) > -1;
				var matchesStage = (stageKey === 'all') || (rowStage === stageKey);

				if (matchesText && matchesStage) {
					row.style.display = '';
					visibleRows++;
				} else {
					row.style.display = 'none';
				}
			});

			var countEl = document.getElementById('vpdlFilteredCount');
			if (countEl) {
				countEl.textContent = visibleRows;
			}

			var labelEl = document.getElementById('vpdlCurrentFilterLabel');
			if (labelEl && stageSelect && stageSelect.options[stageSelect.selectedIndex]) {
				labelEl.textContent = stageSelect.options[stageSelect.selectedIndex].text;
			}
		}

		if (searchInput) {
			searchInput.addEventListener('input', filterPipeline);
		}

		if (stageSelect) {
			stageSelect.addEventListener('change', filterPipeline);
		}

		// Interactive Stage Cards
		document.querySelectorAll('.vpdl-stage-card[data-action="select-stage"]').forEach(function(card) {
			card.addEventListener('click', function() {
				var stage = card.getAttribute('data-stage') || 'all';
				if (stageSelect) {
					stageSelect.value = stage;
				}

				document.querySelectorAll('.vpdl-stage-card').forEach(function(c) {
					c.classList.remove('is-active');
				});
				card.classList.add('is-active');

				filterPipeline();
			});
		});

		// Reset Filter Button
		var resetBtn = document.querySelector('[data-action="reset-filter"]');
		if (resetBtn) {
			resetBtn.addEventListener('click', function() {
				if (stageSelect) {
					stageSelect.value = 'all';
				}
				if (searchInput) {
					searchInput.value = '';
				}
				document.querySelectorAll('.vpdl-stage-card').forEach(function(c) {
					c.classList.remove('is-active');
				});
				filterPipeline();
			});
		}

		// Page Print Trigger
		document.querySelectorAll('[data-action="print-window"]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				window.print();
			});
		});
	});
})();