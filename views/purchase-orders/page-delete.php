<?php
/**
 * Purchase Orders Page 5: Dedicated Delete Confirmation Page
 * File: views/purchase-orders/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete purchase orders.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_po     = isset( $t_po ) ? $t_po : $wpdb->prefix . 'vpdl_purchase_orders';
$t_supp   = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=purchase-orders' );
$list_url = add_query_arg( 'sub', 'list', $base_url );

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

if ( ! $po_row ) :
	?>
	<div class="vpdl-po-card vpdl-po-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested purchase order was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-view" style="background: #D71920; color: #ffffff; border-color: #D71920; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-po-card vpdl-po-form-card" id="vpdlPoDeleteCard" style="max-width: 640px; margin: 0 auto; border: 2px solid #D71920;">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE PROCUREMENT REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: Purchase Order reference number */
					esc_html__( 'Confirm Purchase Order Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $po_row->po_number )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this purchase order from the supply chain registry. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Vendor:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( ! empty( $po_row->supplier_name ) ? (string) $po_row->supplier_name : __( 'Unknown Supplier', 'vpdl-management' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Project / Site:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $po_row->related_project ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Gross Total:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->grand_total, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlPoDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_purchase_order">
		<input type="hidden" name="po_id" value="<?php echo esc_attr( (string) $po_row->id ); ?>">

		<button type="submit" class="vpdl-po-btn-submit" style="background: #D71920; border-color: #D71920; color: #ffffff; cursor: pointer;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete PO', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>