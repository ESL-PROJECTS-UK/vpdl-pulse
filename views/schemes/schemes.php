<?php
/**
 * View: Construction Schemes & Area Quotation Engine (Multi-Page Router)
 * File: views/schemes/schemes.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust     = $wpdb->prefix . 'vpdl_customers';
$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
$t_services = $wpdb->prefix . 'vpdl_services';

$currency = (string) get_option( 'vpdl_currency', '£' );
$vat_rate = (float) get_option( 'vpdl_vat_rate', 20.00 );
$base_url = admin_url( 'admin.php?page=vpdl&view=schemes' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// Scheme Rates & Descriptions.
$s1_rate = (float) get_option( 'vpdl_scheme1_rate', 2250.00 );
$s1_desc = (string) get_option( 'vpdl_scheme1_desc', 'Basic construction skeleton, shell conversion, internal plasterboard ready for decorative trades.' );

$s2_rate = (float) get_option( 'vpdl_scheme2_rate', 2500.00 );
$s2_desc = (string) get_option( 'vpdl_scheme2_desc', 'Fully plastered and serviced shell that meets all planning, building regulations, and mortgage specs.' );

$s3_rate = (float) get_option( 'vpdl_scheme3_rate', 3500.00 );
$s3_desc = (string) get_option( 'vpdl_scheme3_desc', 'Turnkey full-finish solution including 1st/2nd fix electrics, gas heating, bathrooms, and high-spec flooring.' );

// Determine active sub-page (supports legacy 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub ) {
	if ( isset( $_GET['tab'] ) ) {
		$tab_map = array(
			'builder'        => 'builder',
			'registry'       => 'registry',
			'schemes_tariff' => 'tariff',
			'tariff'         => 'tariff',
		);
		$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
		$raw_sub = $tab_map[ $t_val ] ?? 'builder';
	} else {
		$raw_sub = 'builder';
	}
}

$valid_subs  = array( 'builder', 'registry', 'tariff', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'builder';

if ( in_array( $current_sub, array( 'tariff', 'delete' ), true ) && ! $is_admin ) {
	$current_sub = 'builder';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$alerts = array(
	'quote_created'  => array( 'msg' => __( 'Quotation generated and saved to registry.', 'vpdl-management' ), 'type' => 'success' ),
	'quote_updated'  => array( 'msg' => __( 'Quotation updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'quote_deleted'  => array( 'msg' => __( 'Quotation removed from registry.', 'vpdl-management' ), 'type' => 'success' ),
	'tariff_updated' => array( 'msg' => __( 'Construction scheme rates and scopes updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please select a client and ensure calculation total is greater than zero.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-schemes-container" id="vpdlSchemesModule">
	<style>
		.vpdl-schemes-container .vpdl-schemes-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-schemes-container .vpdl-schemes-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-schemes-container .vpdl-pill-header-rate {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 700;
		}
		.vpdl-schemes-container .vpdl-schemes-tab-btn.vpdl-is-active,
		.vpdl-schemes-container .vpdl-schemes-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-schemes-container .vpdl-schemes-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-schemes-container .vpdl-schemes-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-schemes-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-schemes-alert-error' : 'vpdl-schemes-alert-success'; ?>">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-schemes-card vpdl-schemes-header-card vpdl-no-print">
		<div class="vpdl-schemes-header-left">
			<div class="vpdl-schemes-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'schemes', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-schemes-header-title"><?php esc_html_e( 'Construction Schemes & Area Calculator', 'vpdl-management' ); ?></h2>
				<div class="vpdl-schemes-header-subtitle">
					<?php esc_html_e( 'Area-based construction estimation, PDM/SDM/PMC/BSM service bundling, proposal registry & scheme rate management.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-schemes-pill vpdl-pill-header-rate">
				<?php
				printf(
					/* translators: 1: VAT rate percentage */
					esc_html__( 'Base Rates Ex. VAT • VAT %s%%', 'vpdl-management' ),
					esc_html( (string) $vat_rate )
				);
				?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-schemes-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Construction Schemes Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'builder', $base_url ) ); ?>" class="vpdl-schemes-tab-btn <?php echo ( 'builder' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'schemes', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Scheme & Area Calculator', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'registry', $base_url ) ); ?>" class="vpdl-schemes-tab-btn <?php echo in_array( $current_sub, array( 'registry', 'edit', 'delete' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Scheme Quotations Registry', 'vpdl-management' ); ?></span>
		</a>

		<?php if ( $is_admin ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" class="vpdl-schemes-tab-btn <?php echo ( 'tariff' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Scheme Tariffs & Rates', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>
	</nav>

	<!-- Render Active Sub-Page -->
	<div class="vpdl-schemes-page-content" id="vpdlSchemesPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-schemes-card vpdl-schemes-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Scheme sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>