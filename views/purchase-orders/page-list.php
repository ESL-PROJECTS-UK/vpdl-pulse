<?php
/**
 * Purchase Orders Page 1: All Purchase Orders Registry
 * File: views/purchase-orders/page-list.php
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

$t_po     = isset( $t_po ) ? $t_po : $wpdb->prefix . 'vpdl_purchase_orders';
$t_supp   = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=purchase-orders' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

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

<style>
	.vpdl-po-list-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-po-list-root .vpdl-po-num-cell {
		font-family: monospace;
		font-weight: 800;
		color: #0B0B0D;
	}
	.vpdl-po-list-root .vpdl-po-gross-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5482B9;
	}
	.vpdl-po-list-root .vpdl-status-pending {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.28);
	}
	.vpdl-po-list-root .vpdl-status-received {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-po-list-root .vpdl-status-cancelled {
		background: rgba(215, 25, 32, 0.10) !important;
		color: #D71920 !important;
		border: 1px solid rgba(215, 25, 32, 0.28);
	}
	.vpdl-po-list-root .vpdl-po-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-po-list-root .vpdl-po-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-po-card vpdl-po-table-wrap vpdl-po-list-root" id="vpdlPoListCard">
	<div class="vpdl-po-search-row vpdl-no-print">
		<input type="text" id="vpdlPoSearch" placeholder="<?php esc_attr_e( 'Search PO number, supplier, or project site...', 'vpdl-management' ); ?>" class="vpdl-po-search-input">
		<span id="vpdlPoCountDisplay" class="vpdl-po-count-display">
			<?php
			printf(
				/* translators: %d: number of purchase orders displayed */
				esc_html__( 'Showing %d orders', 'vpdl-management' ),
				absint( is_array( $purchase_orders ) ? count( $purchase_orders ) : 0 )
			);
			?>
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
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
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
						$po_id        = absint( $po->id ?? 0 );
						$status_lower = strtolower( (string) ( $po->status ?? 'pending' ) );
						$status_class = 'vpdl-status-pending';
						if ( 'received' === $status_lower ) {
							$status_class = 'vpdl-status-received';
						} elseif ( 'cancelled' === $status_lower ) {
							$status_class = 'vpdl-status-cancelled';
						}

						$status_label  = ucfirst( $status_lower );
						$raw_delivery  = (string) ( $po->expected_delivery ?? '' );
						$delivery_ts   = '' !== $raw_delivery ? strtotime( $raw_delivery ) : false;
						$delivery_str  = false !== $delivery_ts ? date_i18n( 'd M Y', $delivery_ts ) : '—';
						$supplier_name = ! empty( $po->supplier_name ) ? (string) $po->supplier_name : __( 'Unknown Supplier', 'vpdl-management' );
						$view_url      = add_query_arg( array( 'sub' => 'view', 'po_id' => $po_id ), $base_url );
						$edit_url      = add_query_arg( array( 'sub' => 'edit', 'po_id' => $po_id ), $base_url );
						$del_url       = add_query_arg( array( 'sub' => 'delete', 'po_id' => $po_id ), $base_url );
						?>
						<tr class="vpdl-po-row" style="break-inside: avoid;">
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
							<td class="vpdl-po-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-po-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-po-btn-view vpdl-po-btn-delete" style="text-decoration: none;">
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