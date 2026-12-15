<?php
/**
 * Receipts Page 4: Dedicated Delete Confirmation Page
 * File: views/receipts/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete receipts.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_receipts = isset( $t_receipts ) ? $t_receipts : $wpdb->prefix . 'vpdl_receipts';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_inv      = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=receipts' );
$list_url   = add_query_arg( 'sub', 'list', $base_url );

$receipt_id = isset( $_GET['receipt_id'] ) ? absint( $_GET['receipt_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$rec_row = $receipt_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT r.*, c.name AS customer_name, i.invoice_number
		 FROM {$t_receipts} r
		 LEFT JOIN {$t_cust} c ON r.customer_id = c.id
		 LEFT JOIN {$t_inv} i ON r.invoice_id = i.id
		 WHERE r.id = %d",
		$receipt_id
	)
) : null;
// phpcs:enable

if ( ! $rec_row ) :
	?>
	<div class="vpdl-rec-card vpdl-rec-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested payment receipt was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px; background: #D71920; border-color: #D71920; color: #ffffff;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Receipts', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$client_label = ! empty( $rec_row->customer_name ) ? (string) $rec_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$inv_label    = ! empty( $rec_row->invoice_number ) ? (string) $rec_row->invoice_number : ( '#' . absint( $rec_row->invoice_id ?? 0 ) );
?>

<style>
	.vpdl-rec-delete-root {
		border: 2px solid #D71920 !important;
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-rec-delete-root .vpdl-rec-btn-delete {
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
	.vpdl-rec-delete-root .vpdl-rec-btn-delete:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-rec-card vpdl-rec-form-card vpdl-rec-delete-root" id="vpdlReceiptDeleteCard" style="max-width: 640px; margin: 0 auto;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(215, 25, 32, 0.12); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'PERMANENT SETTLEMENT RECORD REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: receipt number */
					esc_html__( 'Confirm Payment Receipt Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $rec_row->receipt_number )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this receipt from the settlement register. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.05); border: 1px solid rgba(215, 25, 32, 0.24); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75; color: #0B0B0D;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $client_label ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Invoice Ref:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 700;"><?php echo esc_html( $inv_label ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Amount Paid:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $rec_row->amount_paid ?? 0 ), 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlReceiptDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_receipt_record">
		<input type="hidden" name="return_view" value="receipts">
		<input type="hidden" name="receipt_id" value="<?php echo esc_attr( (string) $rec_row->id ); ?>">

		<button type="submit" class="vpdl-rec-btn-delete">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Receipt', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>