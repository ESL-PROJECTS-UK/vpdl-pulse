<?php
/**
 * VPDL REST API Bridge: Share Pulse Data, Receive Theme Leads & Fetch Theme Data
 * File: inc/rest-api.php
 *
 * @package VPDLManagement
 * @version 1.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve shared API key from wp-config constant or VPDL settings option.
 *
 * @return string
 */
function vpdl_pulse_resolve_shared_api_key() {
	if ( defined( 'VPDL_SHARED_API_KEY' ) && '' !== trim( (string) VPDL_SHARED_API_KEY ) ) {
		return (string) VPDL_SHARED_API_KEY;
	}
	if ( function_exists( 'vpdl_get_api_secret_key' ) ) {
		return vpdl_get_api_secret_key();
	}
	return (string) get_option( 'vpdl_api_secret_key', '' );
}

/**
 * Resolve target Planning/Theme subdomain URL.
 *
 * @return string
 */
function vpdl_pulse_resolve_theme_base_url() {
	if ( defined( 'VPDL_PLANNING_SITE_URL' ) && '' !== trim( (string) VPDL_PLANNING_SITE_URL ) ) {
		return untrailingslashit( esc_url_raw( (string) VPDL_PLANNING_SITE_URL ) );
	}
	$saved_origin = (string) get_option( 'vpdl_theme_origin_url', '' );
	if ( '' !== trim( $saved_origin ) ) {
		return untrailingslashit( esc_url_raw( $saved_origin ) );
	}
	return 'https://planning.vpdl.co.uk';
}

add_action( 'rest_api_init', 'vpdl_pulse_register_rest_routes' );
function vpdl_pulse_register_rest_routes() {
	// 1. Read Pulse CRM metrics, quotes, invoices, receipts, tariffs & dynamic website CMS data for the Theme subdomain.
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

	// 2. Receive leads / quote calculator estimates / enquiries submitted from the Theme subdomain.
	register_rest_route(
		'pulse/v1',
		'/intake',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'vpdl_pulse_receive_intake_callback',
			'permission_callback' => 'vpdl_pulse_verify_api_key',
		)
	);
}

/**
 * Verify shared API key via HTTP X-VPDL-API-Key header for incoming requests from Theme subdomain.
 *
 * @param WP_REST_Request $request REST request object.
 * @return bool|WP_Error
 */
function vpdl_pulse_verify_api_key( $request ) {
	$provided = (string) $request->get_header( 'x-vpdl-api-key' );
	$expected = vpdl_pulse_resolve_shared_api_key();

	if ( '' === $expected || '' === $provided || ! hash_equals( $expected, $provided ) ) {
		return new WP_Error(
			'pulse_api_forbidden',
			__( 'Invalid or missing X-VPDL-API-Key header.', 'vpdl-management' ),
			array( 'status' => 403 )
		);
	}

	return true;
}

