<?php
/**
 * Consultant Reports Page 1: Specialist Performance & Payout Summary
 * File: views/consultant-reports/page-summary.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="vpdl-cr-card vpdl-cr-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Consultant Workload, Fee Allocation & Paid Settlements', 'vpdl-management' ); ?>
	</h3>

	<div class="vpdl-cr-responsive-table">
		<table class="vpdl-cr-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Consultant', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Assigned Cases', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Allocated Fee Share', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Paid Out (Ledger)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Balance Due', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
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
						// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
						$case_cnt  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM {$t_inq} WHERE assigned_consultant = %d", $u->ID ) );
						$alloc_fee = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(consultant_fee), 0.00) FROM {$t_inq} WHERE assigned_consultant = %d", $u->ID ) );
						$like_term = '%Consultant Payout: ' . $wpdb->esc_like( (string) $u->display_name ) . '%';
						$paid_out  = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(amount), 0.00) FROM {$t_accounts} WHERE type = 'Expense' AND title LIKE %s", $like_term ) );
						// phpcs:enable
						$bal_due = $alloc_fee - $paid_out;
						?>
						<tr>
							<td>
								<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( (string) $u->display_name ); ?></strong>
								<div style="font-size: 11px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) $u->user_email ); ?></div>
							</td>
							<td style="font-family: monospace; font-weight: 700;"><?php echo esc_html( (string) $case_cnt ); ?></td>
							<td style="font-family: monospace; font-weight: 700; color: var(--vpdl-accent);"><?php echo esc_html( $currency . ' ' . number_format( $alloc_fee, 2 ) ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( $paid_out, 2 ) ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: <?php echo $bal_due > 0 ? '#f59e0b' : 'var(--vpdl-text-muted)'; ?>;">
								<?php echo esc_html( $currency . ' ' . number_format( max( 0, $bal_due ), 2 ) ); ?>
							</td>
							<td class="vpdl-cr-actions-cell">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'payouts', 'consultant_id' => absint( $u->ID ) ), $base_url ) ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'plus', '', 13 ); ?>
									<span><?php esc_html_e( 'Log Payout', 'vpdl-management' ); ?></span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>