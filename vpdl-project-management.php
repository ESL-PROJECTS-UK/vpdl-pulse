<?php
/**
 * Plugin Name:       VPDL Project Management & CRM Operating System
 * Plugin URI:        https://devnahian.com/vpdl-management
 * Description:       Enterprise Civil, Structural & Architectural CRM, Supplier PO Flow, Automated Payment Receipts, Consultant Reporting & Quotation Engine with Cross-Subdomain API & Brand Identity.
 * Version:           1.3.1
 * Author:            Abdullah Nahian
 * Author URI:        https://vpdl.co.uk
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vpdl-management
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * @package VPDLManagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VPDL_VERSION', '1.3.1' );
define( 'VPDL_FILE', __FILE__ );
define( 'VPDL_PATH', plugin_dir_path( __FILE__ ) );
define( 'VPDL_URL', plugin_dir_url( __FILE__ ) );
define( 'VPDL_DEFAULT_LOGO', 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png' );

/**
 * 1. Modular Subsystem Includes
 */
require_once VPDL_PATH . 'inc/database.php';
require_once VPDL_PATH . 'inc/email-pdf.php';
require_once VPDL_PATH . 'inc/menu.php';
require_once VPDL_PATH . 'inc/rest-api.php';

/**
 * 2. Activation Hooks & Network Provisioning
 */
register_activation_hook( VPDL_FILE, 'vpdl_network_activate' );
add_action( 'wp_initialize_site', 'vpdl_on_initialize_site', 10, 2 );

/**
 * Configure Roles & Capabilities during activation or role sync.
 *
 * @return void
 */
function vpdl_setup_roles_and_caps() {
	$admin_role = get_role( 'administrator' );
	$caps       = array(
		'vpdl_access_terminal',
		'vpdl_manage_customers',
		'vpdl_manage_suppliers',
		'vpdl_create_quotes',
		'vpdl_manage_po',
		'vpdl_manage_invoices',
		'vpdl_view_receipts',
		'vpdl_view_consultant_reports',
		'vpdl_view_finances',
		'vpdl_manage_team',
		'vpdl_manage_settings',
	);

	if ( $admin_role ) {
		foreach ( $caps as $cap ) {
			$admin_role->add_cap( $cap );
		}
	}

	$manager_caps = array(
		'read'                         => true,
		'vpdl_access_terminal'         => true,
		'vpdl_manage_customers'        => true,
		'vpdl_manage_suppliers'        => true,
		'vpdl_create_quotes'           => true,
		'vpdl_manage_po'               => true,
		'vpdl_manage_invoices'         => true,
		'vpdl_view_receipts'           => true,
		'vpdl_view_consultant_reports' => true,
		'vpdl_view_finances'           => true,
	);

	$manager_role = get_role( 'vpdl_manager' );
	if ( ! $manager_role ) {
		add_role( 'vpdl_manager', 'VPDL Operations Manager', $manager_caps );
	} else {
		foreach ( $manager_caps as $cap => $grant ) {
			$manager_role->add_cap( $cap, $grant );
		}
	}

	$sales_caps = array(
		'read'                         => true,
		'vpdl_access_terminal'         => true,
		'vpdl_manage_customers'        => true,
		'vpdl_manage_suppliers'        => true,
		'vpdl_create_quotes'           => true,
		'vpdl_manage_po'               => true,
		'vpdl_view_receipts'           => true,
		'vpdl_view_consultant_reports' => true,
	);

	$sales_role = get_role( 'vpdl_salesman' );
	if ( ! $sales_role ) {
		add_role( 'vpdl_salesman', 'VPDL Staff Specialist', $sales_caps );
	} else {
		foreach ( $sales_caps as $cap => $grant ) {
			$sales_role->add_cap( $cap, $grant );
		}
	}
}

/**
 * Helper: Synchronize user capabilities when role changes in Team Hub.
 *
 * @param int    $u_id      User ID.
 * @param string $role_slug Target role slug.
 * @return void
 */
function vpdl_sync_user_caps( $u_id, $role_slug ) {
	$u = new WP_User( absint( $u_id ) );
	if ( ! $u->exists() ) {
		return;
	}

	vpdl_setup_roles_and_caps();

	$u->set_role( $role_slug );
	$u->add_cap( 'read' );
	$u->add_cap( 'vpdl_access_terminal' );
	$u->add_cap( 'vpdl_manage_customers' );
	$u->add_cap( 'vpdl_manage_suppliers' );
	$u->add_cap( 'vpdl_create_quotes' );
	$u->add_cap( 'vpdl_manage_po' );
	$u->add_cap( 'vpdl_view_receipts' );
	$u->add_cap( 'vpdl_view_consultant_reports' );

	if ( in_array( $role_slug, array( 'administrator', 'vpdl_manager' ), true ) ) {
		$u->add_cap( 'vpdl_manage_invoices' );
		$u->add_cap( 'vpdl_view_finances' );
	} else {
		$u->remove_cap( 'vpdl_manage_invoices' );
		$u->remove_cap( 'vpdl_view_finances' );
	}

	if ( 'administrator' === $role_slug ) {
		$u->add_cap( 'vpdl_manage_team' );
		$u->add_cap( 'vpdl_manage_settings' );
	} else {
		$u->remove_cap( 'vpdl_manage_team' );
		$u->remove_cap( 'vpdl_manage_settings' );
	}
}

/**
 * 3. Textdomain Loading (WP 6.7+ Safe Hook: init)
 */
add_action( 'init', 'vpdl_load_textdomain' );
function vpdl_load_textdomain() {
	load_plugin_textdomain( 'vpdl-management', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

/**
 * 3B. Cross-Subdomain Bridge Helpers (Theme Subdomain <-> Plugin Subdomain)
 */
function vpdl_get_allowed_theme_origin() {
	$origin = (string) get_option( 'vpdl_theme_origin_url', '' );
	return '' !== trim( $origin ) ? untrailingslashit( esc_url_raw( $origin ) ) : '';
}

function vpdl_get_api_secret_key() {
	$key = (string) get_option( 'vpdl_api_secret_key', '' );
	if ( '' === trim( $key ) ) {
		$key = wp_generate_password( 40, false, false );
		update_option( 'vpdl_api_secret_key', $key );
	}
	return $key;
}

/**
 * Verify incoming cross-subdomain API request using X-VPDL-API-Key header.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return bool|WP_Error
 */
function vpdl_verify_cross_subdomain_request( $request ) {
	$expected_key = vpdl_get_api_secret_key();
	$provided_key = '';

	if ( is_object( $request ) && method_exists( $request, 'get_header' ) ) {
		$provided_key = (string) $request->get_header( 'x-vpdl-api-key' );
	} elseif ( isset( $_SERVER['HTTP_X_VPDL_API_KEY'] ) ) {
		$provided_key = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_VPDL_API_KEY'] ) );
	}

	if ( '' === $provided_key || ! hash_equals( $expected_key, $provided_key ) ) {
		return new WP_Error(
			'vpdl_unauthorized_bridge',
			__( 'Invalid or missing cross-subdomain API key.', 'vpdl-management' ),
			array( 'status' => 401 )
		);
	}

	return true;
}

/**
 * Configure CORS headers for VPDL REST endpoints when accessed from the Theme subdomain.
 */
add_action( 'rest_api_init', 'vpdl_register_cross_subdomain_cors', 15 );
function vpdl_register_cross_subdomain_cors() {
	$allowed_origin = vpdl_get_allowed_theme_origin();
	if ( '' === $allowed_origin ) {
		return;
	}

	remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );
	add_filter(
		'rest_pre_serve_request',
		function ( $value ) use ( $allowed_origin ) {
			$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			if ( false !== strpos( $request_uri, '/vpdl/' ) ) {
				header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $allowed_origin ) );
				header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS' );
				header( 'Access-Control-Allow-Headers: Content-Type, Authorization, X-VPDL-API-Key' );
				header( 'Access-Control-Allow-Credentials: true' );
			}
			return $value;
		}
	);
}

/**
 * Helper: Official VPDL Brand Color Palette matched to VPDL Logo.
 *
 * @return array<string, string>
 */
function vpdl_get_brand_colors() {
	return array(
		'red'        => '#D71920',
		'red_dark'   => '#B01218',
		'purple'     => '#5C4D8C',
		'blue'       => '#5482B9',
		'black'      => '#0B0B0D',
		'surface'    => '#F8FAFC',
		'border'     => '#E2E8F0',
	);
}

if ( ! function_exists( 'vpdl_get_company_logo_url' ) ) {
	/**
	 * Helper: Resolve active corporate logo URL (Custom Option -> Bundled assets/img/logo.png -> Fallback).
	 *
	 * @return string
	 */
	function vpdl_get_company_logo_url() {
		$logo_url = (string) get_option( 'vpdl_logo_url', '' );
		if ( '' !== trim( $logo_url ) ) {
			return esc_url_raw( $logo_url );
		}

		if ( file_exists( VPDL_PATH . 'assets/img/logo.png' ) ) {
			return esc_url_raw( VPDL_URL . 'assets/img/logo.png' );
		}

		return esc_url_raw( VPDL_DEFAULT_LOGO );
	}
}

/**
 * Helper: Recursively sanitize line item structures from POST arrays and recalculate exact totals.
 *
 * @param array $items Raw submitted items.
 * @return array
 */
function vpdl_sanitize_items_payload( $items ) {
	if ( ! is_array( $items ) ) {
		return array();
	}
	$sanitized = array();
	foreach ( $items as $key => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$desc            = isset( $item['description'] ) ? sanitize_text_field( wp_unslash( $item['description'] ) ) : ( isset( $item['desc'] ) ? sanitize_text_field( wp_unslash( $item['desc'] ) ) : '' );
		$category        = isset( $item['category'] ) ? sanitize_text_field( wp_unslash( $item['category'] ) ) : '';
		$quantity        = isset( $item['quantity'] ) ? max( 0, floatval( $item['quantity'] ) ) : ( isset( $item['qty'] ) ? max( 0, floatval( $item['qty'] ) ) : 1 );
		$unit_price      = isset( $item['unit_price'] ) ? max( 0, floatval( $item['unit_price'] ) ) : ( isset( $item['price'] ) ? max( 0, floatval( $item['price'] ) ) : 0.00 );
		$submitted_total = isset( $item['total'] ) ? max( 0, floatval( $item['total'] ) ) : 0.00;

		$calculated_total = round( $quantity * $unit_price, 2 );
		$final_total      = ( $calculated_total > 0 || $unit_price > 0 ) ? $calculated_total : round( $submitted_total, 2 );

		if ( '' === $desc && $final_total <= 0 ) {
			continue;
		}

		$sanitized[ sanitize_key( (string) $key ) ] = array(
			'description' => $desc,
			'category'    => $category,
			'quantity'    => $quantity,
			'unit_price'  => round( $unit_price, 2 ),
			'total'       => $final_total,
		);
	}
	return $sanitized;
}

/**
 * Helper: Calculate verified subtotal from sanitized items array.
 *
 * @param array $clean_items Sanitized items array.
 * @param float $fallback    Fallback submitted subtotal if items array is empty.
 * @return float
 */
