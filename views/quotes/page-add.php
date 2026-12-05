<?php
/**
 * Quotes Page 2: Create New Quotation Form
 * File: views/quotes/page-add.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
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
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_quotation">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_quote_customer_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
				<select name="customer_id" id="vpdl_quote_customer_id" required style="width: 100%; padding: 9px 12px;">
					<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
					<?php foreach ( $customers as $c ) : ?>
						<option value="<?php echo esc_attr( (string) $c->id ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
							<?php echo esc_html( (string) $c->name . ' (' . (string) $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . (string) $c->postcode : '' ) ); ?>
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
				<input type="number" step="0.01" min="0.01" name="subtotal" id="vpdl_quote_subtotal" required placeholder="0.00" style="width: 100%; padding: 9px 12px; font-family: monospace; font-weight: 800;">
			</div>
		</div>

		<div style="border: 1px solid var(--vpdl-border-color); border-radius: 10px; padding: 16px; margin-bottom: 20px; background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 12px; font-weight: 800; color: var(--vpdl-text-main); margin-bottom: 10px;">
				<?php esc_html_e( 'Primary Proposal Line Item', 'vpdl-management' ); ?>
			</div>
			<div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 12px;">
				<input type="text" name="items[0][description]" required placeholder="<?php esc_attr_e( 'e.g. Planning & Structural Design Package', 'vpdl-management' ); ?>" style="padding: 9px 12px;">
				<input type="number" step="1" min="1" name="items[0][quantity]" value="1" required style="padding: 9px 12px; font-family: monospace;">
				<input type="number" step="0.01" min="0" name="items[0][unit_price]" value="0.00" required style="padding: 9px 12px; font-family: monospace;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" style="height: 40px; padding: 0 24px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Generate Quotation', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>