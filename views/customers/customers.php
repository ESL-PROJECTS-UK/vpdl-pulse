<?php
/**
 * View: VPDL Clients & Leads Management (Multi-Page Router)
 * File: views/customers/customers.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_customers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = $wpdb->prefix . 'vpdl_customers';
$t_inq    = $wpdb->prefix . 'vpdl_inquiries';
$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_inv    = $wpdb->prefix . 'vpdl_invoices';

$currency = (string) get_option( 'vpdl_currency', '£' );
$base_url = admin_url( 'admin.php?page=vpdl&view=customers' );
$is_admin = current_user_can( 'manage_options' );

// Determine active sub-page (supports legacy 'mode' or 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub ) {
	if ( isset( $_GET['mode'] ) && in_array( sanitize_key( wp_unslash( $_GET['mode'] ) ), array( 'view', 'edit', 'add' ), true ) ) {
		$raw_sub = sanitize_key( wp_unslash( $_GET['mode'] ) );
	} elseif ( isset( $_GET['tab'] ) ) {
		$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
		$raw_sub = in_array( $t_val, array( 'list', 'add' ), true ) ? $t_val : 'list';
	} else {
		$raw_sub = 'list';
	}
}

$valid_subs  = array( 'list', 'add', 'view', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'list';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'list';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_customers = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_cust}" );
// phpcs:enable

$alerts = array(
	'customer_created' => array( 'msg' => __( 'Customer profile and inquiry created successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'customer_updated' => array( 'msg' => __( 'Customer record updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'customer_deleted' => array( 'msg' => __( 'Customer record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please provide both client name and phone number.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-cust-container" id="vpdlCustomersModule">
	<style>
		.vpdl-cust-container .vpdl-cust-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-cust-container .vpdl-cust-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-cust-container .vpdl-pill-header-count {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.25);
		}
		.vpdl-cust-container .vpdl-cust-tab-btn.vpdl-is-active,
		.vpdl-cust-container .vpdl-cust-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-cust-container .vpdl-cust-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-cust-container .vpdl-cust-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-cust-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-cust-alert-error' : 'vpdl-cust-alert-success'; ?>">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-cust-card vpdl-cust-header-card vpdl-no-print">
		<div class="vpdl-cust-header-left">
			<div class="vpdl-cust-header-icon">
				<?php echo vpdl_get_svg( 'customers', '', 22 ); ?>
			</div>
			<div>
				<h2 class="vpdl-cust-header-title"><?php esc_html_e( 'Clients & Leads Directory', 'vpdl-management' ); ?></h2>
				<div class="vpdl-cust-header-subtitle">
					<?php esc_html_e( 'Manage property owners, developers, site postcodes, local councils, and active project inquiries.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-cust-pill vpdl-pill-header-count">
				<?php echo esc_html( number_format( $total_customers ) ); ?> <?php esc_html_e( 'Total Clients Registered', 'vpdl-management' ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-cust-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Customers Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-tab-btn <?php echo in_array( $current_sub, array( 'list', 'view', 'delete' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'customers', '', 18 ); ?>
			<span><?php esc_html_e( 'All Clients & Leads', 'vpdl-management' ); ?> (<?php echo esc_html( number_format( $total_customers ) ); ?>)</span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-cust-tab-btn <?php echo in_array( $current_sub, array( 'add', 'edit' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'edit' === $current_sub ? 'edit' : 'plus', '', 16 ); ?>
			<span><?php echo 'edit' === $current_sub ? esc_html__( 'Edit Client Profile', 'vpdl-management' ) : esc_html__( 'Register New Client', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Render Active Sub-Page -->
	<div class="vpdl-cust-page-content" id="vpdlCustomersPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-cust-card vpdl-cust-table-wrap" style="text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Customer sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>