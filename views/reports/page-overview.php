<?php
/**
 * Reports Page 1: Financial & Operational Overview
 * File: views/reports/page-overview.php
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

$t_accounts = isset( $t_accounts ) ? $t_accounts : $wpdb->prefix . 'vpdl_accounts';
$t_inv      = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_quotes   = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_inq      = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$vat_rate   = isset( $vat_rate ) ? (float) $vat_rate : (float) get_option( 'vpdl_vat_rate', 20.00 );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_income   = isset( $total_income ) ? (float) $total_income : (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount), 0.00) FROM {$t_accounts} WHERE type = 'Income'" );
$total_expense  = isset( $total_expense ) ? (float) $total_expense : (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount), 0.00) FROM {$t_accounts} WHERE type = 'Expense'" );
$output_vat     = isset( $output_vat ) ? (float) $output_vat : (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Income'" );
$input_vat      = isset( $input_vat ) ? (float) $input_vat : (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Expense'" );
$inv_paid_sum   = isset( $inv_paid_sum ) ? (float) $inv_paid_sum : (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Paid'" );
$inv_unpaid_sum = isset( $inv_unpaid_sum ) ? (float) $inv_unpaid_sum : (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Unpaid'" );

$cust_count  = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_cust}" );
$quote_count = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_quotes}" );
$inv_count   = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inv}" );
$inq_count   = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inq}" );
// phpcs:enable

$net_margin  = isset( $net_margin ) ? (float) $net_margin : ( $total_income - $total_expense );
$net_vat_due = isset( $net_vat_due ) ? (float) $net_vat_due : ( $output_vat - $input_vat );
?>

<style>
	.vpdl-rep-overview-root .vpdl-rep-kpi-income { border-top: 4px solid #5482B9 !important; }
	.vpdl-rep-overview-root .vpdl-rep-kpi-expense { border-top: 4px solid #D71920 !important; }
	.vpdl-rep-overview-root .vpdl-rep-kpi-margin { border-top: 4px solid #0B0B0D !important; }
	.vpdl-rep-overview-root .vpdl-rep-kpi-vat { border-top: 4px solid #5C4D8C !important; }
	.vpdl-rep-overview-root .vpdl-rep-snapshot-card { border-top: 3px solid #5C4D8C !important; }
	.vpdl-rep-overview-root .vpdl-rep-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-rep-overview-root" id="vpdlReportsOverviewWrap">

	<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-income">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Ledger Income (Inflows)', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $total_income, 2 ) ); ?></div>
			<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Recorded cash inflows', 'vpdl-management' ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-expense">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Ledger Expenses (Outflows)', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #D71920; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $total_expense, 2 ) ); ?></div>
			<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Recorded expenses & payouts', 'vpdl-management' ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-margin">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net Operating Margin', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: <?php echo $net_margin >= 0 ? '#5482B9' : '#D71920'; ?>; font-family: monospace;">
				<?php echo esc_html( $currency . ' ' . number_format( $net_margin, 2 ) ); ?>
			</div>
			<div class="vpdl-rep-kpi-sub"><?php esc_html_e( 'Net surplus / deficit', 'vpdl-management' ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-vat">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net HMRC VAT Due', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #5C4D8C; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $net_vat_due, 2 ) ); ?></div>
			<div class="vpdl-rep-kpi-sub">
				<?php
				printf(
					/* translators: %s: VAT rate percentage */
					esc_html__( 'Rate: %s%%', 'vpdl-management' ),
					esc_html( (string) $vat_rate )
				);
				?>
			</div>
		</div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-table-wrap vpdl-rep-snapshot-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
			<?php esc_html_e( 'OPERATIONAL REGISTER SUMMARY', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Practice Activity & Volume Snapshot', 'vpdl-management' ); ?>
		</h3>

		<div class="vpdl-rep-responsive-table">
			<table class="vpdl-rep-table" id="vpdlReportsOverviewTable">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Metric / Register', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Total Records', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'Associated Value', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr style="break-inside: avoid;">
						<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php esc_html_e( 'Clients & Leads', 'vpdl-management' ); ?></td>
						<td style="font-family: monospace; font-weight: 800; color: #0B0B0D;"><?php echo esc_html( number_format( $cust_count ) ); ?></td>
						<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
					</tr>
					<tr style="break-inside: avoid;">
						<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php esc_html_e( 'Project Inquiries', 'vpdl-management' ); ?></td>
						<td style="font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( number_format( $inq_count ) ); ?></td>
						<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
					</tr>
					<tr style="break-inside: avoid;">
						<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php esc_html_e( 'Quotations Issued', 'vpdl-management' ); ?></td>
						<td style="font-family: monospace; font-weight: 800; color: #0B0B0D;"><?php echo esc_html( number_format( $quote_count ) ); ?></td>
						<td style="text-align: right; font-family: monospace; color: var(--vpdl-text-muted);">—</td>
					</tr>
					<tr style="break-inside: avoid;">
						<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php esc_html_e( 'Invoices Raised', 'vpdl-management' ); ?></td>
						<td style="font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( number_format( $inv_count ) ); ?></td>
						<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5482B9; white-space: nowrap;">
							<?php echo esc_html( $currency . ' ' . number_format( $inv_paid_sum + $inv_unpaid_sum, 2 ) ); ?>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

</div>