<?php
/**
 * VPDL Database Provisioning & Migration Handler
 * File: inc/database.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Syncs official VPDL company, bank, and budget VAT default options.
 *
 * @return void
 */
function vpdl_sync_official_defaults() {
	$official_values = array(
		'vpdl_business_name'     => 'VOLUME PLANNING AND DEVELOPMENTS LIMITED',
		'vpdl_company_tag'       => 'VPDL Offers Project Management, Civil and Structural Engineering, Planning and Survey Services',
		'vpdl_currency'          => '£',
		'vpdl_phone'             => '+447806990035',
		'vpdl_email'             => 'vpdl.uk@gmail.com',
		'vpdl_address'           => 'VPDL - Welsh ICE Ty Merlin, Caerphilly Business Park, Van Rd, Caerphilly CF83 3GS',
		'vpdl_reg_no'            => '08456916',
		'vpdl_bank_name'         => 'National Westminster Bank Plc',
		'vpdl_bank_account_name' => 'VOLUME PLANNING AND DEVELOPMENTS LIMITED',
		'vpdl_bank_account_no'   => '10214623',
		'vpdl_bank_sort_code'    => '60-20-12',
		'vpdl_payment_link'      => 'https://paymentrequest.natwestpayit.com/reusable-links/ba12c937-8e11-4b63-824c-52943fb0fd0e',
		'vpdl_vat_budget_note'   => 'No separate VAT is charged to the client; VAT allowance is added strictly so the client can budget the total price.',
	);

	$legacy_addresses = array(
		'',
		'London, England',
		'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA',
	);
	$legacy_phones    = array( '', '+44 3333 445 807' );
	$legacy_banks     = array( '', 'Barclays Bank UK PLC' );
	$legacy_accs      = array( '', '83749201' );
	$legacy_sorts     = array( '', '20-04-15' );
	$legacy_tags      = array( '', 'Civil, Structural & Architectural Engineering Consultancy' );

	foreach ( $official_values as $key => $val ) {
		$current = get_option( $key, null );
		if ( null === $current || false === $current ) {
			$autoload = ( 'vpdl_vat_budget_note' === $key ) ? 'no' : 'yes';
			add_option( $key, $val, '', $autoload );
			continue;
		}

		if ( 'vpdl_address' === $key && in_array( (string) $current, $legacy_addresses, true ) ) {
			update_option( $key, $val );
		} elseif ( 'vpdl_phone' === $key && in_array( (string) $current, $legacy_phones, true ) ) {
			update_option( $key, $val );
		} elseif ( 'vpdl_bank_name' === $key && in_array( (string) $current, $legacy_banks, true ) ) {
			update_option( $key, $val );
		} elseif ( 'vpdl_bank_account_no' === $key && in_array( (string) $current, $legacy_accs, true ) ) {
			update_option( $key, $val );
		} elseif ( 'vpdl_bank_sort_code' === $key && in_array( (string) $current, $legacy_sorts, true ) ) {
			update_option( $key, $val );
		} elseif ( 'vpdl_company_tag' === $key && in_array( (string) $current, $legacy_tags, true ) ) {
			update_option( $key, $val );
		}
	}
}

/**
 * Handles network-wide or single-site activation.
 *
 * @param bool $network_wide Whether the plugin is being activated network-wide.
 * @return void
 */
function vpdl_network_activate( $network_wide ) {
	if ( is_multisite() && $network_wide ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );
		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( (int) $blog_id );
			vpdl_install_single();
			if ( function_exists( 'vpdl_setup_roles_and_caps' ) ) {
				vpdl_setup_roles_and_caps();
			}
			restore_current_blog();
		}
	} else {
		vpdl_install_single();
		if ( function_exists( 'vpdl_setup_roles_and_caps' ) ) {
			vpdl_setup_roles_and_caps();
		}
	}
}

