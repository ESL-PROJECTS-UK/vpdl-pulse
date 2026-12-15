<?php
/**
 * Quotes Page 5: Dedicated Delete Confirmation Page
 * File: views/quotes/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete quotations.', 'vpdl-management' ), 403 );
}

global $wpdb;
if ( ! isset( $wpdb ) || ! is_object( $wpdb ) ) {
	$wpdb = $GLOBALS['wpdb'] ?? null;
}

if ( ! is_object( $wpdb ) ) {
	echo '<div class="vpdl-quotes-card vpdl-quotes-table-wrap" style="border-top: 4px solid #D71920; padding: 24px;"><p style="margin:0; color:#D71920; font-weight:700;">' . esc_html__( 'Database connection is unavailable.', 'vpdl-management' ) . '</p></div>';
	return;
}

$t_quotes = ! empty( $t_quotes ) ? (string) $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust   = ! empty( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = ! empty( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$quote_id = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quote_row = $quote_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT q.*, c.name AS customer_name
		 FROM {$t_quotes} q
		 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
		 WHERE q.id = %d",
		$quote_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg(
	array(
		'page'    => 'vpdl',
		'view'    => 'quotes',
		'subview' => 'list',
		'sub'     => 'list',
	),
	admin_url( 'admin.php' )
);

if ( ! $quote_row ) :
	?>
	<div class="vpdl-quotes-card vpdl-quotes-table-wrap" style="text-align: center; padding: 32px; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested quotation was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="background: #D71920; color: #ffffff; border-color: #D71920; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-quotes-card vpdl-quotes-form-card" id="vpdlQuoteDeleteCard" style="max-width: 640px; margin: 0 auto; border: 2px solid #D71920;">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE QUOTATION REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: Quotation reference number */
					esc_html__( 'Confirm Quotation Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $quote_row->quote_number )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this quotation from the registry. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Status:', 'vpdl-management' ); ?></strong>
			<span style="font-weight: 700; color: #5C4D8C;"><?php echo esc_html( (string) $quote_row->status ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Gross Total:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->grand_total, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlQuoteDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_quote_record">
		<input type="hidden" name="return_view" value="quotes">
		<input type="hidden" name="quote_id" value="<?php echo esc_attr( (string) $quote_row->id ); ?>">

		<button type="submit" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: #D71920; color: #ffffff; border: 1px solid #D71920; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Quotation', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>