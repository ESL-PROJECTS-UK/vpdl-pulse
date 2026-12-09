<?php
/**
 * Invoices Page 1: Invoices & Billing Registry Table
 * File: views/invoices/page-list.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$filter_status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'all';

$where_sql = '';
if ( 'unpaid' === $filter_status ) {
	$where_sql = " WHERE i.payment_status = 'Unpaid' ";
} elseif ( 'paid' === $filter_status ) {
	$where_sql = " WHERE i.payment_status = 'Paid' ";
} elseif ( 'cancelled' === $filter_status ) {
	$where_sql = " WHERE i.payment_status = 'Cancelled' ";
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$invoices = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.postcode AS customer_postcode,
            r.receipt_number, r.access_token AS receipt_token
     FROM {$t_inv} i
     LEFT JOIN {$t_cust} c ON i.customer_id = c.id
     LEFT JOIN {$t_receipts} r ON r.invoice_id = i.id
     {$where_sql}
     ORDER BY i.id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-inv-card vpdl-inv-table-wrap">
	<div class="vpdl-inv-search-row vpdl-no-print" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px;">
		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'all' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'all' === $filter_status ? 'background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent);' : ''; ?>">
				<span><?php esc_html_e( 'All', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'unpaid' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'unpaid' === $filter_status ? 'background: #f59e0b; color: #ffffff; border-color: #f59e0b;' : ''; ?>">
				<span><?php esc_html_e( 'Unpaid', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'paid' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'paid' === $filter_status ? 'background: #10b981; color: #ffffff; border-color: #10b981;' : ''; ?>">
				<span><?php esc_html_e( 'Paid', 'vpdl-management' ); ?></span>
			</a>
		</div>

		<div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 240px; justify-content: flex-end;">
			<input type="text" id="vpdlInvoiceSearch" placeholder="<?php esc_attr_e( 'Search invoice number, client, postcode, or status...', 'vpdl-management' ); ?>" class="vpdl-inv-search-input" style="max-width: 340px;">
			<span id="vpdlInvoiceCountDisplay" class="vpdl-inv-count-display">
				<?php printf( esc_html__( 'Showing %d invoices', 'vpdl-management' ), absint( is_array( $invoices ) ? count( $invoices ) : 0 ) ); ?>
			</span>
		</div>
	</div>

	<div class="vpdl-inv-responsive-table">
		<table class="vpdl-inv-table" id="vpdlInvoicesTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Invoice Ref', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client & Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Subtotal (Ex. VAT)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Total', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Payment Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $invoices ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-inv-empty-state">
							<?php esc_html_e( 'No invoices found in this view. Click "Create Invoice" to issue a new VAT invoice.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $invoices as $inv ) :
						$pay_status   = ! empty( $inv->payment_status ) ? (string) $inv->payment_status : 'Unpaid';
						$status_lower = strtolower( $pay_status );
						$status_class = 'vpdl-status-unpaid';
						if ( 'paid' === $status_lower ) {
							$status_class = 'vpdl-status-paid';
						} elseif ( 'cancelled' === $status_lower ) {
							$status_class = 'vpdl-status-cancelled';
						}

						$client_name = ! empty( $inv->customer_name ) ? (string) $inv->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$view_url    = add_query_arg( array( 'sub' => 'view', 'invoice_id' => absint( $inv->id ) ), $base_url );
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'invoice_id' => absint( $inv->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'invoice_id' => absint( $inv->id ) ), $base_url );
						$receipt_url = ! empty( $inv->receipt_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $inv->receipt_token ) ) : '';
						?>
						<tr class="vpdl-inv-row" style="break-inside: avoid;">
							<td class="vpdl-inv-num-cell">
								<?php echo esc_html( (string) $inv->invoice_number ); ?>
								<div style="font-size: 10.5px; color: var(--vpdl-text-muted); font-family: sans-serif; font-weight: 500; margin-top: 2px;">
									<?php echo esc_html( substr( (string) $inv->created_at, 0, 10 ) ); ?>
								</div>
							</td>
							<td>
								<strong class="vpdl-inv-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div class="vpdl-inv-client-meta">
									<?php echo esc_html( ! empty( $inv->customer_phone ) ? (string) $inv->customer_phone : '—' ); ?>
									<?php if ( ! empty( $inv->customer_postcode ) ) : ?>
										&bull; <span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( (string) $inv->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td class="vpdl-inv-sub-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $inv->subtotal, 2 ) ); ?>
							</td>
							<td class="vpdl-inv-gross-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $inv->grand_total, 2 ) ); ?>
							</td>
							<td>
								<span class="vpdl-inv-status-badge <?php echo esc_attr( $status_class ); ?>">
									<?php echo esc_html( $pay_status ); ?>
								</span>
								<?php if ( ! empty( $inv->receipt_number ) ) : ?>
									<div style="font-family: monospace; font-size: 10.5px; color: #10b981; margin-top: 3px;">
										<?php echo esc_html( (string) $inv->receipt_number ); ?>
									</div>
								<?php endif; ?>
							</td>
							<td class="vpdl-inv-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( ! empty( $receipt_url ) ) : ?>
									<a href="<?php echo esc_url( $receipt_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-inv-btn-view" style="text-decoration: none; color: #10b981; border-color: rgba(16, 185, 129, 0.3);">
										<?php echo vpdl_get_svg( 'receipt', '', 13 ); ?>
										<span><?php esc_html_e( 'Receipt', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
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