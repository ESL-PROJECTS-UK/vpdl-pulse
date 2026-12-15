<?php
/**
 * Reports Page 2: HMRC Output & Input VAT Audit Breakdown
 * File: views/reports/page-vat.php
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
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$vat_rows = $wpdb->get_results(
	"SELECT id, entry_date, type, title, amount, vat_collected, reference_id
	 FROM {$t_accounts}
	 WHERE vat_collected > 0
	 ORDER BY entry_date DESC, id DESC
	 LIMIT 200"
);

$output_vat = isset( $output_vat ) ? (float) $output_vat : (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Income'" );
$input_vat  = isset( $input_vat ) ? (float) $input_vat : (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Expense'" );
// phpcs:enable

$net_vat_due = isset( $net_vat_due ) ? (float) $net_vat_due : ( $output_vat - $input_vat );
$vat_rows    = is_array( $vat_rows ) ? $vat_rows : array();
$sum_gross   = 0.00;
$sum_vat     = 0.00;
?>

<style>
	.vpdl-rep-vat-root .vpdl-rep-kpi-output { border-top: 4px solid #5482B9 !important; }
	.vpdl-rep-vat-root .vpdl-rep-kpi-input { border-top: 4px solid #D71920 !important; }
	.vpdl-rep-vat-root .vpdl-rep-kpi-net { border-top: 4px solid #5C4D8C !important; }
	.vpdl-rep-vat-root .vpdl-rep-table-card { border-top: 3px solid #5C4D8C !important; }
	.vpdl-rep-vat-root .vpdl-rep-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-rep-vat-root .vpdl-rep-table tfoot td {
		background: rgba(11, 11, 13, 0.04);
		border-top: 2px solid #0B0B0D;
		font-weight: 800;
	}
</style>

<div class="vpdl-rep-vat-root" id="vpdlReportsVatWrap">

	<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-output">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Output VAT (Sales / Income)', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $output_vat, 2 ) ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-input">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Input VAT (Purchases / Expense)', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #D71920; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $input_vat, 2 ) ); ?></div>
		</div>

		<div class="vpdl-rep-card vpdl-rep-kpi-box vpdl-rep-kpi-net">
			<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net VAT Payable / Reclaimable', 'vpdl-management' ); ?></div>
			<div class="vpdl-rep-kpi-val" style="color: #5C4D8C; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $net_vat_due, 2 ) ); ?></div>
		</div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-table-wrap vpdl-rep-table-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
			<?php esc_html_e( 'HMRC TAX AUDIT TRAIL', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'VAT-Bearing Ledger Entries', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $vat_rows ) ); ?>)
		</h3>

		<div class="vpdl-rep-responsive-table">
			<table class="vpdl-rep-table" id="vpdlReportsVatTable">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Type', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'Gross Amount', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'VAT Amount', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $vat_rows ) ) : ?>
						<tr>
							<td colspan="6" class="vpdl-rep-empty-state"><?php esc_html_e( 'No VAT-bearing transactions recorded yet.', 'vpdl-management' ); ?></td>
						</tr>
					<?php else : ?>
						<?php
						foreach ( $vat_rows as $vr ) :
							$gross_amt  = (float) ( $vr->amount ?? 0.00 );
							$vat_amt    = (float) ( $vr->vat_collected ?? 0.00 );
							$sum_gross  += $gross_amt;
							$sum_vat    += $vat_amt;
							$entry_type = (string) ( $vr->type ?? '' );
							$is_expense = ( 'expense' === strtolower( $entry_type ) );
							$badge_bg   = $is_expense ? 'rgba(215, 25, 32, 0.10)' : 'rgba(84, 130, 185, 0.14)';
							$badge_col  = $is_expense ? '#D71920' : '#5482B9';
							?>
							<tr style="break-inside: avoid;">
								<td style="font-family: monospace; font-size: 12px; color: #0B0B0D; white-space: nowrap;"><?php echo esc_html( (string) $vr->entry_date ); ?></td>
								<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( (string) $vr->title ); ?></td>
								<td>
									<span class="vpdl-rep-pill vpdl-pill-cat" style="background: <?php echo esc_attr( $badge_bg ); ?>; color: <?php echo esc_attr( $badge_col ); ?>; font-weight: 800;">
										<?php echo esc_html( $entry_type ); ?>
									</span>
								</td>
								<td style="font-family: monospace; font-size: 12px; color: #5C4D8C; font-weight: 700;"><?php echo esc_html( ! empty( $vr->reference_id ) ? (string) $vr->reference_id : '—' ); ?></td>
								<td style="text-align: right; font-family: monospace; font-weight: 700; color: #0B0B0D; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $gross_amt, 2 ) ); ?></td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $vat_amt, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
				<?php if ( ! empty( $vat_rows ) ) : ?>
					<tfoot>
						<tr>
							<td colspan="4" style="color: #0B0B0D; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.4px;"><?php esc_html_e( 'VAT Ledger Totals', 'vpdl-management' ); ?></td>
							<td style="text-align: right; font-family: monospace; color: #0B0B0D; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_gross, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_vat, 2 ) ); ?></td>
						</tr>
					</tfoot>
				<?php endif; ?>
			</table>
		</div>
	</div>

</div>