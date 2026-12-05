<?php
/**
 * Reports Page 4: Pipeline & Engineering Discipline Breakdown
 * File: views/reports/page-pipeline.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$cat_rows = $wpdb->get_results(
	"SELECT COALESCE(NULLIF(service_category, ''), 'Unspecified') AS cat_label,
            COUNT(id) AS total_cases,
            SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) AS active_cases,
            SUM(CASE WHEN status = 'Won' THEN 1 ELSE 0 END) AS won_cases
     FROM {$t_inq}
     GROUP BY cat_label
     ORDER BY total_cases DESC"
);
// phpcs:enable
?>

<div class="vpdl-rep-card vpdl-rep-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Inquiries by Engineering Discipline', 'vpdl-management' ); ?>
	</h3>

	<div class="vpdl-rep-responsive-table">
		<table class="vpdl-rep-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Discipline / Category', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Total Cases', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'In Progress', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Won / Closed', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $cat_rows ) ) : ?>
					<tr>
						<td colspan="4" class="vpdl-rep-empty-state"><?php esc_html_e( 'No inquiry records available for breakdown.', 'vpdl-management' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $cat_rows as $cr ) : ?>
						<tr>
							<td style="font-weight: 700;"><?php echo esc_html( (string) $cr->cat_label ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: var(--vpdl-accent);"><?php echo esc_html( (string) (int) $cr->total_cases ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 700; color: #f59e0b;"><?php echo esc_html( (string) (int) $cr->active_cases ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 700; color: #10b981;"><?php echo esc_html( (string) (int) $cr->won_cases ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>