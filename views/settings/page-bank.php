<?php
/**
 * Settings Page 3: Banking & BACS
 * File: views/settings/page-bank.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_url      = admin_url( 'admin.php?page=vpdl&view=settings&sub=bank' );
$bank_name     = (string) get_option( 'vpdl_bank_name', 'Barclays Bank UK PLC' );
$bank_acc_name = (string) get_option( 'vpdl_bank_account_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$bank_acc_no   = (string) get_option( 'vpdl_bank_account_no', '83749201' );
$bank_sort_cd  = (string) get_option( 'vpdl_bank_sort_code', '20-04-15' );
$bank_iban     = (string) get_option( 'vpdl_bank_iban', '' );
$bank_swift    = (string) get_option( 'vpdl_bank_swift', '' );
?>

<div class="vpdl-settings-bank-grid">
	
	<!-- Left Side Form -->
	<div class="vpdl-settings-card" style="padding: 28px;">
		<div style="border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 22px;">
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'BACS & Faster Payments Setup', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Direct BACS remittance parameters printed on outgoing invoices.', 'vpdl-management' ); ?>
			</p>
		</div>

		<form method="POST" action="<?php echo esc_url( $page_url ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="save_settings">
			<input type="hidden" name="sub_page" value="bank">

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_bank"><?php esc_html_e( 'Bank Institution', 'vpdl-management' ); ?> *</label>
					<input type="text" name="bank_name" id="vpdl_input_bank" value="<?php echo esc_attr( $bank_name ); ?>" required data-action="update-bank-card" class="vpdl-form-input">
				</div>
				<div>
					<label for="vpdl_input_acc_name"><?php esc_html_e( 'Account / Beneficiary Name', 'vpdl-management' ); ?> *</label>
					<input type="text" name="bank_account_name" id="vpdl_input_acc_name" value="<?php echo esc_attr( $bank_acc_name ); ?>" required data-action="update-bank-card" class="vpdl-form-input">
				</div>
			</div>

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_acc_no"><?php esc_html_e( 'Account Number', 'vpdl-management' ); ?> *</label>
					<input type="text" name="bank_account_no" id="vpdl_input_acc_no" value="<?php echo esc_attr( $bank_acc_no ); ?>" required data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; font-weight: 700;">
				</div>
				<div>
					<label for="vpdl_input_sort_code"><?php esc_html_e( 'Sort Code', 'vpdl-management' ); ?> *</label>
					<input type="text" name="bank_sort_code" id="vpdl_input_sort_code" value="<?php echo esc_attr( $bank_sort_cd ); ?>" required data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; font-weight: 700;">
				</div>
			</div>

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_iban"><?php esc_html_e( 'IBAN (Optional)', 'vpdl-management' ); ?></label>
					<input type="text" name="bank_iban" id="vpdl_input_iban" value="<?php echo esc_attr( $bank_iban ); ?>" data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace;">
				</div>
				<div>
					<label for="vpdl_input_swift"><?php esc_html_e( 'SWIFT / BIC (Optional)', 'vpdl-management' ); ?></label>
					<input type="text" name="bank_swift" id="vpdl_input_swift" value="<?php echo esc_attr( $bank_swift ); ?>" data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace;">
				</div>
			</div>

			<button type="submit" class="button button-primary" style="height: 44px; padding: 0 28px; font-weight: 700; background: var(--vpdl-accent); border: none; border-radius: 8px; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save Bank Details', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side Live Preview Card -->
	<div class="vpdl-settings-card" style="padding: 24px; height: fit-content; background: linear-gradient(135deg, rgba(2, 132, 199, 0.05) 0%, rgba(2, 132, 199, 0.01) 100%); border: 1.5px solid rgba(2, 132, 199, 0.2);">
		<div style="font-size: 11px; font-weight: 800; color: var(--vpdl-accent); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
			<span style="width: 6px; height: 6px; border-radius: 50%; background: var(--vpdl-accent);"></span>
			<?php esc_html_e( 'Invoice Footer Preview', 'vpdl-management' ); ?>
		</div>

		<h4 style="margin: 0 0 14px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Bank Remittance Advice', 'vpdl-management' ); ?>
		</h4>

		<div style="display: flex; flex-direction: column; gap: 10px; font-size: 12.5px; line-height: 1.6; border-top: 1px dashed var(--vpdl-border-color); padding-top: 12px;">
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Bank:', 'vpdl-management' ); ?></span>
				<strong style="color: var(--vpdl-text-main);" id="cardBank"><?php echo esc_html( $bank_name ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Beneficiary:', 'vpdl-management' ); ?></span>
				<strong style="color: var(--vpdl-text-main);" id="cardAccName"><?php echo esc_html( $bank_acc_name ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Account No:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #10b981;" id="cardAccNo"><?php echo esc_html( $bank_acc_no ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Sort Code:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #10b981;" id="cardSortCode"><?php echo esc_html( $bank_sort_cd ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'IBAN:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: var(--vpdl-text-main);" id="cardIban"><?php echo esc_html( ! empty( $bank_iban ) ? $bank_iban : '—' ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'SWIFT/BIC:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: var(--vpdl-text-main);" id="cardSwift"><?php echo esc_html( ! empty( $bank_swift ) ? $bank_swift : '—' ); ?></strong>
			</div>
		</div>

		<div style="margin-top: 16px; padding: 10px; border-radius: 6px; background: rgba(2, 132, 199, 0.06); font-size: 11.5px; color: var(--vpdl-text-muted); line-height: 1.5;">
			<?php esc_html_e( 'Please quote the Invoice Number as the electronic payment reference.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>