<?php
/**
 * Quotes Page 3: Detailed Quotation Dossier & Public Share View
 * File: views/quotes/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quote_id = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quote_row = $quote_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT q.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email, c.site_address, c.postcode
         FROM {$t_quotes} q 
         LEFT JOIN {$t_cust} c ON q.customer_id = c.id 
         WHERE q.id = %d",
		$quote_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $quote_row ) :
	?>
	<div class="vpdl-quotes-card vpdl-quotes-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested quotation was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$items       = json_decode( (string) $quote_row->items_json, true );
$items       = is_array( $items ) ? $items : array();
$client_name = ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$public_url  = ! empty( $quote_row->access_token ) ? home_url( '?vpdl_view=quote&token=' . rawurlencode( (string) $quote_row->access_token ) ) : '';
$edit_url    = add_query_arg( array( 'sub' => 'edit', 'quote_id' => absint( $quote_row->id ) ), $base_url );
$convert_url = wp_nonce_url(
	add_query_arg( array( 'page' => 'vpdl', 'view' => 'quotes', 'action' => 'convert_invoice', 'quote_id' => absint( $quote_row->id ) ), admin_url( 'admin.php' ) ),
	'vpdl_quote_convert_nonce'
);
?>

<div class="vpdl-quotes-card vpdl-quotes-form-card" style="max-width: 880px; margin: 0 auto;">

	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 3px;">
				<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
				<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<?php if ( ! in_array( strtolower( (string) $quote_row->status ), array( 'invoiced', 'converted' ), true ) ) : ?>
				<a href="<?php echo esc_url( $convert_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px; color: #10b981; border-color: rgba(16, 185, 129, 0.3);">
					<?php echo vpdl_get_svg( 'arrow_right', '', 14 ); ?>
					<span><?php esc_html_e( 'Convert to Invoice', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Quote', 'vpdl-management' ); ?></span>
			</a>
			<button type="button" data-action="print-window" style="height: 36px; padding: 0 16px; font-size: 12.5px; font-weight: 700; background: var(--vpdl-accent); color: #ffffff; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
				<?php echo vpdl_get_svg( 'printer', '', 14 ); ?>
				<span><?php esc_html_e( 'Print / PDF', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-quotes-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
		<span style="font-size: 12px; font-weight: 800; color: #0284c7; background: rgba(2, 132, 199, 0.1); padding: 5px 12px; border-radius: 6px; text-transform: uppercase;">
			<?php printf( esc_html__( 'Proposal Status: %s', 'vpdl-management' ), esc_html( (string) $quote_row->status ) ); ?>
		</span>
		<div style="font-size: 13px; font-family: monospace; font-weight: 800; color: #0284c7;">
			<?php echo esc_html( (string) $quote_row->quote_number ); ?>
		</div>
	</div>

	<div class="vpdl-modal-meta-grid">
		<div class="vpdl-modal-box">
			<strong class="vpdl-modal-box-title"><?php esc_html_e( 'Client Details', 'vpdl-management' ); ?></strong>
			<div style="font-weight: 800; font-size: 13.5px; color: #0f172a;"><?php echo esc_html( $client_name ); ?></div>
			<div style="font-family: monospace; font-size: 12px; margin-top: 2px;"><?php echo esc_html( (string) $quote_row->customer_phone ); ?></div>
			<div style="font-size: 11.5px; color: #64748b; margin-top: 2px;"><?php echo esc_html( (string) $quote_row->customer_email ); ?></div>
		</div>

		<div class="vpdl-modal-box">
			<strong class="vpdl-modal-box-title"><?php esc_html_e( 'Site & Area Scope', 'vpdl-management' ); ?></strong>
			<div><?php echo esc_html( ! empty( $quote_row->site_address ) ? (string) $quote_row->site_address : '—' ); ?></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Postcode:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( (string) $quote_row->customer_postcode ); ?></strong></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Floor Area:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( number_format( (float) $quote_row->total_sqm, 2 ) ); ?> sq.m</strong></div>
		</div>
	</div>

	<div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 18px;">
		<table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left;">
			<thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
				<tr>
					<th style="padding: 10px 12px; font-weight: 700; color: #64748b;"><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #64748b; text-align: center;"><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #64748b; text-align: right;"><?php esc_html_e( 'Unit Price', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #64748b; text-align: right;"><?php esc_html_e( 'Total', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $items ) ) : ?>
					<?php
					foreach ( $items as $it ) :
						$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? __( 'Service Item', 'vpdl-management' ) ) );
						$qty  = (float) ( $it['quantity'] ?? ( $it['qty'] ?? 1 ) );
						$up   = (float) ( $it['unit_price'] ?? ( $it['price'] ?? 0 ) );
						$tot  = isset( $it['total'] ) ? (float) $it['total'] : ( $qty * $up );
						?>
						<tr style="border-bottom: 1px solid #f1f5f9;">
							<td style="padding: 10px 12px; font-weight: 600;"><?php echo esc_html( $desc ); ?></td>
							<td style="padding: 10px 12px; text-align: center; font-family: monospace;"><?php echo esc_html( (string) $qty ); ?></td>
							<td style="padding: 10px 12px; text-align: right; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $up, 2 ) ); ?></td>
							<td style="padding: 10px 12px; text-align: right; font-family: monospace; font-weight: 700;"><?php echo esc_html( $currency . ' ' . number_format( $tot, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="4" style="padding: 14px; text-align: center; color: #64748b;"><?php esc_html_e( 'Lump-sum quotation entry.', 'vpdl-management' ); ?></td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin-bottom: 16px;">
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 4px;">
			<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->subtotal, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 6px;">
			<span><?php esc_html_e( 'VAT Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->vat_amount, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 800; border-top: 1px solid #cbd5e1; padding-top: 8px; color: #0284c7;">
			<span><?php esc_html_e( 'Grand Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->grand_total, 2 ) ); ?></strong>
		</div>
	</div>

	<?php if ( ! empty( $public_url ) ) : ?>
		<div style="padding: 12px 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.06); border: 1px solid rgba(2, 132, 199, 0.2); font-size: 12px;" class="vpdl-no-print">
			<strong><?php esc_html_e( 'Client Share Link:', 'vpdl-management' ); ?></strong>
			<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-family: monospace; color: var(--vpdl-accent); word-break: break-all;"><?php echo esc_html( $public_url ); ?></a>
		</div>
	<?php endif; ?>

</div>