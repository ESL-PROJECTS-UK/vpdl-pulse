<?php
/**
 * Reports Page 3: Invoices & Receivables Audit Register
 * File: views/reports/page-invoices.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Access Denied: Financial & audit report privileges required.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inv_rows = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.postcode
	 FROM {$t_inv} i
	 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
	 ORDER BY i.id DESC
	 LIMIT 200"
);

$inv_paid_sum   = isset( $inv_paid_sum ) ? (float) $inv_paid_sum : (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Paid'" );
$inv_unpaid_sum = isset( $inv_unpaid_sum ) ? (float) $inv_unpaid_sum : (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Unpaid'" );
// phpcs:enable

$inv_rows = is_array( $inv_rows ) ? $inv_rows : array();
$sum_sub  = 0.00;
$sum_gross = 0.00;
?>

<style>
	.vpdl-rep-invoices-root .vpdl-rep-kpi-paid {
		border-top: 4px solid #5482B9 !important;
	}
	.vpdl-rep-invoices-root .vpdl-rep-kpi-unpaid {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-rep-invoices-root .vpdl-rep-table-card {
		border-top: 3px solid #5C4D8C !important;
	}
	.vpdl-rep-invoices-root .vpdl-rep-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-rep-invoices-root .vpdl-rep-table tfoot td {
		background: rgba(11, 11, 13, 0.04);
		border-top: 2px solid #0B0B0D;
		font-weight: 800;
	}
</style>

<div class="vpdl-rep-invoices-root" id="vpdlReportsInvoicesWrap">

	<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-paid">
			<div class="vpdl-rep-kpi-lbl" style="color: #5C4D8C;"><?php esc_html_e( 'Settled / Paid Invoices', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $inv_paid_sum, 2 ) ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-unpaid">
			<div class="vpdl-rep-kpi-lbl" style="color: #5C4D8C;"><?php esc_html_e( 'Unpaid / Receivables Due', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #D71920; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $inv_unpaid_sum, 2 ) ); ?></div>
		</div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-table-wrap vpdl-rep-table-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
			<?php esc_html_e( 'BILLING & RECEIVABLES RECONCILIATION', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Invoices Audit Log', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $inv_rows ) ); ?>)
		</h3>

		<div class="vpdl-rep-responsive-table">
			<table class="vpdl-rep-table" id="vpdlReportsInvoicesTable">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Invoice Ref', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Client', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'Subtotal', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'Gross Total', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $inv_rows ) ) : ?>
						<tr>
							<td colspan="5" class="vpdl-rep-empty-state"><?php esc_html_e( 'No invoices found.', 'vpdl-management' ); ?></td>
						</tr>
					<?php else : ?>
						<?php
						foreach ( $inv_rows as $ir ) :
							$sub_val   = (float) ( $ir->subtotal ?? 0.00 );
							$gross_val = (float) ( $ir->grand_total ?? 0.00 );
							$sum_sub   += $sub_val;
							$sum_gross += $gross_val;
							$st_label  = ! empty( $ir->payment_status ) ? (string) $ir->payment_status : 'Unpaid';
							$is_paid   = ( 'paid' === strtolower( $st_label ) );
							$st_color  = $is_paid ? '#5482B9' : '#D71920';
							$st_bg     = $is_paid ? 'rgba(84, 130, 185, 0.14)' : 'rgba(215, 25, 32, 0.10)';
							?>
							<tr style="break-inside: avoid;">
								<td style="font-family: monospace; font-weight: 800; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( (string) $ir->invoice_number ); ?></td>
								<td style="font-weight: 700; color: var(--vpdl-text-main);">
									<?php echo esc_html( ! empty( $ir->customer_name ) ? (string) $ir->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?>
									<?php if ( ! empty( $ir->postcode ) ) : ?>
										<span style="font-family: monospace; font-size: 11px; color: #5482B9; margin-left: 6px;"><?php echo esc_html( (string) $ir->postcode ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<span class="vpdl-rep-pill vpdl-pill-cat" style="background: <?php echo esc_attr( $st_bg ); ?>; color: <?php echo esc_attr( $st_color ); ?>; font-weight: 800;">
										<?php echo esc_html( $st_label ); ?>
									</span>
								</td>
								<td style="text-align: right; font-family: monospace; color: #0B0B0D; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sub_val, 2 ) ); ?></td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5482B9; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $gross_val, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
				<?php if ( ! empty( $inv_rows ) ) : ?>
					<tfoot>
						<tr>
							<td colspan="3" style="color: #0B0B0D; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.4px;"><?php esc_html_e( 'Audit Register Totals', 'vpdl-management' ); ?></td>
							<td style="text-align: right; font-family: monospace; color: #0B0B0D; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_sub, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; color: #5482B9; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_gross, 2 ) ); ?></td>
						</tr>
					</tfoot>
				<?php endif; ?>
			</table>
		</div>
	</div>

</div>