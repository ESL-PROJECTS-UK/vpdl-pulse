<?php
/**
 * Invoices Page 4: Edit Payment Status & Invoice Details
 * File: views/invoices/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have permission to edit invoices.', 'vpdl-management' ), 403 );
}

$invoice_id = isset( $_GET['invoice_id'] ) ? absint( $_GET['invoice_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inv_row = $invoice_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name 
         FROM {$t_inv} i 
         LEFT JOIN {$t_cust} c ON i.customer_id = c.id 
         WHERE i.id = %d",
		$invoice_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $inv_row ) :
	?>
	<div class="vpdl-inv-card vpdl-inv-table-wrap" style="text-align: center; padding: 32px;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested invoice record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_status = ! empty( $inv_row->payment_status ) ? (string) $inv_row->payment_status : 'Unpaid';
?>

<div class="vpdl-inv-card vpdl-inv-form-card" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php printf( esc_html__( 'Edit Invoice (%s)', 'vpdl-management' ), esc_html( (string) $inv_row->invoice_number ) ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php echo esc_html( ! empty( $inv_row->customer_name ) ? (string) $inv_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?> &bull; <?php echo esc_html( $currency . number_format( (float) $inv_row->grand_total, 2 ) ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_payment_status">
		<input type="hidden" name="invoice_id" value="<?php echo esc_attr( (string) $inv_row->id ); ?>">

		<div style="margin-bottom: 20px;">
			<label for="vpdl_edit_inv_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Status', 'vpdl-management' ); ?></label>
			<select name="payment_status" id="vpdl_edit_inv_status" style="width: 100%; padding: 10px 12px;">
				<option value="Unpaid" <?php selected( $curr_status, 'Unpaid' ); ?>><?php esc_html_e( 'Unpaid (Pending Settlement)', 'vpdl-management' ); ?></option>
				<option value="Paid" <?php selected( $curr_status, 'Paid' ); ?>><?php esc_html_e( 'Paid (Auto-Generate Receipt & Ledger Income)', 'vpdl-management' ); ?></option>
				<option value="Cancelled" <?php selected( $curr_status, 'Cancelled' ); ?>><?php esc_html_e( 'Cancelled / Void', 'vpdl-management' ); ?></option>
			</select>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" style="height: 40px; padding: 0 24px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>