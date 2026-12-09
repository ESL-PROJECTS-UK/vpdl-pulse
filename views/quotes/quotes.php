<?php
/**
 * Router & Header Shell: VPDL Quotations Module
 * File: views/quotes/quotes.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin         = current_user_can( 'manage_options' );
$can_create_quote = $is_admin || current_user_can( 'vpdl_create_quotes' );

$base_url     = admin_url( 'admin.php?page=vpdl' );
$quotes_base  = add_query_arg( 'view', 'quotes', $base_url );
$add_url      = add_query_arg( array( 'view' => 'quotes', 'subview' => 'add', 'sub' => 'add' ), $base_url );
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

$subview_file_map = array(
	'list'   => __DIR__ . '/page-list.php',
	'add'    => __DIR__ . '/page-add.php',
	'view'   => __DIR__ . '/page-view.php',
	'edit'   => __DIR__ . '/page-edit.php',
	'delete' => __DIR__ . '/page-delete.php',
);

$target_file = $subview_file_map[ $subview ] ?? $subview_file_map['list'];
?>

<div class="vpdl-quotes-router-wrap" id="vpdlQuotesRouter">
	<div class="vpdl-q-card vpdl-q-nav-bar vpdl-no-print" role="navigation" aria-label="<?php esc_attr_e( 'Quotations navigation', 'vpdl-management' ); ?>">
		<div class="vpdl-q-tabs" role="tablist">
			<a
				href="<?php echo esc_url( $quotes_base ); ?>"
				role="tab"
				aria-selected="<?php echo ( 'list' === $subview ) ? 'true' : 'false'; ?>"
				aria-current="<?php echo ( 'list' === $subview ) ? 'page' : 'false'; ?>"
				class="vpdl-q-tab <?php echo ( 'list' === $subview ) ? 'is-active active' : ''; ?>"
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
					class="vpdl-q-tab <?php echo ( 'add' === $subview ) ? 'is-active active' : ''; ?>"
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
	if ( file_exists( $target_file ) ) {
		include $target_file;
	} else {
		echo '<div class="vpdl-q-card" style="padding: 24px;">';
		echo '<p style="margin:0; color:#b91c1c; font-weight:600;">' . esc_html__( 'Missing quotation sub-template:', 'vpdl-management' ) . ' <code>quotes/' . esc_html( basename( $target_file ) ) . '</code></p>';
		echo '</div>';
	}
	?>
</div>