function vpdl_calculate_verified_subtotal( $clean_items, $fallback = 0.00 ) {
	if ( ! empty( $clean_items ) && is_array( $clean_items ) ) {
		$sum = 0.00;
		foreach ( $clean_items as $item ) {
			$sum += isset( $item['total'] ) ? (float) $item['total'] : 0.00;
		}
		if ( $sum > 0 ) {
			return round( $sum, 2 );
		}
	}
	return round( max( 0, (float) $fallback ), 2 );
}

/**
 * Helper: Validate YYYY-MM-DD date string safely.
 *
 * @param string $date_str Raw date string.
 * @param string $default  Fallback date string.
 * @return string
 */
function vpdl_validate_date_ymd( $date_str, $default = '' ) {
	$date_str = sanitize_text_field( (string) $date_str );
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_str ) ) {
		$parts = explode( '-', $date_str );
		if ( checkdate( (int) $parts[1], (int) $parts[2], (int) $parts[0] ) ) {
			return $date_str;
		}
	}
	return $default;
}

/**
 * Helper: Generate Payment Receipt & Ledger Income Entry for a Paid Invoice.
 *
 * @param int    $invoice_id Invoice ID.
 * @param string $method     Payment method label.
 * @param string $ref_prefix Reference prefix.
 * @return bool
 */
function vpdl_generate_receipt_for_invoice( $invoice_id, $method = 'Bank Transfer', $ref_prefix = 'Invoice ' ) {
	global $wpdb;
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_receipts = $wpdb->prefix . 'vpdl_receipts';
	$t_accounts = $wpdb->prefix . 'vpdl_accounts';

	$invoice_id = absint( $invoice_id );
	if ( $invoice_id <= 0 ) {
		return false;
	}

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$inv = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_inv} WHERE id = %d", $invoice_id ) );
	if ( ! $inv ) {
		return false;
	}

	$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_receipts} WHERE invoice_id = %d", $invoice_id ) );
	if ( $exists ) {
		return false;
	}

	$rec_num   = 'VPDL-REC-' . strtoupper( current_time( 'Ym' ) ) . '-' . wp_rand( 1000, 9999 );
	$rec_token = wp_generate_password( 32, false, false );

	$wpdb->insert(
		$t_receipts,
		array(
			'receipt_number'    => $rec_num,
			'invoice_id'        => $invoice_id,
			'customer_id'       => absint( $inv->customer_id ),
			'amount_paid'       => (float) $inv->grand_total,
			'payment_method'    => sanitize_text_field( $method ),
			'payment_reference' => sanitize_text_field( $ref_prefix . $inv->invoice_number ),
			'paid_date'         => current_time( 'Y-m-d' ),
			'access_token'      => $rec_token,
		),
		array( '%s', '%d', '%d', '%f', '%s', '%s', '%s', '%s' )
	);

	$ledger_exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_accounts} WHERE type = 'Income' AND reference_id = %s", $inv->invoice_number ) );
	if ( ! $ledger_exists ) {
		$wpdb->insert(
			$t_accounts,
			array(
				'title'         => 'Settlement for Invoice ' . $inv->invoice_number,
				'type'          => 'Income',
				'amount'        => (float) $inv->subtotal,
				'vat_collected' => (float) $inv->vat_amount,
				'reference_id'  => $inv->invoice_number,
				'entry_date'    => current_time( 'Y-m-d' ),
			),
			array( '%s', '%s', '%f', '%f', '%s', '%s' )
		);
	}
	// phpcs:enable

	return true;
}

/**
 * Helper: Revoke Receipt & Ledger Income Entry when an Invoice is reverted to Unpaid/Cancelled.
 *
 * @param int $invoice_id Invoice ID.
 * @return void
 */
function vpdl_revoke_receipt_for_invoice( $invoice_id ) {
	global $wpdb;
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_receipts = $wpdb->prefix . 'vpdl_receipts';
	$t_accounts = $wpdb->prefix . 'vpdl_accounts';

	$invoice_id = absint( $invoice_id );
	if ( $invoice_id <= 0 ) {
		return;
	}

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$inv = $wpdb->get_row( $wpdb->prepare( "SELECT invoice_number FROM {$t_inv} WHERE id = %d", $invoice_id ) );
	$wpdb->delete( $t_receipts, array( 'invoice_id' => $invoice_id ), array( '%d' ) );

	if ( $inv && ! empty( $inv->invoice_number ) ) {
		$wpdb->delete(
			$t_accounts,
			array(
				'type'         => 'Income',
				'reference_id' => $inv->invoice_number,
			),
			array( '%s', '%s' )
		);
	}
	// phpcs:enable
}

/**
 * Helper: Normalize phone number for WhatsApp wa.me links.
 *
 * @param string $phone Raw phone string.
 * @return string
 */
function vpdl_normalize_whatsapp_phone( $phone ) {
	$digits = preg_replace( '/[^0-9]/', '', (string) $phone );
	if ( empty( $digits ) ) {
		return '';
	}
	if ( 11 === strlen( $digits ) && 0 === strpos( $digits, '07' ) ) {
		$digits = '44' . substr( $digits, 1 );
	}
	return $digits;
}

/**
 * Helper: Build pre-filled WhatsApp URL for a quotation record.
 *
 * @param object      $quote    Quotation row.
 * @param object|null $customer Customer row.
 * @return string
 */
function vpdl_build_quote_whatsapp_url( $quote, $customer = null ) {
	$currency  = (string) get_option( 'vpdl_currency', '£' );
	$b_name    = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
	$share_url = add_query_arg(
		array(
			'vpdl_view' => 'quote',
			'token'     => $quote->access_token,
		),
		home_url( '/' )
	);

	$client_name = ( $customer && ! empty( $customer->name ) ) ? $customer->name : 'Client';
	$quote_num   = ! empty( $quote->quote_number ) ? $quote->quote_number : 'QUO-' . absint( $quote->id );
	$subtotal    = number_format( (float) $quote->subtotal, 2 );
	$vat         = number_format( (float) $quote->vat_amount, 2 );
	$grand_total = number_format( (float) $quote->grand_total, 2 );

	$lines = array(
		'*' . $b_name . '*',
		'Quotation / Estimate: *' . $quote_num . '*',
		'Dear ' . $client_name . ',',
		'Subtotal: ' . $currency . $subtotal . ' | VAT: ' . $currency . $vat,
		'*Total Estimate: ' . $currency . $grand_total . '*',
		'View & Download PDF: ' . $share_url,
	);

	$phone = ( $customer && ! empty( $customer->phone ) ) ? vpdl_normalize_whatsapp_phone( $customer->phone ) : '';
	$query = array( 'text' => implode( "\n", $lines ) );

	if ( ! empty( $phone ) ) {
		return 'https://wa.me/' . $phone . '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 );
	}

	return 'https://api.whatsapp.com/send?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 );
}

/**
 * 4. SVG Vector Engine
 *
 * @param string $icon_name Icon slug.
 * @param string $class     Optional CSS class.
 * @param int    $size      Width/height in pixels.
 * @return string
 */
function vpdl_get_svg( $icon_name, $class = '', $size = 20 ) {
	$icons = array(
		'dashboard'      => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
		'pipeline'       => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
		'customers'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'supplier'       => '<path d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v1"/><rect x="16" y="8" width="6" height="8" rx="1"/><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/>',
		'purchase_order' => '<path d="M6 2h12a2 2 0 0 1 2 2v16l-3-2-3 2-3-2-3 2-2-1.33V4a2 2 0 0 1 2-2z"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="12" y2="15"/>',
		'planning'       => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/>',
		'structural'     => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'consulting'     => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="13" y2="13"/>',
		'survey'         => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>',
		'schemes'        => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>',
		'invoice'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-1.5 3 1.5 3-1.5 3 1.5 3-1.5 3 1.5V4a2 2 0 0 0-2-2z"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/>',
		'receipt'        => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1z"/><circle cx="12" cy="11" r="3"/><path d="m14 13-1.5-1.5"/>',
		'accounts'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><circle cx="17" cy="15" r="1.5"/>',
		'team'           => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'reports'        => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/>',
		'settings'       => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
		'check'          => '<polyline points="20 6 9 17 4 12"/>',
		'logout'         => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
		'sun'            => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
		'moon'           => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
		'printer'        => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
		'download'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
		'close'          => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'plus'           => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
		'edit'           => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
		'trash'          => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
		'eye'            => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
		'copy'           => '<rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
		'arrow_right'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'arrow_left'     => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
		'file_text'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
		'whatsapp'       => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
	);

	$stroke_body = $icons[ $icon_name ] ?? '<circle cx="12" cy="12" r="10"/>';
	$class_attr  = '' !== $class ? ' class="' . esc_attr( $class ) . '"' : '';

	$svg_raw = sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"%2$s style="display:inline-block; vertical-align:middle; flex-shrink:0;">%3$s</svg>',
		absint( $size ),
		$class_attr,
		$stroke_body
	);

	$allowed = array(
		'svg'      => array(
			'xmlns'           => true,
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'class'           => true,
			'style'           => true,
		),
		'path'     => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true ),
		'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true ),
		'line'     => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true ),
		'polyline' => array( 'points' => true, 'fill' => true, 'stroke' => true ),
		'polygon'  => array( 'points' => true, 'fill' => true, 'stroke' => true ),
	);

	return wp_kses( $svg_raw, $allowed );
}

/**
 * 5. Scoped Asset Loading & VPDL Brand Color Theme Injection
 */
