<?php
/**
 * Invoices Page 1: Invoices & Billing Registry Table
 * File: views/invoices/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inv      = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_receipts = isset( $t_receipts ) ? $t_receipts : $wpdb->prefix . 'vpdl_receipts';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=invoices' );
$is_admin   = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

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

$invoices = is_array( $invoices ) ? $invoices : array();
?>

<style>
	.vpdl-inv-list-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-inv-list-root .vpdl-inv-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-inv-list-root .vpdl-inv-num-cell {
		color: #5C4D8C !important;
		font-weight: 800;
		font-family: monospace;
	}
	.vpdl-inv-list-root .vpdl-inv-gross-cell {
		color: #0B0B0D !important;
		font-weight: 800;
		font-family: monospace;
	}
	.vpdl-inv-list-root .vpdl-status-paid {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-inv-list-root .vpdl-status-unpaid {
		background: rgba(215, 25, 32, 0.10) !important;
		color: #D71920 !important;
		border: 1px solid rgba(215, 25, 32, 0.28);
	}
	.vpdl-inv-list-root .vpdl-status-cancelled {
		background: rgba(11, 11, 13, 0.08) !important;
		color: #0B0B0D !important;
		border: 1px solid rgba(11, 11, 13, 0.20);
	}
	.vpdl-inv-list-root .vpdl-inv-btn-receipt {
		color: #5482B9 !important;
		border-color: rgba(84, 130, 185, 0.30) !important;
		text-decoration: none;
	}
	.vpdl-inv-list-root .vpdl-inv-btn-receipt:hover {
		background: #5482B9 !important;
		color: #ffffff !important;
	}
	.vpdl-inv-list-root .vpdl-inv-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
		text-decoration: none;
	}
	.vpdl-inv-list-root .vpdl-inv-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-inv-card vpdl-inv-table-wrap vpdl-inv-list-root" id="vpdlInvoicesListCard">
	<div class="vpdl-inv-search-row vpdl-no-print" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px;">
		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'all' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'all' === $filter_status ? 'background: #0B0B0D; color: #ffffff; border-color: #0B0B0D;' : ''; ?>">
				<span><?php esc_html_e( 'All', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'unpaid' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'unpaid' === $filter_status ? 'background: #D71920; color: #ffffff; border-color: #D71920;' : ''; ?>">
				<span><?php esc_html_e( 'Unpaid', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'paid' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'paid' === $filter_status ? 'background: #5482B9; color: #ffffff; border-color: #5482B9;' : ''; ?>">
				<span><?php esc_html_e( 'Paid', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'list', 'status' => 'cancelled' ), $base_url ) ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; <?php echo 'cancelled' === $filter_status ? 'background: #5C4D8C; color: #ffffff; border-color: #5C4D8C;' : ''; ?>">
				<span><?php esc_html_e( 'Cancelled', 'vpdl-management' ); ?></span>
			</a>
		</div>

		<div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 240px; justify-content: flex-end;">
			<input type="text" id="vpdlInvoiceSearch" placeholder="<?php esc_attr_e( 'Search invoice number, client, postcode, or status...', 'vpdl-management' ); ?>" class="vpdl-inv-search-input" style="max-width: 340px;">
			<span id="vpdlInvoiceCountDisplay" class="vpdl-inv-count-display" style="font-weight: 700; color: #5C4D8C;">
				<?php
				printf(
					/* translators: %d: number of invoices shown */
					esc_html__( 'Showing %d invoices', 'vpdl-management' ),
					absint( count( $invoices ) )
				);
				?>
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
						$inv_id       = absint( $inv->id ?? 0 );
						$pay_status   = ! empty( $inv->payment_status ) ? (string) $inv->payment_status : 'Unpaid';
						$status_lower = strtolower( $pay_status );
						$status_class = 'vpdl-status-unpaid';
						if ( 'paid' === $status_lower ) {
							$status_class = 'vpdl-status-paid';
						} elseif ( 'cancelled' === $status_lower ) {
							$status_class = 'vpdl-status-cancelled';
						}

						$client_name = ! empty( $inv->customer_name ) ? (string) $inv->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$view_url    = add_query_arg( array( 'sub' => 'view', 'invoice_id' => $inv_id ), $base_url );
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'invoice_id' => $inv_id ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'invoice_id' => $inv_id ), $base_url );
						$receipt_url = ! empty( $inv->receipt_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $inv->receipt_token ) ) : '';
						?>
						<tr class="vpdl-inv-row" style="break-inside: avoid;">
							<td class="vpdl-inv-num-cell">
								<?php echo esc_html( (string) $inv->invoice_number ); ?>
								<div style="font-size: 10.5px; color: var(--vpdl-text-muted); font-family: sans-serif; font-weight: 500; margin-top: 2px;">
									<?php echo esc_html( substr( (string) ( $inv->created_at ?? '' ), 0, 10 ) ); ?>
								</div>
							</td>
							<td>
								<strong class="vpdl-inv-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div class="vpdl-inv-client-meta">
									<?php echo esc_html( ! empty( $inv->customer_phone ) ? (string) $inv->customer_phone : '—' ); ?>
									<?php if ( ! empty( $inv->customer_postcode ) ) : ?>
										&bull; <span style="font-family: monospace; color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $inv->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td class="vpdl-inv-sub-cell" style="font-family: monospace; white-space: nowrap;">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $inv->subtotal, 2 ) ); ?>
							</td>
							<td class="vpdl-inv-gross-cell" style="white-space: nowrap;">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $inv->grand_total, 2 ) ); ?>
							</td>
							<td>
								<span class="vpdl-inv-status-badge <?php echo esc_attr( $status_class ); ?>">
									<?php echo esc_html( $pay_status ); ?>
								</span>
								<?php if ( ! empty( $inv->receipt_number ) ) : ?>
									<div style="font-family: monospace; font-size: 10.5px; font-weight: 700; color: #5482B9; margin-top: 3px;">
										<?php echo esc_html( (string) $inv->receipt_number ); ?>
									</div>
								<?php endif; ?>
							</td>
							<td class="vpdl-inv-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( ! empty( $receipt_url ) ) : ?>
									<a href="<?php echo esc_url( $receipt_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-inv-btn-view vpdl-inv-btn-receipt">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'receipt', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Receipt', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-inv-btn-view vpdl-inv-btn-delete">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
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

<script>
(function() {
	var searchInput = document.getElementById('vpdlInvoiceSearch');
	var table = document.getElementById('vpdlInvoicesTable');
	var countEl = document.getElementById('vpdlInvoiceCountDisplay');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-inv-row');
		var visible = 0;
		rows.forEach(function(row) {
			var text = (row.textContent || '').toLowerCase();
			var match = query === '' || text.indexOf(query) !== -1;
			row.style.display = match ? '' : 'none';
			if (match) visible++;
		});
		if (countEl) {
			countEl.textContent = 'Showing ' + visible + ' invoices';
		}
	});
})();
</script>