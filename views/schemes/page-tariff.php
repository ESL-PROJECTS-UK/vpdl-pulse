<?php
/**
 * Schemes Page 3: Construction Schemes Tariffs & Rates Configuration
 * File: views/schemes/page-tariff.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to edit scheme rates.', 'vpdl-management' ), 403 );
}

$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=schemes' );
$back_url = add_query_arg( 'sub', 'builder', $base_url );

$s1_rate = isset( $s1_rate ) ? (float) $s1_rate : (float) get_option( 'vpdl_scheme1_rate', 2250.00 );
$s1_desc = isset( $s1_desc ) ? (string) $s1_desc : (string) get_option( 'vpdl_scheme1_desc', 'Basic construction skeleton, shell conversion, internal plasterboard ready for decorative trades.' );

$s2_rate = isset( $s2_rate ) ? (float) $s2_rate : (float) get_option( 'vpdl_scheme2_rate', 2500.00 );
$s2_desc = isset( $s2_desc ) ? (string) $s2_desc : (string) get_option( 'vpdl_scheme2_desc', 'Fully plastered and serviced shell that meets all planning, building regulations, and mortgage specs.' );

$s3_rate = isset( $s3_rate ) ? (float) $s3_rate : (float) get_option( 'vpdl_scheme3_rate', 3500.00 );
$s3_desc = isset( $s3_desc ) ? (string) $s3_desc : (string) get_option( 'vpdl_scheme3_desc', 'Turnkey full-finish solution including 1st/2nd fix electrics, gas heating, bathrooms, and high-spec flooring.' );
?>

<style>
	.vpdl-schemes-tariff-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-tariff-block {
		border-left: 3px solid #5C4D8C;
		padding-left: 14px;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-rate-input {
		font-family: monospace !important;
		font-weight: 800 !important;
		color: #5482B9 !important;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-btn-back {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30) !important;
		text-decoration: none;
		padding: 8px 14px;
	}
	.vpdl-schemes-tariff-root .vpdl-schemes-btn-back:hover {
		background: #5482B9 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-schemes-card vpdl-schemes-form-card vpdl-schemes-tariff-root" id="vpdlSchemesTariffCard" style="max-width: 820px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'AREA RATE CARD & SPECIFICATION MATRIX', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-schemes-form-title" style="margin-bottom: 4px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'settings', '', 18 ) : ''; ?>
				<span><?php esc_html_e( 'Configure Scheme Rates & Scope Descriptions (Ex. VAT)', 'vpdl-management' ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Rates below apply per square meter (sq.m) in the Scheme & Area Calculator.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-schemes-btn-view vpdl-schemes-btn-back">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Calculator', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSchemesTariffForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_scheme_tariffs">
		<input type="hidden" name="return_view" value="schemes">

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme1_rate" style="color: #0B0B0D; font-weight: 800;">
				<?php
				printf(
					/* translators: %s: currency symbol */
					esc_html__( 'Scheme 1 Rate (%s / sq.m)', 'vpdl-management' ),
					esc_html( $currency )
				);
				?>
				<span style="color: #D71920;">*</span>
			</label>
			<input type="number" step="0.01" min="0" name="scheme1_rate" id="vpdl_scheme1_rate" value="<?php echo esc_attr( (string) $s1_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<label for="vpdl_scheme1_desc" style="font-size: 11.5px; color: #5C4D8C; font-weight: 700; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Scheme 1 Scope Description', 'vpdl-management' ); ?></label>
			<textarea name="scheme1_desc" id="vpdl_scheme1_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s1_desc ); ?></textarea>
		</div>

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme2_rate" style="color: #0B0B0D; font-weight: 800;">
				<?php
				printf(
					/* translators: %s: currency symbol */
					esc_html__( 'Scheme 2 Rate (%s / sq.m)', 'vpdl-management' ),
					esc_html( $currency )
				);
				?>
				<span style="color: #D71920;">*</span>
			</label>
			<input type="number" step="0.01" min="0" name="scheme2_rate" id="vpdl_scheme2_rate" value="<?php echo esc_attr( (string) $s2_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<label for="vpdl_scheme2_desc" style="font-size: 11.5px; color: #5C4D8C; font-weight: 700; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Scheme 2 Scope Description', 'vpdl-management' ); ?></label>
			<textarea name="scheme2_desc" id="vpdl_scheme2_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s2_desc ); ?></textarea>
		</div>

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme3_rate" style="color: #0B0B0D; font-weight: 800;">
				<?php
				printf(
					/* translators: %s: currency symbol */
					esc_html__( 'Scheme 3 Rate (%s / sq.m)', 'vpdl-management' ),
					esc_html( $currency )
				);
				?>
				<span style="color: #D71920;">*</span>
			</label>
			<input type="number" step="0.01" min="0" name="scheme3_rate" id="vpdl_scheme3_rate" value="<?php echo esc_attr( (string) $s3_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<label for="vpdl_scheme3_desc" style="font-size: 11.5px; color: #5C4D8C; font-weight: 700; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Scheme 3 Scope Description', 'vpdl-management' ); ?></label>
			<textarea name="scheme3_desc" id="vpdl_scheme3_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s3_desc ); ?></textarea>
		</div>

		<button type="submit" class="vpdl-schemes-btn-primary">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Save Scheme Rates & Descriptions', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>