add_action( 'admin_enqueue_scripts', 'vpdl_enqueue_assets' );
function vpdl_enqueue_assets( $hook ) {
	if ( 'toplevel_page_vpdl' !== $hook ) {
		return;
	}

	wp_enqueue_media();

	$brand_colors = vpdl_get_brand_colors();

	// Inject Global VPDL Logo-Matched Brand Tokens across all CRM Views.
	wp_register_style( 'vpdl-brand-theme-tokens', false, array(), VPDL_VERSION );
	wp_enqueue_style( 'vpdl-brand-theme-tokens' );

	$brand_css = sprintf(
		':root {
			--vpdl-brand-red: %1$s;
			--vpdl-brand-red-hover: %2$s;
			--vpdl-brand-purple: %3$s;
			--vpdl-brand-blue: %4$s;
			--vpdl-brand-black: %5$s;
			--vpdl-primary: %1$s;
			--vpdl-primary-hover: %2$s;
			--vpdl-secondary: %3$s;
			--vpdl-accent: %4$s;
			--vpdl-dark: %5$s;
		}
		.vpdl-terminal-shell .vpdl-brand-logo img,
		.vpdl-sidebar-brand img {
			max-height: 46px;
			width: auto;
			object-fit: contain;
		}
		.vpdl-terminal-shell .vpdl-btn-primary,
		.vpdl-terminal-shell .button-primary.vpdl-btn-brand {
			background: linear-gradient(135deg, %1$s 0%%, %2$s 100%%) !important;
			border-color: %1$s !important;
			color: #ffffff !important;
		}
		.vpdl-terminal-shell .vpdl-btn-primary:hover {
			background: %2$s !important;
			border-color: %2$s !important;
		}
		.vpdl-terminal-shell .vpdl-nav-item.active,
		.vpdl-terminal-shell .vpdl-nav-item.is-active {
			background: linear-gradient(90deg, rgba(215, 25, 32, 0.14) 0%%, rgba(92, 77, 140, 0.08) 100%%) !important;
			border-left: 3px solid %1$s !important;
			color: %5$s !important;
		}
		.vpdl-terminal-shell .vpdl-badge-purple {
			background: rgba(92, 77, 140, 0.12) !important;
			color: %3$s !important;
		}
		.vpdl-terminal-shell .vpdl-badge-blue {
			background: rgba(84, 130, 185, 0.14) !important;
			color: %4$s !important;
		}',
		esc_attr( $brand_colors['red'] ),
		esc_attr( $brand_colors['red_dark'] ),
		esc_attr( $brand_colors['purple'] ),
		esc_attr( $brand_colors['blue'] ),
		esc_attr( $brand_colors['black'] )
	);
	wp_add_inline_style( 'vpdl-brand-theme-tokens', $brand_css );

	wp_register_script( 'vpdl-core-runtime', false, array( 'jquery' ), VPDL_VERSION, true );
	wp_enqueue_script( 'vpdl-core-runtime' );

	wp_localize_script(
		'vpdl-core-runtime',
		'vpdlConfig',
		array(
			'ajax_url'       => admin_url( 'admin-ajax.php' ),
			'security_token' => wp_create_nonce( 'vpdl_security_token' ),
			'currency'       => (string) get_option( 'vpdl_currency', '£' ),
			'vat_rate'       => (float) get_option( 'vpdl_vat_rate', 20.00 ),
			'current_user'   => wp_get_current_user()->display_name,
			'logo_url'       => vpdl_get_company_logo_url(),
			'brand_colors'   => $brand_colors,
		)
	);

	$valid_views = array(
		'dashboard',
		'pipeline',
		'customers',
		'suppliers',
		'accounts',
		'bsm',
		'consultant-reports',
		'invoices',
		'pdm',
		'pmc',
		'purchase-orders',
		'quotes',
		'receipts',
		'reports',
		'schemes',
		'sdm',
		'services',
		'settings',
		'team',
	);

	$current_view = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : 'dashboard';
	if ( ! in_array( $current_view, $valid_views, true ) ) {
		$current_view = 'dashboard';
	}

	if ( file_exists( VPDL_PATH . 'views/' . $current_view . '/' . $current_view . '.css' ) ) {
		wp_enqueue_style(
			'vpdl-' . $current_view . '-styles',
			VPDL_URL . 'views/' . $current_view . '/' . $current_view . '.css',
			array( 'vpdl-brand-theme-tokens' ),
			VPDL_VERSION
		);
	} elseif ( file_exists( VPDL_PATH . 'assets/css/' . $current_view . '.css' ) ) {
		wp_enqueue_style(
			'vpdl-' . $current_view . '-styles',
			VPDL_URL . 'assets/css/' . $current_view . '.css',
			array( 'vpdl-brand-theme-tokens' ),
			VPDL_VERSION
		);
	}

	if ( file_exists( VPDL_PATH . 'views/' . $current_view . '/' . $current_view . '.js' ) ) {
		wp_enqueue_script(
			'vpdl-' . $current_view . '-scripts',
			VPDL_URL . 'views/' . $current_view . '/' . $current_view . '.js',
			array( 'vpdl-core-runtime' ),
			VPDL_VERSION,
			true
		);
	} elseif ( file_exists( VPDL_PATH . 'assets/js/' . $current_view . '.js' ) ) {
		wp_enqueue_script(
			'vpdl-' . $current_view . '-scripts',
			VPDL_URL . 'assets/js/' . $current_view . '.js',
			array( 'vpdl-core-runtime' ),
			VPDL_VERSION,
			true
		);
	}
}

/**
 * 6. Live Dashboard Metric Counts (Optimized Aggregated Queries)
 *
 * @return array
 */
function vpdl_get_dashboard_counts() {
	global $wpdb;

	$t_cust     = $wpdb->prefix . 'vpdl_customers';
	$t_supp     = $wpdb->prefix . 'vpdl_suppliers';
	$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
	$t_po       = $wpdb->prefix . 'vpdl_purchase_orders';
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_receipts = $wpdb->prefix . 'vpdl_receipts';
	$t_inq      = $wpdb->prefix . 'vpdl_inquiries';

	$counts = array(
		'contacts'        => array( 'total' => 0, 'alert' => 0 ),
		'customer'        => array( 'total' => 0, 'alert' => 0 ),
		'supplier'        => array( 'total' => 0, 'alert' => 0 ),
		'quote'           => array( 'total' => 0, 'alert' => 0 ),
		'sales_order'     => array( 'total' => 0, 'alert' => 0 ),
		'works_order'     => array( 'total' => 0, 'alert' => 0 ),
		'purchase_order'  => array( 'total' => 0, 'alert' => 0 ),
		'inventory'       => array( 'total' => 0, 'alert' => 0 ),
		'delivery'        => array( 'total' => 0, 'alert' => 0 ),
		'invoice'         => array( 'total' => 0, 'alert' => 0 ),
		'receipts'        => array( 'total' => 0, 'alert' => 0 ),
		'diary'           => array( 'total' => 0, 'alert' => 0 ),
		'quality'         => array( 'total' => 0, 'alert' => 0 ),
		'scheduling'      => array( 'total' => 0, 'alert' => 0 ),
		'personnel'       => array( 'total' => 0, 'alert' => 0 ),
		'consultant_jobs' => array( 'total' => 0, 'alert' => 0 ),
	);

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$counts['customer']['total'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_cust}" );

	$supp_row = $wpdb->get_row( "SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN status != 'Active' THEN 1 ELSE 0 END), 0) AS alert FROM {$t_supp}" );
	if ( $supp_row ) {
		$counts['supplier']['total'] = (int) $supp_row->total;
		$counts['supplier']['alert'] = (int) $supp_row->alert;
	}
	$counts['contacts']['total'] = $counts['customer']['total'] + $counts['supplier']['total'];

	$quote_row = $wpdb->get_row(
		"SELECT COUNT(*) AS total,
		COALESCE(SUM(CASE WHEN status IN ('Draft', 'Sent') THEN 1 ELSE 0 END), 0) AS alert,
		COALESCE(SUM(CASE WHEN status IN ('Accepted', 'Invoiced', 'Converted') THEN 1 ELSE 0 END), 0) AS sales_total
		FROM {$t_quotes}"
	);
	if ( $quote_row ) {
		$counts['quote']['total']       = (int) $quote_row->total;
		$counts['quote']['alert']       = (int) $quote_row->alert;
		$counts['sales_order']['total'] = (int) $quote_row->sales_total;
	}

	$po_row = $wpdb->get_row( "SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN status IN ('Pending', 'Overdue') THEN 1 ELSE 0 END), 0) AS alert FROM {$t_po}" );
	if ( $po_row ) {
		$counts['purchase_order']['total'] = (int) $po_row->total;
		$counts['purchase_order']['alert'] = (int) $po_row->alert;
	}

	$inv_row = $wpdb->get_row( "SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN 1 ELSE 0 END), 0) AS alert FROM {$t_inv}" );
	if ( $inv_row ) {
		$counts['invoice']['total'] = (int) $inv_row->total;
		$counts['invoice']['alert'] = (int) $inv_row->alert;
	}

	$rec_row = $wpdb->get_row( "SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN paid_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 1 ELSE 0 END), 0) AS alert FROM {$t_receipts}" );
	if ( $rec_row ) {
		$counts['receipts']['total'] = (int) $rec_row->total;
		$counts['receipts']['alert'] = (int) $rec_row->alert;
	}

	$inq_row = $wpdb->get_row(
		"SELECT COUNT(*) AS total,
		COALESCE(SUM(CASE WHEN status != 'Won' THEN 1 ELSE 0 END), 0) AS works_total,
		COALESCE(SUM(CASE WHEN next_followup_date IS NOT NULL THEN 1 ELSE 0 END), 0) AS diary_total,
		COALESCE(SUM(CASE WHEN next_followup_date <= CURDATE() AND status != 'Won' THEN 1 ELSE 0 END), 0) AS diary_alert,
		COALESCE(SUM(CASE WHEN status = 'New' THEN 1 ELSE 0 END), 0) AS sched_alert,
		COALESCE(SUM(CASE WHEN assigned_consultant IS NOT NULL AND assigned_consultant > 0 THEN 1 ELSE 0 END), 0) AS cons_total,
		COALESCE(SUM(CASE WHEN assigned_consultant IS NOT NULL AND assigned_consultant > 0 AND status IN ('New', 'In-Review') THEN 1 ELSE 0 END), 0) AS cons_alert
		FROM {$t_inq}"
	);
	if ( $inq_row ) {
		$counts['scheduling']['total']      = (int) $inq_row->total;
		$counts['scheduling']['alert']      = (int) $inq_row->sched_alert;
		$counts['works_order']['total']     = (int) $inq_row->works_total;
		$counts['diary']['total']           = (int) $inq_row->diary_total;
		$counts['diary']['alert']           = (int) $inq_row->diary_alert;
		$counts['consultant_jobs']['total'] = (int) $inq_row->cons_total;
		$counts['consultant_jobs']['alert'] = (int) $inq_row->cons_alert;
	}

	$counts['personnel']['total'] = count(
		get_users(
			array(
				'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
				'fields'   => 'ID',
			)
		)
	);
	// phpcs:enable

	return $counts;
}

/**
 * 7. Hardened Form Submissions Router
 */
