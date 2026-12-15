<?php
/**
 * View: Structural Design Management (SDM) Multi-Page Router
 * File: views/sdm/sdm.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust     = $wpdb->prefix . 'vpdl_customers';
$t_services = $wpdb->prefix . 'vpdl_services';
$t_inq      = $wpdb->prefix . 'vpdl_inquiries';

$currency         = (string) get_option( 'vpdl_currency', '£' );
$vat_rate         = (float) get_option( 'vpdl_vat_rate', 20.00 );
$base_url         = admin_url( 'admin.php?page=vpdl&view=sdm' );
$is_admin         = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
$current_yr_short = current_time( 'y' );

// Determine current sub-page (supports legacy 'mode' or 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub ) {
	if ( isset( $_GET['mode'] ) && in_array( sanitize_key( wp_unslash( $_GET['mode'] ) ), array( 'view', 'edit' ), true ) ) {
		$raw_sub = sanitize_key( wp_unslash( $_GET['mode'] ) );
	} elseif ( isset( $_GET['tab'] ) ) {
		$tab_map = array(
			'catalog' => 'assign',
			'history' => 'history',
			'tariff'  => 'tariff',
		);
		$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
		$raw_sub = $tab_map[ $t_val ] ?? 'history';
	} else {
		$raw_sub = 'history';
	}
}

$valid_subs  = array( 'history', 'assign', 'view', 'edit', 'delete', 'tariff' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'history';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'history';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$delete_type      = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'case';
$is_history_group = in_array( $current_sub, array( 'history', 'view', 'edit' ), true ) || ( 'delete' === $current_sub && 'tariff' !== $delete_type );
$is_tariff_group  = ( 'tariff' === $current_sub ) || ( 'delete' === $current_sub && 'tariff' === $delete_type );

// Flash Notifications Mapping.
$alerts = array(
	'case_deleted'     => array( 'msg' => __( 'Structural case permanently removed from register.', 'vpdl-management' ), 'type' => 'success' ),
	'case_updated'     => array( 'msg' => __( 'Structural case updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'case_booked'      => array( 'msg' => __( 'Structural Design booking logged into CRM successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_added'     => array( 'msg' => __( 'New SDM Tariff item added to catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_updated'   => array( 'msg' => __( 'SDM Tariff item updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_deleted'   => array( 'msg' => __( 'SDM Tariff item removed from catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_exists'    => array( 'msg' => __( 'Error: This exact SDM service option already exists.', 'vpdl-management' ), 'type' => 'error' ),
	'err_missing_data' => array( 'msg' => __( 'Required fields missing. Please review and try again.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-sdm-container" id="vpdlSdmModule">
	<style>
		.vpdl-sdm-container .vpdl-sdm-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-sdm-container .vpdl-sdm-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-sdm-container .vpdl-pill-amber {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 700;
		}
		.vpdl-sdm-container .vpdl-sdm-tab-btn.vpdl-is-active,
		.vpdl-sdm-container .vpdl-sdm-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-sdm-container .vpdl-sdm-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-sdm-container .vpdl-sdm-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-sdm-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-sdm-alert-error' : 'vpdl-sdm-alert-success'; ?>">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-sdm-card vpdl-sdm-header-card vpdl-no-print">
		<div class="vpdl-sdm-header-left">
			<div class="vpdl-sdm-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'structural', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-sdm-header-title"><?php esc_html_e( 'Structural Design Management (SDM)', 'vpdl-management' ); ?></h2>
				<div class="vpdl-sdm-header-subtitle">
					<?php esc_html_e( 'Civil & Structural Engineering Calculations, Steel RSJ Sizing, Padstones & Building Regs Pack', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-sdm-pill vpdl-pill-amber">
				<?php esc_html_e( 'All Engineering Fees Are Excluding VAT', 'vpdl-management' ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Pages Navigation Bar -->
	<nav class="vpdl-sdm-tabs vpdl-no-print" aria-label="<?php esc_attr_e( 'SDM Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-sdm-tab-btn <?php echo $is_history_group ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Structural Calculations Log', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-sdm-tab-btn <?php echo ( 'assign' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'structural', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Assign Structural Service', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" class="vpdl-sdm-tab-btn <?php echo $is_tariff_group ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'SDM Tariff Manager', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Selected Individual Sub-Page -->
	<div class="vpdl-sdm-page-content" id="vpdlSdmPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'SDM sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>