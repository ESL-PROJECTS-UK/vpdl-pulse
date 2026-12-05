<?php
/**
 * Accounts Page 1: Financial Overview & Record Entry Form
 * File: views/accounts/page-overview.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$recent_entries = $wpdb->get_results( "SELECT * FROM {$t_accounts} ORDER BY entry_date DESC, id DESC LIMIT 15" );
// phpcs:enable
?>

<div class="vpdl-acc-grid-overview">

	<!-- Left Side: Record Ledger Entry Form -->
	<div class="vpdl-acc-card vpdl-acc-form-card">
		<h3 class="vpdl-acc-form-title">
			<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
			<span><?php esc_html_e( 'Record Ledger Entry (Expense / Income)', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="save_account_entry">

			<div class="vpdl-acc-grid-2 vpdl-acc-form-group">
				<div>
					<label for="vpdl_acc_type"><?php esc_html_e( 'Entry Type', 'vpdl-management' ); ?> *</label>
					<select name="type" id="vpdl_acc_type" class="vpdl-acc-select">
						<option value="Expense" selected><?php esc_html_e( 'Expense (Outflow)', 'vpdl-management' ); ?></option>
						<option value="Income"><?php esc_html_e( 'Income (Inflow)', 'vpdl-management' ); ?></option>
					</select>
				</div>

				<div>
					<label for="vpdl_acc_cat"><?php esc_html_e( 'Category', 'vpdl-management' ); ?></label>
					<input type="text" name="expense_category" id="vpdl_acc_cat" placeholder="<?php esc_attr_e( 'e.g. Software, Site Survey, Office', 'vpdl-management' ); ?>" class="vpdl-acc-input">
				</div>
			</div>

			<div class="vpdl-acc-form-group">
				<label for="vpdl_acc_title"><?php esc_html_e( 'Title / Payee Description', 'vpdl-management' ); ?> *</label>
				<input type="text" name="title" id="vpdl_acc_title" required placeholder="<?php esc_attr_e( 'e.g. CAD Software Subscription or Site Visit Disbursement', 'vpdl-management' ); ?>" class="vpdl-acc-input">
			</div>

			<div class="vpdl-acc-grid-3 vpdl-acc-form-group">
				<div>
					<label for="vpdl_acc_amount"><?php printf( esc_html__( 'Amount (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
					<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_acc_amount" required placeholder="0.00" class="vpdl-acc-input" style="font-family: monospace; font-weight: 800;">
				</div>

				<div>
					<label for="vpdl_acc_vat"><?php printf( esc_html__( 'VAT Amount (%s)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
					<input type="number" step="0.01" min="0" name="vat_amount" id="vpdl_acc_vat" value="0.00" class="vpdl-acc-input" style="font-family: monospace;">
				</div>

				<div>
					<label for="vpdl_acc_date"><?php esc_html_e( 'Entry Date *', 'vpdl-management' ); ?></label>
					<input type="date" name="entry_date" id="vpdl_acc_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" required class="vpdl-acc-input">
				</div>
			</div>

			<div class="vpdl-acc-form-group">
				<label for="vpdl_acc_ref"><?php esc_html_e( 'Reference ID (Optional)', 'vpdl-management' ); ?></label>
				<input type="text" name="reference_id" id="vpdl_acc_ref" placeholder="<?php esc_attr_e( 'e.g. INV-884 or BACS-REF-12', 'vpdl-management' ); ?>" class="vpdl-acc-input" style="font-family: monospace;">
			</div>

			<button type="submit" class="vpdl-acc-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save Ledger Entry', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Recent Ledger Activity -->
	<div class="vpdl-acc-card vpdl-acc-table-wrap">
		<h3 class="vpdl-acc-form-title">
			<?php echo vpdl_get_svg( 'reports', '', 18 ); ?>
			<span><?php esc_html_e( 'Recent Ledger Activity', 'vpdl-management' ); ?></span>
		</h3>

		<div class="vpdl-acc-responsive-table">
			<table class="vpdl-acc-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Type', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right"><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $recent_entries ) ) : ?>
						<tr>
							<td colspan="4" class="vpdl-acc-empty-state"><?php esc_html_e( 'No ledger entries recorded yet.', 'vpdl-management' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $recent_entries as $row ) : ?>
							<?php $is_inc = ( 'Income' === $row->type ); ?>
							<tr>
								<td style="font-family: monospace; font-size: 12px; white-space: nowrap;"><?php echo esc_html( (string) $row->entry_date ); ?></td>
								<td style="font-weight: 600;"><?php echo esc_html( (string) $row->title ); ?></td>
								<td>
									<span class="vpdl-acc-pill <?php echo $is_inc ? 'vpdl-pill-income' : 'vpdl-pill-expense'; ?>">
										<?php echo esc_html( (string) $row->type ); ?>
									</span>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: <?php echo $is_inc ? '#10b981' : '#ef4444'; ?>; white-space: nowrap;">
									<?php echo esc_html( $currency . ' ' . number_format( (float) $row->amount, 2 ) ); ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

</div>