add_action( 'admin_init', 'vpdl_handle_form_submissions' );
function vpdl_handle_form_submissions() {
	if ( ! isset( $_POST['vpdl_action'] ) ) {
		return;
	}

	$action = sanitize_key( wp_unslash( $_POST['vpdl_action'] ) );
	if ( 'update_payment_status' === $action ) {
		return;
	}

	check_admin_referer( 'vpdl_secure_action', 'vpdl_action_nonce' );

	global $wpdb;
	$t_cust     = $wpdb->prefix . 'vpdl_customers';
	$t_supp     = $wpdb->prefix . 'vpdl_suppliers';
	$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
	$t_po       = $wpdb->prefix . 'vpdl_purchase_orders';
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_accounts = $wpdb->prefix . 'vpdl_accounts';
	$t_inq      = $wpdb->prefix . 'vpdl_inquiries';
	$t_services = $wpdb->prefix . 'vpdl_services';

	$base_url = admin_url( 'admin.php?page=vpdl' );
	$currency = (string) get_option( 'vpdl_currency', '£' );
	$is_admin = current_user_can( 'manage_options' );
	$today    = current_time( 'Y-m-d' );

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

	if ( 'save_customer' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$name         = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$phone        = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$email        = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$site         = sanitize_textarea_field( wp_unslash( $_POST['site_address'] ?? '' ) );
		$postcode     = strtoupper( sanitize_text_field( wp_unslash( $_POST['postcode'] ?? '' ) ) );
		$council_name = sanitize_text_field( wp_unslash( $_POST['council_name'] ?? '' ) );
		$client_type  = sanitize_text_field( wp_unslash( $_POST['client_type'] ?? 'Homeowner' ) );
		$lead_source  = sanitize_text_field( wp_unslash( $_POST['lead_source'] ?? 'Direct' ) );
		$assigned_to  = absint( $_POST['assigned_to'] ?? get_current_user_id() );
		$cust_id      = absint( $_POST['customer_id'] ?? 0 );

		if ( empty( $name ) || empty( $phone ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'customers', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$data   = array(
			'name'         => $name,
			'phone'        => $phone,
			'email'        => $email,
			'site_address' => $site,
			'postcode'     => $postcode,
			'council_name' => $council_name,
			'client_type'  => $client_type,
			'lead_source'  => $lead_source,
			'assigned_to'  => $assigned_to,
		);
		$format = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d' );

		if ( $cust_id > 0 ) {
			$wpdb->update( $t_cust, $data, array( 'id' => $cust_id ), $format, array( '%d' ) );
			wp_safe_redirect( add_query_arg( array( 'view' => 'customers', 'msg' => 'customer_updated' ), $base_url ) );
			exit;
		}

		$wpdb->insert( $t_cust, $data, $format );
		$new_cust_id = $wpdb->insert_id;

		if ( $new_cust_id > 0 && ! empty( $_POST['service_category'] ) ) {
			$category      = sanitize_text_field( wp_unslash( $_POST['service_category'] ) );
			$consultant_id = absint( $_POST['assigned_consultant'] ?? 0 );
			$consult_fee   = round( max( 0, floatval( $_POST['consultant_fee'] ?? 0.00 ) ), 2 );
			$notes         = sanitize_textarea_field( wp_unslash( $_POST['initial_notes'] ?? '' ) );

			$inq_data   = array(
				'customer_id'      => $new_cust_id,
				'service_category' => $category,
				'consultant_fee'   => $consult_fee,
				'notes'            => $notes,
				'status'           => 'New',
				'created_by'       => wp_get_current_user()->display_name,
			);
			$inq_format = array( '%d', '%s', '%f', '%s', '%s', '%s' );
			if ( $consultant_id > 0 ) {
				$inq_data['assigned_consultant'] = $consultant_id;
				$inq_format[]                    = '%d';
			}
			$wpdb->insert( $t_inq, $inq_data, $inq_format );
		}

		wp_safe_redirect( add_query_arg( array( 'view' => 'customers', 'msg' => 'customer_created' ), $base_url ) );
		exit;
	}

	if ( 'delete_customer' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$del_id = absint( $_POST['customer_id'] ?? 0 );
		if ( $del_id > 0 ) {
			$wpdb->delete( $t_cust, array( 'id' => $del_id ), array( '%d' ) );
			$wpdb->delete( $t_inq, array( 'customer_id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'customers', 'msg' => 'customer_deleted' ), $base_url ) );
		exit;
	}

	if ( 'save_supplier' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_suppliers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$company = sanitize_text_field( wp_unslash( $_POST['company_name'] ?? '' ) );
		$contact = sanitize_text_field( wp_unslash( $_POST['contact_person'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$cat     = sanitize_text_field( wp_unslash( $_POST['category'] ?? 'Materials' ) );
		$address = sanitize_textarea_field( wp_unslash( $_POST['address'] ?? '' ) );
		$vat_no  = sanitize_text_field( wp_unslash( $_POST['vat_number'] ?? '' ) );
		$supp_id = absint( $_POST['supplier_id'] ?? 0 );

		if ( empty( $company ) || empty( $phone ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'suppliers', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$data   = array(
			'company_name'   => $company,
			'contact_person' => $contact,
			'phone'          => $phone,
			'email'          => $email,
			'category'       => $cat,
			'address'        => $address,
			'vat_number'     => $vat_no,
			'status'         => 'Active',
		);
		$format = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' );

		if ( $supp_id > 0 ) {
			$wpdb->update( $t_supp, $data, array( 'id' => $supp_id ), $format, array( '%d' ) );
			wp_safe_redirect( add_query_arg( array( 'view' => 'suppliers', 'msg' => 'supplier_updated' ), $base_url ) );
			exit;
		}

		$wpdb->insert( $t_supp, $data, $format );
		wp_safe_redirect( add_query_arg( array( 'view' => 'suppliers', 'msg' => 'supplier_created' ), $base_url ) );
		exit;
	}

	if ( 'delete_supplier' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$del_id = absint( $_POST['supplier_id'] ?? 0 );
		if ( $del_id > 0 ) {
			$wpdb->delete( $t_supp, array( 'id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'suppliers', 'msg' => 'supplier_deleted' ), $base_url ) );
		exit;
	}

	if ( 'create_purchase_order' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_po' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$supplier_id = absint( $_POST['supplier_id'] ?? 0 );
		$project     = sanitize_text_field( wp_unslash( $_POST['related_project'] ?? '' ) );
		$items_raw   = isset( $_POST['items'] ) && is_array( $_POST['items'] ) ? wp_unslash( $_POST['items'] ) : array();
		$clean_items = vpdl_sanitize_items_payload( $items_raw );
		$subtotal    = vpdl_calculate_verified_subtotal( $clean_items, floatval( $_POST['subtotal'] ?? 0.00 ) );

		if ( $supplier_id <= 0 || $subtotal <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'purchase-orders', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$vat_rate    = floatval( get_option( 'vpdl_vat_rate', 20.00 ) );
		$vat_amount  = round( ( $subtotal * $vat_rate ) / 100, 2 );
		$grand_total = round( $subtotal + $vat_amount, 2 );
		$raw_status  = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'Pending' ) );
		$status      = in_array( $raw_status, array( 'Pending', 'Received', 'Overdue', 'Cancelled' ), true ) ? $raw_status : 'Pending';
		$delivery    = vpdl_validate_date_ymd( wp_unslash( $_POST['expected_delivery'] ?? '' ), $today );
		$notes       = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$items_json  = wp_json_encode( $clean_items );
		$po_num      = 'VPDL-PO-' . strtoupper( current_time( 'Ym' ) ) . '-' . wp_rand( 1000, 9999 );

		$wpdb->insert(
			$t_po,
			array(
				'po_number'         => $po_num,
				'supplier_id'       => $supplier_id,
				'related_project'   => $project,
				'items_json'        => $items_json,
				'subtotal'          => $subtotal,
				'vat_amount'        => $vat_amount,
				'grand_total'       => $grand_total,
				'status'            => $status,
				'expected_delivery' => $delivery,
				'notes'             => $notes,
				'created_by'        => wp_get_current_user()->display_name,
			),
			array( '%s', '%d', '%s', '%s', '%f', '%f', '%f', '%s', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'purchase-orders', 'msg' => 'po_created' ), $base_url ) );
		exit;
	}

	if ( 'create_quotation' === $action ) {
		if ( ! current_user_can( 'vpdl_create_quotes' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$customer_id = absint( $_POST['customer_id'] ?? 0 );
		$total_sqm   = round( max( 0, floatval( $_POST['total_sqm'] ?? 0.00 ) ), 2 );
		$return_view = isset( $_POST['return_view'] ) && 'schemes' === $_POST['return_view'] ? 'schemes' : 'quotes';
		$items_raw   = isset( $_POST['items'] ) && is_array( $_POST['items'] ) ? wp_unslash( $_POST['items'] ) : array();
		$clean_items = vpdl_sanitize_items_payload( $items_raw );
		$subtotal    = vpdl_calculate_verified_subtotal( $clean_items, floatval( $_POST['subtotal'] ?? 0.00 ) );

		if ( $customer_id <= 0 || $subtotal <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'view' => $return_view, 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$vat_rate    = floatval( get_option( 'vpdl_vat_rate', 20.00 ) );
		$vat_amount  = round( ( $subtotal * $vat_rate ) / 100, 2 );
		$grand_total = round( $subtotal + $vat_amount, 2 );
		$items_json  = wp_json_encode( $clean_items );
		$quote_num   = 'VPDL-Q-' . strtoupper( current_time( 'Ym' ) ) . '-' . wp_rand( 1000, 9999 );
		$token       = wp_generate_password( 32, false, false );

		$wpdb->insert(
			$t_quotes,
			array(
				'quote_number' => $quote_num,
				'customer_id'  => $customer_id,
				'items_json'   => $items_json,
				'total_sqm'    => $total_sqm,
				'subtotal'     => $subtotal,
				'vat_amount'   => $vat_amount,
				'grand_total'  => $grand_total,
				'status'       => 'Sent',
				'access_token' => $token,
				'created_by'   => wp_get_current_user()->display_name,
			),
			array( '%s', '%d', '%s', '%f', '%f', '%f', '%f', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => $return_view, 'msg' => 'quote_created' ), $base_url ) );
		exit;
	}

	if ( 'update_quotation' === $action ) {
		if ( ! current_user_can( 'vpdl_create_quotes' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$quote_id    = absint( $_POST['quote_id'] ?? 0 );
		$return_view = isset( $_POST['return_view'] ) && 'quotes' === $_POST['return_view'] ? 'quotes' : 'schemes';
		$raw_status  = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'Draft' ) );
		$allowed_st  = array( 'Draft', 'Sent', 'Accepted', 'Rejected', 'Invoiced', 'Converted' );
		$status      = in_array( $raw_status, $allowed_st, true ) ? $raw_status : 'Draft';
		$total_sqm   = round( max( 0, floatval( $_POST['total_sqm'] ?? 0.00 ) ), 2 );

		if ( $quote_id > 0 ) {
			$wpdb->update(
				$t_quotes,
				array(
					'status'    => $status,
					'total_sqm' => $total_sqm,
				),
				array( 'id' => $quote_id ),
				array( '%s', '%f' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => $return_view, 'msg' => 'quote_updated' ), $base_url ) );
		exit;
	}

	if ( 'delete_quotation' === $action || 'delete_quote_record' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$del_id      = absint( $_POST['quote_id'] ?? 0 );
		$return_view = ( isset( $_POST['return_view'] ) && 'quotes' === $_POST['return_view'] ) || 'delete_quote_record' === $action ? 'quotes' : 'schemes';
		if ( $del_id > 0 ) {
			$wpdb->delete( $t_quotes, array( 'id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => $return_view, 'msg' => 'quote_deleted' ), $base_url ) );
		exit;
	}

	if ( 'update_scheme_tariffs' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		update_option( 'vpdl_scheme1_rate', round( max( 0, floatval( $_POST['scheme1_rate'] ?? 2250.00 ) ), 2 ) );
		update_option( 'vpdl_scheme1_desc', sanitize_textarea_field( wp_unslash( $_POST['scheme1_desc'] ?? '' ) ) );
		update_option( 'vpdl_scheme2_rate', round( max( 0, floatval( $_POST['scheme2_rate'] ?? 2500.00 ) ), 2 ) );
		update_option( 'vpdl_scheme2_desc', sanitize_textarea_field( wp_unslash( $_POST['scheme2_desc'] ?? '' ) ) );
		update_option( 'vpdl_scheme3_rate', round( max( 0, floatval( $_POST['scheme3_rate'] ?? 3500.00 ) ), 2 ) );
		update_option( 'vpdl_scheme3_desc', sanitize_textarea_field( wp_unslash( $_POST['scheme3_desc'] ?? '' ) ) );
		wp_safe_redirect( add_query_arg( array( 'view' => 'schemes', 'msg' => 'tariff_updated' ), $base_url ) );
		exit;
	}

	if ( 'create_invoice' === $action || 'create_direct_invoice' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$default_vat_rate = floatval( get_option( 'vpdl_vat_rate', 20.00 ) );
		$customer_id      = absint( $_POST['customer_id'] ?? 0 );
		$quote_id         = absint( $_POST['quote_id'] ?? 0 );
		$raw_status       = sanitize_text_field( wp_unslash( $_POST['payment_status'] ?? 'Unpaid' ) );
		$status           = in_array( $raw_status, array( 'Unpaid', 'Paid', 'Cancelled' ), true ) ? $raw_status : 'Unpaid';
		$vat_rate         = isset( $_POST['vat_treatment'] ) ? max( 0, floatval( $_POST['vat_treatment'] ) ) : $default_vat_rate;
		$items_raw        = isset( $_POST['items'] ) && is_array( $_POST['items'] ) ? wp_unslash( $_POST['items'] ) : array();
		$clean_items      = vpdl_sanitize_items_payload( $items_raw );
		$subtotal         = vpdl_calculate_verified_subtotal( $clean_items, floatval( $_POST['subtotal'] ?? 0.00 ) );

		if ( $customer_id <= 0 || $subtotal <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'invoices', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$vat_amount  = round( ( $subtotal * $vat_rate ) / 100, 2 );
		$grand_total = round( $subtotal + $vat_amount, 2 );
		$inv_num     = 'VPDL-INV-' . strtoupper( current_time( 'Ym' ) ) . '-' . wp_rand( 1000, 9999 );
		$token       = wp_generate_password( 32, false, false );

		$inv_data   = array(
			'invoice_number' => $inv_num,
			'customer_id'    => $customer_id,
			'items_json'     => wp_json_encode( $clean_items ),
			'subtotal'       => $subtotal,
			'vat_amount'     => $vat_amount,
			'grand_total'    => $grand_total,
			'payment_status' => $status,
			'access_token'   => $token,
			'created_by'     => wp_get_current_user()->display_name,
		);
		$inv_format = array( '%s', '%d', '%s', '%f', '%f', '%f', '%s', '%s', '%s' );
		if ( $quote_id > 0 ) {
			$inv_data['quote_id'] = $quote_id;
			$inv_format[]         = '%d';
		}

		$wpdb->insert( $t_inv, $inv_data, $inv_format );
		$new_inv_id = $wpdb->insert_id;

		if ( 'Paid' === $status && $new_inv_id > 0 ) {
			vpdl_generate_receipt_for_invoice( $new_inv_id, 'Bank Transfer', 'Direct Settlement ' );
		}

		wp_safe_redirect( add_query_arg( array( 'view' => 'invoices', 'msg' => 'invoice_created' ), $base_url ) );
		exit;
	}

	if ( 'delete_invoice' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$del_id = absint( $_POST['invoice_id'] ?? 0 );
		if ( $del_id > 0 ) {
			vpdl_revoke_receipt_for_invoice( $del_id );
			$wpdb->delete( $t_inv, array( 'id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'invoices', 'msg' => 'invoice_deleted' ), $base_url ) );
		exit;
	}

	if ( 'bulk_invoices_action' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$bulk_action = sanitize_key( wp_unslash( $_POST['bulk_action'] ?? '' ) );
		$raw_ids     = isset( $_POST['invoice_ids'] ) && is_array( $_POST['invoice_ids'] ) ? array_map( 'absint', $_POST['invoice_ids'] ) : array();

		if ( ! empty( $raw_ids ) && ! empty( $bulk_action ) ) {
			if ( 'delete' === $bulk_action ) {
				if ( ! $is_admin ) {
					wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
				}
				foreach ( $raw_ids as $id ) {
					if ( $id > 0 ) {
						vpdl_revoke_receipt_for_invoice( $id );
						$wpdb->delete( $t_inv, array( 'id' => $id ), array( '%d' ) );
					}
				}
				wp_safe_redirect( add_query_arg( array( 'view' => 'invoices', 'msg' => 'bulk_deleted' ), $base_url ) );
				exit;
			} elseif ( in_array( $bulk_action, array( 'mark_paid', 'mark_unpaid' ), true ) ) {
				$target_status = 'mark_paid' === $bulk_action ? 'Paid' : 'Unpaid';
				foreach ( $raw_ids as $id ) {
					if ( $id > 0 ) {
						$wpdb->update( $t_inv, array( 'payment_status' => $target_status ), array( 'id' => $id ), array( '%s' ), array( '%d' ) );
						if ( 'Paid' === $target_status ) {
							vpdl_generate_receipt_for_invoice( $id, 'Bulk Bank Settlement', 'Invoice ' );
						} else {
							vpdl_revoke_receipt_for_invoice( $id );
						}
					}
				}
				wp_safe_redirect( add_query_arg( array( 'view' => 'invoices', 'msg' => 'bulk_updated' ), $base_url ) );
				exit;
			}
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'invoices' ), $base_url ) );
		exit;
	}

	if ( 'save_account_entry' === $action || 'add_account_entry' === $action ) {
		if ( ! $is_admin && ! current_user_can( 'vpdl_view_finances' ) ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$title      = sanitize_text_field( wp_unslash( $_POST['title'] ?? '' ) );
		$raw_type   = sanitize_text_field( wp_unslash( $_POST['type'] ?? 'Expense' ) );
		$type       = in_array( $raw_type, array( 'Expense', 'Income' ), true ) ? $raw_type : 'Expense';
		$category   = sanitize_text_field( wp_unslash( $_POST['expense_category'] ?? '' ) );
		$amount     = round( max( 0, floatval( $_POST['amount'] ?? 0.00 ) ), 2 );
		$vat        = round( max( 0, isset( $_POST['vat_amount'] ) ? floatval( $_POST['vat_amount'] ) : floatval( $_POST['vat_collected'] ?? 0.00 ) ), 2 );
		$ref        = sanitize_text_field( wp_unslash( $_POST['reference_id'] ?? '' ) );
		$entry_date = vpdl_validate_date_ymd( wp_unslash( $_POST['entry_date'] ?? '' ), $today );

		if ( empty( $title ) || $amount <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'accounts', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$full_title = ! empty( $category ) ? '[' . $category . '] ' . $title : $title;
		$wpdb->insert(
			$t_accounts,
			array(
				'title'         => $full_title,
				'type'          => $type,
				'amount'        => $amount,
				'vat_collected' => $vat,
				'reference_id'  => $ref,
				'entry_date'    => $entry_date,
			),
			array( '%s', '%s', '%f', '%f', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'accounts', 'msg' => 'entry_saved' ), $base_url ) );
		exit;
	}

	if ( 'delete_account_entry' === $action ) {
		if ( ! $is_admin && ! current_user_can( 'vpdl_view_finances' ) ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$del_id = absint( $_POST['entry_id'] ?? 0 );
		if ( $del_id > 0 ) {
			$wpdb->delete( $t_accounts, array( 'id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'accounts', 'msg' => 'entry_deleted' ), $base_url ) );
		exit;
	}

	if ( in_array( $action, array( 'delete_pdm_case', 'delete_sdm_case', 'delete_pmc_case', 'delete_bsm_case' ), true ) ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$target_view = str_replace( array( 'delete_', '_case' ), '', $action );
		$del_id      = absint( $_POST['inquiry_id'] ?? 0 );
		if ( $del_id > 0 ) {
			$wpdb->delete( $t_inq, array( 'id' => $del_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => $target_view, 'msg' => 'case_deleted' ), $base_url ) );
		exit;
	}

	if ( 'update_pdm_case' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$case_id     = absint( $_POST['inquiry_id'] ?? 0 );
		$status      = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'In Progress' ) );
		$followup    = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );
		$notes       = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$council_ref = sanitize_text_field( wp_unslash( $_POST['council_ref'] ?? '' ) );
		$portal_link = esc_url_raw( wp_unslash( $_POST['portal_link'] ?? '' ) );

		if ( $case_id > 0 ) {
			$meta_tags = '';
			if ( ! empty( $council_ref ) ) {
				$meta_tags .= '[LPA Ref: ' . $council_ref . "] \n";
			}
			if ( ! empty( $portal_link ) ) {
				$meta_tags .= '[Portal: ' . $portal_link . "] \n";
			}
			$cleaned_notes = preg_replace( '/\[LPA Ref:.*?\]\s*/', '', $notes );
			$cleaned_notes = preg_replace( '/\[Portal:.*?\]\s*/', '', $cleaned_notes );
			$final_notes   = trim( $meta_tags . trim( $cleaned_notes ) );

			$wpdb->update(
				$t_inq,
				array(
					'status'             => $status,
					'next_followup_date' => $followup,
					'notes'              => $final_notes,
				),
				array( 'id' => $case_id ),
				array( '%s', '%s', '%s' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'pdm', 'msg' => 'case_updated' ), $base_url ) );
		exit;
	}

	if ( 'book_pdm_service' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$customer_id     = absint( $_POST['customer_id'] ?? 0 );
		$service_code    = sanitize_text_field( wp_unslash( $_POST['service_code'] ?? '' ) );
		$app_type        = sanitize_text_field( wp_unslash( $_POST['app_type'] ?? 'Householder Planning' ) );
		$council_name    = sanitize_text_field( wp_unslash( $_POST['council_name'] ?? '' ) );
		$council_ref     = sanitize_text_field( wp_unslash( $_POST['council_ref'] ?? '' ) );
		$is_conservation = sanitize_text_field( wp_unslash( $_POST['is_conservation'] ?? 'No' ) );
		$portal_link     = esc_url_raw( wp_unslash( $_POST['portal_link'] ?? '' ) );
		$raw_notes       = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$followup        = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );

		if ( $customer_id <= 0 || empty( $service_code ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'pdm', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$full_notes = '[App Type: ' . $app_type . "] \n";
		if ( ! empty( $council_name ) ) {
			$full_notes .= '[Council/LPA: ' . $council_name . "] \n";
		}
		if ( ! empty( $council_ref ) ) {
			$full_notes .= '[LPA Ref: ' . $council_ref . "] \n";
		}
		$full_notes .= '[Conservation Area: ' . $is_conservation . "] \n";
		if ( ! empty( $portal_link ) ) {
			$full_notes .= '[Portal: ' . $portal_link . "] \n";
		}
		$full_notes .= $raw_notes;

		$wpdb->insert(
			$t_inq,
			array(
				'customer_id'        => $customer_id,
				'service_category'   => 'Planning Design (' . $service_code . ')',
				'notes'              => $full_notes,
				'status'             => 'Validation Pending',
				'next_followup_date' => $followup,
				'created_by'         => wp_get_current_user()->display_name,
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'pdm', 'msg' => 'case_booked' ), $base_url ) );
		exit;
	}

	if ( 'update_sdm_case' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$case_id   = absint( $_POST['inquiry_id'] ?? 0 );
		$status    = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'In Progress' ) );
		$followup  = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );
		$bc_ref    = sanitize_text_field( wp_unslash( $_POST['bc_ref'] ?? '' ) );
		$beam_span = sanitize_text_field( wp_unslash( $_POST['beam_span'] ?? '' ) );
		$notes     = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

		if ( $case_id > 0 ) {
			$meta_tags = '';
			if ( ! empty( $bc_ref ) ) {
				$meta_tags .= '[BC Ref: ' . $bc_ref . '] ';
			}
			if ( ! empty( $beam_span ) ) {
				$meta_tags .= '[Beam Span: ' . $beam_span . '] ';
			}
			$cleaned_notes = preg_replace( '/\[BC Ref:.*?\]\s*/', '', $notes );
			$cleaned_notes = preg_replace( '/\[Beam Span:.*?\]\s*/', '', $cleaned_notes );
			$final_notes   = trim( $meta_tags . "\n" . trim( $cleaned_notes ) );

			$wpdb->update(
				$t_inq,
				array(
					'status'             => $status,
					'next_followup_date' => $followup,
					'notes'              => $final_notes,
				),
				array( 'id' => $case_id ),
				array( '%s', '%s', '%s' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'sdm', 'msg' => 'case_updated' ), $base_url ) );
		exit;
	}

	if ( 'book_sdm_service' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$customer_id   = absint( $_POST['customer_id'] ?? 0 );
		$service_code  = sanitize_text_field( wp_unslash( $_POST['service_code'] ?? '' ) );
		$custom_desc   = sanitize_text_field( wp_unslash( $_POST['service_sub_desc'] ?? '' ) );
		$calc_category = sanitize_text_field( wp_unslash( $_POST['calc_category'] ?? '' ) );
		$bc_route      = sanitize_text_field( wp_unslash( $_POST['bc_route'] ?? 'Local Authority (LABC)' ) );
		$bc_ref        = sanitize_text_field( wp_unslash( $_POST['bc_ref'] ?? '' ) );
		$beam_span     = sanitize_text_field( wp_unslash( $_POST['beam_span'] ?? '' ) );
		$raw_notes     = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$followup      = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );

		if ( $customer_id <= 0 || empty( $service_code ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'sdm', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$final_service_title = 'Structural Design (' . $service_code . ')' . ( ! empty( $custom_desc ) ? ' - ' . $custom_desc : '' );
		$full_notes          = '';
		if ( ! empty( $calc_category ) ) {
			$full_notes .= '[Scope: ' . $calc_category . "] \n";
		}
		$full_notes .= '[Building Control: ' . $bc_route . "] \n";
		if ( ! empty( $bc_ref ) ) {
			$full_notes .= '[BC Ref: ' . $bc_ref . "] \n";
		}
		if ( ! empty( $beam_span ) ) {
			$full_notes .= '[Beam Span: ' . $beam_span . "] \n";
		}
		$full_notes .= $raw_notes;

		$wpdb->insert(
			$t_inq,
			array(
				'customer_id'        => $customer_id,
				'service_category'   => $final_service_title,
				'notes'              => $full_notes,
				'status'             => 'In Progress',
				'next_followup_date' => $followup,
				'created_by'         => wp_get_current_user()->display_name,
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'sdm', 'msg' => 'case_booked' ), $base_url ) );
		exit;
	}

	if ( 'update_pmc_case' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$case_id        = absint( $_POST['inquiry_id'] ?? 0 );
		$status         = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'In Progress' ) );
		$followup       = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );
		$contractor     = sanitize_text_field( wp_unslash( $_POST['contractor_name'] ?? '' ) );
		$contract_type  = sanitize_text_field( wp_unslash( $_POST['contract_type'] ?? '' ) );
		$project_budget = sanitize_text_field( wp_unslash( $_POST['project_budget'] ?? '' ) );
		$notes          = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

		if ( $case_id > 0 ) {
			$meta_tags = '';
			if ( ! empty( $contractor ) ) {
				$meta_tags .= '[Contractor/Builder: ' . $contractor . "] \n";
			}
			if ( ! empty( $contract_type ) ) {
				$meta_tags .= '[Contract Type: ' . $contract_type . "] \n";
			}
			if ( ! empty( $project_budget ) ) {
				$meta_tags .= '[Est Budget: ' . $currency . $project_budget . "] \n";
			}
			$cleaned_notes = preg_replace( '/\[Contractor\/Builder:.*?\]\s*/', '', $notes );
			$cleaned_notes = preg_replace( '/\[Contract Type:.*?\]\s*/', '', $cleaned_notes );
			$cleaned_notes = preg_replace( '/\[Est Budget:.*?\]\s*/', '', $cleaned_notes );
			$final_notes   = trim( $meta_tags . trim( $cleaned_notes ) );

			$wpdb->update(
				$t_inq,
				array(
					'status'             => $status,
					'next_followup_date' => $followup,
					'notes'              => $final_notes,
				),
				array( 'id' => $case_id ),
				array( '%s', '%s', '%s' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'pmc', 'msg' => 'case_updated' ), $base_url ) );
		exit;
	}

	if ( 'book_pmc_service' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$customer_id    = absint( $_POST['customer_id'] ?? 0 );
		$service_code   = sanitize_text_field( wp_unslash( $_POST['service_code'] ?? '' ) );
		$custom_desc    = sanitize_text_field( wp_unslash( $_POST['service_sub_desc'] ?? '' ) );
		$contractor     = sanitize_text_field( wp_unslash( $_POST['contractor_name'] ?? '' ) );
		$contract_type  = sanitize_text_field( wp_unslash( $_POST['contract_type'] ?? 'JCT Minor Works' ) );
		$site_cadence   = sanitize_text_field( wp_unslash( $_POST['site_cadence'] ?? 'Bi-Weekly Inspection' ) );
		$project_budget = sanitize_text_field( wp_unslash( $_POST['project_budget'] ?? '' ) );
		$raw_notes      = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$followup       = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );

		if ( $customer_id <= 0 || empty( $service_code ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'pmc', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$final_service_title = 'Project Management (' . $service_code . ')' . ( ! empty( $custom_desc ) ? ' - ' . $custom_desc : '' );
		$full_notes          = '';
		if ( ! empty( $contractor ) ) {
			$full_notes .= '[Contractor/Builder: ' . $contractor . "] \n";
		}
		$full_notes .= '[Contract Type: ' . $contract_type . "] \n";
		$full_notes .= '[Site Cadence: ' . $site_cadence . "] \n";
		if ( ! empty( $project_budget ) ) {
			$full_notes .= '[Est Budget: ' . $currency . $project_budget . "] \n";
		}
		$full_notes .= $raw_notes;

		$wpdb->insert(
			$t_inq,
			array(
				'customer_id'        => $customer_id,
				'service_category'   => $final_service_title,
				'notes'              => $full_notes,
				'status'             => 'In Progress',
				'next_followup_date' => $followup,
				'created_by'         => wp_get_current_user()->display_name,
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'pmc', 'msg' => 'case_booked' ), $base_url ) );
		exit;
	}

	if ( 'update_bsm_case' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$case_id        = absint( $_POST['inquiry_id'] ?? 0 );
		$status         = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'In Progress' ) );
		$followup       = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today );
		$adjoining_addr = sanitize_text_field( wp_unslash( $_POST['adjoining_address'] ?? '' ) );
		$adjoining_name = sanitize_text_field( wp_unslash( $_POST['adjoining_name'] ?? '' ) );
		$soc_ref        = sanitize_text_field( wp_unslash( $_POST['soc_ref'] ?? '' ) );
		$notes          = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

		if ( $case_id > 0 ) {
			$meta_tags = '';
			if ( ! empty( $adjoining_name ) ) {
				$meta_tags .= '[Adjoining Owner: ' . $adjoining_name . "] \n";
			}
			if ( ! empty( $adjoining_addr ) ) {
				$meta_tags .= '[Adjoining Property: ' . $adjoining_addr . "] \n";
			}
			if ( ! empty( $soc_ref ) ) {
				$meta_tags .= '[SoC Reference: ' . $soc_ref . "] \n";
			}
			$cleaned_notes = preg_replace( '/\[Adjoining Owner:.*?\]\s*/', '', $notes );
			$cleaned_notes = preg_replace( '/\[Adjoining Property:.*?\]\s*/', '', $cleaned_notes );
			$cleaned_notes = preg_replace( '/\[SoC Reference:.*?\]\s*/', '', $cleaned_notes );
			$final_notes   = trim( $meta_tags . trim( $cleaned_notes ) );

			$wpdb->update(
				$t_inq,
				array(
					'status'             => $status,
					'next_followup_date' => $followup,
					'notes'              => $final_notes,
				),
				array( 'id' => $case_id ),
				array( '%s', '%s', '%s' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'bsm', 'msg' => 'case_updated' ), $base_url ) );
		exit;
	}

	if ( 'book_bsm_service' === $action ) {
		if ( ! current_user_can( 'vpdl_manage_customers' ) && ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$customer_id    = absint( $_POST['customer_id'] ?? 0 );
		$service_code   = sanitize_text_field( wp_unslash( $_POST['service_code'] ?? '' ) );
		$custom_desc    = sanitize_text_field( wp_unslash( $_POST['service_sub_desc'] ?? '' ) );
		$notice_type    = sanitize_text_field( wp_unslash( $_POST['notice_type'] ?? '' ) );
		$surveyor_role  = sanitize_text_field( wp_unslash( $_POST['surveyor_role'] ?? 'Agreed Surveyor' ) );
		$adjoining_name = sanitize_text_field( wp_unslash( $_POST['adjoining_name'] ?? '' ) );
		$adjoining_addr = sanitize_text_field( wp_unslash( $_POST['adjoining_address'] ?? '' ) );
		$soc_ref        = sanitize_text_field( wp_unslash( $_POST['soc_ref'] ?? '' ) );
		$raw_notes      = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
		$default_bsm_dt = gmdate( 'Y-m-d', strtotime( '+14 days', strtotime( $today ) ) );
		$followup       = vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $default_bsm_dt );

		if ( $customer_id <= 0 || empty( $service_code ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'bsm', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}

		$final_service_title = 'Building Survey (' . $service_code . ')' . ( ! empty( $custom_desc ) ? ' - ' . $custom_desc : '' );
		$full_notes          = '';
		if ( ! empty( $notice_type ) ) {
			$full_notes .= '[Notice: ' . $notice_type . "] \n";
		}
		$full_notes .= '[Surveyor Role: ' . $surveyor_role . "] \n";
		if ( ! empty( $adjoining_name ) ) {
			$full_notes .= '[Adjoining Owner: ' . $adjoining_name . "] \n";
		}
		if ( ! empty( $adjoining_addr ) ) {
			$full_notes .= '[Adjoining Property: ' . $adjoining_addr . "] \n";
		}
		if ( ! empty( $soc_ref ) ) {
			$full_notes .= '[SoC Reference: ' . $soc_ref . "] \n";
		}
		$full_notes .= $raw_notes;

		$wpdb->insert(
			$t_inq,
			array(
				'customer_id'        => $customer_id,
				'service_category'   => $final_service_title,
				'notes'              => $full_notes,
				'status'             => 'Notices Prepared',
				'next_followup_date' => $followup,
				'created_by'         => wp_get_current_user()->display_name,
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s' )
		);

		wp_safe_redirect( add_query_arg( array( 'view' => 'bsm', 'msg' => 'case_booked' ), $base_url ) );
		exit;
	}

	if ( in_array( $action, array( 'add_pdm_tariff', 'add_sdm_tariff', 'add_pmc_tariff', 'add_bsm_tariff', 'add_service_tariff' ), true ) ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$is_global_srv = ( 'add_service_tariff' === $action );
		$allowed_cats  = array( 'PDM', 'SDM', 'PMC', 'BSM' );
		if ( $is_global_srv ) {
			$raw_cat  = strtoupper( sanitize_text_field( wp_unslash( $_POST['category'] ?? 'PDM' ) ) );
			$category = in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : 'PDM';
			$ret_view = 'services';
		} else {
			$category = strtoupper( str_replace( array( 'add_', '_tariff' ), '', $action ) );
			$ret_view = strtolower( $category );
		}
		$code = strtoupper( sanitize_text_field( wp_unslash( $_POST['code'] ?? '' ) ) );
		$desc = sanitize_text_field( wp_unslash( $_POST['description'] ?? '' ) );
		$fee  = round( max( 0, floatval( $_POST['fee'] ?? 0.00 ) ), 2 );

		if ( empty( $code ) || empty( $desc ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => $ret_view, 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}
		$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_services} WHERE category = %s AND code = %s AND description = %s", $category, $code, $desc ) );
		if ( ! $exists ) {
			$wpdb->insert(
				$t_services,
				array(
					'category'    => $category,
					'code'        => $code,
					'description' => $desc,
					'fee'         => $fee,
				),
				array( '%s', '%s', '%s', '%f' )
			);
			wp_safe_redirect( add_query_arg( array( 'view' => $ret_view, 'msg' => 'tariff_added' ), $base_url ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'view' => $ret_view, 'msg' => 'tariff_exists' ), $base_url ) );
		}
		exit;
	}

	if ( in_array( $action, array( 'update_pdm_tariff', 'update_sdm_tariff', 'update_pmc_tariff', 'update_bsm_tariff', 'update_service_tariff' ), true ) ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$is_global_srv = ( 'update_service_tariff' === $action );
		$allowed_cats  = array( 'PDM', 'SDM', 'PMC', 'BSM' );
		$service_id    = absint( $_POST['service_id'] ?? 0 );
		$desc          = sanitize_text_field( wp_unslash( $_POST['description'] ?? '' ) );
		$fee           = round( max( 0, floatval( $_POST['fee'] ?? 0.00 ) ), 2 );

		if ( $is_global_srv ) {
			$raw_cat  = strtoupper( sanitize_text_field( wp_unslash( $_POST['category'] ?? 'PDM' ) ) );
			$category = in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : 'PDM';
			$ret_view = 'services';
		} else {
			$category = strtoupper( str_replace( array( 'update_', '_tariff' ), '', $action ) );
			$ret_view = strtolower( $category );
		}
		if ( $service_id > 0 && ! empty( $desc ) ) {
			$wpdb->update(
				$t_services,
				array(
					'category'    => $category,
					'description' => $desc,
					'fee'         => $fee,
				),
				array( 'id' => $service_id ),
				array( '%s', '%s', '%f' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( add_query_arg( array( 'view' => $ret_view, 'msg' => 'tariff_updated' ), $base_url ) );
		exit;
	}

	if ( in_array( $action, array( 'delete_pdm_tariff', 'delete_sdm_tariff', 'delete_pmc_tariff', 'delete_bsm_tariff', 'delete_service_tariff' ), true ) ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$is_global_srv = ( 'delete_service_tariff' === $action );
		$service_id    = absint( $_POST['service_id'] ?? 0 );
		$ret_view      = $is_global_srv ? 'services' : strtolower( str_replace( array( 'delete_', '_tariff' ), '', $action ) );
		if ( $service_id > 0 ) {
			$wpdb->delete( $t_services, array( 'id' => $service_id ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => $ret_view, 'msg' => 'tariff_deleted' ), $base_url ) );
		exit;
	}

	$allowed_team_roles = array( 'administrator', 'vpdl_manager', 'vpdl_salesman' );

	if ( 'switch_team_role' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$target_uid = absint( $_POST['target_user_id'] ?? 0 );
		$new_role   = sanitize_key( wp_unslash( $_POST['new_role'] ?? 'vpdl_salesman' ) );
		if ( $target_uid > 0 && in_array( $new_role, $allowed_team_roles, true ) ) {
			if ( $target_uid === get_current_user_id() && 'administrator' !== $new_role ) {
				wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'err_self_demote' ), $base_url ) );
				exit;
			}
			vpdl_sync_user_caps( $target_uid, $new_role );
			wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'role_switched' ), $base_url ) );
			exit;
		}
	}

	if ( 'toggle_account_status' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$target_uid = absint( $_POST['target_user_id'] ?? 0 );
		if ( $target_uid > 0 && $target_uid !== get_current_user_id() ) {
			$current_status = get_user_meta( $target_uid, 'vpdl_account_status', true ) ?: 'active';
			$new_status     = ( 'active' === $current_status ) ? 'suspended' : 'active';
			update_user_meta( $target_uid, 'vpdl_account_status', $new_status );
			$code_msg = ( 'suspended' === $new_status ) ? 'account_suspended' : 'account_reinstated';
			wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => $code_msg ), $base_url ) );
			exit;
		}
	}

	if ( 'create_team_member' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$username      = sanitize_user( wp_unslash( $_POST['user_login'] ?? '' ) );
		$email         = sanitize_email( wp_unslash( $_POST['user_email'] ?? '' ) );
		$password      = trim( (string) wp_unslash( $_POST['user_pass'] ?? '' ) );
		$fullname      = sanitize_text_field( wp_unslash( $_POST['display_name'] ?? '' ) );
		$job_title     = sanitize_text_field( wp_unslash( $_POST['job_title'] ?? 'Specialist' ) );
		$phone         = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$accreditation = sanitize_text_field( wp_unslash( $_POST['accreditation'] ?? '' ) );
		$role          = sanitize_key( wp_unslash( $_POST['user_role'] ?? 'vpdl_salesman' ) );

		if ( ! in_array( $role, $allowed_team_roles, true ) ) {
			$role = 'vpdl_salesman';
		}
		if ( empty( $username ) || ! is_email( $email ) || empty( $password ) ) {
			wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'err_missing_data' ), $base_url ) );
			exit;
		}
		$user_id = wp_create_user( $username, $password, $email );
		if ( ! is_wp_error( $user_id ) ) {
			wp_update_user(
				array(
					'ID'           => $user_id,
					'display_name' => ! empty( $fullname ) ? $fullname : $username,
				)
			);
			vpdl_sync_user_caps( $user_id, $role );
			update_user_meta( $user_id, 'vpdl_job_title', $job_title );
			update_user_meta( $user_id, 'vpdl_phone', $phone );
			update_user_meta( $user_id, 'vpdl_accreditation', $accreditation );
			update_user_meta( $user_id, 'vpdl_account_status', 'active' );
			wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'member_created' ), $base_url ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'err_wp_error' ), $base_url ) );
		}
		exit;
	}

	if ( 'update_team_member' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$user_id       = absint( $_POST['user_id'] ?? 0 );
		$fullname      = sanitize_text_field( wp_unslash( $_POST['display_name'] ?? '' ) );
		$email         = sanitize_email( wp_unslash( $_POST['user_email'] ?? '' ) );
		$job_title     = sanitize_text_field( wp_unslash( $_POST['job_title'] ?? '' ) );
		$phone         = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$accreditation = sanitize_text_field( wp_unslash( $_POST['accreditation'] ?? '' ) );
		$role          = sanitize_key( wp_unslash( $_POST['user_role'] ?? 'vpdl_salesman' ) );

		if ( ! in_array( $role, $allowed_team_roles, true ) ) {
			$role = 'vpdl_salesman';
		}
		if ( $user_id > 0 ) {
			$update_data = array( 'ID' => $user_id );
			if ( ! empty( $fullname ) ) {
				$update_data['display_name'] = $fullname;
			}
			if ( is_email( $email ) ) {
				$update_data['user_email'] = $email;
			}
			wp_update_user( $update_data );

			if ( $user_id !== get_current_user_id() || 'administrator' === $role ) {
				vpdl_sync_user_caps( $user_id, $role );
			}
			update_user_meta( $user_id, 'vpdl_job_title', $job_title );
			update_user_meta( $user_id, 'vpdl_phone', $phone );
			update_user_meta( $user_id, 'vpdl_accreditation', $accreditation );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'member_updated' ), $base_url ) );
		exit;
	}

	if ( 'delete_team_member' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$user_id = absint( $_POST['user_id'] ?? 0 );
		if ( $user_id > 0 && $user_id !== get_current_user_id() ) {
			require_once ABSPATH . 'wp-admin/includes/user.php';
			wp_delete_user( $user_id );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'team', 'msg' => 'member_deleted' ), $base_url ) );
		exit;
	}

	if ( 'save_settings' === $action ) {
		if ( ! $is_admin ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$fields = array(
			'business_name'     => array( 'opt' => 'vpdl_business_name', 'clean' => 'sanitize_text_field' ),
			'company_tag'       => array( 'opt' => 'vpdl_company_tag', 'clean' => 'sanitize_text_field' ),
			'currency'          => array( 'opt' => 'vpdl_currency', 'clean' => 'sanitize_text_field' ),
			'vat_rate'          => array( 'opt' => 'vpdl_vat_rate', 'clean' => 'floatval' ),
			'vat_number'        => array( 'opt' => 'vpdl_vat_number', 'clean' => 'sanitize_text_field' ),
			'quote_validity'    => array( 'opt' => 'vpdl_quote_validity', 'clean' => 'absint' ),
			'phone'             => array( 'opt' => 'vpdl_phone', 'clean' => 'sanitize_text_field' ),
			'email'             => array( 'opt' => 'vpdl_email', 'clean' => 'sanitize_email' ),
			'address'           => array( 'opt' => 'vpdl_address', 'clean' => 'sanitize_textarea_field' ),
			'reg_no'            => array( 'opt' => 'vpdl_reg_no', 'clean' => 'sanitize_text_field' ),
			'pi_insurance'      => array( 'opt' => 'vpdl_pi_insurance', 'clean' => 'sanitize_text_field' ),
			'logo_url'          => array( 'opt' => 'vpdl_logo_url', 'clean' => 'esc_url_raw' ),
			'quote_terms'       => array( 'opt' => 'vpdl_quote_terms', 'clean' => 'sanitize_textarea_field' ),
			'bank_name'         => array( 'opt' => 'vpdl_bank_name', 'clean' => 'sanitize_text_field' ),
			'bank_account_name' => array( 'opt' => 'vpdl_bank_account_name', 'clean' => 'sanitize_text_field' ),
			'bank_account_no'   => array( 'opt' => 'vpdl_bank_account_no', 'clean' => 'sanitize_text_field' ),
			'bank_sort_code'    => array( 'opt' => 'vpdl_bank_sort_code', 'clean' => 'sanitize_text_field' ),
			'bank_iban'         => array( 'opt' => 'vpdl_bank_iban', 'clean' => 'sanitize_text_field' ),
			'bank_swift'        => array( 'opt' => 'vpdl_bank_swift', 'clean' => 'sanitize_text_field' ),
			'smtp_host'         => array( 'opt' => 'vpdl_smtp_host', 'clean' => 'sanitize_text_field' ),
			'smtp_port'         => array( 'opt' => 'vpdl_smtp_port', 'clean' => 'absint' ),
			'smtp_secure'       => array( 'opt' => 'vpdl_smtp_secure', 'clean' => 'sanitize_text_field' ),
			'smtp_user'         => array( 'opt' => 'vpdl_smtp_user', 'clean' => 'sanitize_text_field' ),
			'theme_origin_url'  => array( 'opt' => 'vpdl_theme_origin_url', 'clean' => 'esc_url_raw' ),
			'api_secret_key'    => array( 'opt' => 'vpdl_api_secret_key', 'clean' => 'sanitize_text_field' ),
		);
		foreach ( $fields as $post_key => $cfg ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				$raw = wp_unslash( $_POST[ $post_key ] );
				if ( 'api_secret_key' === $post_key && '' === trim( (string) $raw ) ) {
					continue;
				}
				update_option( $cfg['opt'], call_user_func( $cfg['clean'], $raw ) );
			}
		}
		if ( isset( $_POST['smtp_pass'] ) && '' !== trim( (string) wp_unslash( $_POST['smtp_pass'] ) ) ) {
			update_option( 'vpdl_smtp_pass', sanitize_text_field( wp_unslash( $_POST['smtp_pass'] ) ) );
		}
		wp_safe_redirect( add_query_arg( array( 'view' => 'settings', 'msg' => 'settings_saved' ), $base_url ) );
		exit;
	}
	// phpcs:enable
}

