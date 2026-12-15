<?php
/**
 * Team Page 1: Roster Directory with Inline Role & Status Switcher
 * File: views/team/page-directory.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage team members.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=team' );
$dir_url  = add_query_arg( 'sub', 'directory', $base_url );

$defined_roles = isset( $defined_roles ) && is_array( $defined_roles ) ? $defined_roles : array(
	'administrator' => array(
		'name'  => __( 'Managing Director', 'vpdl-management' ),
		'badge' => 'rgba(215, 25, 32, 0.12)',
		'color' => '#D71920',
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'badge' => 'rgba(92, 77, 140, 0.12)',
		'color' => '#5C4D8C',
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'badge' => 'rgba(84, 130, 185, 0.12)',
		'color' => '#5482B9',
	),
);

$team_users = isset( $team_users ) && is_array( $team_users ) ? $team_users : get_users(
	array(
		'role__in' => array_keys( $defined_roles ),
		'orderby'  => 'registered',
		'order'    => 'DESC',
	)
);
?>

<style>
	.vpdl-team-dir-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-team-dir-root .vpdl-tbl thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-team-dir-root .vpdl-btn-add-staff {
		height: 38px;
		padding: 0 18px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		display: inline-flex;
		align-items: center;
		gap: 6px;
		text-decoration: none;
	}
	.vpdl-team-dir-root .vpdl-btn-add-staff:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-team-dir-root .vpdl-btn-view-staff {
		padding: 6px 10px;
		border-radius: 6px;
		font-size: 12px;
		font-weight: 700;
		text-decoration: none;
		background: rgba(84, 130, 185, 0.12) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.28);
		margin-right: 4px;
		display: inline-flex;
		align-items: center;
		gap: 4px;
	}
	.vpdl-team-dir-root .vpdl-btn-del-staff {
		padding: 6px 10px;
		border-radius: 6px;
		font-size: 12px;
		font-weight: 700;
		text-decoration: none;
		background: rgba(215, 25, 32, 0.10) !important;
		border: 1px solid rgba(215, 25, 32, 0.28) !important;
		color: #D71920 !important;
		display: inline-flex;
		align-items: center;
		gap: 4px;
	}
</style>

<div class="vpdl-card vpdl-team-dir-root" id="vpdlTeamDirectoryCard" style="padding: 24px;">
	<div style="margin-bottom: 12px;">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C;">
			<?php esc_html_e( 'ACTIVE PRACTITIONER ROSTER & ACCESS CONTROL', 'vpdl-management' ); ?>
		</div>
	</div>

	<div class="vpdl-no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<input type="text" id="vpdlTeamSearch" placeholder="<?php esc_attr_e( 'Filter staff by name, discipline, or email...', 'vpdl-management' ); ?>" class="vpdl-team-input" style="flex: 1; min-width: 240px; color: #0B0B0D;">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'create', $base_url ) ); ?>" class="button button-primary vpdl-btn-add-staff">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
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
					<th class="vpdl-no-print" style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $team_users ) ) : ?>
					<?php
					foreach ( $team_users as $member ) :
						$u_roles   = (array) $member->roles;
						$primary_r = reset( $u_roles ) ?: 'vpdl_salesman';
						$role_meta = $defined_roles[ $primary_r ] ?? reset( $defined_roles );
						$r_color   = ! empty( $role_meta['color'] ) ? (string) $role_meta['color'] : '#5482B9';
						$r_badge   = ! empty( $role_meta['badge'] ) ? (string) $role_meta['badge'] : 'rgba(84, 130, 185, 0.12)';
						$u_status  = get_user_meta( $member->ID, 'vpdl_account_status', true ) ?: 'active';

						// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
						$client_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM {$t_cust} WHERE assigned_to = %d", $member->ID ) );
						$sales_volume = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(subtotal), 0) FROM {$t_inv} WHERE created_by = %s AND payment_status = 'Paid'", $member->display_name ) );
						// phpcs:enable

						$job_title = get_user_meta( $member->ID, 'vpdl_job_title', true ) ?: (string) $role_meta['name'];
						$phone     = get_user_meta( $member->ID, 'vpdl_phone', true );
						$initial   = function_exists( 'mb_substr' ) ? strtoupper( (string) mb_substr( (string) $member->display_name, 0, 1 ) ) : strtoupper( substr( (string) $member->display_name, 0, 1 ) );
						?>
						<tr class="vpdl-team-row" style="break-inside: avoid;">
							<td>
								<div style="display: flex; align-items: center; gap: 10px;">
									<div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(84, 130, 185, 0.14); color: #5482B9; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; flex-shrink: 0;">
										<?php echo esc_html( $initial ); ?>
									</div>
									<div>
										<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( (string) $member->display_name ); ?></strong>
										<div style="font-size: 11px; color: var(--vpdl-text-muted); font-family: monospace;">@<?php echo esc_html( (string) $member->user_login ); ?></div>
									</div>
								</div>
							</td>
							<td>
								<strong style="color: #5C4D8C; font-size: 13px;"><?php echo esc_html( (string) $job_title ); ?></strong>
								<?php if ( ! empty( $phone ) ) : ?>
									<div style="font-family: monospace; font-size: 11px; color: #0B0B0D; margin-top: 2px;"><?php echo esc_html( (string) $phone ); ?></div>
								<?php endif; ?>
							</td>

							<!-- Inline Live Role Switcher -->
							<td>
								<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" style="display:inline;">
									<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
									<input type="hidden" name="vpdl_action" value="switch_team_role">
									<input type="hidden" name="return_view" value="team">
									<input type="hidden" name="target_user_id" value="<?php echo esc_attr( (string) $member->ID ); ?>">
									<select name="new_role" data-action="auto-submit" style="font-size: 11.5px; font-weight: 700; padding: 4px 8px; border-radius: 6px; border: 1.5px solid <?php echo esc_attr( $r_color ); ?>; background: <?php echo esc_attr( $r_badge ); ?>; color: <?php echo esc_attr( $r_color ); ?>; cursor: pointer;">
										<?php foreach ( $defined_roles as $rk => $rv ) : ?>
											<option value="<?php echo esc_attr( $rk ); ?>" <?php selected( $primary_r, $rk ); ?>>
												<?php echo esc_html( (string) $rv['name'] ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</form>
							</td>

							<!-- Account Status Switch (Active / Suspended) -->
							<td>
								<?php if ( (int) $member->ID !== (int) get_current_user_id() ) : ?>
									<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" style="display:inline;">
										<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
										<input type="hidden" name="vpdl_action" value="toggle_account_status">
										<input type="hidden" name="return_view" value="team">
										<input type="hidden" name="target_user_id" value="<?php echo esc_attr( (string) $member->ID ); ?>">
										<button type="submit" style="background: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; padding: 0;">
											<span class="vpdl-status-dot <?php echo 'active' === $u_status ? 'vpdl-status-active' : 'vpdl-status-suspended'; ?>" style="background: <?php echo 'active' === $u_status ? '#5482B9' : '#D71920'; ?>;"></span>
											<span style="font-size: 11.5px; font-weight: 700; color: <?php echo 'active' === $u_status ? '#5482B9' : '#D71920'; ?>;">
												<?php echo esc_html( ucfirst( (string) $u_status ) ); ?>
											</span>
										</button>
									</form>
								<?php else : ?>
									<span style="display: inline-flex; align-items: center; gap: 6px;">
										<span class="vpdl-status-dot vpdl-status-active" style="background: #5482B9;"></span>
										<span style="font-size: 11.5px; font-weight: 700; color: #5482B9;"><?php esc_html_e( 'Active', 'vpdl-management' ); ?></span>
									</span>
								<?php endif; ?>
							</td>

							<td style="font-family: monospace; font-weight: 700; color: #0B0B0D;">
								<?php echo esc_html( number_format( $client_count ) ); ?>
							</td>
							<td style="font-family: monospace; font-weight: 800; color: #5C4D8C; font-size: 13.5px;">
								<?php echo esc_html( $currency . ' ' . number_format( $sales_volume, 2 ) ); ?>
							</td>
							<td class="vpdl-no-print" style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'user_id' => absint( $member->ID ) ), $base_url ) ); ?>" class="vpdl-btn-view-staff">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'user_id' => absint( $member->ID ) ), $base_url ) ); ?>" style="padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; background: var(--vpdl-badge-bg); border: 1px solid var(--vpdl-border-color); color: #0B0B0D; margin-right: 4px; display: inline-flex; align-items: center; gap: 4px;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( (int) $member->ID !== (int) get_current_user_id() ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'user_id' => absint( $member->ID ) ), $base_url ) ); ?>" class="vpdl-btn-del-staff">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php else : ?>
									<span style="font-size: 11px; color: #5C4D8C; font-style: italic; font-weight: 700;"><?php esc_html_e( 'Current User', 'vpdl-management' ); ?></span>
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

<script>
(function() {
	var searchInput = document.getElementById('vpdlTeamSearch');
	var table = document.getElementById('vpdlTeamTable');
	if (searchInput && table) {
		searchInput.addEventListener('input', function() {
			var query = (this.value || '').toLowerCase().trim();
			var rows = table.querySelectorAll('tbody tr.vpdl-team-row');
			rows.forEach(function(row) {
				var text = (row.textContent || '').toLowerCase();
				row.style.display = (query === '' || text.indexOf(query) !== -1) ? '' : 'none';
			});
		});
	}

	var autoSubmits = document.querySelectorAll('[data-action="auto-submit"]');
	autoSubmits.forEach(function(el) {
		el.addEventListener('change', function() {
			if (this.form) {
				this.form.submit();
			}
		});
	});
})();
</script>