/**
 * Provisions tables for new sites created in a Multisite network.
 *
 * @param WP_Site $new_site New site object.
 * @param array   $args     Arguments.
 * @return void
 */
function vpdl_on_initialize_site( $new_site, $args ) {
	if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	if ( is_plugin_active_for_network( plugin_basename( VPDL_FILE ) ) ) {
		switch_to_blog( (int) $new_site->blog_id );
		vpdl_install_single();
		if ( function_exists( 'vpdl_setup_roles_and_caps' ) ) {
			vpdl_setup_roles_and_caps();
		}
		restore_current_blog();
	}
}

/**
 * Runs database provisioning/migrations when plugin version changes.
 *
 * @return void
 */
function vpdl_maybe_upgrade_db() {
	$installed_version = (string) get_option( 'vpdl_version', '' );
	if ( defined( 'VPDL_VERSION' ) && $installed_version !== VPDL_VERSION ) {
		vpdl_install_single();
		if ( function_exists( 'vpdl_setup_roles_and_caps' ) ) {
			vpdl_setup_roles_and_caps();
		}
		update_option( 'vpdl_version', VPDL_VERSION );
	}
}
add_action( 'init', 'vpdl_maybe_upgrade_db', 5 );

/**
 * Provisions schema tables and default plugin settings.
 *
 * @return void
 */
