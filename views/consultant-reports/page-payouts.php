<?php
/**
 * Consultant Reports Page 3: Log Consultant Payout Form
 * File: views/consultant-reports/page-payouts.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_accounts = isset( $t_accounts ) ? $t_accounts : $wpdb->prefix . 'vpdl_accounts';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=consultant-reports' );
$is_admin   = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

if ( ! isset( $consultants ) || ! is_array( $consultants ) ) {
	$consultants = get_users(
		array(
			'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
			'orderby'  => 'display_name',
		)
	);
	$consultants = is_array( $consultants ) ? $consultants : array();
}

$preset_uid  = isset( $_GET['consultant_id'] ) ? absint( $_GET['consultant_id'] ) : 0;
$summary_url = add_query_arg( 'sub', 'summary', $base_url );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$recent_payouts = $wpdb->get_results( "SELECT * FROM {$t_accounts} WHERE type = 'Expense' AND title LIKE 'Consultant Payout:%' ORDER BY entry_date DESC, id DESC LIMIT 30" );
// phpcs:enable

$recent_payouts = is_array( $recent_payouts ) ? $recent_payouts : array();
?>

<style>
	.vpdl-cr-payouts-root .vpdl-cr-payout-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-cr-payouts-root .vpdl-cr-payout-list-card {
		border-top: 3px solid #5482B9 !important;
	}
	.vpdl-cr-payouts-root .vpdl-cr-record-btn {
		width: auto;
		padding: 0 24px;
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-cr-payouts-root .vpdl-cr-record-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-cr-payouts-root .vpdl-cr-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-cr-payouts-root .vpdl-cr-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-cr-payouts-root .vpdl-cr-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-cr-payouts-root" id="vpdlCrPayoutsWrap">

	<div class="vpdl-cr-card vpdl-cr-form-card vpdl-cr-payout-form-card vpdl-no-print" style="max-width: 760px; margin-bottom: 20px;">
		<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
					<?php esc_html_e( 'SPECIALIST FEE DISBURSEMENT', 'vpdl-management' ); ?>
				</div>
				<h3 class="vpdl-cr-form-title" style="margin-bottom: 4px;">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 18 ) : ''; ?>
					<span><?php esc_html_e( 'Log Consultant Payout / Settlement', 'vpdl-management' ); ?></span>
				</h3>
				<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
					<?php esc_html_e( 'Records a settled fee payout under Expenses in the practice ledger.', 'vpdl-management' ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $summary_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back to Summary', 'vpdl-management' ); ?></span>
			</a>
		</div>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCrLogPayoutForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="log_consultant_payout">
			<input type="hidden" name="return_view" value="consultant-reports">

			<div class="vpdl-cr-grid-3 vpdl-cr-form-group">
				<div>
					<label for="vpdl_cr_consultant_id"><?php esc_html_e( 'Select Consultant', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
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
					<label for="vpdl_cr_amount">
						<?php
						printf(
							/* translators: %s: currency symbol */
							esc_html__( 'Payout Amount (%s)', 'vpdl-management' ),
							esc_html( $currency )
						);
						?>
						<span style="color: #D71920;">*</span>
					</label>
					<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_cr_amount" required placeholder="0.00" class="vpdl-cr-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
				</div>

				<div>
					<label for="vpdl_cr_date"><?php esc_html_e( 'Paid Date', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="date" name="paid_date" id="vpdl_cr_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" required class="vpdl-cr-input">
				</div>
			</div>

			<div class="vpdl-cr-form-group">
				<label for="vpdl_cr_ref"><?php esc_html_e( 'Payment Reference / Notes', 'vpdl-management' ); ?></label>
				<input type="text" name="payment_ref" id="vpdl_cr_ref" placeholder="<?php esc_attr_e( 'e.g. BACS Settlement for Case #104', 'vpdl-management' ); ?>" class="vpdl-cr-input">
			</div>

			<div style="display: flex; gap: 10px; justify-content: flex-end;">
				<a href="<?php echo esc_url( $summary_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;">
					<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
				</a>
				<button type="submit" class="vpdl-cr-btn-primary vpdl-cr-record-btn">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
					<span><?php esc_html_e( 'Record Payout', 'vpdl-management' ); ?></span>
				</button>
			</div>
		</form>
	</div>

	<div class="vpdl-cr-card vpdl-cr-table-wrap vpdl-cr-payout-list-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
			<?php esc_html_e( 'SETTLEMENT HISTORY', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 14px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Recorded Consultant Payouts', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $recent_payouts ) ); ?>)
		</h3>
		<div class="vpdl-cr-responsive-table">
			<table class="vpdl-cr-table" id="vpdlCrPayoutsTable">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Payout Entry', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
						<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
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
							$po_id    = absint( $po->id ?? 0 );
							$edit_url = add_query_arg( array( 'sub' => 'edit', 'type' => 'payout', 'record_id' => $po_id ), $base_url );
							$del_url  = add_query_arg( array( 'sub' => 'delete', 'type' => 'payout', 'record_id' => $po_id ), $base_url );
							?>
							<tr style="break-inside: avoid;">
								<td style="font-family: monospace; font-size: 12px; white-space: nowrap; color: #0B0B0D;"><?php echo esc_html( substr( (string) ( $po->entry_date ?? '' ), 0, 10 ) ); ?></td>
								<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( (string) $po->title ); ?></td>
								<td style="font-family: monospace; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( ! empty( $po->reference_id ) ? (string) $po->reference_id : '—' ); ?></td>
								<td style="font-family: monospace; font-weight: 800; color: #5482B9; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po->amount, 2 ) ); ?></td>
								<td class="vpdl-cr-actions-cell vpdl-no-print">
									<?php if ( $is_admin ) : ?>
										<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none;">
											<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
											<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
										</a>
										<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-cr-btn-view vpdl-cr-btn-delete" style="text-decoration: none;">
											<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
											<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
										</a>
									<?php else : ?>
										<span style="font-size: 11px; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Protected', 'vpdl-management' ); ?></span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

</div>