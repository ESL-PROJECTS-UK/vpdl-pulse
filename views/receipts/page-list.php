<?php
/**
 * Receipts Page 1: Paid Receipts Ledger Table
 * File: views/receipts/page-list.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$receipts = $wpdb->get_results(
	"SELECT r.*, c.name AS customer_name, c.phone AS customer_phone, c.postcode AS customer_postcode,
            i.invoice_number
     FROM {$t_receipts} r
     LEFT JOIN {$t_cust} c ON r.customer_id = c.id
     LEFT JOIN {$t_inv} i ON r.invoice_id = i.id
     ORDER BY r.id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-rec-card vpdl-rec-table-wrap">
	<div class="vpdl-rec-search-row">
		<input type="text" id="vpdlReceiptSearch" placeholder="<?php esc_attr_e( 'Search receipt number, invoice, client, reference, or method...', 'vpdl-management' ); ?>" class="vpdl-rec-search-input">
		<span id="vpdlReceiptCountDisplay" class="vpdl-rec-count-display">
			<?php printf( esc_html__( 'Showing %d receipts', 'vpdl-management' ), absint( is_array( $receipts ) ? count( $receipts ) : 0 ) ); ?>
		</span>
	</div>

	<div class="vpdl-rec-responsive-table">
		<table class="vpdl-rec-table" id="vpdlReceiptsTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Receipt No.', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client & Invoice', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Method & Reference', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Paid Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Amount Paid', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $receipts ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-rec-empty-state">
							<?php esc_html_e( 'No payment receipts generated yet. Marking an invoice as Paid automatically issues a receipt.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $receipts as $rec ) :
						$client_name = ! empty( $rec->customer_name ) ? (string) $rec->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$inv_num     = ! empty( $rec->invoice_number ) ? (string) $rec->invoice_number : ( '#' . absint( $rec->invoice_id ) );
						$paid_str    = ! empty( $rec->paid_date ) ? date_i18n( 'd M Y', strtotime( (string) $rec->paid_date ) ) : '—';
						$view_url    = add_query_arg( array( 'sub' => 'view', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$public_url  = ! empty( $rec->access_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $rec->access_token ) ) : '';
						?>
						<tr class="vpdl-rec-row">
							<td class="vpdl-rec-num-cell">
								<?php echo esc_html( (string) $rec->receipt_number ); ?>
							</td>
							<td>
								<strong class="vpdl-rec-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div class="vpdl-rec-client-meta">
									<?php printf( esc_html__( 'Invoice: %s', 'vpdl-management' ), esc_html( $inv_num ) ); ?>
									<?php if ( ! empty( $rec->customer_postcode ) ) : ?>
										• <span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( (string) $rec->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td>
								<span class="vpdl-rec-pill vpdl-pill-method"><?php echo esc_html( (string) $rec->payment_method ); ?></span>
								<?php if ( ! empty( $rec->payment_reference ) ) : ?>
									<div class="vpdl-rec-ref-sub"><?php echo esc_html( (string) $rec->payment_reference ); ?></div>
								<?php endif; ?>
							</td>
							<td class="vpdl-rec-date-cell">
								<?php echo esc_html( $paid_str ); ?>
							</td>
							<td class="vpdl-rec-amount-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $rec->amount_paid, 2 ) ); ?>
							</td>
							<td class="vpdl-rec-actions-cell">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( ! empty( $public_url ) ) : ?>
									<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-rec-btn-view" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'arrow_right', '', 13 ); ?>
										<span><?php esc_html_e( 'Public', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>

									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>