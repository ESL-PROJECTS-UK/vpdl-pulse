<?php
/**
 * View: VPDL Service Rates, Tariff Catalog & Fee Matrix (Multi-Page Router)
 * File: views/services/services.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_manage_settings' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage service rates.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_services = $wpdb->prefix . 'vpdl_services';
$currency   = (string) get_option( 'vpdl_currency', '£' );
$base_url   = admin_url( 'admin.php?page=vpdl&view=services' );
$is_admin   = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

$valid_categories = array( 'PDM', 'SDM', 'PMC', 'BSM' );
$active_cat       = isset( $_GET['cat'] ) ? strtoupper( sanitize_key( wp_unslash( $_GET['cat'] ) ) ) : 'PDM';
if ( ! in_array( $active_cat, $valid_categories, true ) ) {
	$active_cat = 'PDM';
}

$raw_sub     = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'list';
$valid_subs  = array( 'list', 'add', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'list';
$msg_code    = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_services = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_services}" );
// phpcs:enable

$alerts = array(
	'tariff_added'   => array( 'msg' => __( 'New service tariff item added to catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_updated' => array( 'msg' => __( 'Service tariff rate updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_deleted' => array( 'msg' => __( 'Service tariff item removed from catalog.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_exists'  => array( 'msg' => __( 'Error: This exact service code and description already exists.', 'vpdl-management' ), 'type' => 'error' ),
	'err_missing_data' => array( 'msg' => __( 'Please fill in service code, description, and fee.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-srv-container" id="vpdlServicesModule">
	<style>
		.vpdl-srv-container .vpdl-srv-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-srv-container .vpdl-srv-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-srv-container .vpdl-pill-vat {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 800;
		}
		.vpdl-srv-container .vpdl-pill-count {
			background: rgba(11, 11, 13, 0.08) !important;
			color: #0B0B0D !important;
			border: 1px solid rgba(11, 11, 13, 0.20);
			font-weight: 800;
		}
		.vpdl-srv-container .vpdl-srv-tab-btn.vpdl-is-active,
		.vpdl-srv-container .vpdl-srv-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-srv-container .vpdl-srv-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-srv-container .vpdl-srv-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-srv-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-srv-alert-error' : 'vpdl-srv-alert-success'; ?>">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-srv-card vpdl-srv-header-card vpdl-no-print">
		<div class="vpdl-srv-header-left">
			<div class="vpdl-srv-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-srv-header-title"><?php esc_html_e( 'Service Rates, Tariff Catalog & Fee Matrix', 'vpdl-management' ); ?></h2>
				<div class="vpdl-srv-header-subtitle">
					<?php esc_html_e( 'Manage standardized fees (Ex. VAT) across PDM, SDM, PMC, and BSM engineering portfolios.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<span class="vpdl-srv-pill vpdl-pill-vat">
				<?php esc_html_e( 'All Catalog Fees Ex. VAT', 'vpdl-management' ); ?>
			</span>
			<span class="vpdl-srv-pill vpdl-pill-count" style="font-family: monospace;">
				<?php
				printf(
					/* translators: %d: total catalog items count */
					esc_html__( 'Total Items: %d', 'vpdl-management' ),
					absint( $total_services )
				);
				?>
			</span>
		</div>
	</div>

	<!-- Separate Category Pages & Action Navigation Bar -->
	<nav class="vpdl-srv-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Service Catalog Pages', 'vpdl-management' ); ?>">
		<?php foreach ( $valid_categories as $cat_code ) : ?>
			<?php
			$cat_url    = add_query_arg( array( 'sub' => 'list', 'cat' => $cat_code ), $base_url );
			$is_cat_act = ( 'list' === $current_sub && $active_cat === $cat_code );
			?>
			<a href="<?php echo esc_url( $cat_url ); ?>" class="vpdl-srv-tab-btn <?php echo $is_cat_act ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
				<span><?php echo esc_html( $cat_code ); ?> <?php esc_html_e( 'Rates', 'vpdl-management' ); ?></span>
			</a>
		<?php endforeach; ?>

		<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'add', 'cat' => $active_cat ), $base_url ) ); ?>" class="vpdl-srv-tab-btn <?php echo ( 'add' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Add Tariff Item', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-srv-page-content" id="vpdlServicesPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-srv-card vpdl-srv-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Service catalog sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>