<?php
/**
 * Invoices Page 5: Dedicated Delete Confirmation Page
 * File: views/invoices/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete invoices.', 'vpdl-management' ), 403 );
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
?>

<div class="vpdl-inv-card vpdl-inv-form-card" style="max-width: 640px; margin: 0 auto; border: 2px solid #ef4444;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
				<?php printf( esc_html__( 'Confirm Invoice Deletion (%s)', 'vpdl-management' ), esc_html( (string) $inv_row->invoice_number ) ); ?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this invoice from the billing register. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.7;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( ! empty( $inv_row->customer_name ) ? (string) $inv_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Payment Status:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $inv_row->payment_status ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Gross Total:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $inv_row->grand_total, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_invoice">
		<input type="hidden" name="invoice_id" value="<?php echo esc_attr( (string) $inv_row->id ); ?>">

		<button type="submit" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: #ef4444; color: #ffffff; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Invoice', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>