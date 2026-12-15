<?php
/**
 * Settings Page 2: Tax & Billing Rules
 * File: views/settings/page-finance.php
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

$page_url       = admin_url( 'admin.php?page=vpdl&view=settings&sub=finance' );
$currency       = (string) get_option( 'vpdl_currency', '£' );
$vat_number     = (string) get_option( 'vpdl_vat_number', '' );
$vat_rate       = (float) get_option( 'vpdl_vat_rate', 20.00 );
$quote_validity = (int) get_option( 'vpdl_quote_validity', 30 );
$quote_terms    = (string) get_option( 'vpdl_quote_terms', 'All professional fees are strictly excluding VAT unless stated otherwise. Quotation remains valid for 30 days from date of issuance. Payment milestones: 50% upon booking/site visit initiation, 50% upon drawing submission.' );
?>

<style>
	.vpdl-settings-finance-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-settings-finance-root .vpdl-settings-save-btn {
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
	.vpdl-settings-finance-root .vpdl-settings-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-settings-card vpdl-settings-finance-root" id="vpdlSettingsFinanceCard" style="padding: 28px; max-width: 860px;">
	<div style="border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 22px;">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'HMRC VAT & COMMERCIAL TERMS', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Taxation Baseline & Proposal Terms', 'vpdl-management' ); ?>
		</h3>
		<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
			<?php esc_html_e( 'Configure HMRC VAT percentages and legal conditions attached to client proposals.', 'vpdl-management' ); ?>
		</p>
	</div>

	<form method="POST" action="<?php echo esc_url( $page_url ); ?>" id="vpdlSettingsFinanceForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_settings">
		<input type="hidden" name="return_view" value="settings">
		<input type="hidden" name="sub_page" value="finance">

		<div class="vpdl-settings-grid-3 vpdl-form-group">
			<div>
				<label for="vpdl_currency"><?php esc_html_e( 'Base Currency', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" id="vpdl_currency" name="currency" value="<?php echo esc_attr( $currency ); ?>" required class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5482B9;">
			</div>
			<div>
				<label for="vpdl_vat_number"><?php esc_html_e( 'HMRC VAT Number', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_vat_number" name="vat_number" value="<?php echo esc_attr( $vat_number ); ?>" placeholder="GB..." class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5C4D8C;">
			</div>
			<div>
				<label for="vpdl_vat_rate"><?php esc_html_e( 'Standard VAT Rate (%)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="number" step="0.01" min="0" max="100" id="vpdl_vat_rate" name="vat_rate" value="<?php echo esc_attr( (string) $vat_rate ); ?>" required class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5482B9;">
			</div>
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_quote_validity"><?php esc_html_e( 'Proposal Validity Period (Days)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
			<input type="number" min="7" max="180" id="vpdl_quote_validity" name="quote_validity" value="<?php echo esc_attr( (string) $quote_validity ); ?>" required class="vpdl-form-input" style="max-width: 220px; font-family: monospace; font-weight: 700; color: #0B0B0D;">
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_quote_terms"><?php esc_html_e( 'Standard Terms & Remittance Conditions', 'vpdl-management' ); ?></label>
			<textarea name="quote_terms" id="vpdl_quote_terms" rows="5" class="vpdl-form-textarea"><?php echo esc_textarea( $quote_terms ); ?></textarea>
		</div>

		<button type="submit" class="vpdl-settings-save-btn">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Save Tax & Billing Rules', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>