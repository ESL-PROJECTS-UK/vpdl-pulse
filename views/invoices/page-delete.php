<?php
/**
 * Invoices Page 5: Dedicated Delete Confirmation Page
 * File: views/invoices/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete invoices.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=invoices' );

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
	<div class="vpdl-inv-card vpdl-inv-table-wrap" style="text-align: center; padding: 32px; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested invoice record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<style>
	.vpdl-inv-del-root {
		max-width: 640px;
		margin: 0 auto;
		border: 2px solid #D71920 !important;
	}
	.vpdl-inv-del-root .vpdl-inv-del-btn {
		height: 42px;
		padding: 0 24px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		color: #ffffff !important;
		border: 1px solid #D71920 !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-inv-del-root .vpdl-inv-del-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-inv-card vpdl-inv-form-card vpdl-inv-del-root" id="vpdlInvoiceDeleteCard">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE BILLING RECORD REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: invoice reference number */
					esc_html__( 'Confirm Invoice Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $inv_row->invoice_number )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this invoice from the billing register. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( ! empty( $inv_row->customer_name ) ? (string) $inv_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Payment Status:', 'vpdl-management' ); ?></strong>
			<span style="font-weight: 700; color: #5C4D8C;"><?php echo esc_html( (string) $inv_row->payment_status ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Gross Total:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $inv_row->grand_total, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlInvoiceDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_invoice">
		<input type="hidden" name="return_view" value="invoices">
		<input type="hidden" name="invoice_id" value="<?php echo esc_attr( (string) $inv_row->id ); ?>">

		<button type="submit" class="vpdl-inv-del-btn">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Invoice', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>