<?php
/**
 * View: VPDL Practice Operating Pipeline (Multi-Page Router)
 * File: views/pipeline/pipeline.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq    = $wpdb->prefix . 'vpdl_inquiries';
$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_inv    = $wpdb->prefix . 'vpdl_invoices';
$t_cust   = $wpdb->prefix . 'vpdl_customers';

$currency      = (string) get_option( 'vpdl_currency', '£' );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$b_address     = (string) get_option( 'vpdl_address', 'London, England' );
$b_phone       = (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
$base_url      = admin_url( 'admin.php?page=vpdl&view=pipeline' );
$is_admin      = current_user_can( 'manage_options' );

$raw_sub     = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'register';
$valid_subs  = array( 'register', 'add', 'edit', 'case', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'register';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'register';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$alerts = array(
	'pipeline_added'   => array( 'msg' => __( 'New project enquiry logged into the operating pipeline.', 'vpdl-management' ), 'type' => 'success' ),
	'pipeline_updated' => array( 'msg' => __( 'Pipeline project stage and notes updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'pipeline_deleted' => array( 'msg' => __( 'Pipeline inquiry record permanently removed.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please select a valid client and service discipline.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
// Mutually exclusive stage counts to prevent double-counting in conversion metric.
$count_inq  = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inq} WHERE status NOT IN ('Won', 'In Progress')" );
$count_quot = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_quotes} WHERE status NOT IN ('Converted', 'Invoiced')" );
$count_prog = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inq} WHERE status = 'In Progress'" );
$count_due  = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inv} WHERE payment_status = 'Unpaid'" );
$count_paid = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_inv} WHERE payment_status = 'Paid'" );

$sum_due   = (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Unpaid'" );
$sum_paid  = (float) $wpdb->get_var( "SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE payment_status = 'Paid'" );
$total_all = $count_inq + $count_quot + $count_prog + $count_due + $count_paid;
$conv_rate = $total_all > 0 ? round( ( $count_paid / $total_all ) * 100, 1 ) : 0;
// phpcs:enable
?>

<div class="vpdl-pipeline-container" id="vpdlPipelineModule">

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-pipe-panel vpdl-no-print" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#ef4444' : '#10b981'; ?>; color: <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#b91c1c' : '#065f46'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Print Audit Header -->
	<div class="vpdl-print-header">
		<div style="display: flex; justify-content: space-between; align-items: flex-end;">
			<div>
				<h1 class="vpdl-modal-bizname"><?php echo esc_html( $business_name ); ?></h1>
				<div class="vpdl-modal-bizmeta">
					<?php esc_html_e( 'UK Practice Registry CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong> 
					<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
				</div>
			</div>
			<div style="text-align: right; font-size: 11px; color: #475569;">
				<div><?php esc_html_e( 'Audit Scope:', 'vpdl-management' ); ?> <strong><?php esc_html_e( 'Operational Practice Pipeline', 'vpdl-management' ); ?></strong></div>
				<div><?php esc_html_e( 'Generated:', 'vpdl-management' ); ?> <strong><?php echo esc_html( wp_date( 'd M Y, H:i T' ) ); ?></strong></div>
			</div>
		</div>
	</div>

	<!-- Executive Bar -->
	<div class="vpdl-pipe-panel vpdl-pipe-exec-bar vpdl-no-print">
		<div class="vpdl-pipe-exec-left">
			<div class="vpdl-pipe-icon-badge">
				<?php echo vpdl_get_svg( 'pipeline', '', 22 ); ?>
			</div>
			<div>
				<div class="vpdl-pipe-heading-group">
					<h2 class="vpdl-pipe-title">
						<?php esc_html_e( 'Operating Workflow & Progression Pipeline', 'vpdl-management' ); ?>
					</h2>
					<span class="vpdl-badge vpdl-badge-live">
						<span class="vpdl-badge-dot"></span>
						<?php esc_html_e( 'Live Ledger', 'vpdl-management' ); ?>
					</span>
				</div>
				<div class="vpdl-pipe-subtitle">
					<?php esc_html_e( 'Lifecycle: Enquiry • Proposal • Specifications • Review • Billing • Settlement', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<div class="vpdl-pipe-metrics">
				<div>
					<div class="vpdl-metric-lbl"><?php esc_html_e( 'Due BACS', 'vpdl-management' ); ?></div>
					<div class="vpdl-metric-val vpdl-val-due"><?php echo esc_html( $currency . number_format( $sum_due, 2 ) ); ?></div>
				</div>
				<div>
					<div class="vpdl-metric-lbl"><?php esc_html_e( 'Realized', 'vpdl-management' ); ?></div>
					<div class="vpdl-metric-val vpdl-val-paid"><?php echo esc_html( $currency . number_format( $sum_paid, 2 ) ); ?></div>
				</div>
				<div>
					<div class="vpdl-metric-lbl"><?php esc_html_e( 'Conversion', 'vpdl-management' ); ?></div>
					<div class="vpdl-metric-val vpdl-val-conv"><?php echo esc_html( (string) $conv_rate ); ?>%</div>
				</div>
			</div>

			<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-btn-action" style="text-decoration: none; background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent);">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'Add Project', 'vpdl-management' ); ?></span>
			</a>

			<button type="button" data-action="print-window" class="vpdl-btn-action">
				<?php echo vpdl_get_svg( 'printer', '', 15 ); ?>
				<span><?php esc_html_e( 'Export Master Audit', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-no-print" style="display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap;" aria-label="<?php esc_attr_e( 'Pipeline Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'register', $base_url ) ); ?>" class="vpdl-btn-action" style="text-decoration: none; <?php echo in_array( $current_sub, array( 'register', 'case', 'edit', 'delete' ), true ) ? 'background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent);' : ''; ?>">
			<?php echo vpdl_get_svg( 'pipeline', '', 14 ); ?>
			<span><?php esc_html_e( 'Lifecycle Register', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-btn-action" style="text-decoration: none; <?php echo ( 'add' === $current_sub ) ? 'background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent);' : ''; ?>">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'Add Pipeline Enquiry', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-pipeline-page-content">
		<?php
		$page_file = __DIR__ . '/page-' . $current_sub . '.php';
		if ( file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-pipe-panel" style="padding: 32px; text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Pipeline page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>