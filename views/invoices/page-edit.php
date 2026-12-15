<?php
/**
 * Invoices Page 4: Edit Payment Status & Invoice Details
 * File: views/invoices/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have permission to edit invoices.', 'vpdl-management' ), 403 );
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

$curr_status = ! empty( $inv_row->payment_status ) ? (string) $inv_row->payment_status : 'Unpaid';
$view_url    = add_query_arg( array( 'sub' => 'view', 'invoice_id' => absint( $inv_row->id ) ), $base_url );
$status_opts = array(
	'Unpaid'    => __( 'Unpaid (Pending Settlement)', 'vpdl-management' ),
	'Paid'      => __( 'Paid (Auto-Generate Receipt & Ledger Income)', 'vpdl-management' ),
	'Cancelled' => __( 'Cancelled / Void', 'vpdl-management' ),
);
if ( '' !== $curr_status && ! isset( $status_opts[ $curr_status ] ) ) {
	$status_opts[ $curr_status ] = $curr_status;
}
?>

<style>
	.vpdl-inv-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-inv-edit-root .vpdl-inv-save-btn {
		height: 40px;
		padding: 0 24px;
		font-weight: 700;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		border-radius: 8px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-inv-edit-root .vpdl-inv-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-inv-card vpdl-inv-form-card vpdl-inv-edit-root" id="vpdlInvoiceEditCard" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'INVOICE SETTLEMENT & STATUS UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php
				printf(
					/* translators: %s: invoice reference number */
					esc_html__( 'Edit Invoice (%s)', 'vpdl-management' ),
					'<span style="font-family: monospace; color: #5C4D8C;">' . esc_html( (string) $inv_row->invoice_number ) . '</span>'
				);
				?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12.5px; color: var(--vpdl-text-muted);">
				<?php echo esc_html( ! empty( $inv_row->customer_name ) ? (string) $inv_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?>
				&bull;
				<strong style="font-family: monospace; color: #5482B9;"><?php echo esc_html( $currency . number_format( (float) $inv_row->grand_total, 2 ) ); ?></strong>
			</p>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px; color: #5482B9; border-color: rgba(84, 130, 185, 0.30);">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'View A4 Sheet', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlInvoiceEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_payment_status">
		<input type="hidden" name="return_view" value="invoices">
		<input type="hidden" name="invoice_id" value="<?php echo esc_attr( (string) $inv_row->id ); ?>">

		<div style="margin-bottom: 20px;">
			<label for="vpdl_edit_inv_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;">
				<?php esc_html_e( 'Payment Status', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span>
			</label>
			<select name="payment_status" id="vpdl_edit_inv_status" class="vpdl-inv-select" style="width: 100%; padding: 10px 12px;">
				<?php foreach ( $status_opts as $st_val => $st_label ) : ?>
					<option value="<?php echo esc_attr( $st_val ); ?>" <?php selected( $curr_status, $st_val ); ?>><?php echo esc_html( $st_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-inv-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>