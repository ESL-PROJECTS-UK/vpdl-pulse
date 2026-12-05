<?php
/**
 * Quotes Page 1: Quotations & Proposals Registry Table
 * File: views/quotes/page-list.php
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
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-quotes-card vpdl-quotes-table-wrap">
	<div class="vpdl-quotes-search-row">
		<input type="text" id="vpdlQuoteSearch" placeholder="<?php esc_attr_e( 'Search quote number, client, postcode, or status...', 'vpdl-management' ); ?>" class="vpdl-quotes-search-input">
		<span id="vpdlQuoteCountDisplay" class="vpdl-quotes-count-display">
			<?php printf( esc_html__( 'Showing %d quotations', 'vpdl-management' ), absint( is_array( $quotes ) ? count( $quotes ) : 0 ) ); ?>
		</span>
	</div>

	<div class="vpdl-quotes-responsive-table">
		<table class="vpdl-quotes-table" id="vpdlQuotesTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Quote Ref', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client & Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Subtotal (Ex. VAT)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Total', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $quotes ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-quotes-empty-state">
							<?php esc_html_e( 'No quotations created yet. Click "Create Quotation" to issue a new proposal.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $quotes as $q ) :
						$st_val       = ! empty( $q->status ) ? (string) $q->status : 'Draft';
						$st_lower     = strtolower( $st_val );
						$status_class = 'vpdl-status-draft';
						if ( in_array( $st_lower, array( 'accepted', 'converted', 'invoiced' ), true ) ) {
							$status_class = 'vpdl-status-accepted';
						} elseif ( 'sent' === $st_lower ) {
							$status_class = 'vpdl-status-sent';
						} elseif ( 'rejected' === $st_lower ) {
							$status_class = 'vpdl-status-rejected';
						}

						$client_name = ! empty( $q->customer_name ) ? (string) $q->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$view_url    = add_query_arg( array( 'sub' => 'view', 'quote_id' => absint( $q->id ) ), $base_url );
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'quote_id' => absint( $q->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'quote_id' => absint( $q->id ) ), $base_url );
						$convert_url = wp_nonce_url(
							add_query_arg( array( 'page' => 'vpdl', 'view' => 'quotes', 'action' => 'convert_invoice', 'quote_id' => absint( $q->id ) ), admin_url( 'admin.php' ) ),
							'vpdl_quote_convert_nonce'
						);
						?>
						<tr class="vpdl-quotes-row">
							<td class="vpdl-quote-num-cell">
								<?php echo esc_html( (string) $q->quote_number ); ?>
								<div style="font-size: 10.5px; color: var(--vpdl-text-muted); font-family: sans-serif; font-weight: 500; margin-top: 2px;">
									<?php echo esc_html( substr( (string) $q->created_at, 0, 10 ) ); ?>
								</div>
							</td>
							<td>
								<strong class="vpdl-quote-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div class="vpdl-quote-client-meta">
									<?php echo esc_html( ! empty( $q->customer_phone ) ? (string) $q->customer_phone : '—' ); ?>
									<?php if ( ! empty( $q->customer_postcode ) ) : ?>
										• <span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( (string) $q->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td class="vpdl-quote-sub-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $q->subtotal, 2 ) ); ?>
							</td>
							<td class="vpdl-quote-gross-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $q->grand_total, 2 ) ); ?>
							</td>
							<td>
								<span class="vpdl-quote-status-badge <?php echo esc_attr( $status_class ); ?>">
									<?php echo esc_html( $st_val ); ?>
								</span>
							</td>
							<td class="vpdl-quotes-actions-cell">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( ! in_array( $st_lower, array( 'invoiced', 'converted' ), true ) ) : ?>
									<a href="<?php echo esc_url( $convert_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; color: #10b981; border-color: rgba(16, 185, 129, 0.3);">
										<?php echo vpdl_get_svg( 'arrow_right', '', 13 ); ?>
										<span><?php esc_html_e( 'To Invoice', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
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