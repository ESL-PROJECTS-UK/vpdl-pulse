<?php
/**
 * View: VPDL Master Configuration & Settings Console (Multi-Page Router)
 * File: views/settings/settings.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Access restricted to administrators only.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required.', 'vpdl-management' ), 403 );
}

$base_url = admin_url( 'admin.php?page=vpdl&view=settings' );

// Determine current sub-page (defaults to 'company').
$current_sub = isset($_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'company';$valid_subs  = array( 'company', 'finance', 'bank' );
if ( ! in_array( $current_sub, $valid_subs, true ) ) {$current_sub = 'company';
}

$reg_no     = (string) get_option( 'vpdl_reg_no', '08456916' );$vat_number = (string) get_option( 'vpdl_vat_number', '' );
?>

<div class="vpdl-settings-wrapper" id="vpdlSettingsModule">

	<!-- Header Panel -->
	<div class="vpdl-settings-card vpdl-settings-header">
		<div class="vpdl-settings-header-left">
			<div class="vpdl-settings-header-icon">
				<?php echo vpdl_get_svg( 'settings', '', 26 ); ?>
			</div>
			<div>
				<h2 class="vpdl-settings-title"><?php esc_html_e( 'System Settings & Practice Configuration', 'vpdl-management' ); ?></h2>
				<div class="vpdl-settings-subtitle">
					<?php esc_html_e( 'Corporate Registration, HMRC Tax Baseline & BACS Remittance Engine', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<?php if ( ! empty( $vat_number ) ) : ?>
				<span style="font-size: 11.5px; font-weight: 700; color: #10b981; background: rgba(16, 185, 129, 0.1); padding: 6px 14px; border-radius: 20px; border: 1px solid rgba(16, 185, 129, 0.25); font-family: monospace;">
					VAT: <?php echo esc_html( $vat_number ); ?>
				</span>
			<?php endif; ?>
			<span style="font-size: 11.5px; font-weight: 700; color: var(--vpdl-accent); background: rgba(2, 132, 199, 0.1); padding: 6px 14px; border-radius: 20px; border: 1px solid rgba(2, 132, 199, 0.25); font-family: monospace;">
				CRN: <?php echo esc_html( $reg_no ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Pages Navigation Bar (Links instead of JS Tabs) -->
	<nav class="vpdl-tab-nav" aria-label="<?php esc_attr_e( 'Settings Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'company', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'company' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'planning', '', 18 ); ?>
			<span><?php esc_html_e( 'Corporate Profile', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'finance', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'finance' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'accounts', '', 18 ); ?>
			<span><?php esc_html_e( 'Tax & Billing Rules', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'bank', $base_url ) ); ?>" class="vpdl-tab-btn <?php echo ( 'bank' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'invoice', '', 18 ); ?>
			<span><?php esc_html_e( 'Banking & BACS', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Render Active Sub-Page -->
	<div class="vpdl-settings-page-content">
		<?php
		$page_file = __DIR__ . '/page-' .$current_sub . '.php';
		if ( file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-settings-card" style="padding: 32px; text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Settings sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>