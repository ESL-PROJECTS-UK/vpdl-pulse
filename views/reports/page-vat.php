<?php
/**
 * Reports Page 2: HMRC Output & Input VAT Audit Breakdown
 * File: views/reports/page-vat.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$vat_rows = $wpdb->get_results(
	"SELECT id, entry_date, type, title, amount, vat_collected, reference_id
     FROM {$t_accounts}
     WHERE vat_collected > 0
     ORDER BY entry_date DESC, id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-rep-kpi-grid" style="margin-bottom: 20px;">
	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Output VAT (Sales / Income)', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( $output_vat, 2 ) ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Input VAT (Purchases / Expense)', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #ef4444;"><?php echo esc_html( $currency . ' ' . number_format( $input_vat, 2 ) ); ?></div>
	</div>

	<div class="vpdl-rep-card vpdl-rep-kpi-box">
		<div class="vpdl-rep-kpi-lbl"><?php esc_html_e( 'Net VAT Payable / Reclaimable', 'vpdl-management' ); ?></div>
		<div class="vpdl-rep-kpi-val" style="color: #0284c7;"><?php echo esc_html( $currency . ' ' . number_format( $net_vat_due, 2 ) ); ?></div>
	</div>
</div>

<div class="vpdl-rep-card vpdl-rep-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'VAT-Bearing Ledger Entries', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $vat_rows ) ? count( $vat_rows ) : 0 ) ); ?>)
	</h3>

	<div class="vpdl-rep-responsive-table">
		<table class="vpdl-rep-table">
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
					<?php foreach ( $vat_rows as $vr ) : ?>
						<tr>
							<td style="font-family: monospace; font-size: 12px;"><?php echo esc_html( (string) $vr->entry_date ); ?></td>
							<td style="font-weight: 600;"><?php echo esc_html( (string) $vr->title ); ?></td>
							<td><span class="vpdl-rep-pill vpdl-pill-cat"><?php echo esc_html( (string) $vr->type ); ?></span></td>
							<td style="font-family: monospace; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( ! empty( $vr->reference_id ) ? (string) $vr->reference_id : '—' ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 700;"><?php echo esc_html( $currency . ' ' . number_format( (float) $vr->amount, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: #0284c7;"><?php echo esc_html( $currency . ' ' . number_format( (float) $vr->vat_collected, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>