function vpdl_install_single() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();

	$t_cust     = $wpdb->prefix . 'vpdl_customers';
	$t_supp     = $wpdb->prefix . 'vpdl_suppliers';
	$t_inq      = $wpdb->prefix . 'vpdl_inquiries';
	$t_services = $wpdb->prefix . 'vpdl_services';
	$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
	$t_po       = $wpdb->prefix . 'vpdl_purchase_orders';
	$t_inv      = $wpdb->prefix . 'vpdl_invoices';
	$t_receipts = $wpdb->prefix . 'vpdl_receipts';
	$t_accounts = $wpdb->prefix . 'vpdl_accounts';

	// Mandatory: Exactly two spaces after PRIMARY KEY for dbDelta engine parser.
	$sql = "CREATE TABLE {$t_cust} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		name varchar(100) NOT NULL,
		email varchar(100) DEFAULT '' NOT NULL,
		phone varchar(30) NOT NULL,
		site_address text DEFAULT NULL,
		postcode varchar(20) DEFAULT '' NOT NULL,
		council_name varchar(100) DEFAULT '' NOT NULL,
		client_type varchar(50) DEFAULT 'Homeowner' NOT NULL,
		lead_source varchar(50) DEFAULT 'Direct' NOT NULL,
		assigned_to bigint(20) unsigned DEFAULT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_phone (phone),
		KEY idx_assigned_to (assigned_to)
	) {$charset_collate};
	CREATE TABLE {$t_supp} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		company_name varchar(150) NOT NULL,
		contact_person varchar(100) DEFAULT '' NOT NULL,
		email varchar(100) DEFAULT '' NOT NULL,
		phone varchar(30) NOT NULL,
		category varchar(100) DEFAULT 'Materials' NOT NULL,
		address text DEFAULT NULL,
		vat_number varchar(50) DEFAULT '' NOT NULL,
		status varchar(30) DEFAULT 'Active' NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_category (category),
		KEY idx_status (status)
	) {$charset_collate};
	CREATE TABLE {$t_inq} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		customer_id mediumint(9) NOT NULL,
		service_category varchar(150) NOT NULL,
		assigned_consultant bigint(20) unsigned DEFAULT NULL,
		consultant_fee decimal(10,2) DEFAULT 0.00 NOT NULL,
		notes text DEFAULT NULL,
		status varchar(50) DEFAULT 'New' NOT NULL,
		next_followup_date date DEFAULT NULL,
		created_by varchar(100) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_customer (customer_id),
		KEY idx_consultant (assigned_consultant),
		KEY idx_status (status)
	) {$charset_collate};
	CREATE TABLE {$t_services} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		category varchar(50) NOT NULL,
		code varchar(20) NOT NULL,
		description varchar(255) NOT NULL,
		fee decimal(10,2) NOT NULL DEFAULT 0.00,
		PRIMARY KEY  (id),
		KEY idx_category_code (category, code)
	) {$charset_collate};
	CREATE TABLE {$t_quotes} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		quote_number varchar(50) NOT NULL,
		customer_id mediumint(9) NOT NULL,
		items_json longtext NOT NULL,
		total_sqm decimal(10,2) DEFAULT 0.00,
		subtotal decimal(10,2) NOT NULL DEFAULT 0.00,
		vat_amount decimal(10,2) NOT NULL DEFAULT 0.00,
		grand_total decimal(10,2) NOT NULL DEFAULT 0.00,
		status varchar(30) DEFAULT 'Draft' NOT NULL,
		access_token varchar(64) NOT NULL,
		created_by varchar(100) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY quote_number (quote_number),
		UNIQUE KEY access_token (access_token),
		KEY idx_customer (customer_id),
		KEY idx_status (status)
	) {$charset_collate};
	CREATE TABLE {$t_po} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		po_number varchar(50) NOT NULL,
		supplier_id mediumint(9) NOT NULL,
		related_project varchar(150) DEFAULT '' NOT NULL,
		items_json longtext NOT NULL,
		subtotal decimal(10,2) NOT NULL DEFAULT 0.00,
		vat_amount decimal(10,2) NOT NULL DEFAULT 0.00,
		grand_total decimal(10,2) NOT NULL DEFAULT 0.00,
		status varchar(30) DEFAULT 'Pending' NOT NULL,
		expected_delivery date DEFAULT NULL,
		notes text DEFAULT NULL,
		created_by varchar(100) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY po_number (po_number),
		KEY idx_supplier (supplier_id),
		KEY idx_status (status)
	) {$charset_collate};
	CREATE TABLE {$t_inv} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		invoice_number varchar(50) NOT NULL,
		quote_id mediumint(9) DEFAULT NULL,
		customer_id mediumint(9) NOT NULL,
		items_json longtext NOT NULL,
		subtotal decimal(10,2) NOT NULL DEFAULT 0.00,
		vat_amount decimal(10,2) NOT NULL DEFAULT 0.00,
		grand_total decimal(10,2) NOT NULL DEFAULT 0.00,
		payment_status varchar(30) DEFAULT 'Unpaid' NOT NULL,
		access_token varchar(64) NOT NULL,
		created_by varchar(100) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY invoice_number (invoice_number),
		UNIQUE KEY access_token (access_token),
		KEY idx_quote (quote_id),
		KEY idx_customer (customer_id),
		KEY idx_payment_status (payment_status)
	) {$charset_collate};
	CREATE TABLE {$t_receipts} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		receipt_number varchar(50) NOT NULL,
		invoice_id mediumint(9) NOT NULL,
		customer_id mediumint(9) NOT NULL,
		amount_paid decimal(10,2) NOT NULL DEFAULT 0.00,
		payment_method varchar(50) DEFAULT 'Bank Transfer' NOT NULL,
		payment_reference varchar(100) DEFAULT '' NOT NULL,
		paid_date date NOT NULL,
		access_token varchar(64) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY receipt_number (receipt_number),
		UNIQUE KEY access_token (access_token),
		KEY idx_invoice (invoice_id),
		KEY idx_customer (customer_id),
		KEY idx_paid_date (paid_date)
	) {$charset_collate};
	CREATE TABLE {$t_accounts} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		title varchar(200) NOT NULL,
		type varchar(20) DEFAULT 'Income' NOT NULL,
		amount decimal(10,2) NOT NULL DEFAULT 0.00,
		vat_collected decimal(10,2) NOT NULL DEFAULT 0.00,
		reference_id varchar(50) DEFAULT NULL,
		entry_date date NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_type (type),
		KEY idx_entry_date (entry_date)
	) {$charset_collate};";

	dbDelta( $sql );
	vpdl_seed_services_single();

	$current_ver = defined( 'VPDL_VERSION' ) ? VPDL_VERSION : '1.3.2';

	$defaults = array(
		'vpdl_business_name'     => 'VOLUME PLANNING AND DEVELOPMENTS LIMITED',
		'vpdl_company_tag'       => 'VPDL Offers Project Management, Civil and Structural Engineering, Planning and Survey Services',
		'vpdl_currency'          => '£',
		'vpdl_vat_rate'          => '20.00',
		'vpdl_vat_number'        => '',
		'vpdl_quote_validity'    => 30,
		'vpdl_phone'             => '+447806990035',
		'vpdl_email'             => 'vpdl.uk@gmail.com',
		'vpdl_address'           => 'VPDL - Welsh ICE Ty Merlin, Caerphilly Business Park, Van Rd, Caerphilly CF83 3GS',
		'vpdl_reg_no'            => '08456916',
		'vpdl_pi_insurance'      => 'Hiscox Insurance UK (Policy: PI-89210-UK)',
		'vpdl_logo_url'          => '',
		'vpdl_bank_name'         => 'National Westminster Bank Plc',
		'vpdl_bank_account_name' => 'VOLUME PLANNING AND DEVELOPMENTS LIMITED',
		'vpdl_bank_account_no'   => '10214623',
		'vpdl_bank_sort_code'    => '60-20-12',
		'vpdl_bank_iban'         => '',
		'vpdl_bank_swift'        => '',
		'vpdl_payment_link'      => 'https://paymentrequest.natwestpayit.com/reusable-links/ba12c937-8e11-4b63-824c-52943fb0fd0e',
		'vpdl_scheme1_rate'      => 2250.00,
		'vpdl_scheme2_rate'      => 2500.00,
		'vpdl_scheme3_rate'      => 3500.00,
		'vpdl_theme_origin_url'  => '',
		'vpdl_version'           => $current_ver,
	);

	foreach ( $defaults as $key => $val ) {
		if ( false === get_option( $key ) ) {
			add_option( $key, $val, '', 'yes' );
		}
	}

	$no_autoload_defaults = array(
		'vpdl_vat_budget_note' => 'No separate VAT is charged to the client; VAT allowance is added strictly so the client can budget the total price.',
		'vpdl_quote_terms'     => "No separate VAT is charged to the client; VAT allowance is added strictly so the client can budget the total price.\n1. Unless noted otherwise in the Agreement payment of interim invoices, if any, and of the final invoice is due on the date of invoice.\n2. The Client agrees to issue any notice to withhold payment no later than date of invoice plus 14 days.\n3. Interest, at the rate of 15% over the base rate of Lloyds TSB Bank plc shall be added to all amounts remaining unpaid after the final date for payment.\n4. Unless payment is not received in full as per contract further action may will be instigated, the solicitors will be instructed for debts recovery.\n5. A reminder letter carries a charge of £70",
		'vpdl_scheme1_desc'    => 'Basic construction skeleton, shell conversion, internal plasterboard ready for decorative trades.',
		'vpdl_scheme2_desc'    => 'Fully plastered and serviced shell that meets all planning, building regulations, and mortgage specs.',
		'vpdl_scheme3_desc'    => 'Turnkey full-finish solution including 1st/2nd fix electrics, gas heating, bathrooms, and high-spec flooring.',
		'vpdl_api_secret_key'  => wp_generate_password( 40, false, false ),
	);

	foreach ( $no_autoload_defaults as $key => $val ) {
		if ( false === get_option( $key ) ) {
			add_option( $key, $val, '', 'no' );
		}
	}

	vpdl_sync_official_defaults();
}

