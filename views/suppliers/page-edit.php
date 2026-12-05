<?php
/**
 * Suppliers Page 4: Edit Supplier Profile Form
 * File: views/suppliers/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id     = isset( $_GET['supplier_id'] ) ? absint( $_GET['supplier_id'] ) : 0;
// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$edit_supplier = $target_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_supp} WHERE id = %d", $target_id ) ) : null;

if ( ! $edit_supplier ) :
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
?>

<div class="vpdl-supp-card vpdl-supp-form-card">
	<div class="vpdl-supp-form-header">
		<div>
			<h3 class="vpdl-supp-form-title">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php esc_html_e( 'Edit Supplier Profile', 'vpdl-management' ); ?> (#VPDL-SUPP-<?php echo esc_html( (string) $edit_supplier->id ); ?>)</span>
			</h3>
			<p class="vpdl-supp-form-subtitle">
				<?php esc_html_e( 'Update vendor company name, contact details, trade category, VAT number, and address.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-btn-discard">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel Edit', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_supplier">
		<input type="hidden" name="supplier_id" value="<?php echo esc_attr( (string) $edit_supplier->id ); ?>">

		<div class="vpdl-supp-grid-3 vpdl-supp-form-group">
			<div>
				<label for="vpdl_edit_supp_company"><?php esc_html_e( 'Company / Vendor Name', 'vpdl-management' ); ?> <span class="vpdl-supp-req">*</span></label>
				<input type="text" id="vpdl_edit_supp_company" name="company_name" value="<?php echo esc_attr( (string) $edit_supplier->company_name ); ?>" required class="vpdl-supp-input">
			</div>
			<div>
				<label for="vpdl_edit_supp_contact"><?php esc_html_e( 'Contact Person', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_edit_supp_contact" name="contact_person" value="<?php echo esc_attr( (string) $edit_supplier->contact_person ); ?>" class="vpdl-supp-input">
			</div>
			<div>
				<label for="vpdl_edit_supp_phone"><?php esc_html_e( 'Phone / Direct Line', 'vpdl-management' ); ?> <span class="vpdl-supp-req">*</span></label>
				<input type="text" id="vpdl_edit_supp_phone" name="phone" value="<?php echo esc_attr( (string) $edit_supplier->phone ); ?>" required class="vpdl-supp-input">
			</div>
		</div>

		<div class="vpdl-supp-grid-3 vpdl-supp-form-group">
			<div>
				<label for="vpdl_edit_supp_email"><?php esc_html_e( 'Email Address', 'vpdl-management' ); ?></label>
				<input type="email" id="vpdl_edit_supp_email" name="email" value="<?php echo esc_attr( (string) $edit_supplier->email ); ?>" class="vpdl-supp-input">
			</div>
			<div>
				<label for="vpdl_edit_supp_category"><?php esc_html_e( 'Supply / Trade Category', 'vpdl-management' ); ?></label>
				<select id="vpdl_edit_supp_category" name="category" class="vpdl-supp-select">
					<?php foreach ( array( 'Materials', 'Structural Steel', 'Timber & Joinery', 'Survey & Testing', 'Subcontractor' ) as $scat ) : ?>
						<option value="<?php echo esc_attr( $scat ); ?>" <?php selected( (string) $edit_supplier->category, $scat ); ?>><?php echo esc_html( $scat ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_edit_supp_vat"><?php esc_html_e( 'VAT Registration No.', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_edit_supp_vat" name="vat_number" value="<?php echo esc_attr( (string) $edit_supplier->vat_number ); ?>" class="vpdl-supp-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-supp-form-group">
			<label for="vpdl_edit_supp_address"><?php esc_html_e( 'Depot / Office Address', 'vpdl-management' ); ?></label>
			<textarea id="vpdl_edit_supp_address" name="address" rows="2" class="vpdl-supp-textarea"><?php echo esc_textarea( (string) $edit_supplier->address ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center;">
			<button type="submit" class="vpdl-supp-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update Supplier Profile', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-btn-discard">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>