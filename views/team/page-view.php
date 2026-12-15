<?php
/**
 * Team Page 4: Detailed Personnel Dossier View
 * File: views/team/page-view.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to view personnel dossier.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_quotes = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=team' );
$dir_url  = add_query_arg( 'sub', 'directory', $base_url );

$defined_roles = isset( $defined_roles ) && is_array( $defined_roles ) ? $defined_roles : array(
	'administrator' => array(
		'name'  => __( 'Managing Director', 'vpdl-management' ),
		'color' => '#D71920',
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Ledger & Accounts', 'System Settings', 'Staff Provisioning' ),
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'color' => '#5C4D8C',
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Client Dossier', 'Financial Reports' ),
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'color' => '#5482B9',
		'caps'  => array( 'Terminal Intake', 'Create Quotes', 'Customer Dossier' ),
	),
);

$target_id   = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;
$single_user = $target_id > 0 ? get_userdata( $target_id ) : null;

if ( ! $single_user ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested staff member was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: #D71920; color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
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
$role_info = $defined_roles[ $curr_r ] ?? reset( $defined_roles );
$u_status  = get_user_meta( $single_user->ID, 'vpdl_account_status', true ) ?: 'active';

$u_job    = get_user_meta( $single_user->ID, 'vpdl_job_title', true ) ?: (string) $role_info['name'];
$u_phone  = get_user_meta( $single_user->ID, 'vpdl_phone', true ) ?: __( 'Not Specified', 'vpdl-management' );
$u_accred = get_user_meta( $single_user->ID, 'vpdl_accreditation', true );
$u_caps   = isset( $role_info['caps'] ) && is_array( $role_info['caps'] ) ? $role_info['caps'] : array();
$initial  = function_exists( 'mb_substr' ) ? strtoupper( (string) mb_substr( (string) $single_user->display_name, 0, 1 ) ) : strtoupper( substr( (string) $single_user->display_name, 0, 1 ) );
?>

<style>
	.vpdl-team-view-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-team-view-root .vpdl-btn-back-roster {
		padding: 8px 16px;
		border-radius: 8px;
		font-size: 12.5px;
		font-weight: 700;
		text-decoration: none;
		background: #D71920 !important;
		color: #ffffff !important;
		border: 1px solid #D71920;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-team-view-root .vpdl-btn-back-roster:hover {
		background: #B01218 !important;
		border-color: #B01218;
	}
</style>

<div class="vpdl-card vpdl-team-view-root" id="vpdlTeamViewCard" style="padding: 24px;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
		<div style="display: flex; align-items: center; gap: 14px;">
			<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(84, 130, 185, 0.14); color: #5482B9; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px; flex-shrink: 0;">
				<?php echo esc_html( $initial ); ?>
			</div>
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'PRACTITIONER DOSSIER & PERFORMANCE RECORD', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( (string) $single_user->display_name ); ?>
					<span style="font-family: monospace; font-weight: 700; color: #5482B9;">@<?php echo esc_html( (string) $single_user->user_login ); ?></span>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<strong style="color: #5C4D8C;"><?php echo esc_html( (string) $u_job ); ?></strong>
					<?php if ( ! empty( $u_accred ) ) : ?>
						(<span style="font-family: monospace; font-weight: 700; color: #0B0B0D;"><?php echo esc_html( (string) $u_accred ); ?></span>)
					<?php endif; ?>
					&bull;
					<span class="vpdl-status-dot <?php echo 'active' === $u_status ? 'vpdl-status-active' : 'vpdl-status-suspended'; ?>" style="background: <?php echo 'active' === $u_status ? '#5482B9' : '#D71920'; ?>;"></span>
					<strong style="color: <?php echo 'active' === $u_status ? '#5482B9' : '#D71920'; ?>;"><?php echo esc_html( ucfirst( (string) $u_status ) ); ?></strong>
				</div>
			</div>
		</div>

		<div class="vpdl-no-print" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'user_id' => absint( $single_user->ID ) ), $base_url ) ); ?>" style="padding: 8px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-card-bg); border: 1px solid var(--vpdl-border-color); color: #0B0B0D; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Edit / Switch Role', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $dir_url ); ?>" class="vpdl-btn-back-roster">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
		<div class="vpdl-card" style="padding: 16px; border-top: 3px solid #0B0B0D;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Direct Contact', 'vpdl-management' ); ?></div>
			<div style="font-size: 14px; font-weight: 800; color: #0B0B0D; margin-top: 6px; font-family: monospace;"><?php echo esc_html( (string) $u_phone ); ?></div>
			<div style="font-size: 11.5px; color: #5482B9; font-weight: 600; margin-top: 2px;"><?php echo esc_html( (string) $single_user->user_email ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px; border-top: 3px solid #5482B9;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Assigned Clients', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: #5482B9; margin-top: 6px; font-family: monospace;"><?php echo esc_html( number_format( $u_clients ) ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px; border-top: 3px solid #5C4D8C;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Proposals Produced', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: #5C4D8C; margin-top: 6px; font-family: monospace;"><?php echo esc_html( number_format( $u_quotes ) ); ?></div>
		</div>

		<div class="vpdl-card" style="padding: 16px; border-top: 3px solid #D71920;">
			<div style="font-size: 11px; font-weight: 700; color: var(--vpdl-text-muted); text-transform: uppercase;"><?php esc_html_e( 'Realized Turnover', 'vpdl-management' ); ?></div>
			<div style="font-size: 20px; font-weight: 800; color: #5482B9; margin-top: 6px; font-family: monospace;">
				<?php echo esc_html( $currency . ' ' . number_format( $u_sales, 2 ) ); ?>
			</div>
		</div>
	</div>

	<!-- Role Entitlements Scope Preview -->
	<div style="padding: 18px; border-radius: 10px; background: rgba(92, 77, 140, 0.04); border: 1px dashed rgba(92, 77, 140, 0.45);">
		<div style="font-size: 12px; font-weight: 800; color: #5C4D8C; margin-bottom: 8px; text-transform: uppercase;">
			<?php
			printf(
				/* translators: %s: role display name */
				esc_html__( 'Active Privileges for %s:', 'vpdl-management' ),
				esc_html( (string) $role_info['name'] )
			);
			?>
		</div>
		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<?php foreach ( $u_caps as $c ) : ?>
				<span class="vpdl-role-pill" style="background: rgba(84, 130, 185, 0.10); color: #0B0B0D; border: 1px solid rgba(84, 130, 185, 0.30); font-weight: 700;">
					<span style="color: #5482B9; display: inline-flex; align-items: center;">
						<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 12 ) : ''; ?>
					</span>
					<span><?php echo esc_html( (string) $c ); ?></span>
				</span>
			<?php endforeach; ?>
		</div>
	</div>
</div>