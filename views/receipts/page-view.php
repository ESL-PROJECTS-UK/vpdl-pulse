<?php
/**
 * Receipts Page 2: Detailed Payment Receipt & Print View
 * File: views/receipts/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$receipt_id = isset( $_GET['receipt_id'] ) ? absint( $_GET['receipt_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$rec_row = $receipt_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT r.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email, c.site_address, c.postcode,
                i.invoice_number, i.grand_total AS invoice_total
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

$client_name = ! empty( $rec_row->customer_name ) ? (string) $rec_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$inv_num     = ! empty( $rec_row->invoice_number ) ? (string) $rec_row->invoice_number : ( '#' . absint( $rec_row->invoice_id ) );
$paid_str    = ! empty( $rec_row->paid_date ) ? date_i18n( 'd M Y', strtotime( (string) $rec_row->paid_date ) ) : '—';
$public_url  = ! empty( $rec_row->access_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $rec_row->access_token ) ) : '';
$edit_url    = add_query_arg( array( 'sub' => 'edit', 'receipt_id' => absint( $rec_row->id ) ), $base_url );
?>

<div class="vpdl-rec-card vpdl-rec-form-card" style="max-width: 820px; margin: 0 auto;">

	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 3px;">
				<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
				<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<?php if ( $is_admin ) : ?>
				<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 8px 14px;">
					<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
					<span><?php esc_html_e( 'Edit Receipt', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<button type="button" data-action="print-window" style="height: 36px; padding: 0 16px; font-size: 12.5px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'printer', '', 14 ); ?>
				<span><?php esc_html_e( 'Print / PDF', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Receipts', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
		<span style="font-size: 12px; font-weight: 800; color: #10b981; background: rgba(16, 185, 129, 0.12); padding: 5px 12px; border-radius: 6px; text-transform: uppercase;">
			<?php esc_html_e( 'Official Payment Receipt • Settled', 'vpdl-management' ); ?>
		</span>
		<div style="font-size: 13px; font-family: monospace; font-weight: 800; color: #10b981;">
			<?php echo esc_html( (string) $rec_row->receipt_number ); ?>
		</div>
	</div>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 20px;">
		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--vpdl-text-muted); margin-bottom: 8px;">
				<?php esc_html_e( 'Received From (Client)', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $client_name ); ?></div>
			<div style="font-size: 12.5px; font-family: monospace; margin-top: 4px;"><?php echo esc_html( (string) $rec_row->customer_phone ); ?></div>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( (string) $rec_row->customer_email ); ?></div>
		</div>

		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--vpdl-text-muted); margin-bottom: 8px;">
				<?php esc_html_e( 'Settlement Details', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 12.5px;"><?php esc_html_e( 'Invoice Settled:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( $inv_num ); ?></strong></div>
			<div style="font-size: 12.5px; margin-top: 4px;"><?php esc_html_e( 'Payment Method:', 'vpdl-management' ); ?> <strong><?php echo esc_html( (string) $rec_row->payment_method ); ?></strong></div>
			<div style="font-size: 12.5px; margin-top: 4px;"><?php esc_html_e( 'Reference:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( (string) $rec_row->payment_reference ); ?></strong></div>
			<div style="font-size: 12.5px; margin-top: 4px;"><?php esc_html_e( 'Paid Date:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( $paid_str ); ?></strong></div>
		</div>
	</div>

	<div style="padding: 16px 20px; border-radius: 10px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
		<span style="font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);"><?php esc_html_e( 'Total Amount Paid & Reconciled:', 'vpdl-management' ); ?></span>
		<strong style="font-family: monospace; font-size: 20px; font-weight: 800; color: #10b981;">
			<?php echo esc_html( $currency . ' ' . number_format( (float) $rec_row->amount_paid, 2 ) ); ?>
		</strong>
	</div>

	<?php if ( ! empty( $public_url ) ) : ?>
		<div style="padding: 12px 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.06); border: 1px solid rgba(2, 132, 199, 0.2); font-size: 12px;" class="vpdl-no-print">
			<strong><?php esc_html_e( 'Public Receipt Link:', 'vpdl-management' ); ?></strong>
			<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-family: monospace; color: var(--vpdl-accent); word-break: break-all;"><?php echo esc_html( $public_url ); ?></a>
		</div>
	<?php endif; ?>

</div>