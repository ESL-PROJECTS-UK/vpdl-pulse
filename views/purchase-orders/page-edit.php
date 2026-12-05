<?php
/**
 * Purchase Orders Page 4: Edit Purchase Order Status & Dispatch
 * File: views/purchase-orders/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$po_id = isset( $_GET['po_id'] ) ? absint( $_GET['po_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$po_row = $po_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT po.*, s.company_name AS supplier_name 
         FROM {$t_po} po 
         LEFT JOIN {$t_supp} s ON po.supplier_id = s.id 
         WHERE po.id = %d",
		$po_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $po_row ) :
	?>
	<div class="vpdl-po-card vpdl-po-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested purchase order was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_status = ucfirst( strtolower( (string) $po_row->status ) );
?>

<div class="vpdl-po-card vpdl-po-form-card" style="max-width: 720px; margin: 0 auto;">
	<div class="vpdl-po-form-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-po-form-title">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php printf( esc_html__( 'Edit Purchase Order (%s)', 'vpdl-management' ), esc_html( (string) $po_row->po_number ) ); ?></span>
			</h3>
			<p class="vpdl-po-form-subtitle">
				<?php echo esc_html( ! empty( $po_row->supplier_name ) ? (string) $po_row->supplier_name : __( 'Unknown Supplier', 'vpdl-management' ) ); ?> • <?php echo esc_html( (string) $po_row->related_project ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_purchase_order">
		<input type="hidden" name="po_id" value="<?php echo esc_attr( (string) $po_row->id ); ?>">

		<div class="vpdl-po-grid-2 vpdl-po-form-group">
			<div>
				<label for="vpdl_edit_po_status"><?php esc_html_e( 'Order Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_po_status" class="vpdl-po-select">
					<?php foreach ( array( 'Pending', 'Received', 'Overdue', 'Cancelled' ) as $st_opt ) : ?>
						<option value="<?php echo esc_attr( $st_opt ); ?>" <?php selected( $curr_status, $st_opt ); ?>><?php echo esc_html( $st_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_po_delivery"><?php esc_html_e( 'Expected Delivery Date', 'vpdl-management' ); ?></label>
				<input type="date" name="expected_delivery" id="vpdl_edit_po_delivery" value="<?php echo esc_attr( (string) $po_row->expected_delivery ); ?>" class="vpdl-po-input">
			</div>
		</div>

		<div class="vpdl-po-form-group">
			<label for="vpdl_edit_po_project"><?php esc_html_e( 'Related Project / Site', 'vpdl-management' ); ?></label>
			<input type="text" name="related_project" id="vpdl_edit_po_project" value="<?php echo esc_attr( (string) $po_row->related_project ); ?>" class="vpdl-po-input">
		</div>

		<div class="vpdl-po-form-group">
			<label for="vpdl_edit_po_notes"><?php esc_html_e( 'Notes / Offloading Instructions', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_edit_po_notes" rows="4" class="vpdl-po-textarea"><?php echo esc_textarea( (string) $po_row->notes ); ?></textarea>
		</div>

		<div class="vpdl-po-submit-row">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-discard">
				<?php esc_html_e( 'Cancel', 'vpdl-management' ); ?>
			</a>
			<button type="submit" class="vpdl-po-btn-submit">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>