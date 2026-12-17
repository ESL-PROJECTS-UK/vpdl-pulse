<?php
/**
 * VPDL Admin Menu, Sidebar Navigation Shell & View Router
 * File: inc/menu.php
 *
 * @package VPDLManagement
 * @version 1.3.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'vpdl_menu_svg' ) ) {
	function vpdl_menu_svg( $icon, $class = '', $size = 18 ) {
		if ( function_exists( 'vpdl_get_svg' ) ) {
			return vpdl_get_svg( $icon, $class, $size );
		}
		return '';
	}
}

if ( ! function_exists( 'vpdl_menu_logo_url' ) ) {
	function vpdl_menu_logo_url() {
		if ( function_exists( 'vpdl_get_company_logo_url' ) ) {
			$url = (string) vpdl_get_company_logo_url();
			if ( '' !== $url ) {
				return $url;
			}
		}
		$opt_url = (string) get_option( 'vpdl_logo_url', '' );
		return '' !== $opt_url ? $opt_url : 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png';
	}
}

add_action( 'admin_menu', 'vpdl_register_menu' );
function vpdl_register_menu() {
	$menu_svg = 'data:image/svg+xml;base64,' . base64_encode(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#a7aaad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-7 9 7v11a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z"/></svg>'
	);

	add_menu_page(
		__( 'VPDL System', 'vpdl-management' ),
		__( 'VPDL System', 'vpdl-management' ),
		'vpdl_access_terminal',
		'vpdl',
		'vpdl_render_application',
		$menu_svg,
		2
	);
}

/**
 * Render the main VPDL Application Layout Shell & View Router.
 *
 * @return void
 */
