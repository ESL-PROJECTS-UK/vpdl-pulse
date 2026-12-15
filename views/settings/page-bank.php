<?php
/**
 * Settings Page 3: Banking & BACS
 * File: views/settings/page-bank.php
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

$page_url      = admin_url( 'admin.php?page=vpdl&view=settings&sub=bank' );
$bank_name     = (string) get_option( 'vpdl_bank_name', 'Barclays Bank UK PLC' );
$bank_acc_name = (string) get_option( 'vpdl_bank_account_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$bank_acc_no   = (string) get_option( 'vpdl_bank_account_no', '83749201' );
$bank_sort_cd  = (string) get_option( 'vpdl_bank_sort_code', '20-04-15' );
$bank_iban     = (string) get_option( 'vpdl_bank_iban', '' );
$bank_swift    = (string) get_option( 'vpdl_bank_swift', '' );
?>

<style>
	.vpdl-settings-bank-root .vpdl-settings-bank-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-settings-bank-root .vpdl-settings-bank-preview-card {
		padding: 24px;
		height: fit-content;
		background: var(--vpdl-card-bg);
		border: 1px solid var(--vpdl-border-color);
		border-top: 4px solid #5482B9 !important;
	}
	.vpdl-settings-bank-root .vpdl-settings-save-btn {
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
	.vpdl-settings-bank-root .vpdl-settings-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-settings-bank-grid vpdl-settings-bank-root" id="vpdlSettingsBankGrid">

	<!-- Left Side Form -->
	<div class="vpdl-settings-card vpdl-settings-bank-form-card" style="padding: 28px;">
		<div style="border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 22px;">
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'REMITTANCE & SETTLEMENT ACCOUNT', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'BACS & Faster Payments Setup', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Direct BACS remittance parameters printed on outgoing invoices.', 'vpdl-management' ); ?>
			</p>
		</div>

		<form method="POST" action="<?php echo esc_url( $page_url ); ?>" id="vpdlSettingsBankForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="save_settings">
			<input type="hidden" name="return_view" value="settings">
			<input type="hidden" name="sub_page" value="bank">

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_bank"><?php esc_html_e( 'Bank Institution', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="text" name="bank_name" id="vpdl_input_bank" value="<?php echo esc_attr( $bank_name ); ?>" required data-action="update-bank-card" class="vpdl-form-input">
				</div>
				<div>
					<label for="vpdl_input_acc_name"><?php esc_html_e( 'Account / Beneficiary Name', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="text" name="bank_account_name" id="vpdl_input_acc_name" value="<?php echo esc_attr( $bank_acc_name ); ?>" required data-action="update-bank-card" class="vpdl-form-input">
				</div>
			</div>

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_acc_no"><?php esc_html_e( 'Account Number', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="text" name="bank_account_no" id="vpdl_input_acc_no" value="<?php echo esc_attr( $bank_acc_no ); ?>" required data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5482B9;">
				</div>
				<div>
					<label for="vpdl_input_sort_code"><?php esc_html_e( 'Sort Code', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="text" name="bank_sort_code" id="vpdl_input_sort_code" value="<?php echo esc_attr( $bank_sort_cd ); ?>" required data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; font-weight: 700; color: #5482B9;">
				</div>
			</div>

			<div class="vpdl-settings-grid-2 vpdl-form-group">
				<div>
					<label for="vpdl_input_iban"><?php esc_html_e( 'IBAN (Optional)', 'vpdl-management' ); ?></label>
					<input type="text" name="bank_iban" id="vpdl_input_iban" value="<?php echo esc_attr( $bank_iban ); ?>" data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; color: #5C4D8C;">
				</div>
				<div>
					<label for="vpdl_input_swift"><?php esc_html_e( 'SWIFT / BIC (Optional)', 'vpdl-management' ); ?></label>
					<input type="text" name="bank_swift" id="vpdl_input_swift" value="<?php echo esc_attr( $bank_swift ); ?>" data-action="update-bank-card" class="vpdl-form-input" style="font-family: monospace; color: #5C4D8C;">
				</div>
			</div>

			<button type="submit" class="vpdl-settings-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Save Bank Details', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side Live Preview Card -->
	<div class="vpdl-settings-card vpdl-settings-bank-preview-card" id="vpdlBankPreviewCard">
		<div style="font-size: 11px; font-weight: 800; color: #5C4D8C; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
			<span style="width: 7px; height: 7px; border-radius: 50%; background: #D71920;"></span>
			<?php esc_html_e( 'Invoice Footer Preview', 'vpdl-management' ); ?>
		</div>

		<h4 style="margin: 0 0 14px 0; font-size: 14.5px; font-weight: 800; color: #0B0B0D;">
			<?php esc_html_e( 'Bank Remittance Advice', 'vpdl-management' ); ?>
		</h4>

		<div style="display: flex; flex-direction: column; gap: 10px; font-size: 12.5px; line-height: 1.6; border-top: 1px dashed var(--vpdl-border-color); padding-top: 12px;">
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Bank:', 'vpdl-management' ); ?></span>
				<strong style="color: var(--vpdl-text-main); text-align: right;" id="cardBank"><?php echo esc_html( $bank_name ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Beneficiary:', 'vpdl-management' ); ?></span>
				<strong style="color: var(--vpdl-text-main); text-align: right;" id="cardAccName"><?php echo esc_html( $bank_acc_name ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Account No:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #5482B9;" id="cardAccNo"><?php echo esc_html( $bank_acc_no ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'Sort Code:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #5482B9;" id="cardSortCode"><?php echo esc_html( $bank_sort_cd ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'IBAN:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #5C4D8C;" id="cardIban"><?php echo esc_html( '' !== trim( $bank_iban ) ? $bank_iban : '—' ); ?></strong>
			</div>
			<div style="display: flex; justify-content: space-between; gap: 10px;">
				<span style="color: var(--vpdl-text-muted);"><?php esc_html_e( 'SWIFT/BIC:', 'vpdl-management' ); ?></span>
				<strong style="font-family: monospace; color: #5C4D8C;" id="cardSwift"><?php echo esc_html( '' !== trim( $bank_swift ) ? $bank_swift : '—' ); ?></strong>
			</div>
		</div>

		<div style="margin-top: 16px; padding: 10px 12px; border-radius: 6px; background: rgba(84, 130, 185, 0.08); border-left: 3px solid #5482B9; font-size: 11.5px; color: var(--vpdl-text-muted); line-height: 1.5;">
			<?php esc_html_e( 'Please quote the Invoice Number as the electronic payment reference.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>

<script>
(function() {
	var map = {
		vpdl_input_bank: { el: document.getElementById('cardBank'), fallback: '' },
		vpdl_input_acc_name: { el: document.getElementById('cardAccName'), fallback: '' },
		vpdl_input_acc_no: { el: document.getElementById('cardAccNo'), fallback: '' },
		vpdl_input_sort_code: { el: document.getElementById('cardSortCode'), fallback: '' },
		vpdl_input_iban: { el: document.getElementById('cardIban'), fallback: '—' },
		vpdl_input_swift: { el: document.getElementById('cardSwift'), fallback: '—' }
	};

	Object.keys(map).forEach(function(inputId) {
		var input = document.getElementById(inputId);
		var target = map[inputId].el;
		var fallback = map[inputId].fallback;
		if (!input || !target) return;

		input.addEventListener('input', function() {
			var val = (this.value || '').trim();
			target.textContent = val !== '' ? val : fallback;
		});
	});
})();
</script>