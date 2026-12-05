<?php
/**
 * View: VPDL Team, Role Switcher & Access Governance (Multi-Page Router)
 * File: views/team/team.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Access restricted to administrators only.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage team members.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = $wpdb->prefix . 'vpdl_customers';
$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_inv    = $wpdb->prefix . 'vpdl_invoices';

$currency = (string) get_option( 'vpdl_currency', '£' );
$base_url = admin_url( 'admin.php?page=vpdl&view=team' );

// Role Definition Matrix.
$defined_roles = array(
	'administrator' => array(
		'name'  => __( 'Managing Director', 'vpdl-management' ),
		'badge' => 'rgba(2, 132, 199, 0.12)',
		'color' => '#0284c7',
		'desc'  => __( 'Unrestricted access across terminal, audit reports, banking & system settings.', 'vpdl-management' ),
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Ledger & Accounts', 'System Settings', 'Staff Provisioning' ),
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'badge' => 'rgba(16, 185, 129, 0.12)',
		'color' => '#10b981',
		'desc'  => __( 'Access to project pipeline, invoicing, reports & client records.', 'vpdl-management' ),
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Client Dossier', 'Financial Reports' ),
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'badge' => 'rgba(245, 158, 11, 0.12)',
		'color' => '#f59e0b',
		'desc'  => __( 'Terminal operations, survey/planning booking and quotation generation only.', 'vpdl-management' ),
		'caps'  => array( 'Terminal Intake', 'Create Quotes', 'Customer Dossier' ),
	),
);

// Query Roster.
$team_users = get_users(
	array(
		'role__in' => array_keys( $defined_roles ),
		'orderby'  => 'registered',
		'order'    => 'DESC',
	)
);

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_members = is_array( $team_users ) ? count( $team_users ) : 0;
$total_sales   = (float) $wpdb->get_var( "SELECT COALESCE(SUM(subtotal), 0) FROM {$t_inv} WHERE payment_status = 'Paid'" );
// phpcs:enable

// Determine current sub-page (supports legacy 'mode' or 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( empty( $raw_sub ) ) {
	if ( isset( $_GET['mode'] ) && in_array( $_GET['mode'], array( 'view', 'edit' ), true ) ) {
		$raw_sub = sanitize_key( wp_unslash( $_GET['mode'] ) );
	} elseif ( isset( $_GET['tab'] ) ) {
		$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
		$raw_sub = in_array( $t_val, array( 'directory', 'create', 'matrix' ), true ) ? $t_val : 'directory';
	} else {
		$raw_sub = 'directory';
	}
}

$valid_subs  = array( 'directory', 'create', 'matrix', 'view', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'directory';
$msg_code    = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$is_directory_group = in_array( $current_sub, array( 'directory', 'view', 'edit', 'delete' ), true );

// Flash Notifications Mapping.
$alerts = array(
	'role_switched'      => array( 'msg' => __( 'Role switched successfully. Security permissions updated.', 'vpdl-management' ), 'type' => 'success' ),
	'account_suspended'  => array( 'msg' => __( 'Staff access suspended. Terminal login revoked.', 'vpdl-management' ), 'type' => 'success' ),
	'account_reinstated' => array( 'msg' => __( 'Staff account reinstated to active status.', 'vpdl-management' ), 'type' => 'success' ),
	'member_created'     => array( 'msg' => __( 'New personnel provisioned with assigned role switch privileges.', 'vpdl-management' ), 'type' => 'success' ),
	'member_updated'     => array( 'msg' => __( 'Staff dossier updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'member_deleted'     => array( 'msg' => __( 'Personnel account permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'err_self_demote'    => array( 'msg' => __( 'Security Guard: You cannot demote your own administrator account.', 'vpdl-management' ), 'type' => 'error' ),
	'err_wp_error'       => array( 'msg' => __( 'Error provisioning account. Username or email may already exist.', 'vpdl-management' ), 'type' => 'error' ),
	'err_missing_data'   => array( 'msg' => __( 'Required fields missing or invalid email/password.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-team-box" id="vpdlTeamModule">

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-alert <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-alert-error' : 'vpdl-alert-success'; ?>">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Top Command Toolbar -->
	<div class="vpdl-card" style="padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
		<div style="display: flex; align-items: center; gap: 14px;">
			<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); display: flex; align-items: center; justify-content: center;">
				<?php echo vpdl_get_svg( 'team', '', 22 ); ?>
			</div>
			<div>
				<h2 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);"><?php esc_html_e( 'Team Management & Security Hub', 'vpdl-management' ); ?></h2>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php esc_html_e( 'Live Role Switcher, RBAC Permissions, Personnel Dossier & Account States', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 10px;">
			<span style="font-size: 11.5px; font-weight: 700; padding: 5px 12px; border-radius: 20px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); border: 1px solid rgba(2, 132, 199, 0.2);">
				<?php echo esc_html( number_format( $total_members ) ); ?> <?php esc_html_e( 'Registered Personnel', 'vpdl-management' ); ?>
			</span>
			<span style="font-size: 11.5px; font-weight: 700; padding: 5px 12px; border-radius: 20px; background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
				<?php esc_html_e( 'Practice Turnover:', 'vpdl-management' ); ?> <?php echo esc_html( $currency . ' ' . number_format( $total_sales, 2 ) ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Pages Navigation Bar -->
	<nav class="vpdl-tabs" aria-label="<?php esc_attr_e( 'Team Management Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'directory', $base_url ) ); ?>" class="vpdl-tab <?php echo $is_directory_group ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'team', '', 18 ); ?>
			<span><?php esc_html_e( 'Personnel Directory', 'vpdl-management' ); ?> (<?php echo esc_html( number_format( $total_members ) ); ?>)</span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'create', $base_url ) ); ?>" class="vpdl-tab <?php echo ( 'create' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'plus', '', 16 ); ?>
			<span><?php esc_html_e( 'Provision Personnel', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'matrix', $base_url ) ); ?>" class="vpdl-tab <?php echo ( 'matrix' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'settings', '', 16 ); ?>
			<span><?php esc_html_e( 'RBAC Permission Matrix', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Selected Individual Sub-Page -->
	<div class="vpdl-team-page-content">
		<?php
		$page_file = __DIR__ . '/page-' . $current_sub . '.php';
		if ( file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-card" style="padding: 32px; text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Team sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>