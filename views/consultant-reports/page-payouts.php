<?php
/**
 * Consultant Reports Page 3: Log Consultant Payout Form
 * File: views/consultant-reports/page-payouts.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$preset_uid = isset( $_GET['consultant_id'] ) ? absint( $_GET['consultant_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$recent_payouts = $wpdb->get_results( "SELECT * FROM {$t_accounts} WHERE type = 'Expense' AND title LIKE 'Consultant Payout:%' ORDER BY entry_date DESC, id DESC LIMIT 30" );
// phpcs:enable
?>

<div class="vpdl-cr-card vpdl-cr-form-card" style="max-width: 760px; margin-bottom: 20px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-cr-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
				<span><?php esc_html_e( 'Log Consultant Payout / Settlement', 'vpdl-management' ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Records a settled fee payout under Expenses in the practice ledger.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'summary', $base_url ) ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Summary', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="log_consultant_payout">

		<div class="vpdl-cr-grid-3 vpdl-cr-form-group">
			<div>
				<label for="vpdl_cr_consultant_id"><?php esc_html_e( 'Select Consultant', 'vpdl-management' ); ?> *</label>
				<select name="consultant_id" id="vpdl_cr_consultant_id" required class="vpdl-cr-select">
					<option value=""><?php esc_html_e( '-- Choose Consultant --', 'vpdl-management' ); ?></option>
					<?php foreach ( $consultants as $u ) : ?>
						<option value="<?php echo esc_attr( (string) $u->ID ); ?>" <?php selected( $preset_uid, (int) $u->ID ); ?>>
							<?php echo esc_html( (string) $u->display_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_cr_amount"><?php printf( esc_html__( 'Payout Amount (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_cr_amount" required placeholder="0.00" class="vpdl-cr-input" style="font-family: monospace; font-weight: 800;">
			</div>

			<div>
				<label for="vpdl_cr_date"><?php esc_html_e( 'Paid Date *', 'vpdl-management' ); ?></label>
				<input type="date" name="paid_date" id="vpdl_cr_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" required class="vpdl-cr-input">
			</div>
		</div>

		<div class="vpdl-cr-form-group">
			<label for="vpdl_cr_ref"><?php esc_html_e( 'Payment Reference / Notes', 'vpdl-management' ); ?></label>
			<input type="text" name="payment_ref" id="vpdl_cr_ref" placeholder="<?php esc_attr_e( 'e.g. BACS Settlement for Case #104', 'vpdl-management' ); ?>" class="vpdl-cr-input">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'summary', $base_url ) ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Record Payout', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>

<div class="vpdl-cr-card vpdl-cr-table-wrap">
	<h3 style="margin: 0 0 14px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
		<?php esc_html_e( 'Recorded Consultant Payouts', 'vpdl-management' ); ?>
	</h3>
	<div class="vpdl-cr-responsive-table">
		<table class="vpdl-cr-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Payout Entry', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $recent_payouts ) ) : ?>
					<tr>
						<td colspan="5" class="vpdl-cr-empty-state"><?php esc_html_e( 'No consultant payouts logged yet.', 'vpdl-management' ); ?></td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $recent_payouts as $po ) :
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'type' => 'payout', 'record_id' => absint( $po->id ) ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'type' => 'payout', 'record_id' => absint( $po->id ) ), $base_url );
						?>
						<tr>
							<td style="font-family: monospace; font-size: 12px;"><?php echo esc_html( (string) $po->entry_date ); ?></td>
							<td style="font-weight: 700;"><?php echo esc_html( (string) $po->title ); ?></td>
							<td style="font-family: monospace; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) $po->reference_id ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po->amount, 2 ) ); ?></td>
							<td class="vpdl-cr-actions-cell">
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>