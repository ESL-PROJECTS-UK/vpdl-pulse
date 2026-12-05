<?php
/**
 * Suppliers Page 3: Detailed Supplier Dossier View
 * File: views/suppliers/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id       = isset( $_GET['supplier_id'] ) ? absint( $_GET['supplier_id'] ) : 0;
$single_supplier = null;
$supp_pos        = array();
$supp_metrics    = null;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( $target_id > 0 ) {
	$single_supplier = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_supp} WHERE id = %d", $target_id ) );
	if ( $single_supplier ) {
		$supp_pos     = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t_po} WHERE supplier_id = %d ORDER BY id DESC", $target_id ) );
		$supp_metrics = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT 
                    COUNT(id) AS po_count,
                    COALESCE(SUM(CASE WHEN status != 'Cancelled' THEN grand_total ELSE 0 END), 0.00) AS total_spend
                   FROM {$t_po} 
                   WHERE supplier_id = %d",
				$target_id
			)
		);
	}
}
// phpcs:enable

if ( ! $single_supplier ) :
	?>
	<div class="vpdl-supp-card vpdl-supp-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested supplier profile was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$s_company  = ! empty( $single_supplier->company_name ) ? (string) $single_supplier->company_name : __( 'Unnamed Vendor', 'vpdl-management' );
$s_category = ! empty( $single_supplier->category ) ? (string) $single_supplier->category : __( 'Materials', 'vpdl-management' );
$s_contact  = ! empty( $single_supplier->contact_person ) ? (string) $single_supplier->contact_person : __( 'Primary Desk', 'vpdl-management' );
$s_phone    = (string) ( $single_supplier->phone ?? '' );
$s_email    = (string) ( $single_supplier->email ?? '' );
$s_vat      = (string) ( $single_supplier->vat_number ?? '' );
$s_address  = (string) ( $single_supplier->address ?? '' );
$s_status   = ! empty( $single_supplier->status ) ? (string) $single_supplier->status : 'Active';
?>

<div class="vpdl-supp-card vpdl-supp-table-wrap">
	<div class="vpdl-dossier-topbar">
		<div class="vpdl-dossier-header-left">
			<div class="vpdl-dossier-main-icon">
				<?php echo vpdl_get_svg( 'supplier', '', 24 ); ?>
			</div>
			<div>
				<h2 class="vpdl-dossier-name"><?php echo esc_html( $s_company ); ?></h2>
				<div class="vpdl-dossier-meta">
					<span><?php echo esc_html( $s_category ); ?></span>
					<span style="font-family: monospace; font-weight: 700; color: var(--vpdl-accent);">#VPDL-SUPP-<?php echo esc_html( (string) $single_supplier->id ); ?></span>
					<span><?php esc_html_e( 'Status:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $s_status ); ?></strong></span>
				</div>
			</div>
		</div>

		<div class="vpdl-dossier-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=purchase-orders&tab=add&supplier_id=' . absint( $single_supplier->id ) ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-po" style="padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'purchase_order', '', 14 ); ?>
				<span><?php esc_html_e( 'Issue Purchase Order', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'supplier_id' => $single_supplier->id ), $base_url ) ); ?>" class="vpdl-supp-action-btn vpdl-btn-edit">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Vendor', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-dossier-metrics-grid">
		<div class="vpdl-supp-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Primary Contact', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-phone"><?php echo esc_html( $s_phone ?: '—' ); ?></div>
			<div class="vpdl-dossier-sub-detail">
				<?php echo esc_html( $s_contact ); ?>
				<?php if ( ! empty( $s_email ) ) : ?>
					• <span><?php echo esc_html( $s_email ); ?></span>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-supp-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Total Spend (Inc. VAT)', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-spend">
				<?php echo esc_html( $currency . ' ' . number_format( (float) ( $supp_metrics->total_spend ?? 0 ), 2 ) ); ?>
			</div>
			<div class="vpdl-dossier-sub-detail">
				<?php printf( esc_html__( 'Purchase Orders: %d', 'vpdl-management' ), absint( $supp_metrics->po_count ?? 0 ) ); ?>
			</div>
		</div>

		<div class="vpdl-supp-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Tax & VAT Registration', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val" style="font-family: monospace; color: var(--vpdl-accent);">
				<?php echo esc_html( ! empty( $s_vat ) ? $s_vat : __( 'Not Registered', 'vpdl-management' ) ); ?>
			</div>
			<div class="vpdl-dossier-sub-detail"><?php esc_html_e( 'HMRC Supplier Reference', 'vpdl-management' ); ?></div>
		</div>

		<div class="vpdl-supp-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Depot / Office Address', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-addr">
				<?php echo esc_html( ! empty( $s_address ) ? $s_address : __( 'Standard Vendor Address', 'vpdl-management' ) ); ?>
			</div>
		</div>
	</div>

	<!-- Purchase Orders History for this Supplier -->
	<div class="vpdl-supp-card" style="padding: 18px;">
		<h4 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Purchase Orders Issued to This Vendor', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $supp_pos ) ); ?>)
		</h4>
		<?php if ( ! empty( $supp_pos ) ) : ?>
			<div class="vpdl-supp-responsive-table">
				<table class="vpdl-supp-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'PO Number', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Project / Site', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Delivery Date', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
							<th style="text-align: right;"><?php esc_html_e( 'Gross Amount', 'vpdl-management' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $supp_pos as $po ) : ?>
							<tr>
								<td style="font-family: monospace; font-weight: 700; color: var(--vpdl-accent);"><?php echo esc_html( (string) $po->po_number ); ?></td>
								<td><?php echo esc_html( (string) $po->related_project ); ?></td>
								<td style="font-family: monospace; font-size: 12px;"><?php echo esc_html( ! empty( $po->expected_delivery ) ? (string) $po->expected_delivery : '—' ); ?></td>
								<td><span class="vpdl-supp-pill vpdl-pill-cat"><?php echo esc_html( (string) $po->status ); ?></span></td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $po->grand_total, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php else : ?>
			<p style="color: var(--vpdl-text-muted); font-size: 12.5px; margin: 0;"><?php esc_html_e( 'No purchase orders issued to this supplier yet.', 'vpdl-management' ); ?></p>
		<?php endif; ?>
	</div>
</div>