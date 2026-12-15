<?php
/**
 * View: VPDL VAT Invoices & Billing Management (Multi-Page Router)
 * File: views/invoices/invoices.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inv      = $wpdb->prefix . 'vpdl_invoices';
$t_cust     = $wpdb->prefix . 'vpdl_customers';
$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
$t_receipts = $wpdb->prefix . 'vpdl_receipts';

$currency      = (string) get_option( 'vpdl_currency', '£' );
$vat_rate      = (float) get_option( 'vpdl_vat_rate', 20.00 );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$b_address     = (string) get_option( 'vpdl_address', 'London, England' );
$b_phone       = (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
$b_email       = (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );
$logo_url      = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : (string) get_option( 'vpdl_logo_url', 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png' );
if ( empty( $logo_url ) ) {
	$logo_url = 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png';
}

$bank_name     = (string) get_option( 'vpdl_bank_name', 'Barclays Bank UK PLC' );
$bank_acc_name = (string) get_option( 'vpdl_bank_account_name', $business_name );
$bank_acc_no   = (string) get_option( 'vpdl_bank_account_no', '83749201' );
$bank_sort_cd  = (string) get_option( 'vpdl_bank_sort_code', '20-04-15' );
$bank_iban     = (string) get_option( 'vpdl_bank_iban', '' );
$bank_swift    = (string) get_option( 'vpdl_bank_swift', '' );

$base_url = admin_url( 'admin.php?page=vpdl&view=invoices' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// Determine active sub-page (supports legacy 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub ) {
	if ( isset( $_GET['tab'] ) && in_array( sanitize_key( wp_unslash( $_GET['tab'] ) ), array( 'create', 'add' ), true ) ) {
		$raw_sub = 'create';
	} else {
		$raw_sub = 'list';
	}
}

$valid_subs  = array( 'list', 'create', 'view', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'list';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'list';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_invoices = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inv}" );
// phpcs:enable

$alerts = array(
	'invoice_created'  => array( 'msg' => __( 'Invoice generated and assigned access token.', 'vpdl-management' ), 'type' => 'success' ),
	'invoice_updated'  => array( 'msg' => __( 'Invoice details updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'invoice_deleted'  => array( 'msg' => __( 'Invoice record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'bulk_deleted'     => array( 'msg' => __( 'Selected invoices permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'bulk_updated'     => array( 'msg' => __( 'Selected invoices updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'inv_exists'       => array( 'msg' => __( 'An invoice has already been generated for this quotation.', 'vpdl-management' ), 'type' => 'error' ),
	'receipt_created'  => array( 'msg' => __( 'Invoice marked as Paid. Official Payment Receipt generated.', 'vpdl-management' ), 'type' => 'success' ),
	'status_updated'   => array( 'msg' => __( 'Invoice payment status updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please select a client and enter a valid subtotal amount.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-inv-container" id="vpdlInvoicesModule">
	<style>
		.vpdl-inv-container .vpdl-inv-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-inv-container .vpdl-inv-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-inv-container .vpdl-pill-vat {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
			font-weight: 700;
		}
		.vpdl-inv-container .vpdl-pill-count {
			background: rgba(84, 130, 185, 0.14) !important;
			color: #5482B9 !important;
			border: 1px solid rgba(84, 130, 185, 0.30);
			font-weight: 700;
		}
		.vpdl-inv-container .vpdl-inv-tab-btn.vpdl-is-active,
		.vpdl-inv-container .vpdl-inv-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-inv-container .vpdl-inv-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-inv-container .vpdl-inv-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-inv-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-inv-alert-error' : 'vpdl-inv-alert-success'; ?>">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-inv-card vpdl-inv-header-card vpdl-no-print">
		<div class="vpdl-inv-header-left">
			<div class="vpdl-inv-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'invoice', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-inv-header-title"><?php esc_html_e( 'Invoices & Billing Management', 'vpdl-management' ); ?></h2>
				<div class="vpdl-inv-header-subtitle">
					<?php esc_html_e( 'UK HMRC VAT invoices, BACS remittance details, settlement status & automated receipt generation.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<?php if ( ! empty( $vat_number ) ) : ?>
				<span class="vpdl-inv-pill vpdl-pill-vat">
					<?php
					printf(
						/* translators: %s: HMRC VAT registration number */
						esc_html__( 'VAT: %s', 'vpdl-management' ),
						esc_html( $vat_number )
					);
					?>
				</span>
			<?php endif; ?>
			<span class="vpdl-inv-pill vpdl-pill-count">
				<?php
				printf(
					/* translators: %d: total number of invoices */
					esc_html__( 'Total Invoices: %d', 'vpdl-management' ),
					absint( $total_invoices )
				);
				?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-inv-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Invoices Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-inv-tab-btn <?php echo in_array( $current_sub, array( 'list', 'view', 'edit', 'delete' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'invoice', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'All Invoices', 'vpdl-management' ); ?> (<?php echo esc_html( number_format( $total_invoices ) ); ?>)</span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'create', $base_url ) ); ?>" class="vpdl-inv-tab-btn <?php echo ( 'create' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Create Invoice', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-inv-page-content" id="vpdlInvoicesPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-inv-card vpdl-inv-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Invoice sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>