<?php
/**
 * Consultant Reports Page 1: Specialist Performance & Payout Summary
 * File: views/consultant-reports/page-summary.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq      = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_accounts = isset( $t_accounts ) ? $t_accounts : $wpdb->prefix . 'vpdl_accounts';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=consultant-reports' );

if ( ! isset( $consultants ) || ! is_array( $consultants ) ) {
	$consultants = get_users(
		array(
			'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
			'orderby'  => 'display_name',
		)
	);
	$consultants = is_array( $consultants ) ? $consultants : array();
}

$sum_cases = 0;
$sum_alloc = 0.00;
$sum_paid  = 0.00;
$sum_due   = 0.00;
?>

<style>
	.vpdl-cr-summary-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-cr-summary-root .vpdl-cr-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-cr-summary-root .vpdl-cr-table tfoot td {
		background: rgba(11, 11, 13, 0.04);
		border-top: 2px solid #0B0B0D;
		font-weight: 800;
	}
	.vpdl-cr-summary-root .vpdl-cr-btn-payout {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border-color: rgba(84, 130, 185, 0.30) !important;
		text-decoration: none;
	}
	.vpdl-cr-summary-root .vpdl-cr-btn-payout:hover {
		background: #5482B9 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-cr-card vpdl-cr-table-wrap vpdl-cr-summary-root" id="vpdlCrSummaryCard">
	<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
		<?php esc_html_e( 'WORKLOAD & COMMISSION RECONCILIATION', 'vpdl-management' ); ?>
	</div>
	<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Consultant Workload, Fee Allocation & Paid Settlements', 'vpdl-management' ); ?>
	</h3>

	<div class="vpdl-cr-responsive-table">
		<table class="vpdl-cr-table" id="vpdlCrSummaryTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Consultant', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Assigned Cases', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Allocated Fee Share', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Paid Out (Ledger)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Balance Due', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $consultants ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-cr-empty-state"><?php esc_html_e( 'No consultant accounts found.', 'vpdl-management' ); ?></td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $consultants as $u ) :
						$uid = absint( $u->ID ?? 0 );
						// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
						$inq_stats = $wpdb->get_row(
							$wpdb->prepare(
								"SELECT COUNT(id) AS case_cnt, COALESCE(SUM(consultant_fee), 0.00) AS alloc_fee
								 FROM {$t_inq}
								 WHERE assigned_consultant = %d",
								$uid
							)
						);
						$like_term = '%Consultant Payout: ' . $wpdb->esc_like( (string) $u->display_name ) . '%';
						$paid_out  = (float) $wpdb->get_var(
							$wpdb->prepare(
								"SELECT COALESCE(SUM(amount), 0.00)
								 FROM {$t_accounts}
								 WHERE type = 'Expense' AND title LIKE %s",
								$like_term
							)
						);
						// phpcs:enable

						$case_cnt  = (int) ( $inq_stats->case_cnt ?? 0 );
						$alloc_fee = (float) ( $inq_stats->alloc_fee ?? 0.00 );
						$bal_due   = max( 0.00, $alloc_fee - $paid_out );

						$sum_cases += $case_cnt;
						$sum_alloc += $alloc_fee;
						$sum_paid  += $paid_out;
						$sum_due   += $bal_due;
						?>
						<tr style="break-inside: avoid;">
							<td>
								<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( (string) $u->display_name ); ?></strong>
								<div style="font-size: 11px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) $u->user_email ); ?></div>
							</td>
							<td style="font-family: monospace; font-weight: 800; color: #0B0B0D;"><?php echo esc_html( (string) $case_cnt ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $alloc_fee, 2 ) ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #5482B9; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $paid_out, 2 ) ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: <?php echo $bal_due > 0 ? '#D71920' : 'var(--vpdl-text-muted)'; ?>; white-space: nowrap;">
								<?php echo esc_html( $currency . ' ' . number_format( $bal_due, 2 ) ); ?>
							</td>
							<td class="vpdl-cr-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'payouts', 'consultant_id' => $uid ), $base_url ) ); ?>" class="vpdl-cr-btn-view vpdl-cr-btn-payout">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Log Payout', 'vpdl-management' ); ?></span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
			<?php if ( ! empty( $consultants ) ) : ?>
				<tfoot>
					<tr>
						<td style="color: #0B0B0D; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.4px;"><?php esc_html_e( 'Practice Totals', 'vpdl-management' ); ?></td>
						<td style="font-family: monospace; color: #0B0B0D;"><?php echo esc_html( (string) $sum_cases ); ?></td>
						<td style="font-family: monospace; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_alloc, 2 ) ); ?></td>
						<td style="font-family: monospace; color: #5482B9; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_paid, 2 ) ); ?></td>
						<td style="font-family: monospace; color: <?php echo $sum_due > 0 ? '#D71920' : '#0B0B0D'; ?>; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( $sum_due, 2 ) ); ?></td>
						<td class="vpdl-no-print"></td>
					</tr>
				</tfoot>
			<?php endif; ?>
		</table>
	</div>
</div>