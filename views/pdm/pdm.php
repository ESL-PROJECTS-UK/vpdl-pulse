<?php
/**
 * View: Planning Design Management (PDM) Multi-Page Router
 * File: views/pdm/pdm.php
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
$base_url         = admin_url( 'admin.php?page=vpdl&view=pdm' );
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
	'case_deleted'     => array( 'msg' => __( 'Planning Design case permanently removed from register.', 'vpdl-management' ), 'type' => 'success' ),
	'case_updated'     => array( 'msg' => __( 'Planning case updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'case_booked'      => array( 'msg' => __( 'Planning Design booking logged into CRM successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_added'     => array( 'msg' => __( 'New PDM Tariff item added to catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_updated'   => array( 'msg' => __( 'PDM Tariff item updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_deleted'   => array( 'msg' => __( 'PDM Tariff item removed from catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_exists'    => array( 'msg' => __( 'Error: Service code already exists in catalog.', 'vpdl-management' ), 'type' => 'error' ),
	'err_missing_data' => array( 'msg' => __( 'Required fields missing. Please review and try again.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-pdm-container" id="vpdlPdmModule">
	<style>
		.vpdl-pdm-container .vpdl-pdm-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-pdm-container .vpdl-pdm-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-pdm-container .vpdl-pill-amber {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 700;
		}
		.vpdl-pdm-container .vpdl-pdm-tab-btn.vpdl-is-active,
		.vpdl-pdm-container .vpdl-pdm-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-pdm-container .vpdl-pdm-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-pdm-container .vpdl-pdm-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-pdm-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-pdm-alert-error' : 'vpdl-pdm-alert-success'; ?>">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-pdm-card vpdl-pdm-header-card vpdl-no-print">
		<div class="vpdl-pdm-header-left">
			<div class="vpdl-pdm-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-pdm-header-title"><?php esc_html_e( 'Planning Design Management (PDM)', 'vpdl-management' ); ?></h2>
				<div class="vpdl-pdm-header-subtitle">
					<?php esc_html_e( 'Architectural Drawings, Permitted Development, Full Planning & Conversion Portfolios', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-pdm-pill vpdl-pill-amber">
				<?php esc_html_e( 'All Fees Are Excluding VAT', 'vpdl-management' ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Pages Navigation Bar -->
	<nav class="vpdl-pdm-tabs vpdl-no-print" aria-label="<?php esc_attr_e( 'PDM Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-pdm-tab-btn <?php echo $is_history_group ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Planning Applications History', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-pdm-tab-btn <?php echo ( 'assign' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Assign Planning Service', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" class="vpdl-pdm-tab-btn <?php echo $is_tariff_group ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'PDM Tariff Manager', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Selected Individual Sub-Page -->
	<div class="vpdl-pdm-page-content" id="vpdlPdmPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-pdm-card vpdl-pdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'PDM sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>