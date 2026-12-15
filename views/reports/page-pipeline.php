<?php
/**
 * Reports Page 4: Pipeline & Engineering Discipline Breakdown
 * File: views/reports/page-pipeline.php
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

$t_inq = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';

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

$cat_rows   = is_array( $cat_rows ) ? $cat_rows : array();
$sum_total  = 0;
$sum_active = 0;
$sum_won    = 0;
?>

<style>
	.vpdl-rep-pipeline-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-rep-pipeline-root .vpdl-rep-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-rep-pipeline-root .vpdl-rep-table tfoot td {
		background: rgba(11, 11, 13, 0.04);
		border-top: 2px solid #0B0B0D;
		font-weight: 800;
	}
</style>

<div class="vpdl-rep-card vpdl-rep-table-wrap vpdl-rep-pipeline-root" id="vpdlReportsPipelineCard">
	<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
		<?php esc_html_e( 'DISCIPLINE & LIFECYCLE DISTRIBUTION', 'vpdl-management' ); ?>
	</div>
	<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Inquiries by Engineering Discipline', 'vpdl-management' ); ?>
	</h3>

	<div class="vpdl-rep-responsive-table">
		<table class="vpdl-rep-table" id="vpdlReportsPipelineTable">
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
					<?php
					foreach ( $cat_rows as $cr ) :
						$c_total  = (int) ( $cr->total_cases ?? 0 );
						$c_active = (int) ( $cr->active_cases ?? 0 );
						$c_won    = (int) ( $cr->won_cases ?? 0 );

						$sum_total  += $c_total;
						$sum_active += $c_active;
						$sum_won    += $c_won;
						?>
						<tr style="break-inside: avoid;">
							<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( (string) $cr->cat_label ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( (string) $c_total ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: #D71920;"><?php echo esc_html( (string) $c_active ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( (string) $c_won ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
			<?php if ( ! empty( $cat_rows ) ) : ?>
				<tfoot>
					<tr>
						<td style="color: #0B0B0D; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.4px;"><?php esc_html_e( 'Total Across Disciplines', 'vpdl-management' ); ?></td>
						<td style="text-align: right; font-family: monospace; color: #5C4D8C;"><?php echo esc_html( (string) $sum_total ); ?></td>
						<td style="text-align: right; font-family: monospace; color: #D71920;"><?php echo esc_html( (string) $sum_active ); ?></td>
						<td style="text-align: right; font-family: monospace; color: #5482B9;"><?php echo esc_html( (string) $sum_won ); ?></td>
					</tr>
				</tfoot>
			<?php endif; ?>
		</table>
	</div>
</div>