/**
 * Seeds default professional services rates and catalog items using a single lookup query.
 *
 * @return void
 */
function vpdl_seed_services_single() {
	global $wpdb;
	$table = $wpdb->prefix . 'vpdl_services';

	$services = array(
		array( 'category' => 'PDM', 'code' => 'PDM 00', 'description' => 'Site Visit / Project Initiation', 'fee' => 350.00 ),
		array( 'category' => 'PDM', 'code' => 'PDM 01', 'description' => 'Side & Rears/Garage/Garden Shed Extensions / Loft Conversion', 'fee' => 850.00 ),
		array( 'category' => 'PDM', 'code' => 'PDM 02', 'description' => 'New House Builds up to 2 Units', 'fee' => 1975.00 ),
		array( 'category' => 'PDM', 'code' => 'PDM 03', 'description' => 'Flat Conversion up to 2 Units', 'fee' => 1975.00 ),
		array( 'category' => 'PDM', 'code' => 'PDM 04', 'description' => 'Flat Conversion 3-5 Units', 'fee' => 4475.00 ),
		array( 'category' => 'SDM', 'code' => 'SDM 00', 'description' => 'Site Visit / Project Initiation', 'fee' => 350.00 ),
		array( 'category' => 'SDM', 'code' => 'SDM 01', 'description' => 'Side & Rears/Garage/Garden Shed Extensions (£975) / Loft Conversion (£1,225)', 'fee' => 975.00 ),
		array( 'category' => 'SDM', 'code' => 'SDM 02', 'description' => 'New House Builds up to 2 Units', 'fee' => 1225.00 ),
		array( 'category' => 'SDM', 'code' => 'SDM 03', 'description' => 'Flat Conversion up to 2 Units', 'fee' => 1600.00 ),
		array( 'category' => 'SDM', 'code' => 'SDM 04', 'description' => 'Flat Conversion 3-5 Units', 'fee' => 2350.00 ),
		array( 'category' => 'PMC', 'code' => 'PMC 00', 'description' => 'Site Visit / Project Initiation', 'fee' => 350.00 ),
		array( 'category' => 'PMC', 'code' => 'PMC 01', 'description' => 'Side & Rears/Garage/Garden Shed Extensions / Loft Conversion', 'fee' => 2475.00 ),
		array( 'category' => 'PMC', 'code' => 'PMC 02', 'description' => 'New House Builds up to 2 Units', 'fee' => 2475.00 ),
		array( 'category' => 'PMC', 'code' => 'PMC 03', 'description' => 'Flat Conversion up to 2 Units', 'fee' => 3225.00 ),
		array( 'category' => 'PMC', 'code' => 'PMC 04', 'description' => 'Flat Conversion 3-5 Units', 'fee' => 5725.00 ),
		array( 'category' => 'BSM', 'code' => 'BSM 00', 'description' => 'Site Visit / Project Initiation', 'fee' => 350.00 ),
		array( 'category' => 'BSM', 'code' => 'BSM 01', 'description' => 'Party Wall Agreements and Advice for Building Owner', 'fee' => 725.00 ),
		array( 'category' => 'BSM', 'code' => 'BSM 02', 'description' => 'Party Wall Agreements and Advice for two Adjoining Owner', 'fee' => 1075.00 ),
		array( 'category' => 'BSM', 'code' => 'BSM 03', 'description' => 'Party Wall Agreements and Advice for Adjoining Owner up to three', 'fee' => 1425.00 ),
	);

	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$existing_rows = $wpdb->get_results( "SELECT category, code FROM {$table}" );
	$existing_map  = array();
	if ( is_array( $existing_rows ) ) {
		foreach ( $existing_rows as $row ) {
			$existing_map[ $row->category . '|' . $row->code ] = true;
		}
	}

	foreach ( $services as $s ) {
		$lookup_key = $s['category'] . '|' . $s['code'];
		if ( ! isset( $existing_map[ $lookup_key ] ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->insert( $table, $s, array( '%s', '%s', '%s', '%f' ) );
			$existing_map[ $lookup_key ] = true;
		}
	}
}