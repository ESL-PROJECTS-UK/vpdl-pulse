<?php
/**
 * Customers Page 5: Dedicated Delete Confirmation Page
 * File: views/customers/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete client records.', 'vpdl-management' ), 403 );
}

$target_id    = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$del_customer = $target_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_cust} WHERE id = %d", $target_id ) ) : null;
$list_url     = add_query_arg( 'sub', 'list', $base_url );

if ( ! $del_customer ) :
	?>
	<div class="vpdl-cust-card vpdl-cust-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested client record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-cust-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-cust-card vpdl-cust-form-card" style="border: 2px solid #ef4444;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
				<?php esc_html_e( 'Confirm Client Record Deletion', 'vpdl-management' ); ?> (#VPDL-CUST-<?php echo esc_html( (string) $del_customer->id ); ?>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this client profile and associated inquiries. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.7;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client Name:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $del_customer->name ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Phone / Email:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace;"><?php echo esc_html( (string) $del_customer->phone ); ?></span>
			<?php if ( ! empty( $del_customer->email ) ) : ?>
				• <span><?php echo esc_html( (string) $del_customer->email ); ?></span>
			<?php endif; ?>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Site Postcode:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( ! empty( $del_customer->postcode ) ? (string) $del_customer->postcode : '—' ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_customer">
		<input type="hidden" name="customer_id" value="<?php echo esc_attr( (string) $del_customer->id ); ?>">

		<button type="submit" class="vpdl-cust-action-btn vpdl-btn-delete" style="height: 42px; padding: 0 24px; font-weight: 700;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Client', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-cust-btn-discard">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>