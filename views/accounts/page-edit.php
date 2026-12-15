<?php
/**
 * Accounts Page 4: Edit Ledger Transaction Form
 * File: views/accounts/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Access Denied: Financial privileges required.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_accounts = isset( $t_accounts ) ? $t_accounts : $wpdb->prefix . 'vpdl_accounts';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=accounts' );
$back_url   = add_query_arg( 'sub', 'outflows', $base_url );

$entry_id = isset( $_GET['entry_id'] ) ? absint( $_GET['entry_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$entry_row = $entry_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $entry_id ) ) : null;
// phpcs:enable

if ( ! $entry_row ) :
	?>
	<div class="vpdl-acc-card vpdl-acc-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested ledger entry was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-acc-btn-view" style="background: #D71920; color: #ffffff; border-color: #D71920; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Ledger', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_type  = in_array( (string) ( $entry_row->type ?? 'Expense' ), array( 'Income', 'Expense' ), true ) ? (string) $entry_row->type : 'Expense';
$back_sub   = 'Income' === $curr_type ? 'inflows' : 'outflows';
$back_url   = add_query_arg( 'sub', $back_sub, $base_url );
$raw_date   = (string) ( $entry_row->entry_date ?? '' );
$entry_date = '' !== $raw_date ? substr( $raw_date, 0, 10 ) : '';
?>

<style>
	.vpdl-acc-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-acc-edit-root .vpdl-acc-save-btn {
		width: auto;
		padding: 0 24px;
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-acc-edit-root .vpdl-acc-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-acc-card vpdl-acc-form-card vpdl-acc-edit-root" id="vpdlAccountEditCard" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'FISCAL LEDGER MODIFICATION', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-acc-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span>
					<?php
					printf(
						/* translators: %d: ledger transaction ID */
						esc_html__( 'Edit Ledger Entry (%s)', 'vpdl-management' ),
						'<span style="color: #D71920; font-family: monospace;">#TX-' . absint( $entry_row->id ) . '</span>'
					);
					?>
				</span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Update transaction type, description, amount, VAT, or reference.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Ledger', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlAccountEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_account_entry">
		<input type="hidden" name="entry_id" value="<?php echo esc_attr( (string) $entry_row->id ); ?>">

		<div class="vpdl-acc-grid-2 vpdl-acc-form-group">
			<div>
				<label for="vpdl_edit_acc_type"><?php esc_html_e( 'Entry Type', 'vpdl-management' ); ?></label>
				<select name="type" id="vpdl_edit_acc_type" class="vpdl-acc-select">
					<option value="Expense" <?php selected( $curr_type, 'Expense' ); ?>><?php esc_html_e( 'Expense (Outflow)', 'vpdl-management' ); ?></option>
					<option value="Income" <?php selected( $curr_type, 'Income' ); ?>><?php esc_html_e( 'Income (Inflow)', 'vpdl-management' ); ?></option>
				</select>
			</div>

			<div>
				<label for="vpdl_edit_acc_date"><?php esc_html_e( 'Entry Date', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="date" name="entry_date" id="vpdl_edit_acc_date" value="<?php echo esc_attr( $entry_date ); ?>" required class="vpdl-acc-input">
			</div>
		</div>

		<div class="vpdl-acc-form-group">
			<label for="vpdl_edit_acc_title"><?php esc_html_e( 'Title / Payee Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
			<input type="text" name="title" id="vpdl_edit_acc_title" value="<?php echo esc_attr( (string) $entry_row->title ); ?>" required class="vpdl-acc-input">
		</div>

		<div class="vpdl-acc-grid-3 vpdl-acc-form-group">
			<div>
				<label for="vpdl_edit_acc_amount">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Amount (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
					<span style="color: #D71920;">*</span>
				</label>
				<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_edit_acc_amount" value="<?php echo esc_attr( (string) $entry_row->amount ); ?>" required class="vpdl-acc-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
			</div>

			<div>
				<label for="vpdl_edit_acc_vat">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'VAT Amount (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
				</label>
				<input type="number" step="0.01" min="0" name="vat_amount" id="vpdl_edit_acc_vat" value="<?php echo esc_attr( (string) $entry_row->vat_collected ); ?>" class="vpdl-acc-input" style="font-family: monospace; color: #5C4D8C; font-weight: 700;">
			</div>

			<div>
				<label for="vpdl_edit_acc_ref"><?php esc_html_e( 'Reference ID', 'vpdl-management' ); ?></label>
				<input type="text" name="reference_id" id="vpdl_edit_acc_ref" value="<?php echo esc_attr( (string) $entry_row->reference_id ); ?>" class="vpdl-acc-input" style="font-family: monospace;">
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-acc-btn-primary vpdl-acc-save-btn">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>