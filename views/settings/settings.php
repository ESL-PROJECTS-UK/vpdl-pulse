<?php
/**
 * View: VPDL Master Configuration & Settings Console (Multi-Page Router)
 * File: views/settings/settings.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Access restricted to administrators only.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required.', 'vpdl-management' ), 403 );
}

$base_url = admin_url( 'admin.php?page=vpdl&view=settings' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// Determine current sub-page (defaults to 'company').
$current_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'company';
$valid_subs  = array( 'company', 'finance', 'bank' );
if ( ! in_array( $current_sub, $valid_subs, true ) ) {
	$current_sub = 'company';
}

$msg_code   = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';
$reg_no     = (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number = (string) get_option( 'vpdl_vat_number', '' );

$alerts = array(
	'settings_saved' => array( 'msg' => __( 'Practice settings saved successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'company_saved'  => array( 'msg' => __( 'Corporate profile settings updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'finance_saved'  => array( 'msg' => __( 'Tax and billing configuration saved successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'bank_saved'     => array( 'msg' => __( 'Banking and BACS remittance details updated.', 'vpdl-management' ), 'type' => 'success' ),
	'err_forbidden'  => array( 'msg' => __( 'Security Error: Administrator privileges required.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-settings-wrapper" id="vpdlSettingsModule">
	<style>
		.vpdl-settings-wrapper .vpdl-settings-header {
			border-left: 4px solid #D71920;
		}
		.vpdl-settings-wrapper .vpdl-settings-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-settings-wrapper .vpdl-settings-badge-vat {
			font-size: 11.5px;
			font-weight: 700;
			color: #5482B9;
			background: rgba(84, 130, 185, 0.14);
			padding: 6px 14px;
			border-radius: 20px;
			border: 1px solid rgba(84, 130, 185, 0.30);
			font-family: monospace;
		}
		.vpdl-settings-wrapper .vpdl-settings-badge-crn {
			font-size: 11.5px;
			font-weight: 700;
			color: #5C4D8C;
			background: rgba(92, 77, 140, 0.12);
			padding: 6px 14px;
			border-radius: 20px;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-family: monospace;
		}
		.vpdl-settings-wrapper .vpdl-tab-btn.vpdl-is-active,
		.vpdl-settings-wrapper .vpdl-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<?php $is_err = 'error' === $alerts[ $msg_code ]['type']; ?>
		<div class="vpdl-settings-card vpdl-no-print" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo $is_err ? '#D71920' : '#5482B9'; ?>; color: <?php echo $is_err ? '#D71920' : '#0B0B0D'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( $is_err ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-settings-card vpdl-settings-header vpdl-no-print">
		<div class="vpdl-settings-header-left">
			<div class="vpdl-settings-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 26 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-settings-title"><?php esc_html_e( 'System Settings & Practice Configuration', 'vpdl-management' ); ?></h2>
				<div class="vpdl-settings-subtitle">
					<?php esc_html_e( 'Corporate Registration, HMRC Tax Baseline & BACS Remittance Engine', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<?php if ( '' !== trim( $vat_number ) ) : ?>
				<span class="vpdl-settings-badge-vat">
					<?php
					printf(
						/* translators: %s: VAT registration number */
						esc_html__( 'VAT: %s', 'vpdl-management' ),
						esc_html( $vat_number )
					);
					?>
				</span>
			<?php endif; ?>
			<span class="vpdl-settings-badge-crn">
				<?php
				printf(
					/* translators: %s: company registration number */
					esc_html__( 'CRN: %s', 'vpdl-management' ),
					esc_html( $reg_no )
				);
				?>
			</span>
		</div>
	</div>

	<!-- Separate Pages Navigation Bar (Links instead of JS Tabs) -->
	<nav class="vpdl-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Settings Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'company', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'company' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Corporate Profile', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'finance', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'finance' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'accounts', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Tax & Billing Rules', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'bank', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'bank' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'invoice', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Banking & BACS', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Render Active Sub-Page -->
	<div class="vpdl-settings-page-content" id="vpdlSettingsPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-settings-card" style="padding: 32px; text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Settings sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>