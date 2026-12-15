<?php
/**
 * Purchase Orders Page 3: Detailed Purchase Order Dossier & Print View
 * File: views/purchase-orders/page-view.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_po' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_po          = isset( $t_po ) ? $t_po : $wpdb->prefix . 'vpdl_purchase_orders';
$t_supp        = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$currency      = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$business_name = isset( $business_name ) ? (string) $business_name : (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = isset( $reg_no ) ? (string) $reg_no : (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = isset( $vat_number ) ? (string) $vat_number : (string) get_option( 'vpdl_vat_number', '' );
$base_url      = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=purchase-orders' );
$logo_url      = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : '';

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
	<div class="vpdl-po-card vpdl-po-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested purchase order was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-po-btn-view" style="background: #D71920; color: #ffffff; border-color: #D71920; text-decoration: none; display: inline-flex; padding: 8px 16px;">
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
$raw_delivery  = (string) ( $po_row->expected_delivery ?? '' );
$delivery_ts   = '' !== $raw_delivery ? strtotime( $raw_delivery ) : false;
$delivery_str  = false !== $delivery_ts ? date_i18n( 'd M Y', $delivery_ts ) : '—';
$edit_url      = add_query_arg( array( 'sub' => 'edit', 'po_id' => absint( $po_row->id ) ), $base_url );
?>

<style>
	@media print {
		.vpdl-po-dossier-card {
			max-width: 100% !important;
			width: 100% !important;
			border: none !important;
			padding: 0 !important;
			margin: 0 !important;
		}
	}
</style>

<div class="vpdl-po-card vpdl-po-form-card vpdl-po-dossier-card" id="vpdlPoDossierCard" style="max-width: 880px; margin: 0 auto; border-top: 4px solid #D71920;">

	<!-- Top Actions Bar & Brand Header -->
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #D71920; padding-bottom: 16px; margin-bottom: 20px; gap: 14px; flex-wrap: wrap;">
		<div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
			<?php if ( '' !== $logo_url ) : ?>
				<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 12px;">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $business_name ); ?>" style="max-height: 44px; width: auto; display: block;">
				</div>
			<?php endif; ?>
			<div>
				<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 3px;">
					<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
					<?php if ( ! empty( $vat_number ) ) : ?> | <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Status', 'vpdl-management' ); ?></span>
			</a>
			<button type="button" data-action="print-window" class="vpdl-po-btn-submit" style="background: #0B0B0D; border-color: #0B0B0D; color: #ffffff; height: 36px; padding: 0 16px; font-size: 12.5px; cursor: pointer;">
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
		<span style="font-size: 11.5px; font-weight: 800; color: #5C4D8C; background: rgba(92, 77, 140, 0.12); border: 1px solid rgba(92, 77, 140, 0.25); padding: 5px 12px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
			<?php esc_html_e( 'Purchase Order Requisition', 'vpdl-management' ); ?>
		</span>
		<div style="font-size: 14px; font-family: monospace; font-weight: 800; color: #D71920;">
			<?php echo esc_html( (string) $po_row->po_number ); ?>
		</div>
	</div>

	<div class="vpdl-modal-meta-grid" style="margin-bottom: 18px;">
		<div class="vpdl-modal-box" style="border-top: 3px solid #5C4D8C;">
			<strong class="vpdl-modal-box-title" style="color: #5C4D8C;"><?php esc_html_e( 'Vendor Information', 'vpdl-management' ); ?></strong>
			<div style="font-weight: 800; font-size: 13.5px; color: #0B0B0D;"><?php echo esc_html( $supplier_name ); ?></div>
			<div style="font-family: monospace; font-size: 12px; margin-top: 2px;"><?php echo esc_html( ! empty( $po_row->supplier_phone ) ? (string) $po_row->supplier_phone : '—' ); ?></div>
			<div style="font-size: 11.5px; color: #64748b; margin-top: 2px;"><?php echo esc_html( ! empty( $po_row->supplier_category ) ? (string) $po_row->supplier_category : '—' ); ?></div>
		</div>

		<div class="vpdl-modal-box" style="border-top: 3px solid #5482B9;">
			<strong class="vpdl-modal-box-title" style="color: #5482B9;"><?php esc_html_e( 'Project & Dispatch', 'vpdl-management' ); ?></strong>
			<div><?php esc_html_e( 'Project:', 'vpdl-management' ); ?> <strong style="color: #0B0B0D;"><?php echo esc_html( (string) $po_row->related_project ); ?></strong></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Delivery Due:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( $delivery_str ); ?></strong></div>
			<div style="margin-top: 2px;"><?php esc_html_e( 'Status:', 'vpdl-management' ); ?> <span style="font-weight: 800; color: #5482B9;"><?php echo esc_html( ucfirst( strtolower( (string) $po_row->status ) ) ); ?></span></div>
		</div>
	</div>

	<!-- Line Items Table -->
	<div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 18px;">
		<table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left;">
			<thead style="background: #0B0B0D; color: #ffffff;">
				<tr>
					<th style="padding: 10px 12px; font-weight: 700; color: #ffffff;"><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #ffffff; text-align: center;"><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #ffffff; text-align: right;"><?php esc_html_e( 'Unit Price', 'vpdl-management' ); ?></th>
					<th style="padding: 10px 12px; font-weight: 700; color: #ffffff; text-align: right;"><?php esc_html_e( 'Total', 'vpdl-management' ); ?></th>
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
							<td style="padding: 10px 12px; font-weight: 600; color: #0B0B0D;"><?php echo esc_html( $desc ); ?></td>
							<td style="padding: 10px 12px; text-align: center; font-family: monospace;"><?php echo esc_html( (string) $qty ); ?></td>
							<td style="padding: 10px 12px; text-align: right; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $up, 2 ) ); ?></td>
							<td style="padding: 10px 12px; text-align: right; font-family: monospace; font-weight: 700; color: #0B0B0D;"><?php echo esc_html( $currency . ' ' . number_format( $tot, 2 ) ); ?></td>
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
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 4px; color: #0B0B0D;">
			<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->subtotal, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 6px; color: #0B0B0D;">
			<span><?php esc_html_e( 'VAT Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->vat_amount, 2 ) ); ?></strong>
		</div>
		<div style="display: flex; justify-content: space-between; font-size: 14.5px; font-weight: 800; border-top: 2px solid #D71920; padding-top: 8px; color: #D71920;">
			<span><?php esc_html_e( 'Grand Total:', 'vpdl-management' ); ?></span>
			<strong style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po_row->grand_total, 2 ) ); ?></strong>
		</div>
	</div>

	<div style="padding: 12px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 3px solid #5C4D8C; border-radius: 6px; font-size: 12px;">
		<strong style="color: #5C4D8C;"><?php esc_html_e( 'Notes / Offloading Instructions:', 'vpdl-management' ); ?></strong>
		<div style="margin-top: 4px; color: #0B0B0D;"><?php echo nl2br( esc_html( ! empty( $po_row->notes ) ? (string) $po_row->notes : '—' ) ); ?></div>
	</div>

</div>