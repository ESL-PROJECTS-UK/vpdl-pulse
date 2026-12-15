<?php
/**
 * Quotes Page 4: Edit Quotation Status & Area
 * File: views/quotes/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have permission to edit quotations.', 'vpdl-management' ), 403 );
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
$list_url = add_query_arg(
	array(
		'page'    => 'vpdl',
		'view'    => 'quotes',
		'subview' => 'list',
		'sub'     => 'list',
	),
	admin_url( 'admin.php' )
);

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

$curr_status    = ! empty( $quote_row->status ) ? (string) $quote_row->status : 'Draft';
$status_options = array( 'Draft', 'Sent', 'Accepted', 'Rejected', 'Invoiced' );
if ( '' !== $curr_status && ! in_array( $curr_status, $status_options, true ) ) {
	$status_options[] = $curr_status;
}
?>

<style>
	.vpdl-q-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-q-edit-root .vpdl-q-save-btn {
		height: 40px;
		padding: 0 24px;
		font-weight: 700;
		background: #D71920;
		color: #ffffff;
		border: 1px solid #D71920;
		border-radius: 8px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-q-edit-root .vpdl-q-save-btn:hover {
		background: #B01218;
		border-color: #B01218;
	}
</style>

<div class="vpdl-quotes-card vpdl-quotes-form-card vpdl-q-edit-root" id="vpdlQuoteEditCard" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'PROPOSAL STATUS & SCOPE UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php
				printf(
					/* translators: %s: Quotation reference number */
					esc_html__( 'Edit Quotation (%s)', 'vpdl-management' ),
					'<span style="color: #D71920; font-family: monospace;">' . esc_html( (string) $quote_row->quote_number ) . '</span>'
				);
				?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php echo esc_html( ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?> &bull; <strong style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $currency . number_format( (float) $quote_row->grand_total, 2 ) ); ?></strong>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=quotes' ) ); ?>" id="vpdlQuoteEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_quotation">
		<input type="hidden" name="return_view" value="quotes">
		<input type="hidden" name="quote_id" value="<?php echo esc_attr( (string) $quote_row->id ); ?>">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
			<div>
				<label for="vpdl_edit_quote_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Proposal Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_quote_status" style="width: 100%; padding: 9px 12px;">
					<?php foreach ( $status_options as $st_opt ) : ?>
						<option value="<?php echo esc_attr( $st_opt ); ?>" <?php selected( $curr_status, $st_opt ); ?>><?php echo esc_html( $st_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_quote_sqm" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Floor Area (sq.m)', 'vpdl-management' ); ?></label>
				<input type="number" step="0.01" min="0" name="total_sqm" id="vpdl_edit_quote_sqm" value="<?php echo esc_attr( (string) $quote_row->total_sqm ); ?>" style="width: 100%; padding: 9px 12px; font-family: monospace;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-q-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>