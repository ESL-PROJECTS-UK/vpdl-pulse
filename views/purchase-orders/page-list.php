<?php
/**
 * Purchase Orders Page 1: All Purchase Orders Registry
 * File: views/purchase-orders/page-list.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$purchase_orders = $wpdb->get_results(
	"SELECT po.*, s.company_name AS supplier_name, s.phone AS supplier_phone, s.email AS supplier_email, s.category AS supplier_category
     FROM {$t_po} po 
     LEFT JOIN {$t_supp} s ON po.supplier_id = s.id 
     ORDER BY po.id DESC
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-po-card vpdl-po-table-wrap">
	<div class="vpdl-po-search-row">
		<input type="text" id="vpdlPoSearch" placeholder="<?php esc_attr_e( 'Search PO number, supplier, or project site...', 'vpdl-management' ); ?>" class="vpdl-po-search-input">
		<span id="vpdlPoCountDisplay" class="vpdl-po-count-display">
			<?php printf( esc_html__( 'Showing %d orders', 'vpdl-management' ), absint( is_array( $purchase_orders ) ? count( $purchase_orders ) : 0 ) ); ?>
		</span>
	</div>

	<div class="vpdl-po-responsive-table">
		<table class="vpdl-po-table" id="vpdlPoTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'PO Number', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Supplier / Vendor', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Project / Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Amount', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Delivery Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $purchase_orders ) ) : ?>
					<tr>
						<td colspan="7" class="vpdl-po-empty-state">
							<?php esc_html_e( 'No purchase orders recorded yet. Click "Issue Purchase Order" to begin procurement.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $purchase_orders as $po ) :
						$status_lower = strtolower( (string) $po->status );
						$status_class = 'vpdl-status-pending';
						if ( 'received' === $status_lower ) {
							$status_class = 'vpdl-status-received';
						} elseif ( 'cancelled' === $status_lower ) {
							$status_class = 'vpdl-status-cancelled';
						}

						$status_label  = ucfirst( $status_lower );
						$delivery_str  = ! empty( $po->expected_delivery ) ? date_i18n( 'd M Y', strtotime( (string) $po->expected_delivery ) ) : '—';
						$supplier_name = ! empty( $po->supplier_name ) ? (string) $po->supplier_name : __( 'Unknown Supplier', 'vpdl-management' );
						$view_url      = add_query_arg( array( 'sub' => 'view', 'po_id' => absint( $po->id ) ), $base_url );
						$edit_url      = add_query_arg( array( 'sub' => 'edit', 'po_id' => absint( $po->id ) ), $base_url );
						$del_url       = add_query_arg( array( 'sub' => 'delete', 'po_id' => absint( $po->id ) ), $base_url );
						?>
						<tr class="vpdl-po-row">
							<td class="vpdl-po-num-cell">
								<?php echo esc_html( (string) $po->po_number ); ?>
							</td>
							<td>
								<strong class="vpdl-po-vendor-title"><?php echo esc_html( $supplier_name ); ?></strong>
								<span class="vpdl-po-vendor-meta"><?php echo esc_html( ! empty( $po->supplier_phone ) ? (string) $po->supplier_phone : '—' ); ?></span>
							</td>
							<td class="vpdl-po-project-cell">
								<?php echo esc_html( ! empty( $po->related_project ) ? (string) $po->related_project : '—' ); ?>
							</td>
							<td class="vpdl-po-gross-cell">
								<?php echo esc_html( $currency . ' ' . number_format( (float) $po->grand_total, 2 ) ); ?>
							</td>
							<td class="vpdl-po-date-cell">
								<?php echo esc_html( $delivery_str ); ?>
							</td>
							<td>
								<span class="vpdl-po-status-badge <?php echo esc_attr( $status_class ); ?>">
									<?php echo esc_html( $status_label ); ?>
								</span>
							</td>
							<td class="vpdl-po-actions-cell">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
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