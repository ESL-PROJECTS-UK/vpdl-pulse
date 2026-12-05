<?php
/**
 * Team Page 1: Roster Directory with Inline Role & Status Switcher
 * File: views/team/page-directory.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dir_url = add_query_arg( 'sub', 'directory', $base_url );
?>

<div class="vpdl-card" style="padding: 24px;">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<input type="text" id="vpdlTeamSearch" placeholder="<?php esc_attr_e( 'Filter staff by name, discipline, or email...', 'vpdl-management' ); ?>" class="vpdl-team-input" style="flex: 1; min-width: 240px;">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'create', $base_url ) ); ?>" class="button button-primary" style="height: 38px; padding: 0 18px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'Add Staff', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div style="overflow-x: auto;">
		<table class="vpdl-tbl" id="vpdlTeamTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Practitioner', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Job Title', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Switch Role', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Assigned Clients', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Turnover', 'vpdl-management' ); ?></th>
					<th style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $team_users ) ) : ?>
					<?php
					foreach ( $team_users as $member ) :
						$u_roles   = (array) $member->roles;
						$primary_r = reset( $u_roles ) ?: 'vpdl_salesman';
						$role_meta = $defined_roles[ $primary_r ] ?? $defined_roles['vpdl_salesman'];
						$u_status  = get_user_meta( $member->ID, 'vpdl_account_status', true ) ?: 'active';

						// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
						$client_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM {$t_cust} WHERE assigned_to = %d", $member->ID ) );
						$sales_volume = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(subtotal), 0) FROM {$t_inv} WHERE created_by = %s AND payment_status = 'Paid'", $member->display_name ) );
						// phpcs:enable

						$job_title = get_user_meta( $member->ID, 'vpdl_job_title', true ) ?: $role_meta['name'];
						$phone     = get_user_meta( $member->ID, 'vpdl_phone', true );
						?>
						<tr class="vpdl-team-row">
							<td>
								<div style="display: flex; align-items: center; gap: 10px;">
									<div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
										<?php echo esc_html( strtoupper( substr( $member->display_name, 0, 1 ) ) ); ?>
									</div>
									<div>
										<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( $member->display_name ); ?></strong>
										<div style="font-size: 11px; color: var(--vpdl-text-muted); font-family: monospace;">@<?php echo esc_html( $member->user_login ); ?></div>
									</div>
								</div>
							</td>
							<td>
								<strong style="color: var(--vpdl-text-main); font-size: 13px;"><?php echo esc_html( $job_title ); ?></strong>
								<?php if ( ! empty( $phone ) ) : ?>
									<div style="font-family: monospace; font-size: 11px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( $phone ); ?></div>
								<?php endif; ?>
							</td>

							<!-- Inline Live Role Switcher -->
							<td>
								<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" style="display:inline;">
									<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
									<input type="hidden" name="vpdl_action" value="switch_team_role">
									<input type="hidden" name="target_user_id" value="<?php echo esc_attr( (string) $member->ID ); ?>">
									<select name="new_role" data-action="auto-submit" style="font-size: 11.5px; font-weight: 700; padding: 4px 8px; border-radius: 6px; border: 1.5px solid <?php echo esc_attr( $role_meta['color'] ); ?>; background: <?php echo esc_attr( $role_meta['badge'] ); ?>; color: <?php echo esc_attr( $role_meta['color'] ); ?>; cursor: pointer;">
										<?php foreach ( $defined_roles as $rk => $rv ) : ?>
											<option value="<?php echo esc_attr( $rk ); ?>" <?php selected( $primary_r, $rk ); ?>>
												<?php echo esc_html( $rv['name'] ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</form>
							</td>

							<!-- Account Status Switch (Active / Suspended) -->
							<td>
								<?php if ( $member->ID !== get_current_user_id() ) : ?>
									<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" style="display:inline;">
										<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
										<input type="hidden" name="vpdl_action" value="toggle_account_status">
										<input type="hidden" name="target_user_id" value="<?php echo esc_attr( (string) $member->ID ); ?>">
										<button type="submit" style="background: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; padding: 0;">
											<span class="vpdl-status-dot <?php echo 'active' === $u_status ? 'vpdl-status-active' : 'vpdl-status-suspended'; ?>"></span>
											<span style="font-size: 11.5px; font-weight: 700; color: <?php echo 'active' === $u_status ? '#10b981' : '#ef4444'; ?>;">
												<?php echo esc_html( ucfirst( $u_status ) ); ?>
											</span>
										</button>
									</form>
								<?php else : ?>
									<span style="display: inline-flex; align-items: center; gap: 6px;">
										<span class="vpdl-status-dot vpdl-status-active"></span>
										<span style="font-size: 11.5px; font-weight: 700; color: #10b981;"><?php esc_html_e( 'Active', 'vpdl-management' ); ?></span>
									</span>
								<?php endif; ?>
							</td>

							<td style="font-family: monospace; font-weight: 700;">
								<?php echo esc_html( number_format( $client_count ) ); ?>
							</td>
							<td style="font-family: monospace; font-weight: 800; color: #10b981; font-size: 13.5px;">
								<?php echo esc_html( $currency . ' ' . number_format( $sales_volume, 2 ) ); ?>
							</td>
							<td style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'user_id' => $member->ID ), $base_url ) ); ?>" style="padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); margin-right: 4px; display: inline-flex; align-items: center; gap: 4px;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'user_id' => $member->ID ), $base_url ) ); ?>" style="padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; background: var(--vpdl-badge-bg); border: 1px solid var(--vpdl-border-color); color: var(--vpdl-text-main); margin-right: 4px; display: inline-flex; align-items: center; gap: 4px;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $member->ID !== get_current_user_id() ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'user_id' => $member->ID ), $base_url ) ); ?>" style="padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444; display: inline-flex; align-items: center; gap: 4px;">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php else : ?>
									<span style="font-size: 11px; color: var(--vpdl-text-muted); font-style: italic; font-weight: 600;"><?php esc_html_e( 'Current User', 'vpdl-management' ); ?></span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="7" style="text-align: center; color: var(--vpdl-text-muted); padding: 40px 0;">
							<?php esc_html_e( 'No team accounts registered yet.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>