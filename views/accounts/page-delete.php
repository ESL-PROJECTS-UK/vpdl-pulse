<?php
/**
 * Accounts Page 5: Dedicated Delete Confirmation Page
 * File: views/accounts/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete ledger entries.', 'vpdl-management' ), 403 );
}

$entry_id = isset( $_GET['entry_id'] ) ? absint( $_GET['entry_id'] ) : 0;

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$entry_row = $entry_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $entry_id ) ) : null;
$back_url  = add_query_arg( 'sub', 'outflows', $base_url );

if ( ! $entry_row ) :
	?>
	<div class="vpdl-acc-card vpdl-acc-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested ledger entry was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Ledger', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-acc-card vpdl-acc-form-card" style="max-width: 640px; margin: 0 auto; border: 2px solid #ef4444;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
				<?php printf( esc_html__( 'Confirm Ledger Entry Deletion (#TX-%d)', 'vpdl-management' ), absint( $entry_row->id ) ); ?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will affect financial totals and HMRC VAT figures. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.7;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Type & Date:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $entry_row->type ); ?></span> • <span style="font-family: monospace;"><?php echo esc_html( (string) $entry_row->entry_date ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Description:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $entry_row->title ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Amount:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #ef4444;"><?php echo esc_html( $currency . ' ' . number_format( (float) $entry_row->amount, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_account_entry">
		<input type="hidden" name="entry_id" value="<?php echo esc_attr( (string) $entry_row->id ); ?>">

		<button type="submit" class="vpdl-acc-btn-primary" style="width: auto; padding: 0 24px; background: #ef4444;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Entry', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>