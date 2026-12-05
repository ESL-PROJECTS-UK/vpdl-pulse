<?php
/**
 * PDM Page 1: Planning Applications History Register
 * File: views/pdm/page-history.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$pdm_history = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.site_address, c.postcode, c.email AS customer_email
	 FROM {$t_inq} i 
	 LEFT JOIN {$t_cust} c ON i.customer_id = c.id 
	 WHERE i.service_category LIKE '%Planning Design%' 
	 ORDER BY i.id DESC 
	 LIMIT 50"
);
// phpcs:enable
?>

<div class="vpdl-pdm-card vpdl-pdm-card-pad">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
		<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Planning Design & Permitted Development Register', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $pdm_history ) ); ?>)
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-pdm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'New Planning Booking', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div class="vpdl-pdm-table-wrap">
		<table class="vpdl-pdm-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Client / Location', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service / App Route', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Authority & Ref', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Milestone / Review', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $pdm_history ) ) : ?>
					<?php
					foreach ( $pdm_history as $case ) :
						$row_notes = (string) $case->notes;

						preg_match( '/\[Council\/LPA:\s*(.*?)\]/', $row_notes, $c_matches );
						$tbl_council = ! empty( $c_matches[1] ) ? $c_matches[1] : '—';

						preg_match( '/\[LPA Ref:\s*(.*?)\]/', $row_notes, $r_matches );
						$tbl_ref = $r_matches[1] ?? '';
						?>
						<tr class="vpdl-pdm-row">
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
								<span class="vpdl-pdm-pill vpdl-pill-accent">
									<?php echo esc_html( $case->service_category ); ?>
								</span>
							</td>
							<td style="font-size: 12px;">
								<div style="color: var(--vpdl-text-main); font-weight: 600;"><?php echo esc_html( $tbl_council ); ?></div>
								<?php if ( ! empty( $tbl_ref ) ) : ?>
									<div style="font-family: monospace; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( $tbl_ref ); ?></div>
								<?php endif; ?>
							</td>
							<td style="font-family: monospace; color: var(--vpdl-text-muted); font-size: 12px;">
								<?php echo esc_html( ! empty( $case->next_followup_date ) ? $case->next_followup_date : '—' ); ?>
							</td>
							<td>
								<span class="vpdl-pdm-pill vpdl-pill-green">
									<?php echo esc_html( $case->status ); ?>
								</span>
							</td>
							<td style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-pdm-action-btn vpdl-btn-view">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-pdm-action-btn vpdl-btn-edit">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'case', 'inquiry_id' => $case->id ), $base_url ) ); ?>" class="vpdl-pdm-action-btn vpdl-btn-delete">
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
							<?php esc_html_e( 'No active Planning Design applications registered.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>