<?php
/**
 * Schemes Page 3: Construction Schemes Tariffs & Rates Configuration
 * File: views/schemes/page-tariff.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to edit scheme rates.', 'vpdl-management' ), 403 );
}
?>

<div class="vpdl-schemes-card vpdl-schemes-form-card" style="max-width: 820px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-schemes-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'settings', '', 18 ); ?>
				<span><?php esc_html_e( 'Configure Scheme Rates & Scope Descriptions (Ex. VAT)', 'vpdl-management' ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Rates below apply per square meter (sq.m) in the Scheme & Area Calculator.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'builder', $base_url ) ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Calculator', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_scheme_tariffs">

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme1_rate"><?php printf( esc_html__( 'Scheme 1 Rate (%s / sq.m)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
			<input type="number" step="0.01" min="0" name="scheme1_rate" id="vpdl_scheme1_rate" value="<?php echo esc_attr( (string) $s1_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<textarea name="scheme1_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s1_desc ); ?></textarea>
		</div>

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme2_rate"><?php printf( esc_html__( 'Scheme 2 Rate (%s / sq.m)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
			<input type="number" step="0.01" min="0" name="scheme2_rate" id="vpdl_scheme2_rate" value="<?php echo esc_attr( (string) $s2_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<textarea name="scheme2_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s2_desc ); ?></textarea>
		</div>

		<div class="vpdl-schemes-tariff-block">
			<label for="vpdl_scheme3_rate"><?php printf( esc_html__( 'Scheme 3 Rate (%s / sq.m)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
			<input type="number" step="0.01" min="0" name="scheme3_rate" id="vpdl_scheme3_rate" value="<?php echo esc_attr( (string) $s3_rate ); ?>" required class="vpdl-schemes-input vpdl-schemes-rate-input" style="margin-bottom: 10px;">
			<textarea name="scheme3_desc" rows="2" class="vpdl-schemes-textarea"><?php echo esc_textarea( $s3_desc ); ?></textarea>
		</div>

		<button type="submit" class="vpdl-schemes-btn-primary">
			<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
			<span><?php esc_html_e( 'Save Scheme Rates & Descriptions', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>