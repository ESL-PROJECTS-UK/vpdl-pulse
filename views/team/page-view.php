<?php
/**
 * Team Page 4: Detailed Personnel Dossier View
 * File: views/team/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id   = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;
$single_user = $target_id > 0 ? get_userdata( $target_id ) : null;
$dir_url     = add_query_arg( 'sub', 'directory', $base_url );

if ( ! $single_user ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested staff member was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-accent); color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$u_clients = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM {$t_cust} WHERE assigned_to = %d", $single_user->ID ) );
$u_quotes  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM {$t_quotes} WHERE created_by = %s", $single_user->display_name ) );
$u_sales   = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(subtotal), 0) FROM {$t_inv} WHERE created_by = %s AND payment_status = 'Paid'", $single_user->display_name ) );
// phpcs:enable

$u_roles   = (array) $single_user->roles;
$curr_r    = reset( $u_roles ) ?: 'vpdl_salesman';
$role_info = $defined_roles[ $curr_r ] ?? $defined_roles['vpdl_salesman'];
$u_status  = get_user_meta( $single_user->ID, 'vpdl_account_status', true ) ?: 'active';

$u_job    = get_user_meta( $single_user->ID, 'vpdl_job_title', true ) ?: $role_info['name'];
$u_phone  = get_user_meta( $single_user->ID, 'vpdl_phone', true ) ?: __( 'Not Specified', 'vpdl-management' );
$u_accred = get_user_meta( $single_user->ID, 'vpdl_accreditation', true );
?>

<div class="vpdl-card" style="padding: 24px;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
		<div style="display: flex; align-items: center; gap: 14px;">
			<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px;">
				<?php echo esc_html( strtoupper( substr( $single_user->display_name, 0, 1 ) ) ); ?>
			</div>
			<div>
				<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( $single_user->display_name ); ?>
					<span style="font-family: monospace; font-weight: 600; color: var(--vpdl-accent);">@<?php echo esc_html( $single_user->user_login ); ?></span>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<strong><?php echo esc_html( $u_job ); ?></strong> <?php if ( ! empty( $u_accred ) ) : ?>(<?php echo esc_html( $u_accred ); ?>)<?php endif; ?>
					<span class="vpdl-status-dot <?php echo 'active' === $u_status ? 'vpdl-status-active' : 'vpdl-status-suspended'; ?>"></span>
					<strong><?php echo esc_html( ucfirst( $u_status ) ); ?></strong>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 10px; align-items: center;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'user_id' => $single_user->ID ), $base_url ) ); ?>" style="padding: 8px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-card-bg); border: 1px solid var(--vpdl-border-color); color: var(--vpdl-text-main); display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit / Switch Role', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-accent); color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
		<div class="vpdl-card" style="padding: 16px;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Direct Contact', 'vpdl-management' ); ?></div>
			<div style="font-size: 14px; font-weight: 800; color: var(--vpdl-text-main); margin-top: 6px; font-family: monospace;"><?php echo esc_html( $u_phone ); ?></div>
			<div style="font-size: 11.5px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( $single_user->user_email ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Assigned Clients', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: var(--vpdl-accent); margin-top: 6px; font-family: monospace;"><?php echo esc_html( number_format( $u_clients ) ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Proposals Produced', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: #f59e0b; margin-top: 6px; font-family: monospace;"><?php echo esc_html( number_format( $u_quotes ) ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Realized Turnover', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: #10b981; margin-top: 6px; font-family: monospace;">
				<?php echo esc_html( $currency . ' ' . number_format( $u_sales, 2 ) ); ?>
			</div>
		</div>
	</div>

	<!-- Role Entitlements Scope Preview -->
	<div style="padding: 18px; border-radius: 10px; background: rgba(0,0,0,0.02); border: 1px dashed var(--vpdl-border-color);">
		<div style="font-size: 12px; font-weight: 800; color: var(--vpdl-text-main); margin-bottom: 8px; text-transform: uppercase;">
			<?php printf( esc_html__( 'Active Privileges for %s:', 'vpdl-management' ), esc_html( $role_info['name'] ) ); ?>
		</div>
		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<?php foreach ( $role_info['caps'] as $c ) : ?>
				<span class="vpdl-role-pill" style="background: rgba(2, 132, 199, 0.08); color: var(--vpdl-accent); border: 1px solid rgba(2, 132, 199, 0.2);">
					<?php echo vpdl_get_svg( 'check', '', 12 ); ?>
					<span><?php echo esc_html( $c ); ?></span>
				</span>
			<?php endforeach; ?>
		</div>
	</div>
</div>