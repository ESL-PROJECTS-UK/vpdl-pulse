<?php
/**
 * Accounts Page 2: Expenses & Outflows Ledger
 * File: views/accounts/page-outflows.php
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
$is_admin   = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$outflows = $wpdb->get_results( "SELECT * FROM {$t_accounts} WHERE type = 'Expense' ORDER BY entry_date DESC, id DESC LIMIT 200" );
// phpcs:enable
?>

<style>
	.vpdl-acc-outflows-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-acc-outflows-root .vpdl-acc-btn-add {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		text-decoration: none;
		padding: 8px 14px;
	}
	.vpdl-acc-outflows-root .vpdl-acc-btn-add:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-acc-outflows-root .vpdl-acc-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-acc-outflows-root .vpdl-acc-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-acc-card vpdl-acc-table-wrap vpdl-acc-outflows-root" id="vpdlAccountOutflowsCard">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'EXPENDITURE & OVERHEAD LOG', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Expenses & Outflows Ledger', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $outflows ) ? count( $outflows ) : 0 ) ); ?>)
			</h3>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'overview', $base_url ) ); ?>" class="vpdl-acc-btn-view vpdl-acc-btn-add vpdl-no-print">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'Add Expense Entry', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div class="vpdl-acc-responsive-table">
		<table class="vpdl-acc-table" id="vpdlAccountOutflowsTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Title / Payee', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Input VAT', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $outflows ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-acc-empty-state"><?php esc_html_e( 'No expense entries recorded yet.', 'vpdl-management' ); ?></td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $outflows as $exp ) :
						$exp_id   = absint( $exp->id ?? 0 );
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'entry_id' => $exp_id ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'entry_id' => $exp_id ), $base_url );
						?>
						<tr style="break-inside: avoid;">
							<td style="font-family: monospace; font-size: 12px; white-space: nowrap; color: #0B0B0D;"><?php echo esc_html( substr( (string) ( $exp->entry_date ?? '' ), 0, 10 ) ); ?></td>
							<td style="font-weight: 700; color: var(--vpdl-text-main);"><?php echo esc_html( (string) $exp->title ); ?></td>
							<td style="font-family: monospace; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( ! empty( $exp->reference_id ) ? (string) $exp->reference_id : '—' ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #D71920; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( (float) $exp->amount, 2 ) ); ?></td>
							<td style="font-family: monospace; font-size: 12px; font-weight: 700; color: #5C4D8C; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( (float) $exp->vat_collected, 2 ) ); ?></td>
							<td class="vpdl-acc-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-acc-btn-view vpdl-acc-btn-delete" style="text-decoration: none;">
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