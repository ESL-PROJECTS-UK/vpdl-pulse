<?php
/**
 * Consultant Reports Page 2: Assigned Inquiries & Consultant Fees
 * File: views/consultant-reports/page-assignments.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$assigned_rows = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.postcode, u.display_name AS consultant_name
     FROM {$t_inq} i
     LEFT JOIN {$t_cust} c ON i.customer_id = c.id
     LEFT JOIN {$wpdb->users} u ON i.assigned_consultant = u.ID
     WHERE i.assigned_consultant > 0
     ORDER BY i.id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-cr-card vpdl-cr-table-wrap">
	<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Assigned Inquiries & Consultant Fee Shares', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $assigned_rows ) ? count( $assigned_rows ) : 0 ) ); ?>)
	</h3>

	<div class="vpdl-cr-responsive-table">
		<table class="vpdl-cr-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Case ID', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client & Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Consultant', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Category & Status', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Consultant Fee', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $assigned_rows ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-cr-empty-state"><?php esc_html_e( 'No inquiries assigned to consultants yet.', 'vpdl-management' ); ?></td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $assigned_rows as $r ) :
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'type' => 'inquiry', 'record_id' => absint( $r->id ) ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'type' => 'inquiry', 'record_id' => absint( $r->id ) ), $base_url );
						?>
						<tr>
							<td style="font-family: monospace; font-weight: 800; color: var(--vpdl-accent);">#INQ-<?php echo esc_html( (string) $r->id ); ?></td>
							<td>
								<strong style="color: var(--vpdl-text-main);"><?php echo esc_html( (string) ( $r->customer_name ?: __( 'Unknown Client', 'vpdl-management' ) ) ); ?></strong>
								<?php if ( ! empty( $r->postcode ) ) : ?>
									<div style="font-family: monospace; font-size: 11px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) $r->postcode ); ?></div>
								<?php endif; ?>
							</td>
							<td style="font-weight: 700;"><?php echo esc_html( (string) ( $r->consultant_name ?: __( 'Unassigned', 'vpdl-management' ) ) ); ?></td>
							<td>
								<span class="vpdl-cr-pill vpdl-pill-cat"><?php echo esc_html( (string) $r->service_category ); ?></span>
								<div style="font-size: 11px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( (string) $r->status ); ?></div>
							</td>
							<td style="font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $r->consultant_fee, 2 ) ); ?></td>
							<td class="vpdl-cr-actions-cell">
								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>