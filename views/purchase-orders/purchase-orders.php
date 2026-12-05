<?php
/**
 * View: Purchase Orders & Vendor Supply Chain Management (Multi-Page Router)
 * File: views/purchase-orders/purchase-orders.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_po' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_po   = $wpdb->prefix . 'vpdl_purchase_orders';
$t_supp = $wpdb->prefix . 'vpdl_suppliers';

$currency      = (string) get_option( 'vpdl_currency', '£' );
$vat_rate      = (float) get_option( 'vpdl_vat_rate', 20.00 );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$base_url      = admin_url( 'admin.php?page=vpdl&view=purchase-orders' );
$is_admin      = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// Preset Supplier preselection if navigated from Supplier Dossier.
$preset_supplier_id = isset( $_GET['supplier_id'] ) ? absint( $_GET['supplier_id'] ) : 0;

// Determine current sub-page (supports legacy 'tab' URLs seamlessly).
$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( empty( $raw_sub ) ) {
	if ( isset( $_GET['tab'] ) && in_array( $_GET['tab'], array( 'add', 'create' ), true ) ) {
		$raw_sub = 'add';
	} elseif ( $preset_supplier_id > 0 ) {
		$raw_sub = 'add';
	} else {
		$raw_sub = 'list';
	}
}

$valid_subs  = array( 'list', 'add', 'view', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'list';
$msg_code    = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$total_orders = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_po}" );
// phpcs:enable

$alerts = array(
	'po_created'       => array( 'msg' => __( 'Purchase Order generated and logged into live ledger.', 'vpdl-management' ), 'type' => 'success' ),
	'po_updated'       => array( 'msg' => __( 'Purchase Order status and dispatch details updated.', 'vpdl-management' ), 'type' => 'success' ),
	'po_deleted'       => array( 'msg' => __( 'Purchase Order permanently removed from registry.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please select a supplier, project site, and at least one valid line item.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-po-container" id="vpdlPoModule">

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-po-card" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#ef4444' : '#10b981'; ?>; color: <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#b91c1c' : '#065f46'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-po-card vpdl-po-header-card">
		<div class="vpdl-po-header-left">
			<div class="vpdl-po-header-icon">
				<?php echo vpdl_get_svg( 'purchase_order', '', 22 ); ?>
			</div>
			<div>
				<h2 class="vpdl-po-header-title"><?php esc_html_e( 'Purchase Orders & Supply Chain', 'vpdl-management' ); ?></h2>
				<div class="vpdl-po-header-subtitle">
					<?php esc_html_e( 'Issue procurement orders, track material delivery milestones, and sync inventory restocking.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div>
			<span class="vpdl-po-pill vpdl-po-pill-count">
				<?php printf( esc_html__( 'Total Orders: %d', 'vpdl-management' ), absint( $total_orders ) ); ?>
			</span>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-po-tab-nav" aria-label="<?php esc_attr_e( 'Purchase Orders Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-po-tab-btn <?php echo in_array( $current_sub, array( 'list', 'view', 'edit', 'delete' ), true ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'purchase_order', '', 18 ); ?>
			<span><?php esc_html_e( 'All Purchase Orders', 'vpdl-management' ); ?> (<?php echo esc_html( number_format( $total_orders ) ); ?>)</span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-po-tab-btn <?php echo ( 'add' === $current_sub ) ? 'is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'plus', '', 16 ); ?>
			<span><?php esc_html_e( 'Issue Purchase Order', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-po-page-content">
		<?php
		$page_file = __DIR__ . '/page-' . $current_sub . '.php';
		if ( file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-po-card vpdl-po-table-wrap" style="text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Purchase Order sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>