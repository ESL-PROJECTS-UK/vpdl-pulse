<?php
/**
 * Suppliers Page 1: Suppliers Directory Table
 * File: views/suppliers/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_suppliers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_supp   = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$t_po     = isset( $t_po ) ? $t_po : $wpdb->prefix . 'vpdl_purchase_orders';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=suppliers' );
$is_admin = current_user_can( 'manage_options' );
$can_po   = $is_admin || current_user_can( 'vpdl_manage_po' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$suppliers = $wpdb->get_results(
	"SELECT s.*,
			COALESCE(po_agg.total_pos, 0) AS total_pos,
			COALESCE(po_agg.total_spend, 0.00) AS total_spend
	 FROM {$t_supp} s
	 LEFT JOIN (
		 SELECT supplier_id,
				COUNT(id) AS total_pos,
				COALESCE(SUM(CASE WHEN status != 'Cancelled' THEN grand_total ELSE 0.00 END), 0.00) AS total_spend
		 FROM {$t_po}
		 GROUP BY supplier_id
	 ) po_agg ON po_agg.supplier_id = s.id
	 ORDER BY s.id DESC
	 LIMIT 200"
);
// phpcs:enable
?>

<style>
	.vpdl-supp-table-wrap {
		border-top: 3px solid #D71920;
	}
	.vpdl-supp-vat-badge {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.25);
	}
	.vpdl-supp-spend-val {
		color: #5482B9 !important;
		font-weight: 800;
	}
	.vpdl-pill-status-active {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-pill-status-inactive {
		background: rgba(215, 25, 32, 0.10) !important;
		color: #D71920 !important;
		border: 1px solid rgba(215, 25, 32, 0.28);
	}
	.vpdl-supp-action-btn.vpdl-btn-po {
		background: #0B0B0D !important;
		color: #ffffff !important;
		border-color: #0B0B0D !important;
	}
	.vpdl-supp-action-btn.vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-supp-action-btn.vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-supp-card vpdl-supp-table-wrap" id="vpdlSuppliersListCard">
	<div class="vpdl-supp-search-row vpdl-no-print">
		<input type="text" id="vpdlSupplierSearch" placeholder="<?php esc_attr_e( 'Search suppliers by company, contact, category, phone, or VAT...', 'vpdl-management' ); ?>" class="vpdl-supp-search-input">
		<span id="vpdlSupplierCountDisplay" class="vpdl-supp-count-display">
			<?php
			printf(
				/* translators: %d: number of suppliers displayed */
				esc_html__( 'Showing %d suppliers', 'vpdl-management' ),
				absint( is_array( $suppliers ) ? count( $suppliers ) : 0 )
			);
			?>
		</span>
	</div>

	<div class="vpdl-supp-responsive-table">
		<table class="vpdl-supp-table" id="vpdlSuppliersTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Supplier & Category', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Contact & VAT', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'POs & Total Spend', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $suppliers ) ) : ?>
					<tr>
						<td colspan="5" class="vpdl-supp-empty-state">
							<?php esc_html_e( 'No suppliers or vendors registered yet. Click "Register Supplier" to add your first vendor.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $suppliers as $supp ) :
						$supp_id    = absint( $supp->id ?? 0 );
						$s_company  = ! empty( $supp->company_name ) ? (string) $supp->company_name : __( 'Unnamed Vendor', 'vpdl-management' );
						$s_category = ! empty( $supp->category ) ? (string) $supp->category : __( 'Materials', 'vpdl-management' );
						$s_contact  = (string) ( $supp->contact_person ?? '' );
						$s_phone    = (string) ( $supp->phone ?? '' );
						$s_email    = (string) ( $supp->email ?? '' );
						$s_vat      = (string) ( $supp->vat_number ?? '' );
						$s_status   = ! empty( $supp->status ) ? (string) $supp->status : 'Active';
						$po_cnt     = (int) ( $supp->total_pos ?? 0 );
						$spend_amt  = (float) ( $supp->total_spend ?? 0.00 );
						$st_class   = 'Active' === $s_status ? 'vpdl-pill-status-active' : 'vpdl-pill-status-inactive';
						?>
						<tr class="vpdl-supp-row" style="break-inside: avoid;">
							<td>
								<strong class="vpdl-supp-company-title"><?php echo esc_html( $s_company ); ?></strong>
								<span class="vpdl-supp-pill vpdl-pill-cat"><?php echo esc_html( $s_category ); ?></span>
								<?php if ( ! empty( $s_contact ) ) : ?>
									<div class="vpdl-supp-contact-sub"><?php echo esc_html( $s_contact ); ?></div>
								<?php endif; ?>
							</td>
							<td>
								<div class="vpdl-supp-phone-val"><?php echo '' !== $s_phone ? esc_html( $s_phone ) : '—'; ?></div>
								<?php if ( ! empty( $s_email ) ) : ?>
									<div class="vpdl-supp-email-sub"><?php echo esc_html( $s_email ); ?></div>
								<?php endif; ?>
								<?php if ( ! empty( $s_vat ) ) : ?>
									<span class="vpdl-supp-vat-badge">
										<?php
										printf(
											/* translators: %s: VAT registration number */
											esc_html__( 'VAT: %s', 'vpdl-management' ),
											esc_html( $s_vat )
										);
										?>
									</span>
								<?php endif; ?>
							</td>
							<td>
								<div class="vpdl-supp-stat-line">
									<?php
									printf(
										/* translators: %d: total purchase orders issued */
										esc_html__( 'POs Issued: %d', 'vpdl-management' ),
										absint( $po_cnt )
									);
									?>
								</div>
								<div class="vpdl-supp-spend-val">
									<?php echo esc_html( $currency . ' ' . number_format( $spend_amt, 2 ) ); ?>
								</div>
							</td>
							<td>
								<span class="vpdl-supp-pill <?php echo esc_attr( $st_class ); ?>">
									<?php echo esc_html( $s_status ); ?>
								</span>
							</td>
							<td class="vpdl-supp-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'supplier_id' => $supp_id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-view">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'supplier_id' => $supp_id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-edit">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $can_po ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=purchase-orders&tab=add&supplier_id=' . $supp_id ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-po">
										<?php echo vpdl_get_svg( 'purchase_order', '', 13 ); ?>
										<span><?php esc_html_e( 'Create PO', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'supplier_id' => $supp_id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-delete">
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