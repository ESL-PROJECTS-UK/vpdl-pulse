<?php
/**
 * Schemes Page 2: Quotations Registry Table
 * File: views/schemes/page-registry.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quotes = $wpdb->get_results(
	"SELECT q.*, c.name AS customer_name, c.phone AS customer_phone, c.postcode AS customer_postcode
     FROM {$t_quotes} q 
     LEFT JOIN {$t_cust} c ON q.customer_id = c.id 
     ORDER BY q.id DESC
     LIMIT 100"
);
// phpcs:enable
?>

<div class="vpdl-schemes-card vpdl-schemes-table-wrap">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Generated Scheme & Area Quotations', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( is_array( $quotes ) ? count( $quotes ) : 0 ) ); ?>)
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'builder', $base_url ) ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent); padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php esc_html_e( 'New Scheme Quote', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<div class="vpdl-schemes-responsive-table">
		<table class="vpdl-schemes-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Quote Number', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Area (sq.m)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Total', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $quotes ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-schemes-empty-state">
							<?php esc_html_e( 'No quotations generated yet. Use the Scheme & Area Calculator to create your first proposal.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $quotes as $q ) :
						$st_val      = ! empty( $q->status ) ? (string) $q->status : 'Draft';
						$client_name = ! empty( $q->customer_name ) ? (string) $q->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$public_url  = ! empty( $q->access_token ) ? home_url( '?vpdl_view=quote&token=' . rawurlencode( (string) $q->access_token ) ) : '';
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'quote_id' => absint( $q->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'quote_id' => absint( $q->id ) ), $base_url );
						?>
						<tr class="vpdl-schemes-row">
							<td class="vpdl-quote-num-cell"><?php echo esc_html( (string) $q->quote_number ); ?></td>
							<td>
								<strong class="vpdl-quote-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div style="font-size: 11px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) ( $q->customer_phone ?? '' ) ); ?></div>
							</td>
							<td class="vpdl-quote-sqm-cell"><?php echo esc_html( number_format( (float) $q->total_sqm, 2 ) ); ?></td>
							<td class="vpdl-quote-gross-cell"><?php echo esc_html( $currency . ' ' . number_format( (float) $q->grand_total, 2 ) ); ?></td>
							<td><span class="vpdl-schemes-pill vpdl-pill-status"><?php echo esc_html( $st_val ); ?></span></td>
							<td class="vpdl-schemes-actions-cell">
								<?php if ( ! empty( $public_url ) ) : ?>
									<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-schemes-btn-view" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
										<span><?php esc_html_e( 'Public View', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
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