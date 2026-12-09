<?php
/**
 * Suppliers Page 1: Suppliers Directory Table
 * File: views/suppliers/page-list.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$suppliers = $wpdb->get_results(
	"SELECT s.*, 
            (SELECT COUNT(id) FROM {$t_po} WHERE supplier_id = s.id) AS total_pos,
            (SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_po} WHERE supplier_id = s.id AND status != 'Cancelled') AS total_spend
     FROM {$t_supp} s 
     ORDER BY s.id DESC 
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-supp-card vpdl-supp-table-wrap">
	<div class="vpdl-supp-search-row vpdl-no-print">
		<input type="text" id="vpdlSupplierSearch" placeholder="<?php esc_attr_e( 'Search suppliers by company, contact, category, phone, or VAT...', 'vpdl-management' ); ?>" class="vpdl-supp-search-input">
		<span id="vpdlSupplierCountDisplay" class="vpdl-supp-count-display">
			<?php printf( esc_html__( 'Showing %d suppliers', 'vpdl-management' ), absint( is_array( $suppliers ) ? count( $suppliers ) : 0 ) ); ?>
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
								<div class="vpdl-supp-phone-val"><?php echo esc_html( $s_phone ); ?></div>
								<?php if ( ! empty( $s_email ) ) : ?>
									<div class="vpdl-supp-email-sub"><?php echo esc_html( $s_email ); ?></div>
								<?php endif; ?>
								<?php if ( ! empty( $s_vat ) ) : ?>
									<span class="vpdl-supp-vat-badge"><?php printf( esc_html__( 'VAT: %s', 'vpdl-management' ), esc_html( $s_vat ) ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="vpdl-supp-stat-line">
									<?php printf( esc_html__( 'POs Issued: %d', 'vpdl-management' ), absint( $po_cnt ) ); ?>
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
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'supplier_id' => $supp->id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-view">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'supplier_id' => $supp->id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-edit">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=purchase-orders&tab=add&supplier_id=' . absint( $supp->id ) ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-po">
									<?php echo vpdl_get_svg( 'purchase_order', '', 13 ); ?>
									<span><?php esc_html_e( 'Create PO', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'supplier_id' => $supp->id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-delete">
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