/**
 * Return Pulse CRM metrics, records, and dynamic website CMS payloads for the Planning theme.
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
		'version'     => defined( 'VPDL_VERSION' ) ? VPDL_VERSION : '1.4.0',
		'currency'    => (string) get_option( 'vpdl_currency', '£' ),
		'vat_rate'    => (float) get_option( 'vpdl_vat_rate', 20.00 ),
		'logo_url'    => function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : '',
		'fetched_at'  => current_time( 'c' ),
	);

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	if ( in_array( $resource, array( 'all', 'counts' ), true ) && function_exists( 'vpdl_get_dashboard_counts' ) ) {
		$payload['counts'] = vpdl_get_dashboard_counts();
	}

	if ( in_array( $resource, array( 'all', 'quotes' ), true ) ) {
		$quotes = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT q.id, q.quote_number, q.customer_id, c.name AS customer_name, q.total_sqm, q.subtotal, q.vat_amount, q.grand_total, q.status, q.access_token, q.created_at
				 FROM {$t_quotes} q
				 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
				 ORDER BY q.id DESC
				 LIMIT %d",
				$limit
			)
		);
		if ( is_array( $quotes ) ) {
			foreach ( $quotes as $q ) {
				$q->view_url = add_query_arg(
					array(
						'vpdl_view' => 'quote',
						'token'     => $q->access_token,
					),
					home_url( '/' )
				);
			}
		}
		$payload['quotations'] = $quotes;
	}

	if ( in_array( $resource, array( 'all', 'invoices' ), true ) ) {
		$invoices = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT i.id, i.invoice_number, i.quote_id, i.customer_id, c.name AS customer_name, i.subtotal, i.vat_amount, i.grand_total, i.payment_status, i.access_token, i.created_at
				 FROM {$t_inv} i
				 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
				 ORDER BY i.id DESC
				 LIMIT %d",
				$limit
			)
		);
		if ( is_array( $invoices ) ) {
			foreach ( $invoices as $inv ) {
				$inv->view_url = add_query_arg(
					array(
						'vpdl_view' => 'invoice',
						'token'     => $inv->access_token,
					),
					home_url( '/' )
				);
			}
		}
		$payload['invoices'] = $invoices;
	}

	if ( in_array( $resource, array( 'all', 'receipts' ), true ) ) {
		$receipts = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT r.id, r.receipt_number, r.invoice_id, r.customer_id, c.name AS customer_name, r.amount_paid, r.payment_method, r.payment_reference, r.paid_date, r.access_token
				 FROM {$t_receipts} r
				 LEFT JOIN {$t_cust} c ON r.customer_id = c.id
				 ORDER BY r.id DESC
				 LIMIT %d",
				$limit
			)
		);
		if ( is_array( $receipts ) ) {
			foreach ( $receipts as $rec ) {
				$rec->view_url = add_query_arg(
					array(
						'vpdl_view' => 'receipt',
						'token'     => $rec->access_token,
					),
					home_url( '/' )
				);
			}
		}
		$payload['receipts'] = $receipts;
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

	// =========================================================
	// DYNAMIC WEBSITE CMS PAYLOADS (Cross-Subdomain Sync)
	// =========================================================

	// A. Quote Calculator Settings & Repeaters.
	if ( in_array( $resource, array( 'all', 'calculator' ), true ) ) {
		$calc_keys = array(
			'calc_phone_display',
			'calc_phone_link',
			'calc_consult_url',
			'calc_resources_url',
			'calc_projects_url',
			'calc_hero_kicker',
			'calc_hero_title',
			'calc_hero_lead',
			'calc_step1_badge',
			'calc_step1_title',
			'calc_step1_subtext',
			'calc_step2_badge',
			'calc_step2_title',
			'calc_step2_subtext',
			'calc_step3_badge',
			'calc_step3_title',
			'calc_step3_subtext',
			'calc_currency',
			'calc_vat_rate',
			'calc_area_min',
			'calc_area_max',
			'calc_area_step',
			'calc_area_default',
			'calc_area_min_label',
			'calc_area_mid_label',
			'calc_area_max_label',
			'calc_submit_btn_text',
			'calc_summary_kicker',
			'calc_summary_title',
			'calculator_note',
			'calc_guarantee_title',
			'calc_guarantee_desc',
			'calc_guidance_tag',
			'calc_guidance_title',
			'calc_guidance_desc',
			'calc_stats',
			'calc_typologies',
			'calc_disciplines',
		);

		$calculator_data = array();
		foreach ( $calc_keys as $ck ) {
			$val = get_option( 'vpdl_web_' . $ck, null );
			if ( null !== $val && false !== $val && '' !== $val ) {
				$calculator_data[ $ck ] = $val;
			}
		}
		$payload['calculator'] = $calculator_data;
	}

	// B. Careers List.
	if ( in_array( $resource, array( 'all', 'careers' ), true ) ) {
		$careers = get_option( 'vpdl_web_careers_list', array() );
		$payload['careers'] = is_array( $careers ) ? array_values( $careers ) : array();
	}

	// C. Projects Portfolio, Stats, Gallery & Regional Hubs.
	if ( in_array( $resource, array( 'all', 'projects' ), true ) ) {
		$projects = get_option( 'vpdl_web_projects_list', array() );
		$payload['projects_data'] = array(
			'projects'      => is_array( $projects ) ? array_values( $projects ) : array(),
			'stats'         => (array) get_option( 'vpdl_web_proj_stats', array() ),
			'gallery'       => (array) get_option( 'vpdl_web_proj_gallery', array() ),
			'hubs'          => (array) get_option( 'vpdl_web_proj_hubs', array() ),
			'hero_kicker'   => (string) get_option( 'vpdl_web_proj_hero_kicker', '' ),
			'hero_title'    => (string) get_option( 'vpdl_web_proj_hero_title', '' ),
			'hero_lead'     => (string) get_option( 'vpdl_web_proj_hero_lead', '' ),
			'map_embed_url' => (string) get_option( 'vpdl_web_proj_map_embed_url', '' ),
		);
	}

	// D. Services Directory, Tariffs & FAQs.
	if ( in_array( $resource, array( 'all', 'services' ), true ) ) {
		$srv_list = get_option( 'vpdl_web_services_list', array() );
		$payload['services_data'] = array(
			'services'      => is_array( $srv_list ) ? array_values( $srv_list ) : array(),
			'tariffs'       => (array) get_option( 'vpdl_web_srv_tariffs', array() ),
			'faqs'          => (array) get_option( 'vpdl_web_srv_faqs', array() ),
			'hero_tag'      => (string) get_option( 'vpdl_web_srv_hero_tag', '' ),
			'hero_title'    => (string) get_option( 'vpdl_web_srv_hero_title', '' ),
			'hero_lead'     => (string) get_option( 'vpdl_web_srv_hero_lead', '' ),
			'phone_display' => (string) get_option( 'vpdl_web_srv_phone_display', '' ),
			'phone_link'    => (string) get_option( 'vpdl_web_srv_phone_link', '' ),
			'hours'         => (string) get_option( 'vpdl_web_srv_hours', '' ),
		);
	}

	return new WP_REST_Response( $payload, 200 );
}

/**
 * Receive cross-subdomain lead / calculator quote / consultation intake from Theme subdomain.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function vpdl_pulse_receive_intake_callback( $request ) {
	global $wpdb;

	$params = $request->get_json_params();
	if ( ! is_array( $params ) || empty( $params ) ) {
		$params = $request->get_body_params();
	}

	$name     = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
	$phone    = sanitize_text_field( (string) ( $params['phone'] ?? '' ) );
	$email    = sanitize_email( (string) ( $params['email'] ?? '' ) );
	$address  = sanitize_textarea_field( (string) ( $params['site_address'] ?? ( $params['location'] ?? '' ) ) );
	$postcode = strtoupper( sanitize_text_field( (string) ( $params['postcode'] ?? '' ) ) );
	$service  = sanitize_text_field( (string) ( $params['service_category'] ?? 'Website Enquiry' ) );
	$notes    = sanitize_textarea_field( (string) ( $params['notes'] ?? '' ) );
	$source   = sanitize_text_field( (string) ( $params['lead_source'] ?? 'Planning Theme Bridge' ) );

	if ( '' === $name || '' === $phone ) {
		return new WP_Error(
			'vpdl_intake_invalid',
			__( 'Client name and phone number are required.', 'vpdl-management' ),
			array( 'status' => 400 )
		);
	}

	$t_cust = $wpdb->prefix . 'vpdl_customers';
	$t_inq  = $wpdb->prefix . 'vpdl_inquiries';

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$existing_id = 0;
	if ( '' !== $email && is_email( $email ) ) {
		$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_cust} WHERE email = %s LIMIT 1", $email ) );
	}
	if ( $existing_id <= 0 ) {
		$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t_cust} WHERE phone = %s LIMIT 1", $phone ) );
	}

	if ( $existing_id > 0 ) {
		$customer_id = $existing_id;
	} else {
		$wpdb->insert(
			$t_cust,
			array(
				'name'         => $name,
				'email'        => $email,
				'phone'        => $phone,
				'site_address' => $address,
				'postcode'     => $postcode,
				'client_type'  => 'Homeowner',
				'lead_source'  => $source,
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);
		$customer_id = (int) $wpdb->insert_id;
	}

	$wpdb->insert(
		$t_inq,
		array(
			'customer_id'      => $customer_id,
			'service_category' => $service,
			'notes'            => $notes,
			'status'           => 'New',
			'created_by'       => 'Theme Web Bridge',
		),
		array( '%d', '%s', '%s', '%s', '%s' )
	);
	$inquiry_id = (int) $wpdb->insert_id;
	// phpcs:enable

	return new WP_REST_Response(
		array(
			'success'     => true,
			'customer_id' => $customer_id,
			'inquiry_id'  => $inquiry_id,
			'recorded_at' => current_time( 'c' ),
		),
		201
	);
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
		$theme_base_url = vpdl_pulse_resolve_theme_base_url();
		$api_key        = vpdl_pulse_resolve_shared_api_key();

		if ( '' === $api_key ) {
			return new WP_Error( 'missing_api_key', __( 'Shared API key is not configured.', 'vpdl-management' ) );
		}

		$query_args = array(
			'per_page' => max( 1, min( 100, (int) $per_page ) ),
			'page'     => 1,
		);
		if ( '' !== trim( (string) $post_type ) ) {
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
				sprintf(
					/* translators: %d: HTTP response status code */
					__( 'Theme API returned status %d.', 'vpdl-management' ),
					(int) $code
				),
				array( 'status' => $code, 'body' => $body )
			);
		}

		set_transient( $cache_key, $body, 60 );
		return $body;
	}
}