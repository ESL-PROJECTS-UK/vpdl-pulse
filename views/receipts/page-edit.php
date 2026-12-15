<?php
/**
 * Receipts Page 3: Edit Payment Receipt Details
 * File: views/receipts/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to edit receipts.', 'vpdl-management' ), 403 );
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

$curr_method  = ! empty( $rec_row->payment_method ) ? (string) $rec_row->payment_method : 'Bank Transfer';
$method_list  = array( 'Bank Transfer', 'Bank Settlement', 'BACS', 'Faster Payments', 'Card', 'Cash', 'Cheque' );
if ( ! in_array( $curr_method, $method_list, true ) ) {
	$method_list[] = $curr_method;
}

$client_label = ! empty( $rec_row->customer_name ) ? (string) $rec_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$inv_label    = ! empty( $rec_row->invoice_number ) ? (string) $rec_row->invoice_number : ( '#' . absint( $rec_row->invoice_id ?? 0 ) );
$raw_paid     = (string) ( $rec_row->paid_date ?? '' );
$paid_ymd     = '' !== $raw_paid ? substr( $raw_paid, 0, 10 ) : '';
?>

<style>
	.vpdl-rec-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-rec-edit-root .vpdl-rec-save-btn {
		height: 40px;
		padding: 0 24px;
		font-weight: 700;
		background: #D71920 !important;
		color: #ffffff !important;
		border: 1px solid #D71920 !important;
		border-radius: 8px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-rec-edit-root .vpdl-rec-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-rec-card vpdl-rec-form-card vpdl-rec-edit-root" id="vpdlReceiptEditCard" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'SETTLEMENT RECORD CORRECTION', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Edit Payment Receipt', 'vpdl-management' ); ?>
				(<span style="font-family: monospace; color: #5C4D8C;"><?php echo esc_html( (string) $rec_row->receipt_number ); ?></span>)
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12.5px; color: var(--vpdl-text-muted);">
				<strong style="color: #5482B9;"><?php echo esc_html( $client_label ); ?></strong>
				&bull;
				<span>
					<?php
					printf(
						/* translators: %s: invoice number */
						esc_html__( 'Invoice: %s', 'vpdl-management' ),
						'<strong style="font-family: monospace; color: #0B0B0D;">' . esc_html( $inv_label ) . '</strong>'
					);
					?>
				</span>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Receipts', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlReceiptEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_receipt_details">
		<input type="hidden" name="return_view" value="receipts">
		<input type="hidden" name="receipt_id" value="<?php echo esc_attr( (string) $rec_row->id ); ?>">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_edit_rec_method" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Method', 'vpdl-management' ); ?></label>
				<select name="payment_method" id="vpdl_edit_rec_method" style="width: 100%; padding: 9px 12px;">
					<?php foreach ( $method_list as $m_opt ) : ?>
						<option value="<?php echo esc_attr( $m_opt ); ?>" <?php selected( $curr_method, $m_opt ); ?>><?php echo esc_html( $m_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_rec_amount" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Amount Paid (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
					<span style="color: #D71920;">*</span>
				</label>
				<input type="number" step="0.01" min="0.01" name="amount_paid" id="vpdl_edit_rec_amount" value="<?php echo esc_attr( (string) ( $rec_row->amount_paid ?? 0 ) ); ?>" required style="width: 100%; padding: 9px 12px; font-family: monospace; font-weight: 800; color: #5482B9;">
			</div>

			<div>
				<label for="vpdl_edit_rec_date" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Paid Date', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="date" name="paid_date" id="vpdl_edit_rec_date" value="<?php echo esc_attr( $paid_ymd ); ?>" required style="width: 100%; padding: 9px 12px; color: #0B0B0D;">
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<label for="vpdl_edit_rec_ref" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Reference', 'vpdl-management' ); ?></label>
			<input type="text" name="payment_reference" id="vpdl_edit_rec_ref" value="<?php echo esc_attr( (string) ( $rec_row->payment_reference ?? '' ) ); ?>" style="width: 100%; padding: 9px 12px; font-family: monospace; color: #0B0B0D; font-weight: 700;">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-rec-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>