<?php
/**
 * Invoices Page 2: Create New VAT Invoice Form
 * File: views/invoices/page-create.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
$quotes    = $wpdb->get_results( "SELECT id, quote_number, customer_id, grand_total FROM {$t_quotes} WHERE status NOT IN ('Invoiced', 'Converted') ORDER BY id DESC" );
// phpcs:enable

$preset_customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
?>

<div class="vpdl-inv-card vpdl-inv-form-card">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Create New VAT Invoice', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Issue a direct VAT invoice with optional quotation reference and automatic receipt/ledger settlement when marked Paid.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_invoice">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_inv_customer_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
				<select name="customer_id" id="vpdl_inv_customer_id" required style="width: 100%; padding: 9px 12px;">
					<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
					<?php foreach ( $customers as $c ) : ?>
						<option value="<?php echo esc_attr( (string) $c->id ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
							<?php echo esc_html( (string) $c->name . ' (' . (string) $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . (string) $c->postcode : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_inv_quote_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Linked Quotation (Optional)', 'vpdl-management' ); ?></label>
				<select name="quote_id" id="vpdl_inv_quote_id" style="width: 100%; padding: 9px 12px;">
					<option value="0"><?php esc_html_e( '-- Direct Invoice (No Quote) --', 'vpdl-management' ); ?></option>
					<?php foreach ( $quotes as $q ) : ?>
						<option value="<?php echo esc_attr( (string) $q->id ); ?>">
							<?php echo esc_html( (string) $q->quote_number . ' (' . $currency . number_format( (float) $q->grand_total, 2 ) . ')' ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_inv_vat_treatment" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'VAT Treatment (%)', 'vpdl-management' ); ?></label>
				<select name="vat_treatment" id="vpdl_inv_vat_treatment" style="width: 100%; padding: 9px 12px; font-family: monospace;">
					<option value="<?php echo esc_attr( (string) $vat_rate ); ?>" selected><?php printf( esc_html__( 'Standard VAT (%s%%)', 'vpdl-management' ), esc_html( (string) $vat_rate ) ); ?></option>
					<option value="0"><?php esc_html_e( 'Zero / Exempt VAT (0%)', 'vpdl-management' ); ?></option>
				</select>
			</div>

			<div>
				<label for="vpdl_inv_payment_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Status', 'vpdl-management' ); ?></label>
				<select name="payment_status" id="vpdl_inv_payment_status" style="width: 100%; padding: 9px 12px;">
					<option value="Unpaid" selected><?php esc_html_e( 'Unpaid (Due)', 'vpdl-management' ); ?></option>
					<option value="Paid"><?php esc_html_e( 'Paid (Generate Receipt & Ledger Entry)', 'vpdl-management' ); ?></option>
				</select>
			</div>
		</div>

		<div style="border: 1px solid var(--vpdl-border-color); border-radius: 10px; padding: 16px; margin-bottom: 20px; background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 12px; font-weight: 800; color: var(--vpdl-text-main); margin-bottom: 10px;">
				<?php esc_html_e( 'Invoice Line Item & Subtotal (Ex. VAT)', 'vpdl-management' ); ?>
			</div>
			<div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 12px;">
				<input type="text" name="items[0][description]" required placeholder="<?php esc_attr_e( 'e.g. Architectural & Structural Engineering Fee Milestone', 'vpdl-management' ); ?>" style="padding: 9px 12px;">
				<input type="number" step="1" min="1" name="items[0][quantity]" value="1" required style="padding: 9px 12px; font-family: monospace;">
				<input type="number" step="0.01" min="0.01" name="subtotal" required placeholder="<?php esc_attr_e( 'Subtotal Ex. VAT', 'vpdl-management' ); ?>" style="padding: 9px 12px; font-family: monospace; font-weight: 800;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" style="height: 40px; padding: 0 24px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Generate VAT Invoice', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>