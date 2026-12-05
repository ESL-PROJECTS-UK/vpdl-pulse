<?php
/**
 * Settings Page 2: Tax & Billing Rules
 * File: views/settings/page-finance.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_url       = admin_url( 'admin.php?page=vpdl&view=settings&sub=finance' );
$currency       = (string) get_option( 'vpdl_currency', '£' );
$vat_number     = (string) get_option( 'vpdl_vat_number', '' );
$vat_rate       = (float) get_option( 'vpdl_vat_rate', 20.00 );
$quote_validity = (int) get_option( 'vpdl_quote_validity', 30 );
$quote_terms    = (string) get_option( 'vpdl_quote_terms', 'All professional fees are strictly excluding VAT unless stated otherwise. Quotation remains valid for 30 days from date of issuance. Payment milestones: 50% upon booking/site visit initiation, 50% upon drawing submission.' );
?>

<div class="vpdl-settings-card" style="padding: 28px; max-width: 860px;">
	<div style="border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 22px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Taxation Baseline & Proposal Terms', 'vpdl-management' ); ?>
		</h3>
		<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
			<?php esc_html_e( 'Configure HMRC VAT percentages and legal conditions attached to client proposals.', 'vpdl-management' ); ?>
		</p>
	</div>

	<form method="POST" action="<?php echo esc_url( $page_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_settings">
		<input type="hidden" name="sub_page" value="finance">

		<div class="vpdl-settings-grid-3 vpdl-form-group">
			<div>
				<label for="vpdl_currency"><?php esc_html_e( 'Base Currency', 'vpdl-management' ); ?> *</label>
				<input type="text" id="vpdl_currency" name="currency" value="<?php echo esc_attr( $currency ); ?>" required class="vpdl-form-input" style="font-family: monospace; font-weight: 700;">
			</div>
			<div>
				<label for="vpdl_vat_number"><?php esc_html_e( 'HMRC VAT Number', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_vat_number" name="vat_number" value="<?php echo esc_attr( $vat_number ); ?>" placeholder="GB..." class="vpdl-form-input" style="font-family: monospace; font-weight: 700;">
			</div>
			<div>
				<label for="vpdl_vat_rate"><?php esc_html_e( 'Standard VAT Rate (%)', 'vpdl-management' ); ?> *</label>
				<input type="number" step="0.01" min="0" max="100" id="vpdl_vat_rate" name="vat_rate" value="<?php echo esc_attr( (string) $vat_rate ); ?>" required class="vpdl-form-input" style="font-family: monospace; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_quote_validity"><?php esc_html_e( 'Proposal Validity Period (Days)', 'vpdl-management' ); ?> *</label>
			<input type="number" min="7" max="180" id="vpdl_quote_validity" name="quote_validity" value="<?php echo esc_attr( (string) $quote_validity ); ?>" class="vpdl-form-input" style="max-width: 220px; font-family: monospace; font-weight: 700;">
		</div>

		<div class="vpdl-form-group">
			<label for="vpdl_quote_terms"><?php esc_html_e( 'Standard Terms & Remittance Conditions', 'vpdl-management' ); ?></label>
			<textarea name="quote_terms" id="vpdl_quote_terms" rows="5" class="vpdl-form-textarea"><?php echo esc_textarea( $quote_terms ); ?></textarea>
		</div>

		<button type="submit" class="button button-primary" style="height: 44px; padding: 0 28px; font-weight: 700; background: var(--vpdl-accent); border: none; border-radius: 8px; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
			<span><?php esc_html_e( 'Save Tax & Billing Rules', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>