<?php
/**
 * Reports Page 3: Invoices & Receivables Audit Register
 * File: views/reports/page-invoices.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inv_rows = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.postcode
     FROM {$t_inv} i
     LEFT JOIN {$t_cust} c ON i.customer_id = c.id
     ORDER BY i.id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Settled / Paid Invoices', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( $inv_paid_sum, 2 ) ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Unpaid / Receivables Due', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #f59e0b;"><?php echo esc_html( $currency . ' ' . number_format( $inv_unpaid_sum, 2 ) ); ?></div>
	</div>
</div>

<div class="vpdl-rep-card vpdl-rep-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Invoices Audit Log', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $inv_rows ) ? count( $inv_rows ) : 0 ) ); ?>)
	</h3>

	<div class="vpdl-rep-responsive-table">
		<table class="vpdl-rep-table">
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
					<?php foreach ( $inv_rows as $ir ) : ?>
						<tr>
							<td style="font-family: monospace; font-weight: 800; color: var(--vpdl-accent);"><?php echo esc_html( (string) $ir->invoice_number ); ?></td>
							<td style="font-weight: 600;"><?php echo esc_html( (string) ( $ir->customer_name ?: __( 'Unknown Client', 'vpdl-management' ) ) ); ?></td>
							<td><span class="vpdl-rep-pill vpdl-pill-cat"><?php echo esc_html( (string) $ir->payment_status ); ?></span></td>
							<td style="text-align: right; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $ir->subtotal, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $ir->grand_total, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>