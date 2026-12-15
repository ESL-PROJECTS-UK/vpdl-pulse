<?php
/**
 * View: VPDL Consultant Reports, Assignments & Payouts (Multi-Page Router)
 * File: views/consultant-reports/consultant-reports.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq      = $wpdb->prefix . 'vpdl_inquiries';
$t_cust     = $wpdb->prefix . 'vpdl_customers';
$t_accounts = $wpdb->prefix . 'vpdl_accounts';

$currency = (string) get_option( 'vpdl_currency', '£' );
$base_url = admin_url( 'admin.php?page=vpdl&view=consultant-reports' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub && isset( $_GET['tab'] ) ) {
	$tab_map = array(
		'summary'     => 'summary',
		'assignments' => 'assignments',
		'payouts'     => 'payouts',
	);
	$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
	$raw_sub = $tab_map[ $t_val ] ?? 'summary';
}

$valid_subs  = array( 'summary', 'assignments', 'payouts', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'summary';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'summary';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$consultants = get_users(
	array(
		'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
		'orderby'  => 'display_name',
	)
);
$consultants = is_array( $consultants ) ? $consultants : array();

$alerts = array(
	'payout_logged'    => array( 'msg' => __( 'Consultant payout logged into the financial ledger.', 'vpdl-management' ), 'type' => 'success' ),
	'record_updated'   => array( 'msg' => __( 'Consultant record updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'record_deleted'   => array( 'msg' => __( 'Consultant record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please select a consultant and enter a valid amount.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-cr-container" id="vpdlConsultantReportsModule">
	<style>
		.vpdl-cr-container .vpdl-cr-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-cr-container .vpdl-cr-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-cr-container .vpdl-pill-count {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 700;
		}
		.vpdl-cr-container .vpdl-cr-tab-btn.vpdl-is-active,
		.vpdl-cr-container .vpdl-cr-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<?php $is_err = 'error' === $alerts[ $msg_code ]['type']; ?>
		<div class="vpdl-cr-card vpdl-no-print" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo $is_err ? '#D71920' : '#5482B9'; ?>; color: <?php echo $is_err ? '#D71920' : '#0B0B0D'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( $is_err ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-cr-card vpdl-cr-header-card vpdl-no-print">
		<div class="vpdl-cr-header-left">
			<div class="vpdl-cr-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-cr-header-title"><?php esc_html_e( 'Consultant Reports, Assignments & Payouts', 'vpdl-management' ); ?></h2>
				<div class="vpdl-cr-header-subtitle">
					<?php esc_html_e( 'Track specialist workload, fee shares, assigned client inquiries, and settled consultant payouts.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-cr-pill vpdl-pill-count">
				<?php
				printf(
					/* translators: %d: number of active consultants */
					esc_html__( 'Consultants: %d', 'vpdl-management' ),
					absint( count( $consultants ) )
				);
				?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-cr-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Consultant Reports Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'summary', $base_url ) ); ?>" class="vpdl-cr-tab-btn <?php echo ( 'summary' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Performance Summary', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'assignments', $base_url ) ); ?>" class="vpdl-cr-tab-btn <?php echo in_array( $current_sub, array( 'assignments', 'edit', 'delete' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'customers', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Assigned Inquiries', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'payouts', $base_url ) ); ?>" class="vpdl-cr-tab-btn <?php echo ( 'payouts' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Log Payout', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-cr-page-content" id="vpdlConsultantReportsContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Consultant sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>