/**
 * 8. Hardened Invoice Status Update & Quotes GET Actions Router
 */
add_action( 'admin_init', 'vpdl_handle_invoice_status_update' );
function vpdl_handle_invoice_status_update() {
	if ( ! isset( $_POST['vpdl_action'] ) || 'update_payment_status' !== $_POST['vpdl_action'] ) {
		return;
	}
	check_admin_referer( 'vpdl_secure_action', 'vpdl_action_nonce' );
	if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
	}
	global $wpdb;
	$t_inv          = $wpdb->prefix . 'vpdl_invoices';
	$invoice_id     = isset( $_POST['invoice_id'] ) ? absint( $_POST['invoice_id'] ) : 0;
	$payment_status = isset( $_POST['payment_status'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_status'] ) ) : 'Unpaid';

	if ( $invoice_id > 0 && in_array( $payment_status, array( 'Unpaid', 'Paid', 'Cancelled' ), true ) ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->update( $t_inv, array( 'payment_status' => $payment_status ), array( 'id' => $invoice_id ), array( '%s' ), array( '%d' ) );
		if ( 'Paid' === $payment_status ) {
			vpdl_generate_receipt_for_invoice( $invoice_id, 'Bank Settlement', 'Invoice ' );
		} else {
			vpdl_revoke_receipt_for_invoice( $invoice_id );
		}
	}
	wp_safe_redirect( add_query_arg( array( 'page' => 'vpdl', 'view' => 'invoices', 'msg' => 'status_updated' ), admin_url( 'admin.php' ) ) );
	exit;
}

add_action( 'admin_init', 'vpdl_handle_quote_get_actions' );
function vpdl_handle_quote_get_actions() {
	if ( ! isset( $_GET['page'], $_GET['view'], $_GET['action'], $_GET['quote_id'] ) || 'vpdl' !== $_GET['page'] || 'quotes' !== $_GET['view'] ) {
		return;
	}
	$action = sanitize_key( wp_unslash( $_GET['action'] ) );
	if ( ! in_array( $action, array( 'update_status', 'convert_invoice', 'delete_quote' ), true ) ) {
		return;
	}

	global $wpdb;
	$t_quotes = $wpdb->prefix . 'vpdl_quotations';
	$t_inv    = $wpdb->prefix . 'vpdl_invoices';
	$base_url = admin_url( 'admin.php?page=vpdl&view=quotes' );
	$inv_base = admin_url( 'admin.php?page=vpdl&view=invoices' );
	$qid      = absint( $_GET['quote_id'] );

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	if ( 'update_status' === $action ) {
		check_admin_referer( 'vpdl_quote_status_nonce' );
		if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$new_status = isset( $_GET['new_status'] ) ? sanitize_key( wp_unslash( $_GET['new_status'] ) ) : '';
		$allowed    = array( 'Draft', 'Sent', 'Accepted', 'Rejected', 'Invoiced' );
		$normalized = ucfirst( strtolower( $new_status ) );
		if ( $qid > 0 && in_array( $normalized, $allowed, true ) ) {
			$wpdb->update( $t_quotes, array( 'status' => $normalized ), array( 'id' => $qid ), array( '%s' ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'msg' => 'status_updated' ), $base_url ) );
		exit;
	}

	if ( 'convert_invoice' === $action ) {
		check_admin_referer( 'vpdl_quote_convert_nonce' );
		if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		$quote = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_quotes} WHERE id = %d", $qid ) );
		if ( $quote ) {
			$existing_inv = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_inv} WHERE quote_id = %d", $qid ) );
			if ( $existing_inv ) {
				wp_safe_redirect( add_query_arg( array( 'invoice_id' => $existing_inv, 'msg' => 'inv_exists' ), $inv_base ) );
				exit;
			}
			$inv_number = 'VPDL-INV-' . strtoupper( current_time( 'Ym' ) ) . '-' . wp_rand( 1000, 9999 );
			$token      = wp_generate_password( 32, false, false );
			$wpdb->insert(
				$t_inv,
				array(
					'invoice_number' => $inv_number,
					'quote_id'       => $quote->id,
					'customer_id'    => $quote->customer_id,
					'items_json'     => $quote->items_json,
					'subtotal'       => $quote->subtotal,
					'vat_amount'     => $quote->vat_amount,
					'grand_total'    => $quote->grand_total,
					'payment_status' => 'Unpaid',
					'access_token'   => $token,
					'created_by'     => wp_get_current_user()->display_name,
				),
				array( '%s', '%d', '%d', '%s', '%f', '%f', '%f', '%s', '%s', '%s' )
			);
			$wpdb->update( $t_quotes, array( 'status' => 'Invoiced' ), array( 'id' => $quote->id ), array( '%s' ), array( '%d' ) );
			wp_safe_redirect( add_query_arg( array( 'msg' => 'invoice_created' ), $inv_base ) );
			exit;
		}
	}

	if ( 'delete_quote' === $action ) {
		check_admin_referer( 'vpdl_quote_delete_nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
		}
		if ( $qid > 0 ) {
			$wpdb->delete( $t_quotes, array( 'id' => $qid ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'msg' => 'quote_deleted' ), $base_url ) );
		exit;
	}
	// phpcs:enable
}

