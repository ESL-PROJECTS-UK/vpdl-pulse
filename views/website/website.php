<?php
/**
 * View: VPDL Website & Landing Page Management (Multi-Page Router)
 * File: views/website/website.php
 *
 * @package VPDLManagement
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage website content.', 'vpdl-management' ), 403 );
}

$tabs = array(
	'projects'   => __( 'Projects', 'vpdl-management' ),
	'services'   => __( 'Services', 'vpdl-management' ),
	'careers'    => __( 'Careers', 'vpdl-management' ),
	'calculator' => __( 'Calculator', 'vpdl-management' ),
);

$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'projects';
if ( ! array_key_exists( $active_tab, $tabs ) ) {
	$active_tab = 'projects';
}

$base_url = admin_url( 'admin.php?page=vpdl&view=website' );
$saved    = false;

// Handle Form Save.
if ( isset( $_POST['vpdl_website_save'] ) && isset( $_POST['vpdl_website_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_website_nonce'] ) ), 'vpdl_website_save_action' ) ) {
		wp_die( esc_html__( 'Security verification failed. Please try again.', 'vpdl-management' ), 403 );
	}

	$posted_tab = isset( $_POST['active_tab'] ) ? sanitize_key( wp_unslash( $_POST['active_tab'] ) ) : 'projects';
	if ( array_key_exists( $posted_tab, $tabs ) ) {
		$active_tab = $posted_tab;
	}

	if ( isset( $_POST['vpdl_web'] ) && is_array( $_POST['vpdl_web'] ) ) {
		$raw_data = wp_unslash( $_POST['vpdl_web'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_data as $key => $val ) {
			$clean_key = 'vpdl_web_' . sanitize_key( $key );
			if ( false !== strpos( $key, 'url' ) || false !== strpos( $key, 'link' ) ) {
				update_option( $clean_key, esc_url_raw( (string) $val ) );
			} elseif ( false !== strpos( $key, 'email' ) ) {
				update_option( $clean_key, sanitize_email( (string) $val ) );
			} elseif ( false !== strpos( $key, 'desc' ) || false !== strpos( $key, 'content' ) || false !== strpos( $key, 'note' ) ) {
				update_option( $clean_key, sanitize_textarea_field( (string) $val ) );
			} else {
				update_option( $clean_key, sanitize_text_field( (string) $val ) );
			}
		}
		$saved = true;
	}
}

$get_val = static function ( $key, $default = '' ) {
	return (string) get_option( 'vpdl_web_' . $key, $default );
};
?>

<style>
	.vpdl-web-wrap {
		max-width: 1120px;
		margin: 0 auto;
	}
	.vpdl-web-header {
		padding: 20px 24px;
		border-left: 4px solid #D71920 !important;
		margin-bottom: 18px;
		display: flex;
		justify-content: space-between;
		align-items: center;
		flex-wrap: wrap;
		gap: 12px;
	}
	.vpdl-web-tabs {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		margin-bottom: 20px;
		padding: 8px;
		background: var(--vpdl-card-bg);
		border: 1px solid var(--vpdl-border-color);
		border-radius: 10px;
	}
	.vpdl-web-tab {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 10px 18px;
		border-radius: 7px;
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
		color: var(--vpdl-text-muted);
		border: 1px solid transparent;
		transition: all 0.15s ease;
	}
	.vpdl-web-tab:hover {
		color: #D71920;
		background: rgba(215, 25, 32, 0.06);
	}
	.vpdl-web-tab.is-active {
		background: #D71920 !important;
		color: #ffffff !important;
		border-color: #D71920 !important;
	}
	.vpdl-web-card {
		padding: 26px 28px;
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-web-grid-2 {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
		gap: 16px;
		margin-bottom: 18px;
	}
	.vpdl-web-field {
		margin-bottom: 18px;
	}
	.vpdl-web-field label {
		display: block;
		font-size: 12.5px;
		font-weight: 700;
		color: var(--vpdl-text-main);
		margin-bottom: 6px;
	}
	.vpdl-web-field input[type="text"],
	.vpdl-web-field input[type="email"],
	.vpdl-web-field input[type="url"],
	.vpdl-web-field input[type="number"],
	.vpdl-web-field textarea {
		width: 100%;
		padding: 9px 12px;
	}
	.vpdl-web-btn-save {
		height: 42px;
		padding: 0 26px;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		font-size: 13.5px;
		font-weight: 700;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-web-btn-save:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-web-kicker {
		font-size: 10.5px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.6px;
		color: #5C4D8C;
		margin-bottom: 4px;
	}
	.vpdl-web-notice {
		padding: 12px 16px;
		border-radius: 8px;
		border-left: 4px solid #5482B9;
		background: rgba(84, 130, 185, 0.10);
		color: var(--vpdl-text-main);
		font-size: 13px;
		font-weight: 700;
		margin-bottom: 18px;
	}
</style>

<div class="vpdl-web-wrap" id="vpdlWebsiteModule">

	<!-- Header Banner -->
	<div class="vpdl-panel vpdl-web-header">
		<div>
			<div class="vpdl-web-kicker"><?php esc_html_e( 'WEBSITE & SUBDOMAIN CONTENT CONTROL', 'vpdl-management' ); ?></div>
			<h2 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Website Management', 'vpdl-management' ); ?>
			</h2>
			<p style="margin: 3px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Manage Projects, Services, Careers, and Calculator settings.', 'vpdl-management' ); ?>
			</p>
		</div>
		<span style="font-size: 11.5px; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: rgba(92, 77, 140, 0.12); color: #5C4D8C; border: 1px solid rgba(92, 77, 140, 0.28);">
			<?php echo esc_html( $tabs[ $active_tab ] ); ?> <?php esc_html_e( 'Section', 'vpdl-management' ); ?>
		</span>
	</div>

	<?php if ( $saved ) : ?>
		<div class="vpdl-web-notice">
			<?php
			printf(
				/* translators: %s: active tab label */
				esc_html__( '%s settings saved successfully.', 'vpdl-management' ),
				esc_html( $tabs[ $active_tab ] )
			);
			?>
		</div>
	<?php endif; ?>

	<!-- 4 Tabs Navigation -->
	<nav class="vpdl-web-tabs" aria-label="<?php esc_attr_e( 'Website Sections', 'vpdl-management' ); ?>">
		<?php foreach ( $tabs as $tab_slug => $tab_label ) : ?>
			<a
				href="<?php echo esc_url( add_query_arg( 'tab', $tab_slug, $base_url ) ); ?>"
				class="vpdl-web-tab <?php echo ( $active_tab === $tab_slug ) ? 'is-active' : ''; ?>"
			>
				<span><?php echo esc_html( $tab_label ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>

	<!-- Load Selected Sub-Page Safely -->
	<div class="vpdl-panel vpdl-web-card">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $active_tab . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<p style="margin: 0; color: var(--vpdl-text-muted);">' . esc_html__( 'Website sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $active_tab ) . '.php</code></p>';
		}
		?>
	</div>

</div>