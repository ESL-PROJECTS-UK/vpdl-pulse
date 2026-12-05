<?php
/**
 * Accounts Page 4: Edit Ledger Transaction Form
 * File: views/accounts/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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

$curr_type = in_array( (string) $entry_row->type, array( 'Income', 'Expense' ), true ) ? (string) $entry_row->type : 'Expense';
?>

<div class="vpdl-acc-card vpdl-acc-form-card" style="max-width: 720px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-acc-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php printf( esc_html__( 'Edit Ledger Entry (#TX-%d)', 'vpdl-management' ), absint( $entry_row->id ) ); ?></span>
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

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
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
				<label for="vpdl_edit_acc_date"><?php esc_html_e( 'Entry Date *', 'vpdl-management' ); ?></label>
				<input type="date" name="entry_date" id="vpdl_edit_acc_date" value="<?php echo esc_attr( (string) $entry_row->entry_date ); ?>" required class="vpdl-acc-input">
			</div>
		</div>

		<div class="vpdl-acc-form-group">
			<label for="vpdl_edit_acc_title"><?php esc_html_e( 'Title / Payee Description *', 'vpdl-management' ); ?></label>
			<input type="text" name="title" id="vpdl_edit_acc_title" value="<?php echo esc_attr( (string) $entry_row->title ); ?>" required class="vpdl-acc-input">
		</div>

		<div class="vpdl-acc-grid-3 vpdl-acc-form-group">
			<div>
				<label for="vpdl_edit_acc_amount"><?php printf( esc_html__( 'Amount (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_edit_acc_amount" value="<?php echo esc_attr( (string) $entry_row->amount ); ?>" required class="vpdl-acc-input" style="font-family: monospace; font-weight: 800;">
			</div>

			<div>
				<label for="vpdl_edit_acc_vat"><?php printf( esc_html__( 'VAT Amount (%s)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0" name="vat_amount" id="vpdl_edit_acc_vat" value="<?php echo esc_attr( (string) $entry_row->vat_collected ); ?>" class="vpdl-acc-input" style="font-family: monospace;">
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
			<button type="submit" class="vpdl-acc-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>