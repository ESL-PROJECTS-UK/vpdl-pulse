<?php
/**
 * Suppliers Page 5: Dedicated Delete Confirmation Page
 * File: views/suppliers/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = current_user_can( 'manage_options' );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete suppliers.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_supp   = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=suppliers' );
$list_url = add_query_arg( 'sub', 'list', $base_url );

$target_id = isset( $_GET['supplier_id'] ) ? absint( $_GET['supplier_id'] ) : 0;
// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$del_supplier = $target_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_supp} WHERE id = %d", $target_id ) ) : null;
// phpcs:enable

if ( ! $del_supplier ) :
	?>
	<div class="vpdl-supp-card vpdl-supp-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested supplier record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-supp-action-btn" style="background: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-supp-card vpdl-supp-form-card" id="vpdlSupplierDeleteCard" style="max-width: 660px; margin: 0 auto; border: 2px solid #D71920;">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE VENDOR REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php esc_html_e( 'Confirm Supplier Deletion', 'vpdl-management' ); ?> (#VPDL-SUPP-<?php echo esc_html( (string) $del_supplier->id ); ?>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this supplier from the vendor directory. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Company Name:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $del_supplier->company_name ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Category:', 'vpdl-management' ); ?></strong>
			<span style="color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $del_supplier->category ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Phone / Email:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace;"><?php echo esc_html( (string) $del_supplier->phone ); ?></span>
			<?php if ( ! empty( $del_supplier->email ) ) : ?>
				<span>&bull; <?php echo esc_html( (string) $del_supplier->email ); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSupplierDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_supplier">
		<input type="hidden" name="supplier_id" value="<?php echo esc_attr( (string) $del_supplier->id ); ?>">

		<button type="submit" class="vpdl-supp-action-btn" style="background: #D71920; color: #ffffff; border: 1px solid #D71920; height: 42px; padding: 0 24px; font-weight: 700; cursor: pointer;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Supplier', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-supp-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>