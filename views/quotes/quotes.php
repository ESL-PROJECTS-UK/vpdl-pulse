<?php
/**
 * Router & Header Shell: VPDL Quotations Module
 * File: views/quotes/quotes.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_cust   = $wpdb->prefix . 'vpdl_customers';
$currency = (string) get_option( 'vpdl_currency', '£' );
$vat_rate = (float) get_option( 'vpdl_vat_rate', 20.00 );

$is_admin         = current_user_can( 'manage_options' );
$can_create_quote = $is_admin || current_user_can( 'vpdl_create_quotes' );

$base_url     = admin_url( 'admin.php?page=vpdl' );
$quotes_base  = add_query_arg( 'view', 'quotes', $base_url );
$add_url      = add_query_arg(
	array(
		'view'    => 'quotes',
		'subview' => 'add',
		'sub'     => 'add',
	),
	$base_url
);
$active_quote = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;

$allowed_subviews = array( 'list', 'add', 'view', 'edit', 'delete' );
$raw_subview      = isset( $_GET['subview'] ) ? sanitize_key( wp_unslash( $_GET['subview'] ) ) : '';

if ( '' === $raw_subview && isset( $_GET['sub'] ) ) {
	$raw_subview = sanitize_key( wp_unslash( $_GET['sub'] ) );
}

if ( '' === $raw_subview && isset( $_GET['quote_action'] ) ) {
	$raw_subview = sanitize_key( wp_unslash( $_GET['quote_action'] ) );
}

$subview = in_array( $raw_subview, $allowed_subviews, true ) ? $raw_subview : 'list';

if ( in_array( $subview, array( 'view', 'edit', 'delete' ), true ) && $active_quote <= 0 ) {
	$subview = 'list';
}

if ( 'delete' === $subview && ! $is_admin ) {
	$subview = 'list';
}

if ( in_array( $subview, array( 'add', 'edit' ), true ) && ! $can_create_quote ) {
	$subview = 'list';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';
$alerts   = array(
	'quote_created'    => array( 'msg' => __( 'Quotation proposal generated and saved to registry.', 'vpdl-management' ), 'type' => 'success' ),
	'quote_updated'    => array( 'msg' => __( 'Quotation proposal updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'quote_deleted'    => array( 'msg' => __( 'Quotation record permanently deleted.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please complete all required quotation fields.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);

$subview_file_map = array(
	'list'   => 'page-list.php',
	'add'    => 'page-add.php',
	'view'   => 'page-view.php',
	'edit'   => 'page-edit.php',
	'delete' => 'page-delete.php',
);

$target_filename = $subview_file_map[ $subview ] ?? 'page-list.php';
$base_dir        = realpath( __DIR__ );
$target_file     = $base_dir ? realpath( $base_dir . '/' . $target_filename ) : false;
?>

<div class="vpdl-quotes-router-wrap" id="vpdlQuotesRouter">
	<style>
		.vpdl-quotes-router-wrap .vpdl-q-nav-bar {
			border-left: 4px solid #D71920;
		}
		.vpdl-quotes-router-wrap .vpdl-q-tab.vpdl-is-active,
		.vpdl-quotes-router-wrap .vpdl-q-tab.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-quotes-router-wrap .vpdl-q-mode-pill {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.25);
			font-weight: 700;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<?php $is_err = 'error' === $alerts[ $msg_code ]['type']; ?>
		<div class="vpdl-q-card vpdl-no-print" style="padding: 12px 18px; margin-bottom: 16px; border-left: 4px solid <?php echo $is_err ? '#D71920' : '#5482B9'; ?>; color: <?php echo $is_err ? '#D71920' : '#0B0B0D'; ?>; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 10px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( $is_err ? 'close' : 'check', '', 16 ) : ''; ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<div class="vpdl-q-card vpdl-q-nav-bar vpdl-no-print" role="navigation" aria-label="<?php esc_attr_e( 'Quotations navigation', 'vpdl-management' ); ?>">
		<div class="vpdl-q-tabs" role="tablist">
			<a
				href="<?php echo esc_url( $quotes_base ); ?>"
				role="tab"
				aria-selected="<?php echo ( 'list' === $subview ) ? 'true' : 'false'; ?>"
				aria-current="<?php echo ( 'list' === $subview ) ? 'page' : 'false'; ?>"
				class="vpdl-q-tab <?php echo ( 'list' === $subview ) ? 'is-active active vpdl-is-active' : ''; ?>"
				style="text-decoration: none;"
			>
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'All Quotations', 'vpdl-management' ); ?></span>
			</a>

			<?php if ( $can_create_quote ) : ?>
				<a
					href="<?php echo esc_url( $add_url ); ?>"
					role="tab"
					aria-selected="<?php echo ( 'add' === $subview ) ? 'true' : 'false'; ?>"
					aria-current="<?php echo ( 'add' === $subview ) ? 'page' : 'false'; ?>"
					class="vpdl-q-tab <?php echo ( 'add' === $subview ) ? 'is-active active vpdl-is-active' : ''; ?>"
					style="text-decoration: none;"
				>
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 15 ) : ''; ?>
					<span><?php esc_html_e( 'Add Quotation', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<span class="vpdl-q-mode-pill">
			<?php
			printf(
				/* translators: %s: active subview label */
				esc_html__( 'Mode: %s', 'vpdl-management' ),
				esc_html( ucfirst( $subview ) )
			);
			?>
		</span>
	</div>

	<?php
	if ( $target_file && 0 === strpos( $target_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $target_file ) ) {
		include $target_file;
	} else {
		echo '<div class="vpdl-q-card" style="padding: 24px; border-top: 4px solid #D71920;">';
		echo '<p style="margin:0; color:#D71920; font-weight:700;">' . esc_html__( 'Missing quotation sub-template:', 'vpdl-management' ) . ' <code>quotes/' . esc_html( $target_filename ) . '</code></p>';
		echo '</div>';
	}
	?>
</div>