/**
 * 9. Ledger CSV Export
 */
add_action( 'admin_init', 'vpdl_handle_ledger_csv_export' );
function vpdl_handle_ledger_csv_export() {
	if ( ! isset( $_GET['view'], $_GET['export_ledger_csv'] ) || ( 'accounts' !== $_GET['view'] && 'receipts' !== $_GET['view'] ) ) {
		return;
	}
	check_admin_referer( 'vpdl_export_ledger' );
	if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
		wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
	}
	global $wpdb;
	$t_accounts = $wpdb->prefix . 'vpdl_accounts';
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$entries = $wpdb->get_results( "SELECT * FROM {$t_accounts} ORDER BY entry_date DESC, id DESC" );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=VPDL-Fiscal-Ledger-' . sanitize_file_name( current_time( 'Y-m-d' ) ) . '.csv' );

	$output = fopen( 'php://output', 'w' );
	fwrite( $output, "\xEF\xBB\xBF" );
	fputcsv( $output, array( 'Transaction ID', 'Date', 'Type', 'Title / Payee', 'Amount (Ex. VAT)', 'Claimable / Collected VAT', 'Gross Amount', 'Reference' ) );
	foreach ( $entries as $row ) {
		$gross = (float) $row->amount + (float) $row->vat_collected;
		fputcsv(
			$output,
			array(
				$row->id,
				$row->entry_date,
				$row->type,
				$row->title,
				number_format( (float) $row->amount, 2, '.', '' ),
				number_format( (float) $row->vat_collected, 2, '.', '' ),
				number_format( $gross, 2, '.', '' ),
				$row->reference_id,
			)
		);
	}
	fclose( $output );
	exit;
}

