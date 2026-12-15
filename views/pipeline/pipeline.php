<?php
/**
 * View: VPDL Practice Operating Pipeline (Multi-Page Router)
 * File: views/pipeline/pipeline.php
 *
 * @package VPDLManagement
 * @version 1.3.2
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

$currency      = (string) get_option( 'vpdl_currency', '£' );
$business_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = (string) get_option( 'vpdl_vat_number', '' );
$logo_url      = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : '';
$base_url      = admin_url( 'admin.php?page=vpdl&view=pipeline' );
$is_admin      = current_user_can( 'manage_options' );
$can_manage    = $is_admin || current_user_can( 'vpdl_manage_customers' );

$raw_sub     = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'register';
$valid_subs  = array( 'register', 'add', 'edit', 'case', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'register';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'register';
}
if ( in_array( $current_sub, array( 'add', 'edit' ), true ) && ! $can_manage ) {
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
// Aggregated mutually exclusive stage counts (3 queries instead of 7).
$inq_stats = $wpdb->get_row(
	"SELECT
		COALESCE(SUM(CASE WHEN status NOT IN ('Won', 'In Progress') THEN 1 ELSE 0 END), 0) AS c_inq,
		COALESCE(SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END), 0) AS c_prog
	 FROM {$t_inq}"
);
$count_inq  = $inq_stats ? (int) $inq_stats->c_inq : 0;
$count_prog = $inq_stats ? (int) $inq_stats->c_prog : 0;

$count_quot = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$t_quotes} WHERE status NOT IN ('Converted', 'Invoiced')" );

$inv_stats = $wpdb->get_row(
	"SELECT
		COALESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN 1 ELSE 0 END), 0) AS c_due,
		COALESCE(SUM(CASE WHEN payment_status = 'Paid' THEN 1 ELSE 0 END), 0) AS c_paid,
		COALESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN grand_total ELSE 0.00 END), 0.00) AS s_due,
		COALESCE(SUM(CASE WHEN payment_status = 'Paid' THEN grand_total ELSE 0.00 END), 0.00) AS s_paid
	 FROM {$t_inv}"
);
$count_due  = $inv_stats ? (int) $inv_stats->c_due : 0;
$count_paid = $inv_stats ? (int) $inv_stats->c_paid : 0;
$sum_due    = $inv_stats ? (float) $inv_stats->s_due : 0.00;
$sum_paid   = $inv_stats ? (float) $inv_stats->s_paid : 0.00;
// phpcs:enable

$total_all = $count_inq + $count_quot + $count_prog + $count_due + $count_paid;
$conv_rate = $total_all > 0 ? round( ( $count_paid / $total_all ) * 100, 1 ) : 0;
?>

<div class="vpdl-pipeline-container" id="vpdlPipelineModule">
	<style>
		.vpdl-pipeline-container .vpdl-pipe-exec-bar {
			border-left: 4px solid #D71920;
		}
		.vpdl-pipeline-container .vpdl-pipe-icon-badge {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-pipeline-container .vpdl-badge-live {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.25);
		}
		.vpdl-pipeline-container .vpdl-badge-dot {
			background: #D71920 !important;
		}
		.vpdl-pipeline-container .vpdl-val-due {
			color: #D71920 !important;
		}
		.vpdl-pipeline-container .vpdl-val-paid {
			color: #5482B9 !important;
		}
		.vpdl-pipeline-container .vpdl-val-conv {
			color: #5C4D8C !important;
		}
		.vpdl-pipeline-container .vpdl-btn-plain-red {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-pipeline-container .vpdl-btn-plain-red:hover {
			background: #B01218 !important;
			border-color: #B01218 !important;
		}
		.vpdl-pipeline-container .vpdl-btn-plain-dark {
			background: #0B0B0D !important;
			color: #ffffff !important;
			border-color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-pipe-panel vpdl-no-print" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#D71920' : '#5482B9'; ?>; color: <?php echo 'error' === $alerts[ $msg_code ]['type'] ? '#D71920' : '#0B0B0D'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Print Audit Header with VPDL Logo -->
	<div class="vpdl-print-header">
		<div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #D71920; padding-bottom: 12px;">
			<div style="display: flex; align-items: center; gap: 14px;">
				<?php if ( '' !== $logo_url ) : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $business_name ); ?>" style="max-height: 44px; width: auto; display: block;">
				<?php endif; ?>
				<div>
					<h1 class="vpdl-modal-bizname" style="color: #0B0B0D;"><?php echo esc_html( $business_name ); ?></h1>
					<div class="vpdl-modal-bizmeta">
						<?php esc_html_e( 'UK Practice Registry CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
						<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
					</div>
				</div>
			</div>
			<div style="text-align: right; font-size: 11px; color: #475569;">
				<div><?php esc_html_e( 'Audit Scope:', 'vpdl-management' ); ?> <strong><?php esc_html_e( 'Operational Practice Pipeline', 'vpdl-management' ); ?></strong></div>
				<div><?php esc_html_e( 'Generated:', 'vpdl-management' ); ?> <strong><?php echo esc_html( wp_date( 'd M Y, H:i T' ) ); ?></strong></div>
			</div>
		</div>
	</div>

	<!-- Executive Bar (Plain Solid Brand Colors) -->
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

			<?php if ( $can_manage ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-btn-action vpdl-btn-plain-red" style="text-decoration: none;">
					<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
					<span><?php esc_html_e( 'Add Project', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" data-action="print-window" class="vpdl-btn-action">
				<?php echo vpdl_get_svg( 'printer', '', 15 ); ?>
				<span><?php esc_html_e( 'Export Master Audit', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-no-print" style="display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap;" aria-label="<?php esc_attr_e( 'Pipeline Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'register', $base_url ) ); ?>" class="vpdl-btn-action <?php echo in_array( $current_sub, array( 'register', 'case', 'edit', 'delete' ), true ) ? 'vpdl-btn-plain-dark' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'pipeline', '', 14 ); ?>
			<span><?php esc_html_e( 'Lifecycle Register', 'vpdl-management' ); ?></span>
		</a>

		<?php if ( $can_manage ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" class="vpdl-btn-action <?php echo ( 'add' === $current_sub ) ? 'vpdl-btn-plain-red' : ''; ?>" style="text-decoration: none;">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'Add Pipeline Enquiry', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-pipeline-page-content" id="vpdlPipelinePageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-pipe-panel" style="padding: 32px; text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Pipeline page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>