function vpdl_render_application() {
	if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
	}

	$plugin_dir  = defined( 'VPDL_PATH' ) ? (string) VPDL_PATH : plugin_dir_path( __DIR__ );
	$is_admin    = current_user_can( 'manage_options' );
	$can_finance = $is_admin || current_user_can( 'vpdl_view_finances' );

	$valid_views = array(
		'dashboard',
		'pipeline',
		'customers',
		'suppliers',
		'purchase-orders',
		'quotes',
		'pdm',
		'sdm',
		'pmc',
		'bsm',
		'schemes',
		'invoices',
		'receipts',
		'consultant-reports',
		'services',
		'accounts',
		'team',
		'reports',
		'website',
		'settings',
	);

	$admin_only_views   = array( 'services', 'team', 'website', 'settings' );
	$finance_only_views = array( 'accounts', 'reports' );

	$current_view = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : 'dashboard';
	if ( ! in_array( $current_view, $valid_views, true ) ) {
		$current_view = 'dashboard';
	}
	if ( ! $is_admin && in_array( $current_view, $admin_only_views, true ) ) {
		$current_view = 'dashboard';
	}
	if ( ! $can_finance && in_array( $current_view, $finance_only_views, true ) ) {
		$current_view = 'dashboard';
	}

	$base_url = admin_url( 'admin.php?page=vpdl' );
	$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

	$mail_fail_key  = 'vpdl_mail_fail_detail_' . get_current_user_id();
	$mail_fail_text = (string) get_transient( $mail_fail_key );
	if ( 'err_email_failed' === $msg_code && ! empty( $mail_fail_text ) ) {
		delete_transient( $mail_fail_key );
	}

	$flash_map = array(
		'customer_created'   => array( 'msg' => __( 'Customer profile and inquiry created successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'customer_updated'   => array( 'msg' => __( 'Customer record updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'customer_deleted'   => array( 'msg' => __( 'Customer record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'supplier_created'   => array( 'msg' => __( 'Supplier registered into the directory.', 'vpdl-management' ), 'type' => 'success' ),
		'supplier_updated'   => array( 'msg' => __( 'Supplier details updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'supplier_deleted'   => array( 'msg' => __( 'Supplier record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'po_created'         => array( 'msg' => __( 'Purchase Order generated and logged into live ledger.', 'vpdl-management' ), 'type' => 'success' ),
		'quote_created'      => array( 'msg' => __( 'Quotation generated and download link prepared.', 'vpdl-management' ), 'type' => 'success' ),
		'quote_updated'      => array( 'msg' => __( 'Quotation updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'quote_deleted'      => array( 'msg' => __( 'Quotation proposal permanently removed from registry.', 'vpdl-management' ), 'type' => 'success' ),
		'quote_email_sent'   => array( 'msg' => __( 'Quotation email dispatched with logo & PDF download link.', 'vpdl-management' ), 'type' => 'success' ),
		'err_no_email'       => array( 'msg' => __( 'Recipient email is missing or invalid. Enter a valid email address first.', 'vpdl-management' ), 'type' => 'error' ),
		'err_email_failed'   => array(
			'msg'  => ! empty( $mail_fail_text )
				? sprintf(
					/* translators: %s: mail failure detail */
					__( 'Email delivery failed: %s', 'vpdl-management' ),
					$mail_fail_text
				)
				: __( 'Email delivery failed. Check server mail/SMTP configuration and try again.', 'vpdl-management' ),
			'type' => 'error',
		),
		'tariff_added'       => array( 'msg' => __( 'Service tariff item added successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'tariff_updated'     => array( 'msg' => __( 'Tariff rate updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'tariff_deleted'     => array( 'msg' => __( 'Tariff item removed successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'invoice_created'    => array( 'msg' => __( 'Invoice generated and assigned access token.', 'vpdl-management' ), 'type' => 'success' ),
		'invoice_deleted'    => array( 'msg' => __( 'Invoice permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'bulk_deleted'       => array( 'msg' => __( 'Selected invoices permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'bulk_updated'       => array( 'msg' => __( 'Selected invoices updated.', 'vpdl-management' ), 'type' => 'success' ),
		'receipt_created'    => array( 'msg' => __( 'Invoice marked as Paid. Official Payment Receipt generated.', 'vpdl-management' ), 'type' => 'success' ),
		'status_updated'     => array( 'msg' => __( 'Status updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'entry_saved'        => array( 'msg' => __( 'Financial transaction logged successfully.', 'vpdl-management' ), 'type' => 'success' ),
		'entry_deleted'      => array( 'msg' => __( 'Financial transaction deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'case_booked'        => array( 'msg' => __( 'Service case booked and logged.', 'vpdl-management' ), 'type' => 'success' ),
		'case_updated'       => array( 'msg' => __( 'Service case updated.', 'vpdl-management' ), 'type' => 'success' ),
		'case_deleted'       => array( 'msg' => __( 'Service case deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'role_switched'      => array( 'msg' => __( 'User role updated.', 'vpdl-management' ), 'type' => 'success' ),
		'account_suspended'  => array( 'msg' => __( 'Account suspended.', 'vpdl-management' ), 'type' => 'success' ),
		'account_reinstated' => array( 'msg' => __( 'Account reinstated.', 'vpdl-management' ), 'type' => 'success' ),
		'member_created'     => array( 'msg' => __( 'Team member created.', 'vpdl-management' ), 'type' => 'success' ),
		'member_updated'     => array( 'msg' => __( 'Team member updated.', 'vpdl-management' ), 'type' => 'success' ),
		'member_deleted'     => array( 'msg' => __( 'Team member deleted.', 'vpdl-management' ), 'type' => 'success' ),
		'settings_saved'     => array( 'msg' => __( 'VPDL Configuration Updated.', 'vpdl-management' ), 'type' => 'success' ),
		'err_forbidden'      => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
		'err_missing_data'   => array( 'msg' => __( 'Required fields missing. Please review and try again.', 'vpdl-management' ), 'type' => 'error' ),
		'err_self_demote'    => array( 'msg' => __( 'You cannot demote your own administrator account.', 'vpdl-management' ), 'type' => 'error' ),
		'err_wp_error'       => array( 'msg' => __( 'Could not create user account. Check username or email.', 'vpdl-management' ), 'type' => 'error' ),
		'tariff_exists'      => array( 'msg' => __( 'A tariff entry with this category, code, and description already exists.', 'vpdl-management' ), 'type' => 'error' ),
	);

	$views_with_local_alerts = array( 'accounts', 'bsm', 'customers', 'invoices', 'pdm', 'pmc', 'sdm', 'services', 'schemes', 'suppliers', 'team' );
	$show_global_flash       = isset( $flash_map[ $msg_code ] ) && ! in_array( $current_view, $views_with_local_alerts, true );

	$b_name       = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
	$logo_url     = vpdl_menu_logo_url();
	$current_user = wp_get_current_user();
	$user_initial = function_exists( 'mb_substr' )
		? strtoupper( (string) mb_substr( (string) $current_user->display_name, 0, 1 ) )
		: strtoupper( substr( (string) $current_user->display_name, 0, 1 ) );
	?>
	<div class="vpdl-shell vpdl-terminal-shell" id="vpdlAppShell" data-theme="light">
		<style>
			:root, [data-theme="light"] {
				--vpdl-brand-red: #D71920;
				--vpdl-brand-red-hover: #B01218;
				--vpdl-brand-purple: #5C4D8C;
				--vpdl-brand-blue: #5482B9;
				--vpdl-brand-black: #0B0B0D;
				--vpdl-sidebar-bg: #ffffff;
				--vpdl-sidebar-border: #e2e8f0;
				--vpdl-sidebar-brand-text: #0B0B0D;
				--vpdl-sidebar-text: #475569;
				--vpdl-sidebar-text-hover: #D71920;
				--vpdl-sidebar-text-muted: #94a3b8;
				--vpdl-sidebar-hover-bg: #fef2f2;
				--vpdl-sidebar-active-bg: #fef2f2;
				--vpdl-sidebar-active-text: #D71920;
				--vpdl-sidebar-user-card: #f8fafc;
				--vpdl-sidebar-user-name: #0B0B0D;
				--vpdl-theme-btn-bg: #f1f5f9;
				--vpdl-theme-btn-active: #ffffff;
				--vpdl-theme-btn-shadow: 0 1px 3px rgba(0,0,0,0.1);
				--vpdl-canvas-bg: #f8fafc;
				--vpdl-topbar-bg: #ffffff;
				--vpdl-card-bg: #ffffff;
				--vpdl-border-color: #e2e8f0;
				--vpdl-text-main: #0B0B0D;
				--vpdl-text-muted: #64748b;
				--vpdl-accent: #D71920;
				--vpdl-accent-hover: #B01218;
				--vpdl-input-bg: #ffffff;
				--vpdl-input-border: #cbd5e1;
				--vpdl-shadow-sm: 0 1px 3px 0 rgba(11, 11, 13, 0.05);
			}

			[data-theme="dark"] {
				--vpdl-brand-red: #D71920;
				--vpdl-brand-red-hover: #B01218;
				--vpdl-brand-purple: #5C4D8C;
				--vpdl-brand-blue: #5482B9;
				--vpdl-brand-black: #0B0B0D;
				--vpdl-sidebar-bg: #0b0e14;
				--vpdl-sidebar-border: #1e2433;
				--vpdl-sidebar-brand-text: #f9fafb;
				--vpdl-sidebar-text: #9ca3af;
				--vpdl-sidebar-text-hover: #f87171;
				--vpdl-sidebar-text-muted: #6b7280;
				--vpdl-sidebar-hover-bg: rgba(215, 25, 32, 0.12);
				--vpdl-sidebar-active-bg: rgba(215, 25, 32, 0.18);
				--vpdl-sidebar-active-text: #ffffff;
				--vpdl-sidebar-user-card: rgba(255, 255, 255, 0.03);
				--vpdl-sidebar-user-name: #f9fafb;
				--vpdl-theme-btn-bg: rgba(0, 0, 0, 0.35);
				--vpdl-theme-btn-active: #1a2030;
				--vpdl-theme-btn-shadow: 0 1px 2px rgba(0,0,0,0.35);
				--vpdl-canvas-bg: #07090e;
				--vpdl-topbar-bg: #0b0e14;
				--vpdl-card-bg: #111622;
				--vpdl-border-color: #1e2433;
				--vpdl-text-main: #f9fafb;
				--vpdl-text-muted: #9ca3af;
				--vpdl-accent: #D71920;
				--vpdl-accent-hover: #B01218;
				--vpdl-input-bg: #161c2a;
				--vpdl-input-border: #2d3548;
				--vpdl-shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.25);
			}

			html.wp-toolbar, body.toplevel_page_vpdl {
				padding: 0 !important;
				margin: 0 !important;
				overflow-x: hidden !important;
				overflow-y: hidden !important;
				height: 100% !important;
			}
			.toplevel_page_vpdl #adminmenumain,
			.toplevel_page_vpdl #wpadminbar,
			.toplevel_page_vpdl #wpfooter {
				display: none !important;
			}
			.toplevel_page_vpdl #wpcontent,
			.toplevel_page_vpdl #wpbody,
			.toplevel_page_vpdl #wpbody-content {
				margin: 0 !important;
				padding: 0 !important;
				width: 100% !important;
				max-width: 100% !important;
				overflow-x: hidden !important;
				overflow-y: hidden !important;
				height: 100% !important;
			}

			.vpdl-shell {
				display: flex !important;
				width: 100% !important;
				max-width: 100% !important;
				height: 100vh !important;
				max-height: 100vh !important;
				overflow: hidden !important;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
				background: var(--vpdl-canvas-bg);
				color: var(--vpdl-text-main);
				box-sizing: border-box;
				position: relative;
			}

			.vpdl-nav-scroll-wrap {
				scrollbar-width: thin;
				scrollbar-color: rgba(148, 163, 184, 0.25) transparent;
			}
			.vpdl-nav-scroll-wrap::-webkit-scrollbar { width: 4px; }
			.vpdl-nav-scroll-wrap::-webkit-scrollbar-thumb {
				background: rgba(148, 163, 184, 0.25);
				border-radius: 4px;
			}

			.vpdl-brand-logo-box {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 10px;
				padding: 8px 12px;
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.vpdl-brand-logo-box img {
				max-height: 44px;
				width: auto;
				max-width: 100%;
				object-fit: contain;
				display: block;
			}

			.vpdl-nav-item a {
				display: flex;
				align-items: center;
				gap: 12px;
				padding: 10px 14px;
				color: var(--vpdl-sidebar-text);
				text-decoration: none;
				border-radius: 8px;
				font-size: 13.5px;
				font-weight: 500;
				border-left: 3px solid transparent;
				transition: all 0.15s ease;
			}

			.vpdl-nav-item a:hover {
				color: var(--vpdl-sidebar-text-hover);
				background: var(--vpdl-sidebar-hover-bg);
			}
			.vpdl-nav-item.vpdl-active a {
				background: var(--vpdl-sidebar-active-bg) !important;
				color: var(--vpdl-sidebar-active-text) !important;
				border-left-color: #D71920 !important;
				font-weight: 700;
			}

			.vpdl-theme-btn {
				background: transparent;
				border: none;
				cursor: pointer;
				color: var(--vpdl-sidebar-text-muted);
				display: flex;
				align-items: center;
				justify-content: center;
				gap: 6px;
				padding: 6px 12px;
				border-radius: 6px;
				font-size: 12px;
				font-weight: 600;
				transition: all 0.15s ease;
				flex: 1;
			}
			.vpdl-theme-btn.vpdl-theme-active {
				background: var(--vpdl-theme-btn-active) !important;
				color: #D71920 !important;
				box-shadow: var(--vpdl-theme-btn-shadow);
			}

			.vpdl-panel {
				background: var(--vpdl-card-bg);
				border: 1px solid var(--vpdl-border-color);
				border-radius: 12px;
				color: var(--vpdl-text-main);
				box-shadow: var(--vpdl-shadow-sm);
				box-sizing: border-box;
			}

			.vpdl-shell input, .vpdl-shell select, .vpdl-shell textarea {
				background: var(--vpdl-input-bg) !important;
				border: 1px solid var(--vpdl-input-border) !important;
				color: var(--vpdl-text-main) !important;
				border-radius: 8px !important;
				font-size: 13.5px !important;
				box-sizing: border-box;
			}

			.vpdl-shell input:focus, .vpdl-shell select:focus, .vpdl-shell textarea:focus {
				outline: none !important;
				border-color: #D71920 !important;
				box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.14) !important;
			}

			.vpdl-main-scroll {
				flex: 1;
				overflow-y: auto;
				overflow-x: hidden;
				padding: 32px;
				box-sizing: border-box;
			}

			@media print {
				html.wp-toolbar, body.toplevel_page_vpdl, .toplevel_page_vpdl #wpcontent, .toplevel_page_vpdl #wpbody, .toplevel_page_vpdl #wpbody-content, .vpdl-shell, .vpdl-canvas, .vpdl-main-scroll {
					display: block !important;
					height: auto !important;
					max-height: none !important;
					overflow: visible !important;
					position: static !important;
					background: #ffffff !important;
					color: #0B0B0D !important;
				}
				.vpdl-aside, .vpdl-canvas > header, .vpdl-no-print {
					display: none !important;
				}
				.vpdl-main-scroll {
					padding: 0 !important;
				}
				.vpdl-panel {
					box-shadow: none !important;
					border: 1px solid #cbd5e1 !important;
					break-inside: avoid;
				}
			}
		</style>

		<aside class="vpdl-aside" id="vpdlSidebarAside" style="width: 270px; min-width: 270px; height: 100vh; max-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; box-sizing: border-box; padding: 20px 14px; background: var(--vpdl-sidebar-bg); border-right: 1px solid var(--vpdl-sidebar-border); color: var(--vpdl-sidebar-text); z-index: 20; transition: background 0.15s ease, border-color 0.15s ease;">
			<div class="vpdl-nav-scroll-wrap" style="flex: 1 1 auto; overflow-y: auto; overflow-x: hidden; min-height: 0; padding-right: 4px; margin-bottom: 12px;">
				<div class="vpdl-brand" id="vpdlSidebarBrand" style="display: flex; flex-direction: column; gap: 10px; padding: 4px 6px 16px 6px; border-bottom: 1px solid var(--vpdl-sidebar-border); margin-bottom: 16px;">
					<a href="<?php echo esc_url( add_query_arg( 'view', 'dashboard', $base_url ) ); ?>" class="vpdl-brand-logo-box" style="text-decoration: none;">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $b_name ); ?>">
					</a>
					<div style="display: flex; align-items: center; justify-content: space-between; padding: 0 2px;">
						<span style="font-size: 10.5px; font-weight: 800; color: var(--vpdl-sidebar-brand-text); letter-spacing: 0.4px;">VPDL CRM OS</span>
						<span style="font-size: 10px; color: #5C4D8C; background: rgba(92, 77, 140, 0.12); padding: 2px 8px; border-radius: 999px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px;">
							<?php echo $is_admin ? esc_html__( 'Director Portal', 'vpdl-management' ) : esc_html__( 'Specialist Terminal', 'vpdl-management' ); ?>
						</span>
					</div>
				</div>

				<div class="vpdl-nav-group-title" style="font-size: 11px; font-weight: 700; color: var(--vpdl-sidebar-text-muted); text-transform: uppercase; letter-spacing: 0.6px; margin: 12px 10px 6px;"><?php esc_html_e( 'Core Suite', 'vpdl-management' ); ?></div>
				<ul class="vpdl-nav" style="list-style: none; margin: 0; padding: 0;">
					<li class="vpdl-nav-item <?php echo ( 'dashboard' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'dashboard', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'dashboard', '', 19 ); ?>
							<span><?php esc_html_e( 'Dashboard', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'pipeline' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'pipeline', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'pipeline', '', 19 ); ?>
							<span><?php esc_html_e( 'Work Pipeline', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'customers' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'customers', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'customers', '', 19 ); ?>
							<span><?php esc_html_e( 'Clients & Leads', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'suppliers' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'suppliers', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'supplier', '', 19 ); ?>
							<span><?php esc_html_e( 'Suppliers Directory', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'purchase-orders' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'purchase-orders', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'purchase_order', '', 19 ); ?>
							<span><?php esc_html_e( 'Purchase Orders', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'quotes' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'quotes', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'planning', '', 19 ); ?>
							<span><?php esc_html_e( 'Quotations & Proposals', 'vpdl-management' ); ?></span>
						</a>
					</li>
				</ul>

				<div class="vpdl-nav-group-title" style="font-size: 11px; font-weight: 700; color: var(--vpdl-sidebar-text-muted); text-transform: uppercase; letter-spacing: 0.6px; margin: 18px 10px 6px;"><?php esc_html_e( 'Services Portfolio', 'vpdl-management' ); ?></div>
				<ul class="vpdl-nav" style="list-style: none; margin: 0; padding: 0;">
					<li class="vpdl-nav-item <?php echo ( 'pdm' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'pdm', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'planning', '', 19 ); ?>
							<span><?php esc_html_e( 'Planning Design (PDM)', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'sdm' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'sdm', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'structural', '', 19 ); ?>
							<span><?php esc_html_e( 'Structural Design (SDM)', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'pmc' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'pmc', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'consulting', '', 19 ); ?>
							<span><?php esc_html_e( 'Project Mgmt (PMC)', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'bsm' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'bsm', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'survey', '', 19 ); ?>
							<span><?php esc_html_e( 'Building Survey (BSM)', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'schemes' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'schemes', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'schemes', '', 19 ); ?>
							<span><?php esc_html_e( 'Construction Schemes', 'vpdl-management' ); ?></span>
						</a>
					</li>
				</ul>

				<div class="vpdl-nav-group-title" style="font-size: 11px; font-weight: 700; color: var(--vpdl-sidebar-text-muted); text-transform: uppercase; letter-spacing: 0.6px; margin: 18px 10px 6px;"><?php esc_html_e( 'Finance & Reports', 'vpdl-management' ); ?></div>
				<ul class="vpdl-nav" style="list-style: none; margin: 0; padding: 0;">
					<li class="vpdl-nav-item <?php echo ( 'invoices' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'invoices', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'invoice', '', 19 ); ?>
							<span><?php esc_html_e( 'Invoices & Billing', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'receipts' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'receipts', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'receipt', '', 19 ); ?>
							<span><?php esc_html_e( 'Paid Receipts', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<li class="vpdl-nav-item <?php echo ( 'consultant-reports' === $current_view ) ? 'vpdl-active' : ''; ?>">
						<a href="<?php echo esc_url( add_query_arg( 'view', 'consultant-reports', $base_url ) ); ?>">
							<?php echo vpdl_menu_svg( 'reports', '', 19 ); ?>
							<span><?php esc_html_e( 'Consultant Reports', 'vpdl-management' ); ?></span>
						</a>
					</li>
					<?php if ( $is_admin ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'services' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'services', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'settings', '', 19 ); ?>
								<span><?php esc_html_e( 'Service Rates & Fees', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $can_finance ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'accounts' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'accounts', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'accounts', '', 19 ); ?>
								<span><?php esc_html_e( 'Accounts & VAT', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $is_admin ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'team' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'team', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'team', '', 19 ); ?>
								<span><?php esc_html_e( 'Team & Agents', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $can_finance ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'reports' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'reports', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'reports', '', 19 ); ?>
								<span><?php esc_html_e( 'Audit Reports', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $is_admin ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'website' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'website', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'globe', '', 19 ); ?>
								<span><?php esc_html_e( 'Website', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $is_admin ) : ?>
						<li class="vpdl-nav-item <?php echo ( 'settings' === $current_view ) ? 'vpdl-active' : ''; ?>">
							<a href="<?php echo esc_url( add_query_arg( 'view', 'settings', $base_url ) ); ?>">
								<?php echo vpdl_menu_svg( 'settings', '', 19 ); ?>
								<span><?php esc_html_e( 'Settings', 'vpdl-management' ); ?></span>
							</a>
						</li>
					<?php endif; ?>
				</ul>
			</div>

			<div style="flex-shrink: 0; border-top: 1px solid var(--vpdl-sidebar-border); padding-top: 14px;">
				<div style="display: flex; align-items: center; justify-content: space-between; background: var(--vpdl-theme-btn-bg); border: 1px solid var(--vpdl-sidebar-border); border-radius: 8px; padding: 4px; margin-bottom: 12px;">
					<button type="button" id="vpdlThemeLightBtn" class="vpdl-theme-btn" onclick="vpdlSetTheme('light')">
						<?php echo vpdl_menu_svg( 'sun', '', 15 ); ?>
						<span><?php esc_html_e( 'Light', 'vpdl-management' ); ?></span>
					</button>
					<button type="button" id="vpdlThemeDarkBtn" class="vpdl-theme-btn" onclick="vpdlSetTheme('dark')">
						<?php echo vpdl_menu_svg( 'moon', '', 15 ); ?>
						<span><?php esc_html_e( 'Dark', 'vpdl-management' ); ?></span>
					</button>
				</div>

				<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 10px; border-radius: 8px; background: var(--vpdl-sidebar-user-card); border: 1px solid var(--vpdl-sidebar-border);">
					<div style="display: flex; align-items: center; gap: 10px; overflow: hidden;">
						<div style="width: 32px; height: 32px; border-radius: 6px; background: #D71920; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #ffffff;">
							<?php echo esc_html( $user_initial ); ?>
						</div>
						<div style="overflow: hidden;">
							<div style="font-size: 12.5px; font-weight: 700; color: var(--vpdl-sidebar-user-name); white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
								<?php echo esc_html( (string) $current_user->display_name ); ?>
							</div>
							<div style="font-size: 10.5px; color: var(--vpdl-sidebar-text-muted);">
								<?php echo $is_admin ? esc_html__( 'Executive Director', 'vpdl-management' ) : esc_html__( 'Staff Specialist', 'vpdl-management' ); ?>
							</div>
						</div>
					</div>
					<a href="<?php echo esc_url( wp_logout_url( admin_url( 'index.php' ) ) ); ?>" title="<?php esc_attr_e( 'Logout', 'vpdl-management' ); ?>" style="color: #D71920; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 6px; text-decoration: none;">
						<?php echo vpdl_menu_svg( 'logout', '', 16 ); ?>
					</a>
				</div>
			</div>
		</aside>

		<main class="vpdl-canvas" id="vpdlMainCanvas" style="flex: 1; min-width: 0; height: 100vh; display: flex; flex-direction: column; overflow: hidden; background: var(--vpdl-canvas-bg); color: var(--vpdl-text-main); box-sizing: border-box; transition: background 0.15s ease;">
			<header style="height: 64px; min-height: 64px; background: var(--vpdl-topbar-bg); border-bottom: 1px solid var(--vpdl-border-color); border-top: 3px solid #D71920; display: flex; align-items: center; justify-content: space-between; padding: 0 32px; box-sizing: border-box; z-index: 10; transition: background 0.15s ease, border-color 0.15s ease;">
				<div style="display: flex; align-items: center; gap: 12px;">
					<h1 style="margin: 0; font-size: 17px; font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( $b_name ); ?></h1>
					<span style="display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: #5C4D8C;"></span>
					<span style="font-size: 13px; color: #5482B9; font-weight: 600;">
						<?php echo esc_html( ucwords( str_replace( '-', ' ', $current_view ) ) ); ?>
					</span>
				</div>
				<div style="display: flex; align-items: center; gap: 14px;">
					<div style="font-size: 12.5px; font-weight: 600; color: var(--vpdl-text-muted); display: flex; align-items: center; gap: 6px;">
						<span style="width: 7px; height: 7px; border-radius: 50%; background: #D71920;"></span>
						<?php echo esc_html( current_time( 'D, M j, Y' ) ); ?>
					</div>
				</div>
			</header>

			<div class="vpdl-main-scroll">
				<?php
				if ( $show_global_flash ) :
					$is_error = 'error' === $flash_map[ $msg_code ]['type'];
					?>
					<div class="vpdl-no-print" style="<?php echo $is_error ? 'background: #fef2f2; border: 1px solid #D71920; color: #D71920;' : 'background: rgba(84, 130, 185, 0.10); border: 1px solid #5482B9; color: #0B0B0D;'; ?> padding: 12px 18px; border-radius: 8px; margin-bottom: 24px; font-weight: 600; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
						<?php echo vpdl_menu_svg( $is_error ? 'settings' : 'check', '', 16 ); ?>
						<span><?php echo esc_html( $flash_map[ $msg_code ]['msg'] ); ?></span>
					</div>
				<?php endif; ?>

				<?php
				$subfolder_path = trailingslashit( $plugin_dir ) . 'views/' . $current_view . '/' . $current_view . '.php';
				$flat_path      = trailingslashit( $plugin_dir ) . 'views/' . $current_view . '.php';

				$view_path = '';
				if ( file_exists( $subfolder_path ) ) {
					$view_path = $subfolder_path;
				} elseif ( file_exists( $flat_path ) ) {
					$view_path = $flat_path;
				}

				if ( ! empty( $view_path ) ) {
					include $view_path;
				} else {
					echo '<div class="vpdl-panel" style="padding: 48px 24px; text-align: center; border-top: 4px solid #D71920;">';
					echo '<h3 style="margin-top:0; font-size:18px; font-weight:700;">' . esc_html( ucwords( str_replace( '-', ' ', $current_view ) ) ) . ' ' . esc_html__( 'Module', 'vpdl-management' ) . '</h3>';
					echo '<p style="color: var(--vpdl-text-muted); font-size:13.5px;">' . esc_html__( 'Configured view partial not found:', 'vpdl-management' ) . ' <code>views/' . esc_html( $current_view ) . '.php</code></p>';
					echo '</div>';
				}
				?>
			</div>
		</main>
	</div>

	<script>
		function vpdlSetTheme(theme) {
			var shell = document.getElementById('vpdlAppShell');
			var btnLight = document.getElementById('vpdlThemeLightBtn');
			var btnDark = document.getElementById('vpdlThemeDarkBtn');
			if (!shell) return;

			if (theme === 'dark') {
				shell.setAttribute('data-theme', 'dark');
				document.documentElement.setAttribute('data-theme', 'dark');
				try { localStorage.setItem('vpdl_theme_pref', 'dark'); } catch(e){}
				if (btnDark && btnLight) {
					btnDark.classList.add('vpdl-theme-active');
					btnLight.classList.remove('vpdl-theme-active');
				}
			} else {
				shell.setAttribute('data-theme', 'light');
				document.documentElement.setAttribute('data-theme', 'light');
				try { localStorage.setItem('vpdl_theme_pref', 'light'); } catch(e){}
				if (btnDark && btnLight) {
					btnLight.classList.add('vpdl-theme-active');
					btnDark.classList.remove('vpdl-theme-active');
				}
			}
		}

		(function() {
			var saved = null;
			try { saved = localStorage.getItem('vpdl_theme_pref'); } catch(e){}
			var initialTheme = (saved === 'dark') ? 'dark' : 'light';
			vpdlSetTheme(initialTheme);
			document.addEventListener('DOMContentLoaded', function() {
				vpdlSetTheme(initialTheme);
			});
		})();
	</script>
	<?php
}