<?php
/**
 * Quotes Page 2: Create New Quotation Form
 * File: views/quotes/page-add.php
 *
 * @package VPDLManagement
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have permission to create quotations.', 'vpdl-management' ), 403 );
}

global $wpdb;
if ( ! isset( $wpdb ) || ! is_object( $wpdb ) ) {
	$wpdb = $GLOBALS['wpdb'] ?? null;
}

if ( ! is_object( $wpdb ) ) {
	echo '<div class="vpdl-quotes-card vpdl-quotes-form-card"><p style="margin:0; color:#b91c1c; font-weight:600;">' . esc_html__( 'Database connection is unavailable.', 'vpdl-management' ) . '</p></div>';
	return;
}

$t_cust             = ! empty( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency           = ! empty( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url           = ! empty( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=quotes' );
$preset_customer_id = isset( $preset_customer_id ) ? absint( $preset_customer_id ) : ( isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0 );
$back_url           = add_query_arg( array( 'page' => 'vpdl', 'view' => 'quotes', 'subview' => 'list', 'sub' => 'list' ), admin_url( 'admin.php' ) );

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
$customers = is_array( $customers ) ? $customers : array();
?>

<div class="vpdl-quotes-card vpdl-quotes-form-card">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Create New Quotation Proposal', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Issue an itemized fee or works proposal with automatic VAT calculation and public share token.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=quotes' ) ); ?>" id="vpdlCreateQuoteForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_quotation">
		<input type="hidden" name="return_view" value="quotes">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_quote_customer_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
				<select name="customer_id" id="vpdl_quote_customer_id" required style="width: 100%; padding: 9px 12px;">
					<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
					<?php foreach ( $customers as $c ) : ?>
						<?php
						$c_label = (string) $c->name;
						if ( ! empty( $c->phone ) ) {
							$c_label .= ' (' . (string) $c->phone . ')';
						}
						if ( ! empty( $c->postcode ) ) {
							$c_label .= ' - ' . (string) $c->postcode;
						}
						?>
						<option value="<?php echo esc_attr( (string) $c->id ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
							<?php echo esc_html( $c_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_quote_total_sqm" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Floor Area (sq.m, Optional)', 'vpdl-management' ); ?></label>
				<input type="number" step="0.01" min="0" name="total_sqm" id="vpdl_quote_total_sqm" value="0.00" style="width: 100%; padding: 9px 12px; font-family: monospace;">
			</div>

			<div>
				<label for="vpdl_quote_subtotal" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php printf( esc_html__( 'Subtotal Ex. VAT (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0.01" name="subtotal" id="vpdl_quote_subtotal" required readonly placeholder="0.00" style="width: 100%; padding: 9px 12px; font-family: monospace; font-weight: 800;">
			</div>
		</div>

		<div style="border: 1px solid var(--vpdl-border-color); border-radius: 10px; padding: 16px; margin-bottom: 20px; background: rgba(2, 132, 199, 0.02);">
			<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; gap: 10px;">
				<div style="font-size: 12px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php esc_html_e( 'Proposal Line Items', 'vpdl-management' ); ?>
				</div>
				<button type="button" id="vpdlAddQuoteLineBtn" style="padding: 5px 12px; font-size: 12px; font-weight: 700; border-radius: 6px; border: 1px solid var(--vpdl-accent); background: transparent; color: var(--vpdl-accent); cursor: pointer;">
					+ <?php esc_html_e( 'Add Line Item', 'vpdl-management' ); ?>
				</button>
			</div>

			<div style="display: grid; grid-template-columns: 2.5fr 0.8fr 1fr 34px; gap: 10px; font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); margin-bottom: 6px;">
				<span><?php esc_html_e( 'Description', 'vpdl-management' ); ?></span>
				<span><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></span>
				<span><?php printf( esc_html__( 'Unit Fee (%s)', 'vpdl-management' ), esc_html( $currency ) ); ?></span>
				<span></span>
			</div>

			<div id="vpdlQuoteItemsContainer" style="display: flex; flex-direction: column; gap: 10px;">
				<div class="vpdl-quote-item-entry" style="display: grid; grid-template-columns: 2.5fr 0.8fr 1fr 34px; gap: 10px; align-items: center;">
					<input type="text" name="items[0][description]" required placeholder="<?php esc_attr_e( 'e.g. Planning & Structural Design Package', 'vpdl-management' ); ?>" style="padding: 9px 12px; width: 100%;">
					<input type="number" step="0.01" min="0.01" name="items[0][quantity]" class="vpdl-q-qty" value="1" required style="padding: 9px 12px; font-family: monospace; width: 100%;">
					<input type="number" step="0.01" min="0.01" name="items[0][unit_price]" class="vpdl-q-price" value="0.00" required style="padding: 9px 12px; font-family: monospace; width: 100%;">
					<input type="hidden" name="items[0][total]" class="vpdl-q-row-total" value="0.00">
					<span></span>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" style="height: 40px; padding: 0 24px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Generate Quotation', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>

<script>
(function() {
	var container = document.getElementById('vpdlQuoteItemsContainer');
	var addBtn = document.getElementById('vpdlAddQuoteLineBtn');
	var subEl = document.getElementById('vpdl_quote_subtotal');
	if (!container || !subEl) return;

	var rowIdx = 1;

	function recalculateAll() {
		var rows = container.querySelectorAll('.vpdl-quote-item-entry');
		var grandSub = 0;
		rows.forEach(function(row) {
			var qty = parseFloat(row.querySelector('.vpdl-q-qty').value) || 0;
			var price = parseFloat(row.querySelector('.vpdl-q-price').value) || 0;
			var lineTotal = Math.max(0, qty * price);
			var totInput = row.querySelector('.vpdl-q-row-total');
			if (totInput) {
				totInput.value = lineTotal.toFixed(2);
			}
			grandSub += lineTotal;
		});
		subEl.value = grandSub.toFixed(2);
	}

	container.addEventListener('input', recalculateAll);

	if (addBtn) {
		addBtn.addEventListener('click', function() {
			var div = document.createElement('div');
			div.className = 'vpdl-quote-item-entry';
			div.style.cssText = 'display: grid; grid-template-columns: 2.5fr 0.8fr 1fr 34px; gap: 10px; align-items: center;';
			div.innerHTML =
				'<input type="text" name="items[' + rowIdx + '][description]" required placeholder="Service or deliverable description..." style="padding: 9px 12px; width: 100%;">' +
				'<input type="number" step="0.01" min="0.01" name="items[' + rowIdx + '][quantity]" class="vpdl-q-qty" value="1" required style="padding: 9px 12px; font-family: monospace; width: 100%;">' +
				'<input type="number" step="0.01" min="0.01" name="items[' + rowIdx + '][unit_price]" class="vpdl-q-price" value="0.00" required style="padding: 9px 12px; font-family: monospace; width: 100%;">' +
				'<input type="hidden" name="items[' + rowIdx + '][total]" class="vpdl-q-row-total" value="0.00">' +
				'<button type="button" class="vpdl-q-remove-row" title="Remove" style="height: 36px; width: 34px; border-radius: 6px; border: 1px solid rgba(239,68,68,0.3); background: rgba(239,68,68,0.08); color: #ef4444; cursor: pointer; font-weight: 800;">&times;</button>';
			container.appendChild(div);
			rowIdx++;
		});
	}

	container.addEventListener('click', function(e) {
		if (e.target && e.target.classList.contains('vpdl-q-remove-row')) {
			var row = e.target.closest('.vpdl-quote-item-entry');
			if (row) {
				row.remove();
				recalculateAll();
			}
		}
	});
})();
</script>