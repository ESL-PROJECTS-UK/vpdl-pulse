<?php
/**
 * BSM Page 1: Party Wall & Surveys Register
 * File: views/bsm/page-history.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$bsm_history = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.site_address, c.postcode, c.email AS customer_email 
	 FROM {$t_inq} i 
	 LEFT JOIN {$t_cust} c ON i.customer_id = c.id 
	 WHERE i.service_category LIKE '%Building Survey%' 
	 ORDER BY i.id DESC 
	 LIMIT 50"
);
// phpcs:enable
?>

<div class="vpdl-bsm-card vpdl-bsm-card-pad">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
		<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Party Wall & Building Surveys Register', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $bsm_history ) ); ?>)
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'New Survey Booking', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div class="vpdl-bsm-table-wrap">
		<table class="vpdl-bsm-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Building Owner / Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service Scope', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Adjoining Owner & SoC', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( '14-Day Notice / Audit', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $bsm_history ) ) : ?>
					<?php
					foreach ( $bsm_history as $case ) :
						$row_notes = (string) $case->notes;

						preg_match( '/\[Adjoining Owner:\s*(.*?)\]/', $row_notes, $a_matches );
						$tbl_adjoining = ! empty( $a_matches[1] ) ? $a_matches[1] : __( 'Adjoining Owner', 'vpdl-management' );

						preg_match( '/\[SoC Reference:\s*(.*?)\]/', $row_notes, $s_matches );
						$tbl_soc = $s_matches[1] ?? '';
						?>
						<tr class="vpdl-bsm-row">
							<td>
								<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( (string) $case->customer_name ); ?></strong>
								<div style="font-size: 11px; color: var(--vpdl-text-muted); margin-top: 2px;">
									<?php echo esc_html( wp_trim_words( ! empty( $case->site_address ) ? $case->site_address : (string) $case->customer_phone, 4 ) ); ?>
									<?php if ( ! empty( $case->postcode ) ) : ?>
										- <span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( $case->postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td>
								<span class="vpdl-bsm-pill vpdl-pill-accent">
									<?php echo esc_html( $case->service_category ); ?>
								</span>
							</td>
							<td style="font-size: 12px;">
								<div style="color: var(--vpdl-text-main); font-weight: 600;"><?php echo esc_html( $tbl_adjoining ); ?></div>
								<?php if ( ! empty( $tbl_soc ) ) : ?>
									<div style="font-family: monospace; color: var(--vpdl-text-muted); margin-top: 2px;"><?php printf( esc_html__( 'SoC: %s', 'vpdl-management' ), esc_html( $tbl_soc ) ); ?></div>
								<?php endif; ?>
							</td>
							<td style="font-family: monospace; color: var(--vpdl-text-muted); font-size: 12px;">
								<?php echo esc_html( ! empty( $case->next_followup_date ) ? $case->next_followup_date : '—' ); ?>
							</td>
							<td>
								<span class="vpdl-bsm-pill vpdl-pill-green">
									<?php echo esc_html( $case->status ); ?>
								</span>
							</td>
							<td style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-view">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-edit">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'case', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-delete">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="6" style="text-align: center; color: var(--vpdl-text-muted); padding: 40px 0;">
							<?php esc_html_e( 'No active Building Survey or Party Wall cases registered.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>