<?php
/**
 * Accounts Page 2: Expenses & Outflows Ledger
 * File: views/accounts/page-outflows.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$outflows = $wpdb->get_results( "SELECT * FROM {$t_accounts} WHERE type = 'Expense' ORDER BY entry_date DESC, id DESC LIMIT 200" );
// phpcs:enable
?>

<div class="vpdl-acc-card vpdl-acc-table-wrap">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Expenses & Outflows Ledger', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $outflows ) ? count( $outflows ) : 0 ) ); ?>)
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'overview', $base_url ) ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent); padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'Add Expense Entry', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div class="vpdl-acc-responsive-table">
		<table class="vpdl-acc-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Title / Payee', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Input VAT', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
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
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'entry_id' => absint( $exp->id ) ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'entry_id' => absint( $exp->id ) ), $base_url );
						?>
						<tr>
							<td style="font-family: monospace; font-size: 12px; white-space: nowrap;"><?php echo esc_html( (string) $exp->entry_date ); ?></td>
							<td style="font-weight: 600;"><?php echo esc_html( (string) $exp->title ); ?></td>
							<td style="font-family: monospace; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( ! empty( $exp->reference_id ) ? (string) $exp->reference_id : '—' ); ?></td>
							<td style="font-family: monospace; font-weight: 800; color: #ef4444; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( (float) $exp->amount, 2 ) ); ?></td>
							<td style="font-family: monospace; font-size: 12px; white-space: nowrap;"><?php echo esc_html( $currency . ' ' . number_format( (float) $exp->vat_collected, 2 ) ); ?></td>
							<td class="vpdl-acc-actions-cell">
								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-acc-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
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