<?php
/**
 * View: VPDL Paid Receipts & Settlement Register (Multi-Page Router)
 * File: views/receipts/receipts.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_view_receipts' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_receipts = $wpdb->prefix . 'vpdl_receipts';
$t_inv      = $wpdb->prefix . 'vpdl_invoices';
$t_cust     = $wpdb->prefix . 'vpdl_customers';

$currency      = (string) get_option( 'vpdl_currency', '£' );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$b_address     = (string) get_option( 'vpdl_address', 'London, England' );
$b_phone       = (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
$b_email       = (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );

$base_url = admin_url( 'admin.php?page=vpdl&view=receipts' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

$raw_sub     = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'list';
$valid_subs  = array( 'list', 'view', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'list';
$msg_code    = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_receipts = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_receipts}" );
$total_settled  = (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount_paid), 0.00) FROM {$t_receipts}" );
// phpcs:enable

$alerts = array(
	'receipt_updated'  => array( 'msg' => __( 'Payment receipt details updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'receipt_deleted'  => array( 'msg' => __( 'Payment receipt permanently removed from register.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please enter a valid payment amount and paid date.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-rec-container" id="vpdlReceiptsModule">

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-rec-card" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#ef4444' : '#10b981'; ?>; color: <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#b91c1c' : '#065f46'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-rec-card vpdl-rec-header-card">
		<div class="vpdl-rec-header-left">
			<div class="vpdl-rec-header-icon">
				<?php echo vpdl_get_svg( 'receipt', '', 22 ); ?>
			</div>
			<div>
				<h2 class="vpdl-rec-header-title"><?php esc_html_e( 'Paid Receipts & Settlement Ledger', 'vpdl-management' ); ?></h2>
				<div class="vpdl-rec-header-subtitle">
					<?php esc_html_e( 'Verified payment receipts, settlement references, public receipt links & audit history.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<span class="vpdl-rec-pill vpdl-pill-settled">
				<?php printf( esc_html__( 'Settled: %s%s', 'vpdl-management' ), esc_html( $currency ), esc_html( number_format( $total_settled, 2 ) ) ); ?>
			</span>
			<span class="vpdl-rec-pill vpdl-pill-count">
				<?php printf( esc_html__( 'Receipts: %d', 'vpdl-management' ), absint( $total_receipts ) ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-rec-tab-nav" aria-label="<?php esc_attr_e( 'Receipts Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-rec-tab-btn <?php echo in_array( $current_sub, array( 'list', 'view', 'edit', 'delete' ), true ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'receipt', '', 18 ); ?>
			<span><?php esc_html_e( 'All Paid Receipts', 'vpdl-management' ); ?> (<?php echo esc_html( number_format( $total_receipts ) ); ?>)</span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-rec-page-content">
		<?php
		$page_file = __DIR__ . '/page-' . $current_sub . '.php';
		if ( file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-rec-card vpdl-rec-table-wrap" style="text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Receipt sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>