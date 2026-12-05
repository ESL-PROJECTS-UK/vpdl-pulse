<?php
/**
 * Purchase Orders Page 3: Detailed Purchase Order Dossier & Print View
 * File: views/purchase-orders/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$po_id = isset( $_GET['po_id'] ) ? absint( $_GET['po_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$po_row = $po_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT po.*, s.company_name AS supplier_name, s.phone AS supplier_phone, s.email AS supplier_email, s.category AS supplier_category
         FROM {$t_po} po 
         LEFT JOIN {$t_supp} s ON po.supplier_id = s.id 
         WHERE po.id = %d",
		$po_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $po_row ) :
	?>
	<div class="vpdl-po-card vpdl-po-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested purchase order was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$items         = json_decode( (string) $po_row->items_json, true );
$items         = is_array( $items ) ? $items : array();
$supplier_name = ! empty( $po_row->supplier_name ) ? (string) $po_row->supplier_name : __( 'Unknown Supplier', 'vpdl-management' );
$delivery_str  = ! empty( $po_row->expected_delivery ) ? date_i18n( 'd M Y', strtotime( (string) $po_row->expected_delivery ) ) : '—';
$edit_url      = add_query_arg( array( 'sub' => 'edit', 'po_id' => absint( $po_row->id ) ), $base_url );
?>

<div class="vpdl-po-card vpdl-po-form-card" style="max-width: 880px; margin: 0 auto;">

	<!-- Top Actions Bar -->
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 3px;">
				<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
				<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Status', 'vpdl-management' ); ?></span>
			</a>
			<button type="button" data-action="print-window" class="vpdl-po-btn-submit" style="height: 36px; padding: 0 16px; font-size: 12.5px;">
				<?php echo vpdl_get_svg( 'printer', '', 14 ); ?>
				<span><?php esc_html_e( 'Print PO', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-discard" style="text-decoration: none; padding: 7px 14px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<!-- PO Reference & Vendor Info -->
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
		<span style="font-size: 12px; font-weight: 800; color: #0284c7; background: rgba(2, 132, 199, 0.1); padding: 5px 12px; border-radius: 6px; text-transform: uppercase;">
			<?php esc_html_e( 'Purchase Order Requisition', 'vpdl-management' ); ?>
		</span>
		<div style="font-size: 13px; font-family: monospace; font-weight: 800; color: #0284c7;">
			<?php echo esc_html( (string) $po_row->po_number ); ?>
		</div>
	</div>

	<div class="vpdl-modal-meta-grid">
		<div class="vpdl-modal-box">
			<strong class="vpdl-modal-box-title"><?php esc_html_e( 'Vendor Information', 'vpdl-management' ); ?></strong>
			<div style="font-weight: 800; font-size: 13.5px; color: #0f172a;"><?php echo esc_html( $supplier_name ); ?></div>
			<div style="font-family: monospace; font-size: 12px; margin-top: 2px;"><?php echo esc_html( ! empty( $po_row->supplier_phone ) ? (string) $po_row->supplier_phone : '—' ); ?></div>
			<div style="font-size: 11.5px; color: #64748b; margin-top: 2px;"><?php echo esc_html( ! empty( $po_row->supplier_category ) ? (string) $po_row->supplier_category : '—' ); ?></div>
		</div>

		<div class="vpdl-modal-box">
			<strong class="vpdl-modal-box-title"><?php esc_html_e( 'Project & Dispatch', 'vpdl-management' ); ?></strong>
			<div><?php esc_html_e( 'Project:', 'vpdl-management' ); ?> <strong style="color: #0f172a;"><?php echo esc_html( (string) $po_row->related_project ); ?></strong></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Delivery Due:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( $delivery_str ); ?></strong></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Status:', 'vpdl-management' ); ?> <span style="font-weight: 700;"><?php echo esc_html( ucfirst( strtolower( (string) $po_row->status ) ) ); ?></span></div>
		</div>
	</div>

	<!-- Line Items Table -->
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
						$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? __( 'Item', 'vpdl-management' ) ) );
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
						<td colspan="4" style="padding: 14px; text-align: center; color: #64748b;"><?php esc_html_e( 'No itemized lines recorded.', 'vpdl-management' ); ?></td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<!-- Financial Recap -->
	<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin-bottom: 16px;">
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 4px;">
			<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->subtotal, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 6px;">
			<span><?php esc_html_e( 'VAT Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->vat_amount, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 800; border-top: 1px solid #cbd5e1; padding-top: 8px; color: #0284c7;">
			<span><?php esc_html_e( 'Grand Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->grand_total, 2 ) ); ?></strong>
		</div>
	</div>

	<div style="padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px;">
		<strong><?php esc_html_e( 'Notes / Offloading Instructions:', 'vpdl-management' ); ?></strong>
		<div style="margin-top: 4px; color: #475569;"><?php echo nl2br( esc_html( ! empty( $po_row->notes ) ? (string) $po_row->notes : '—' ) ); ?></div>
	</div>

</div>