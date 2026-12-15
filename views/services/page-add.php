<?php
/**
 * Services Page 2: Add New Service Tariff Item Form
 * File: views/services/page-add.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_manage_settings' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage service rates.', 'vpdl-management' ), 403 );
}

$currency         = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url         = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=services' );
$valid_categories = isset( $valid_categories ) && is_array( $valid_categories ) ? $valid_categories : array( 'PDM', 'SDM', 'PMC', 'BSM' );
$active_cat       = isset( $active_cat ) && in_array( $active_cat, $valid_categories, true ) ? (string) $active_cat : 'PDM';

$list_url = add_query_arg( array( 'sub' => 'list', 'cat' => $active_cat ), $base_url );
?>

<style>
	.vpdl-srv-add-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-srv-add-root .vpdl-srv-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-srv-add-root .vpdl-srv-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-srv-card vpdl-srv-form-card vpdl-srv-add-root" id="vpdlServicesAddCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'NEW CATALOG RATE ENTRY', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-srv-form-title" style="margin-bottom: 4px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 18 ) : ''; ?>
				<span><?php esc_html_e( 'Add New Service Tariff Item', 'vpdl-management' ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Create a new standardized fee entry under PDM, SDM, PMC, or BSM.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Rates', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlServicesAddForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="add_service_tariff">
		<input type="hidden" name="return_view" value="services">
		<input type="hidden" name="return_cat" id="vpdlSrvReturnCat" value="<?php echo esc_attr( $active_cat ); ?>">

		<div class="vpdl-srv-grid-2 vpdl-srv-form-group">
			<div>
				<label for="vpdl_srv_add_cat"><?php esc_html_e( 'Department / Category', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="category" id="vpdl_srv_add_cat" required class="vpdl-srv-select" style="font-weight: 700; color: #0B0B0D;">
					<?php foreach ( $valid_categories as $cat_opt ) : ?>
						<option value="<?php echo esc_attr( $cat_opt ); ?>" <?php selected( $active_cat, $cat_opt ); ?>><?php echo esc_html( $cat_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_srv_add_code"><?php esc_html_e( 'Service Code', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input
					type="text"
					name="code"
					id="vpdl_srv_add_code"
					required
					placeholder="<?php echo esc_attr( $active_cat . ' 05' ); ?>"
					class="vpdl-srv-input"
					style="font-family: monospace; font-weight: 800; text-transform: uppercase; color: #5C4D8C;"
				>
			</div>
		</div>

		<div class="vpdl-srv-grid-2 vpdl-srv-form-group" style="grid-template-columns: 2fr 1fr;">
			<div>
				<label for="vpdl_srv_add_desc"><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input
					type="text"
					name="description"
					id="vpdl_srv_add_desc"
					required
					placeholder="<?php esc_attr_e( 'e.g. Rear Extension Planning & CAD Drawing Package', 'vpdl-management' ); ?>"
					class="vpdl-srv-input"
					style="color: #0B0B0D;"
				>
			</div>

			<div>
				<label for="vpdl_srv_add_fee">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Base Fee Ex. VAT (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
					<span style="color: #D71920;">*</span>
				</label>
				<input
					type="number"
					step="0.01"
					min="0"
					name="fee"
					id="vpdl_srv_add_fee"
					value="0.00"
					required
					class="vpdl-srv-input"
					style="font-family: monospace; font-weight: 800; color: #5482B9;"
				>
			</div>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-srv-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Tariff Item', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>

<script>
(function() {
	var catSelect = document.getElementById('vpdl_srv_add_cat');
	var returnCat = document.getElementById('vpdlSrvReturnCat');
	var codeInput = document.getElementById('vpdl_srv_add_code');
	if (!catSelect) return;

	catSelect.addEventListener('change', function() {
		var val = (this.value || 'PDM').toUpperCase();
		if (returnCat) returnCat.value = val;
		if (codeInput) codeInput.placeholder = val + ' 05';
	});
})();
</script>