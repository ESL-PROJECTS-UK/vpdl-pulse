<?php
/**
 * View: VPDL Audit, VAT & Financial Reports (Multi-Page Router)
 * File: views/reports/reports.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Access Denied: Financial & audit report privileges required.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_accounts = $wpdb->prefix . 'vpdl_accounts';
$t_inv      = $wpdb->prefix . 'vpdl_invoices';
$t_quotes   = $wpdb->prefix . 'vpdl_quotations';
$t_inq      = $wpdb->prefix . 'vpdl_inquiries';
$t_cust     = $wpdb->prefix . 'vpdl_customers';

$currency      = (string) get_option( 'vpdl_currency', '£' );
$vat_rate      = (float) get_option( 'vpdl_vat_rate', 20.00 );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$base_url      = admin_url( 'admin.php?page=vpdl&view=reports' );
$is_admin      = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_income  = (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount), 0.00) FROM {$t_accounts} WHERE type = 'Income'" );
$total_expense = (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount), 0.00) FROM {$t_accounts} WHERE type = 'Expense'" );
$output_vat    = (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Income'" );
$input_vat     = (float) $wpdb->get_var( "SELECT COALESCE(SUM(vat_collected), 0.00) FROM {$t_accounts} WHERE type = 'Expense'" );

$inv_paid_sum   = (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Paid'" );
$inv_unpaid_sum = (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Unpaid'" );
// phpcs:enable

$net_margin  = $total_income - $total_expense;
$net_vat_due = $output_vat - $input_vat;

$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub && isset( $_GET['tab'] ) ) {
	$tab_map = array(
		'overview' => 'overview',
		'vat'      => 'vat',
		'invoices' => 'invoices',
		'pipeline' => 'pipeline',
	);
	$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
	$raw_sub = $tab_map[ $t_val ] ?? 'overview';
}

$valid_subs  = array( 'overview', 'vat', 'invoices', 'pipeline' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'overview';
?>

<div class="vpdl-rep-container" id="vpdlReportsModule">
	<style>
		.vpdl-rep-container .vpdl-rep-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-rep-container .vpdl-rep-header-icon {
			background: #5C4D8C !important;
			color: #ffffff !important;
		}
		.vpdl-rep-container .vpdl-rep-btn-print {
			background: #D71920 !important;
			border-color: #D71920 !important;
			color: #ffffff !important;
			cursor: pointer;
		}
		.vpdl-rep-container .vpdl-rep-btn-print:hover {
			background: #B01218 !important;
			border-color: #B01218 !important;
		}
		.vpdl-rep-container .vpdl-rep-tab-btn.vpdl-is-active,
		.vpdl-rep-container .vpdl-rep-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
	</style>

	<!-- Header Panel -->
	<div class="vpdl-rep-card vpdl-rep-header-card vpdl-no-print">
		<div class="vpdl-rep-header-left">
			<div class="vpdl-rep-header-icon">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 22 ) : ''; ?>
			</div>
			<div>
				<h2 class="vpdl-rep-header-title"><?php esc_html_e( 'Audit, VAT & Financial Reports', 'vpdl-management' ); ?></h2>
				<div class="vpdl-rep-header-subtitle">
					<strong style="color: #0B0B0D;"><?php echo esc_html( $business_name ); ?></strong>
					&bull; <?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong style="color: #5C4D8C; font-family: monospace;"><?php echo esc_html( $reg_no ); ?></strong>
					<?php if ( '' !== trim( $vat_number ) ) : ?>
						&bull; <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $vat_number ); ?></strong>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="vpdl-no-print">
			<button type="button" data-action="print-window" onclick="window.print()" class="vpdl-rep-btn-print">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'printer', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Print / Save PDF', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-rep-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Reports Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'overview', $base_url ) ); ?>" class="vpdl-rep-tab-btn <?php echo ( 'overview' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'reports', '', 17 ) : ''; ?>
			<span><?php esc_html_e( 'Financial Overview', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'vat', $base_url ) ); ?>" class="vpdl-rep-tab-btn <?php echo ( 'vat' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'accounts', '', 17 ) : ''; ?>
			<span><?php esc_html_e( 'HMRC VAT Audit', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'invoices', $base_url ) ); ?>" class="vpdl-rep-tab-btn <?php echo ( 'invoices' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'invoice', '', 17 ) : ''; ?>
			<span><?php esc_html_e( 'Billing & Receivables', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'pipeline', $base_url ) ); ?>" class="vpdl-rep-tab-btn <?php echo ( 'pipeline' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'pipeline', '', 17 ) : ''; ?>
			<span><?php esc_html_e( 'Discipline Breakdown', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-rep-page-content" id="vpdlReportsPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-rep-card vpdl-rep-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Report sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>