/**
 * 10. Suspended Staff Guard
 */
add_filter( 'authenticate', 'vpdl_block_suspended_staff', 40, 3 );
function vpdl_block_suspended_staff( $user ) {
	if ( is_a( $user, 'WP_User' ) ) {
		$status = get_user_meta( $user->ID, 'vpdl_account_status', true );
		if ( 'suspended' === $status ) {
			return new WP_Error( 'account_suspended', __( '<strong>ACCESS REVOKED</strong>: Your VPDL staff account has been suspended by the administrator.', 'vpdl-management' ) );
		}
	}
	return $user;
}

/**
 * 11. Public Token View Route (Accessible Across Subdomains)
 */
add_action( 'template_redirect', 'vpdl_handle_public_token_view' );
function vpdl_handle_public_token_view() {
	if ( ! isset( $_GET['vpdl_view'], $_GET['token'] ) ) {
		return;
	}

	global $wpdb;
	$type  = sanitize_key( wp_unslash( $_GET['vpdl_view'] ) );
	$token = sanitize_text_field( wp_unslash( $_GET['token'] ) );

	if ( ! preg_match( '/^[A-Za-z0-9]{32,64}$/', $token ) ) {
		wp_die( esc_html__( 'Invalid document token structure.', 'vpdl-management' ), 400 );
	}

	$valid_types = array(
		'quote'   => $wpdb->prefix . 'vpdl_quotations',
		'invoice' => $wpdb->prefix . 'vpdl_invoices',
		'receipt' => $wpdb->prefix . 'vpdl_receipts',
	);

	if ( ! array_key_exists( $type, $valid_types ) ) {
		return;
	}

	$table = $valid_types[ $type ];
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$record = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE access_token = %s", $token ) );

	if ( ! $record ) {
		wp_die( esc_html__( 'Invalid or expired document token.', 'vpdl-management' ), 404 );
	}

	nocache_headers();

	$flat_template      = VPDL_PATH . 'views/public-' . $type . '.php';
	$subfolder_template = VPDL_PATH . 'views/' . $type . 's/public-' . $type . '.php';

	if ( file_exists( $flat_template ) ) {
		include $flat_template;
		exit;
	} elseif ( file_exists( $subfolder_template ) ) {
		include $subfolder_template;
		exit;
	}
}