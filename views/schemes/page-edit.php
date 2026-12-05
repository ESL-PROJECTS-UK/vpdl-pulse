<?php
/**
 * Schemes Page 4: Edit Scheme Quotation Page
 * File: views/schemes/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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

$reg_url = add_query_arg( 'sub', 'registry', $base_url );

if ( ! $quote_row ) :
	?>
	<div class="vpdl-schemes-card vpdl-schemes-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested quotation record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Registry', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_status = ! empty( $quote_row->status ) ? (string) $quote_row->status : 'Draft';
?>

<div class="vpdl-schemes-card vpdl-schemes-form-card" style="max-width: 720px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-schemes-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php printf( esc_html__( 'Edit Quotation (%s)', 'vpdl-management' ), esc_html( (string) $quote_row->quote_number ) ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php echo esc_html( ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?> • <?php echo esc_html( $currency . number_format( (float) $quote_row->grand_total, 2 ) ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Registry', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_quotation">
		<input type="hidden" name="quote_id" value="<?php echo esc_attr( (string) $quote_row->id ); ?>">

		<div class="vpdl-schemes-grid-2 vpdl-schemes-form-group">
			<div>
				<label for="vpdl_edit_scheme_quote_status"><?php esc_html_e( 'Proposal Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_scheme_quote_status" class="vpdl-schemes-select">
					<?php foreach ( array( 'Draft', 'Sent', 'Accepted', 'Rejected', 'Invoiced' ) as $st_opt ) : ?>
						<option value="<?php echo esc_attr( $st_opt ); ?>" <?php selected( $curr_status, $st_opt ); ?>><?php echo esc_html( $st_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_scheme_quote_sqm"><?php esc_html_e( 'Floor Area (sq.m)', 'vpdl-management' ); ?></label>
				<input type="number" step="0.01" min="0" name="total_sqm" id="vpdl_edit_scheme_quote_sqm" value="<?php echo esc_attr( (string) $quote_row->total_sqm ); ?>" class="vpdl-schemes-input" style="font-family: monospace;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-schemes-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>