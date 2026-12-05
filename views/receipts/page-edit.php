<?php
/**
 * Receipts Page 3: Edit Payment Receipt Details
 * File: views/receipts/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to edit receipts.', 'vpdl-management' ), 403 );
}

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

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $rec_row ) :
	?>
	<div class="vpdl-rec-card vpdl-rec-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested payment receipt was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Receipts', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_method = ! empty( $rec_row->payment_method ) ? (string) $rec_row->payment_method : 'Bank Transfer';
?>

<div class="vpdl-rec-card vpdl-rec-form-card" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php printf( esc_html__( 'Edit Payment Receipt (%s)', 'vpdl-management' ), esc_html( (string) $rec_row->receipt_number ) ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php echo esc_html( ! empty( $rec_row->customer_name ) ? (string) $rec_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?> • <?php printf( esc_html__( 'Invoice: %s', 'vpdl-management' ), esc_html( (string) ( $rec_row->invoice_number ?: ( '#' . absint( $rec_row->invoice_id ) ) ) ) ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Receipts', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_receipt_details">
		<input type="hidden" name="receipt_id" value="<?php echo esc_attr( (string) $rec_row->id ); ?>">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_edit_rec_method" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Method', 'vpdl-management' ); ?></label>
				<select name="payment_method" id="vpdl_edit_rec_method" style="width: 100%; padding: 9px 12px;">
					<?php foreach ( array( 'Bank Transfer', 'Bank Settlement', 'BACS', 'Faster Payments', 'Card', 'Cash', 'Cheque' ) as $m_opt ) : ?>
						<option value="<?php echo esc_attr( $m_opt ); ?>" <?php selected( $curr_method, $m_opt ); ?>><?php echo esc_html( $m_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_rec_amount" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php printf( esc_html__( 'Amount Paid (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0.01" name="amount_paid" id="vpdl_edit_rec_amount" value="<?php echo esc_attr( (string) $rec_row->amount_paid ); ?>" required style="width: 100%; padding: 9px 12px; font-family: monospace; font-weight: 800;">
			</div>

			<div>
				<label for="vpdl_edit_rec_date" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Paid Date *', 'vpdl-management' ); ?></label>
				<input type="date" name="paid_date" id="vpdl_edit_rec_date" value="<?php echo esc_attr( (string) $rec_row->paid_date ); ?>" required style="width: 100%; padding: 9px 12px;">
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<label for="vpdl_edit_rec_ref" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Payment Reference', 'vpdl-management' ); ?></label>
			<input type="text" name="payment_reference" id="vpdl_edit_rec_ref" value="<?php echo esc_attr( (string) $rec_row->payment_reference ); ?>" style="width: 100%; padding: 9px 12px; font-family: monospace;">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" style="height: 40px; padding: 0 24px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>