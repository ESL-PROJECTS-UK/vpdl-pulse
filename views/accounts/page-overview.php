<?php
/**
 * Accounts Page 1: Financial Overview & Record Entry Form
 * File: views/accounts/page-overview.php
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

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$recent_entries = $wpdb->get_results( "SELECT * FROM {$t_accounts} ORDER BY entry_date DESC, id DESC LIMIT 15" );
// phpcs:enable
?>

<style>
	.vpdl-acc-overview-root .vpdl-acc-entry-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-acc-overview-root .vpdl-acc-recent-card {
		border-top: 4px solid #5C4D8C !important;
	}
	.vpdl-acc-overview-root .vpdl-acc-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-acc-overview-root .vpdl-acc-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-acc-overview-root .vpdl-pill-income {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-acc-overview-root .vpdl-pill-expense {
		background: rgba(215, 25, 32, 0.10) !important;
		color: #D71920 !important;
		border: 1px solid rgba(215, 25, 32, 0.28);
	}
</style>

<div class="vpdl-acc-grid-overview vpdl-acc-overview-root" id="vpdlAccountOverviewGrid">

	<!-- Left Side: Record Ledger Entry Form -->
	<div class="vpdl-acc-card vpdl-acc-form-card vpdl-acc-entry-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'NEW FISCAL TRANSACTION', 'vpdl-management' ); ?>
		</div>
		<h3 class="vpdl-acc-form-title">
			<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
			<span><?php esc_html_e( 'Record Ledger Entry (Expense / Income)', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlAccountEntryForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="save_account_entry">

			<div class="vpdl-acc-grid-2 vpdl-acc-form-group">
				<div>
					<label for="vpdl_acc_type"><?php esc_html_e( 'Entry Type', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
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
				<label for="vpdl_acc_title"><?php esc_html_e( 'Title / Payee Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" name="title" id="vpdl_acc_title" required placeholder="<?php esc_attr_e( 'e.g. CAD Software Subscription or Site Visit Disbursement', 'vpdl-management' ); ?>" class="vpdl-acc-input">
			</div>

			<div class="vpdl-acc-grid-3 vpdl-acc-form-group">
				<div>
					<label for="vpdl_acc_amount">
						<?php
						printf(
							/* translators: %s: currency symbol */
							esc_html__( 'Amount (%s)', 'vpdl-management' ),
							esc_html( $currency )
						);
						?>
						<span style="color: #D71920;">*</span>
					</label>
					<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_acc_amount" required placeholder="0.00" class="vpdl-acc-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
				</div>

				<div>
					<label for="vpdl_acc_vat">
						<?php
						printf(
							/* translators: %s: currency symbol */
							esc_html__( 'VAT Amount (%s)', 'vpdl-management' ),
							esc_html( $currency )
						);
						?>
					</label>
					<input type="number" step="0.01" min="0" name="vat_amount" id="vpdl_acc_vat" value="0.00" class="vpdl-acc-input" style="font-family: monospace; color: #5C4D8C; font-weight: 700;">
				</div>

				<div>
					<label for="vpdl_acc_date"><?php esc_html_e( 'Entry Date', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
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
	<div class="vpdl-acc-card vpdl-acc-table-wrap vpdl-acc-recent-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'LIVE AUDIT STREAM', 'vpdl-management' ); ?>
		</div>
		<h3 class="vpdl-acc-form-title">
			<?php echo vpdl_get_svg( 'reports', '', 18 ); ?>
			<span><?php esc_html_e( 'Recent Ledger Activity', 'vpdl-management' ); ?></span>
		</h3>

		<div class="vpdl-acc-responsive-table">
			<table class="vpdl-acc-table" id="vpdlAccountRecentTable">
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
							<?php $is_inc = ( 'Income' === (string) ( $row->type ?? '' ) ); ?>
							<tr style="break-inside: avoid;">
								<td style="font-family: monospace; font-size: 12px; white-space: nowrap; color: #0B0B0D;"><?php echo esc_html( substr( (string) ( $row->entry_date ?? '' ), 0, 10 ) ); ?></td>
								<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( (string) $row->title ); ?></td>
								<td>
									<span class="vpdl-acc-pill <?php echo $is_inc ? 'vpdl-pill-income' : 'vpdl-pill-expense'; ?>">
										<?php echo esc_html( (string) $row->type ); ?>
									</span>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: <?php echo $is_inc ? '#5482B9' : '#D71920'; ?>; white-space: nowrap;">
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