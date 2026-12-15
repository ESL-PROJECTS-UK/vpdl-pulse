<?php
/**
 * Settings Page 1: Corporate Profile
 * File: views/settings/page-company.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required.', 'vpdl-management' ), 403 );
}

$page_url     = admin_url( 'admin.php?page=vpdl&view=settings&sub=company' );
$b_name       = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$company_tag  = (string) get_option( 'vpdl_company_tag', 'Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' );
$phone        = (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
$email        = (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );
$address      = (string) get_option( 'vpdl_address', 'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA' );
$reg_no       = (string) get_option( 'vpdl_reg_no', '08456916' );
$pi_insurance = (string) get_option( 'vpdl_pi_insurance', 'Hiscox Insurance UK (Policy: PI-89210-UK)' );
$logo_url     = (string) get_option( 'vpdl_logo_url', '' );
?>

<style>
	.vpdl-settings-company-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-settings-company-root .vpdl-settings-media-btn {
		padding: 0 18px;
		border-radius: 8px;
		font-size: 13px;
		font-weight: 700;
		background: var(--vpdl-badge-bg);
		border: 1px solid var(--vpdl-border-color);
		color: var(--vpdl-text-main);
		cursor: pointer;
		white-space: nowrap;
	}
	.vpdl-settings-company-root .vpdl-settings-media-btn:hover {
		background: #5482B9 !important;
		border-color: #5482B9 !important;
		color: #ffffff !important;
	}
	.vpdl-settings-company-root .vpdl-settings-save-btn {
		height: 44px;
		padding: 0 28px;
		font-weight: 700;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		border-radius: 8px;
		font-size: 14px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-settings-company-root .vpdl-settings-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-settings-card vpdl-settings-company-root" id="vpdlSettingsCompanyCard" style="padding: 28px; max-width: 860px;">
	<div style="border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 22px;">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'CORPORATE IDENTITY & BRANDING', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Company Identification & Brand Settings', 'vpdl-management' ); ?>
		</h3>
		<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
			<?php esc_html_e( 'These details populate document headers, invoices, and official CAD title blocks.', 'vpdl-management' ); ?>
		</p>
	</div>

	<form method="POST" action="<?php echo esc_url( $page_url ); ?>" id="vpdlSettingsCompanyForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_settings">
		<input type="hidden" name="return_view" value="settings">
		<input type="hidden" name="sub_page" value="company">

		<div class="vpdl-settings-grid-2 vpdl-form-group">
			<div>
				<label for="vpdl_business_name"><?php esc_html_e( 'Registered Business Name', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" id="vpdl_business_name" name="business_name" value="<?php echo esc_attr( $b_name ); ?>" required class="vpdl-form-input">
			</div>
			<div>
				<label for="vpdl_reg_no"><?php esc_html_e( 'Companies House CRN', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" id="vpdl_reg_no" name="reg_no" value="<?php echo esc_attr( $reg_no ); ?>" required placeholder="08456916" class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5C4D8C;">
			</div>
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_company_tag"><?php esc_html_e( 'Professional Scope Subtitle', 'vpdl-management' ); ?></label>
			<input type="text" id="vpdl_company_tag" name="company_tag" value="<?php echo esc_attr( $company_tag ); ?>" class="vpdl-form-input">
		</div>

		<div class="vpdl-settings-grid-2 vpdl-form-group">
			<div>
				<label for="vpdl_phone"><?php esc_html_e( 'Office Phone / WhatsApp', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" id="vpdl_phone" name="phone" value="<?php echo esc_attr( $phone ); ?>" required class="vpdl-form-input" style="font-family: monospace;">
			</div>
			<div>
				<label for="vpdl_email"><?php esc_html_e( 'Enquiries Email', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="email" id="vpdl_email" name="email" value="<?php echo esc_attr( $email ); ?>" required class="vpdl-form-input">
			</div>
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_address"><?php esc_html_e( 'Registered Office Address', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
			<textarea name="address" id="vpdl_address" rows="2" required class="vpdl-form-textarea"><?php echo esc_textarea( $address ); ?></textarea>
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_pi_insurance"><?php esc_html_e( 'Professional Indemnity (PI) Insurance', 'vpdl-management' ); ?></label>
			<input type="text" id="vpdl_pi_insurance" name="pi_insurance" value="<?php echo esc_attr( $pi_insurance ); ?>" placeholder="Hiscox Insurance UK" class="vpdl-form-input">
		</div>

		<div class="vpdl-form-group">
			<label for="vpdlLogoUrlField"><?php esc_html_e( 'Header Logo URL', 'vpdl-management' ); ?></label>
			<div style="display: flex; gap: 10px; flex-wrap: wrap;">
				<input type="url" name="logo_url" id="vpdlLogoUrlField" value="<?php echo esc_url( $logo_url ); ?>" placeholder="https://..." class="vpdl-form-input" style="flex: 1; min-width: 220px;">
				<button type="button" data-action="open-media-uploader" class="vpdl-settings-media-btn">
					<?php esc_html_e( 'Media Library', 'vpdl-management' ); ?>
				</button>
			</div>

			<div id="vpdlLogoPreviewContainer" style="margin-top: 12px; <?php echo '' === trim( $logo_url ) ? 'display:none;' : ''; ?>">
				<div style="padding: 12px; background: rgba(84, 130, 185, 0.06); border: 1px dashed rgba(84, 130, 185, 0.35); border-left: 3px solid #5482B9; border-radius: 8px; display: inline-flex; align-items: center; gap: 12px;">
					<img id="vpdlLogoPreviewImg" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Logo Preview', 'vpdl-management' ); ?>" style="max-height: 40px; width: auto; object-fit: contain;">
					<span style="font-size: 11.5px; color: #5482B9; font-weight: 700;"><?php esc_html_e( 'Active Logo Preview', 'vpdl-management' ); ?></span>
				</div>
			</div>
		</div>

		<button type="submit" class="vpdl-settings-save-btn">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Save Corporate Profile', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>

<script>
(function() {
	var logoInput = document.getElementById('vpdlLogoUrlField');
	var previewBox = document.getElementById('vpdlLogoPreviewContainer');
	var previewImg = document.getElementById('vpdlLogoPreviewImg');
	if (!logoInput || !previewBox || !previewImg) return;

	logoInput.addEventListener('input', function() {
		var val = (this.value || '').trim();
		if (val && /^https?:\/\//i.test(val)) {
			previewImg.src = val;
			previewBox.style.display = '';
		} else {
			previewBox.style.display = 'none';
		}
	});
})();
</script>