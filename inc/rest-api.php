<?php
/**
 * VPDL REST API Bridge: Share Pulse Data & Fetch Theme Data
 * File: inc/rest-api.php
 *
 * @package VPDLManagement
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', 'vpdl_pulse_register_rest_routes' );
function vpdl_pulse_register_rest_routes() {
	register_rest_route(
		'pulse/v1',
		'/pulse-data',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'vpdl_pulse_get_data_callback',
			'permission_callback' => 'vpdl_pulse_verify_api_key',
			'args'                => array(
				'resource' => array(
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_key',
				),
				'limit'    => array(
					'type'              => 'integer',
					'default'           => 20,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}

/**
 * Verify shared API key for incoming requests from planning.vpdl.co.uk.
 *
 * @param WP_REST_Request $request REST request object.
 * @return bool|WP_Error
 */
function vpdl_pulse_verify_api_key( $request ) {
	$provided = $request->get_header( 'x-vpdl-api-key' );
	if ( empty( $provided ) ) {
		$provided = $request->get_param( 'api_key' );
	}

	$expected = defined( 'VPDL_SHARED_API_KEY' ) ? (string) VPDL_SHARED_API_KEY : '';
	if ( empty( $expected ) || empty( $provided ) || ! hash_equals( $expected, (string) $provided ) ) {
		return new WP_Error(
			'pulse_api_forbidden',
			__( 'Invalid or missing shared API key.', 'vpdl-management' ),
			array( 'status' => 403 )
		);
	}

	return true;
}

/**
 * Return Pulse CRM metrics and records for the Planning theme.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response
 */
function vpdl_pulse_get_data_callback( $request ) {
	global $wpdb;

	$resource = sanitize_key( (string) $request->get_param( 'resource' ) );
	$limit    = max( 1, min( 100, (int) $request->get_param( 'limit' ) ) );

	$t_cust     = $wpdb->prefix . 'vpdl_customers';
	$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_receipts = $wpdb->prefix . 'vpdl_receipts';
	$t_inq      = $wpdb->prefix . 'vpdl_inquiries';
	$t_services = $wpdb->prefix . 'vpdl_services';

	$payload = array(
		'source_site' => home_url(),
		'plugin'      => 'VPDL Project Management & CRM OS',
		'version'     => defined( 'VPDL_VERSION' ) ? VPDL_VERSION : '1.2.0',
		'currency'    => (string) get_option( 'vpdl_currency', '£' ),
		'vat_rate'    => (float) get_option( 'vpdl_vat_rate', 20.00 ),
		'fetched_at'  => current_time( 'c' ),
	);

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	if ( in_array( $resource, array( 'all', 'counts' ), true ) && function_exists( 'vpdl_get_dashboard_counts' ) ) {
		$payload['counts'] = vpdl_get_dashboard_counts();
	}

	if ( in_array( $resource, array( 'all', 'quotes' ), true ) ) {
		$payload['quotations'] = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT q.id, q.quote_number, q.customer_id, c.name AS customer_name, q.total_sqm, q.subtotal, q.vat_amount, q.grand_total, q.status, q.created_at
				 FROM {$t_quotes} q
				 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
				 ORDER BY q.id DESC
				 LIMIT %d",
				$limit
			)
		);
	}

	if ( in_array( $resource, array( 'all', 'invoices' ), true ) ) {
		$payload['invoices'] = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT i.id, i.invoice_number, i.quote_id, i.customer_id, c.name AS customer_name, i.subtotal, i.vat_amount, i.grand_total, i.payment_status, i.created_at
				 FROM {$t_inv} i
				 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
				 ORDER BY i.id DESC
				 LIMIT %d",
				$limit
			)
		);
	}

	if ( in_array( $resource, array( 'all', 'receipts' ), true ) ) {
		$payload['receipts'] = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT r.id, r.receipt_number, r.invoice_id, r.customer_id, c.name AS customer_name, r.amount_paid, r.payment_method, r.payment_reference, r.paid_date
				 FROM {$t_receipts} r
				 LEFT JOIN {$t_cust} c ON r.customer_id = c.id
				 ORDER BY r.id DESC
				 LIMIT %d",
				$limit
			)
		);
	}

	if ( in_array( $resource, array( 'all', 'inquiries' ), true ) ) {
		$payload['inquiries'] = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT q.id, q.customer_id, c.name AS customer_name, c.postcode, q.service_category, q.status, q.next_followup_date, q.created_at
				 FROM {$t_inq} q
				 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
				 ORDER BY q.id DESC
				 LIMIT %d",
				$limit
			)
		);
	}

	if ( in_array( $resource, array( 'all', 'services' ), true ) ) {
		$payload['services'] = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, category, code, description, fee
				 FROM {$t_services}
				 ORDER BY category ASC, id ASC
				 LIMIT %d",
				$limit
			)
		);
	}
	// phpcs:enable

	return new WP_REST_Response( $payload, 200 );
}

if ( ! function_exists( 'vpdl_fetch_data_from_theme' ) ) {
	/**
	 * Fetch data from planning.vpdl.co.uk REST API (/wp-json/planning/v1/theme-data).
	 *
	 * @param string $post_type     Optional post type filter (e.g. 'page', 'post').
	 * @param bool   $force_refresh Bypass transient cache if true.
	 * @param int    $per_page      Items per page (default 100).
	 * @return array|WP_Error
	 */
	function vpdl_fetch_data_from_theme( $post_type = '', $force_refresh = false, $per_page = 100 ) {
		$theme_base_url = defined( 'VPDL_PLANNING_SITE_URL' )
			? untrailingslashit( VPDL_PLANNING_SITE_URL )
			: 'https://planning.vpdl.co.uk';

		$api_key = defined( 'VPDL_SHARED_API_KEY' ) ? (string) VPDL_SHARED_API_KEY : '';
		if ( empty( $api_key ) ) {
			return new WP_Error( 'missing_api_key', __( 'VPDL_SHARED_API_KEY is not defined in wp-config.php.', 'vpdl-management' ) );
		}

		$query_args = array(
			'per_page' => max( 1, min( 100, (int) $per_page ) ),
			'page'     => 1,
		);
		if ( ! empty( $post_type ) ) {
			$query_args['post_type'] = sanitize_key( $post_type );
		}

		$url       = add_query_arg( $query_args, $theme_base_url . '/wp-json/planning/v1/theme-data' );
		$cache_key = 'vpdl_theme_items_' . md5( $url );

		if ( ! $force_refresh ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached ) {
				return $cached;
			}
		}

		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 15,
				'headers' => array(
					'X-VPDL-API-Key' => $api_key,
					'Accept'         => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( $code < 200 || $code >= 300 || ! is_array( $body ) ) {
			return new WP_Error(
				'theme_api_error',
				sprintf( __( 'Theme API returned status %d.', 'vpdl-management' ), (int) $code ),
				array( 'status' => $code, 'body' => $body )
			);
		}

		set_transient( $cache_key, $body, 60 );
		return $body;
	}
}