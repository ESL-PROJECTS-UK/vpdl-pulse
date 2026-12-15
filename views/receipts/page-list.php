<?php
/**
 * Receipts Page 1: Paid Receipts Ledger Table
 * File: views/receipts/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_view_receipts' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_receipts = isset( $t_receipts ) ? $t_receipts : $wpdb->prefix . 'vpdl_receipts';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_inv      = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=receipts' );
$is_admin   = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );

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

$receipts      = is_array( $receipts ) ? $receipts : array();
$receipt_count = count( $receipts );
?>

<style>
	.vpdl-rec-list-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-rec-list-root .vpdl-rec-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-rec-list-root .vpdl-rec-num-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5C4D8C !important;
		white-space: nowrap;
	}
	.vpdl-rec-list-root .vpdl-pill-method {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.28);
	}
	.vpdl-rec-list-root .vpdl-rec-amount-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5482B9 !important;
		white-space: nowrap;
	}
	.vpdl-rec-list-root .vpdl-btn-del-rec {
		text-decoration: none;
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-rec-list-root .vpdl-btn-del-rec:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-rec-card vpdl-rec-table-wrap vpdl-rec-list-root" id="vpdlReceiptsListCard">
	<div style="margin-bottom: 10px;">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C;">
			<?php esc_html_e( 'VERIFIED SETTLEMENT & PAYMENT AUDIT LOG', 'vpdl-management' ); ?>
		</div>
	</div>

	<div class="vpdl-rec-search-row vpdl-no-print">
		<input type="text" id="vpdlReceiptSearch" placeholder="<?php esc_attr_e( 'Search receipt number, invoice, client, reference, or method...', 'vpdl-management' ); ?>" class="vpdl-rec-search-input">
		<span id="vpdlReceiptCountDisplay" class="vpdl-rec-count-display" style="font-family: monospace; color: #0B0B0D; font-weight: 700;">
			<?php
			printf(
				/* translators: %d: number of displayed receipts */
				esc_html__( 'Showing %d receipts', 'vpdl-management' ),
				absint( $receipt_count )
			);
			?>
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
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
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
						$inv_num     = ! empty( $rec->invoice_number ) ? (string) $rec->invoice_number : ( '#' . absint( $rec->invoice_id ?? 0 ) );
						$paid_str    = ! empty( $rec->paid_date ) ? date_i18n( 'd M Y', strtotime( (string) $rec->paid_date ) ) : '—';
						$view_url    = add_query_arg( array( 'sub' => 'view', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'receipt_id' => absint( $rec->id ) ), $base_url );
						$public_url  = ! empty( $rec->access_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $rec->access_token ) ) : '';
						?>
						<tr class="vpdl-rec-row" style="break-inside: avoid;">
							<td class="vpdl-rec-num-cell">
								<?php echo esc_html( (string) $rec->receipt_number ); ?>
							</td>
							<td>
								<strong class="vpdl-rec-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div class="vpdl-rec-client-meta">
									<?php
									printf(
										/* translators: %s: invoice number */
										esc_html__( 'Invoice: %s', 'vpdl-management' ),
										esc_html( $inv_num )
									);
									?>
									<?php if ( ! empty( $rec->customer_postcode ) ) : ?>
										&bull; <span style="font-family: monospace; color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $rec->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td>
								<span class="vpdl-rec-pill vpdl-pill-method"><?php echo esc_html( (string) ( $rec->payment_method ?? '—' ) ); ?></span>
								<?php if ( ! empty( $rec->payment_reference ) ) : ?>
									<div class="vpdl-rec-ref-sub" style="font-family: monospace; color: #0B0B0D;"><?php echo esc_html( (string) $rec->payment_reference ); ?></div>
								<?php endif; ?>
							</td>
							<td class="vpdl-rec-date-cell" style="font-family: monospace; color: #0B0B0D;">
								<?php echo esc_html( $paid_str ); ?>
							</td>
							<td class="vpdl-rec-amount-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) ( $rec->amount_paid ?? 0 ), 2 ) ); ?>
							</td>
							<td class="vpdl-rec-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( ! empty( $public_url ) ) : ?>
									<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-rec-btn-view" style="text-decoration: none;">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Public', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-rec-btn-view" style="text-decoration: none;">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>

									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-rec-btn-view vpdl-btn-del-rec">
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
	var searchInput = document.getElementById('vpdlReceiptSearch');
	var table = document.getElementById('vpdlReceiptsTable');
	var countDisplay = document.getElementById('vpdlReceiptCountDisplay');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-rec-row');
		var visible = 0;
		rows.forEach(function(row) {
			var text = (row.textContent || '').toLowerCase();
			var match = query === '' || text.indexOf(query) !== -1;
			row.style.display = match ? '' : 'none';
			if (match) visible++;
		});
		if (countDisplay) {
			countDisplay.textContent = 'Showing ' + visible + ' receipts';
		}
	});
})();
</script>