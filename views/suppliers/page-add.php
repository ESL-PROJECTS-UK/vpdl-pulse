<?php
/**
 * Suppliers Page 2: Register New Supplier Form
 * File: views/suppliers/page-add.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_suppliers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Insufficient privileges.', 'vpdl-management' ), 403 );
}

$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=suppliers' );
?>

<style>
	.vpdl-supp-add-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-supp-add-root .vpdl-supp-req {
		color: #D71920 !important;
	}
	.vpdl-supp-add-root .vpdl-supp-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-supp-add-root .vpdl-supp-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-supp-card vpdl-supp-form-card vpdl-supp-add-root" id="vpdlSupplierAddCard">
	<div class="vpdl-supp-form-header">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'VENDOR ONBOARDING', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-supp-form-title">
				<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
				<span><?php esc_html_e( 'Register New Supplier / Vendor', 'vpdl-management' ); ?></span>
			</h3>
			<p class="vpdl-supp-form-subtitle">
				<?php esc_html_e( 'Add vendor profile, contact details, trade category, VAT registration, and yard/office address.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSupplierAddForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_supplier">

		<div class="vpdl-supp-grid-3 vpdl-supp-form-group">
			<div>
				<label for="vpdl_supp_company"><?php esc_html_e( 'Company / Vendor Name', 'vpdl-management' ); ?> <span class="vpdl-supp-req">*</span></label>
				<input type="text" id="vpdl_supp_company" name="company_name" required class="vpdl-supp-input" placeholder="<?php esc_attr_e( 'e.g. Thames Structural Steel Ltd', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_supp_contact"><?php esc_html_e( 'Contact Person', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_supp_contact" name="contact_person" class="vpdl-supp-input" placeholder="<?php esc_attr_e( 'e.g. Mark Thompson', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_supp_phone"><?php esc_html_e( 'Phone / Direct Line', 'vpdl-management' ); ?> <span class="vpdl-supp-req">*</span></label>
				<input type="text" id="vpdl_supp_phone" name="phone" required class="vpdl-supp-input" placeholder="<?php esc_attr_e( 'e.g. +44 20 7946 0192', 'vpdl-management' ); ?>">
			</div>
		</div>

		<div class="vpdl-supp-grid-3 vpdl-supp-form-group">
			<div>
				<label for="vpdl_supp_email"><?php esc_html_e( 'Email Address', 'vpdl-management' ); ?></label>
				<input type="email" id="vpdl_supp_email" name="email" class="vpdl-supp-input" placeholder="<?php esc_attr_e( 'e.g. orders@vendor.co.uk', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_supp_category"><?php esc_html_e( 'Supply / Trade Category', 'vpdl-management' ); ?></label>
				<select id="vpdl_supp_category" name="category" class="vpdl-supp-select">
					<option value="Materials"><?php esc_html_e( 'Building Materials', 'vpdl-management' ); ?></option>
					<option value="Structural Steel"><?php esc_html_e( 'Structural Steel & RSJ', 'vpdl-management' ); ?></option>
					<option value="Timber & Joinery"><?php esc_html_e( 'Timber & Joinery', 'vpdl-management' ); ?></option>
					<option value="Survey & Testing"><?php esc_html_e( 'Site Survey & Soil Testing', 'vpdl-management' ); ?></option>
					<option value="Subcontractor"><?php esc_html_e( 'Specialist Subcontractor', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_supp_vat"><?php esc_html_e( 'VAT Registration No.', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_supp_vat" name="vat_number" class="vpdl-supp-input" placeholder="<?php esc_attr_e( 'e.g. GB 987 6543 21', 'vpdl-management' ); ?>" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-supp-form-group">
			<label for="vpdl_supp_address"><?php esc_html_e( 'Depot / Office Address', 'vpdl-management' ); ?></label>
			<textarea id="vpdl_supp_address" name="address" rows="2" class="vpdl-supp-textarea" placeholder="<?php esc_attr_e( 'Full yard or business address for dispatch and billing records', 'vpdl-management' ); ?>"></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center;">
			<button type="submit" class="vpdl-supp-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save & Register Supplier', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-supp-btn-discard" style="text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>