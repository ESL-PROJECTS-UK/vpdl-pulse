<?php
/**
 * Reports Page 1: Financial & Operational Overview
 * File: views/reports/page-overview.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$cust_count  = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_cust}" );
$quote_count = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_quotes}" );
$inv_count   = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inv}" );
$inq_count   = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inq}" );
// phpcs:enable
?>

<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Ledger Income (Inflows)', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( $total_income, 2 ) ); ?></div>
		<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Recorded cash inflows', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Ledger Expenses (Outflows)', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #ef4444;"><?php echo esc_html( $currency . ' ' . number_format( $total_expense, 2 ) ); ?></div>
		<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Recorded expenses & payouts', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net Operating Margin', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: <?php echo $net_margin >= 0 ? '#0284c7' : '#ef4444'; ?>;">
			<?php echo esc_html( $currency . ' ' . number_format( $net_margin, 2 ) ); ?>
		</div>
		<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Net surplus / deficit', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net HMRC VAT Due', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #f59e0b;"><?php echo esc_html( $currency . ' ' . number_format( $net_vat_due, 2 ) ); ?></div>
		<div class="vpdl-rep-kpi-sub"><?php printf( esc_html__( 'Rate: %s%%', 'vpdl-management' ), esc_html( (string) $vat_rate ) ); ?></div>
	</div>
</div>

<div class="vpdl-rep-card vpdl-rep-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Practice Activity & Volume Snapshot', 'vpdl-management' ); ?>
	</h3>

	<div class="vpdl-rep-responsive-table">
		<table class="vpdl-rep-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Metric / Register', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Total Records', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Associated Value', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td style="font-weight: 700;"><?php esc_html_e( 'Clients & Leads', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700;"><?php echo esc_html( number_format( $cust_count ) ); ?></td>
					<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
				</tr>
				<tr>
					<td style="font-weight: 700;"><?php esc_html_e( 'Project Inquiries', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700;"><?php echo esc_html( number_format( $inq_count ) ); ?></td>
					<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
				</tr>
				<tr>
					<td style="font-weight: 700;"><?php esc_html_e( 'Quotations Issued', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700;"><?php echo esc_html( number_format( $quote_count ) ); ?></td>
					<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
				</tr>
				<tr>
					<td style="font-weight: 700;"><?php esc_html_e( 'Invoices Raised', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700;"><?php echo esc_html( number_format( $inv_count ) ); ?></td>
					<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981;">
						<?php echo esc_html( $currency . ' ' . number_format( $inv_paid_sum + $inv_unpaid_sum, 2 ) ); ?>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>