<?php
/**
 * Schemes Page 4: Edit Scheme Quotation Page
 * File: views/schemes/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_quotes = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=schemes' );
$reg_url  = add_query_arg( 'sub', 'registry', $base_url );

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

if ( ! $quote_row ) :
	?>
	<div class="vpdl-schemes-card vpdl-schemes-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested quotation record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px; background: #D71920; border-color: #D71920; color: #ffffff;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Registry', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_status  = ! empty( $quote_row->status ) ? (string) $quote_row->status : 'Draft';
$status_list  = array( 'Draft', 'Sent', 'Accepted', 'Rejected', 'Invoiced' );
if ( ! in_array( $curr_status, $status_list, true ) ) {
	$status_list[] = $curr_status;
}
$client_label = ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
?>

<style>
	.vpdl-schemes-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-schemes-edit-root .vpdl-schemes-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-schemes-edit-root .vpdl-schemes-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-schemes-card vpdl-schemes-form-card vpdl-schemes-edit-root" id="vpdlSchemesEditCard" style="max-width: 720px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'SCHEME PROPOSAL STATUS & AREA UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-schemes-form-title" style="margin-bottom: 4px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 18 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Edit Quotation', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #5C4D8C;"><?php echo esc_html( (string) $quote_row->quote_number ); ?></span>)
				</span>
			</h3>
			<p style="margin: 0; font-size: 12.5px; color: var(--vpdl-text-muted);">
				<strong style="color: #5482B9;"><?php echo esc_html( $client_label ); ?></strong>
				&bull;
				<span style="font-family: monospace; font-weight: 800; color: #0B0B0D;"><?php echo esc_html( $currency . number_format( (float) ( $quote_row->grand_total ?? 0 ), 2 ) ); ?></span>
			</p>
		</div>
		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Registry', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSchemesEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_quotation">
		<input type="hidden" name="return_view" value="schemes">
		<input type="hidden" name="quote_id" value="<?php echo esc_attr( (string) $quote_row->id ); ?>">

		<div class="vpdl-schemes-grid-2 vpdl-schemes-form-group">
			<div>
				<label for="vpdl_edit_scheme_quote_status"><?php esc_html_e( 'Proposal Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_scheme_quote_status" class="vpdl-schemes-select">
					<?php foreach ( $status_list as $st_opt ) : ?>
						<option value="<?php echo esc_attr( $st_opt ); ?>" <?php selected( $curr_status, $st_opt ); ?>><?php echo esc_html( $st_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_scheme_quote_sqm"><?php esc_html_e( 'Floor Area (sq.m)', 'vpdl-management' ); ?></label>
				<input type="number" step="0.01" min="0" name="total_sqm" id="vpdl_edit_scheme_quote_sqm" value="<?php echo esc_attr( (string) ( $quote_row->total_sqm ?? 0 ) ); ?>" class="vpdl-schemes-input" style="font-family: monospace; color: #0B0B0D; font-weight: 700;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-schemes-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>