<?php
/**
 * Schemes Page 1: Scheme & Area Quotation Builder
 * File: views/schemes/page-builder.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
$services  = $wpdb->get_results( "SELECT * FROM {$t_services} ORDER BY category ASC, code ASC" );
// phpcs:enable

$preset_customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
?>

<div class="vpdl-schemes-grid-builder">

	<!-- Left Side: Calculation & Proposal Form -->
	<div class="vpdl-schemes-card vpdl-schemes-form-card">
		<h3 class="vpdl-schemes-form-title">
			<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
			<span><?php esc_html_e( 'Build Area-Based Scheme Quotation', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSchemeBuilderForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="create_quotation">
			<input type="hidden" name="return_view" value="schemes">

			<div class="vpdl-schemes-grid-2 vpdl-schemes-form-group">
				<div>
					<label for="vpdl_scheme_customer_id"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> <span class="vpdl-schemes-req">*</span></label>
					<select name="customer_id" id="vpdl_scheme_customer_id" required class="vpdl-schemes-select">
						<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
								<?php echo esc_html( (string) $c->name . ' (' . (string) $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . (string) $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div>
					<label for="vpdlSchemeAreaInput"><?php esc_html_e( 'Floor Area (sq.m)', 'vpdl-management' ); ?> <span class="vpdl-schemes-req">*</span></label>
					<input type="number" step="0.01" min="0" name="total_sqm" id="vpdlSchemeAreaInput" value="0.00" required class="vpdl-schemes-input" style="font-family: monospace; font-weight: 800;">
				</div>
			</div>

			<div class="vpdl-schemes-form-group">
				<label for="vpdlSchemeSelect"><?php esc_html_e( 'Select Construction Scheme', 'vpdl-management' ); ?></label>
				<select name="scheme_tier" id="vpdlSchemeSelect" class="vpdl-schemes-select">
					<option value="none" data-rate="0"><?php esc_html_e( '-- Optional: Select Construction Scheme Tier --', 'vpdl-management' ); ?></option>
					<option value="scheme_1" data-rate="<?php echo esc_attr( (string) $s1_rate ); ?>">
						<?php printf( esc_html__( 'Scheme 1 - Basic Shell (%s%s / sq.m)', 'vpdl-management' ), esc_html( $currency ), esc_html( number_format( $s1_rate, 2 ) ) ); ?>
					</option>
					<option value="scheme_2" data-rate="<?php echo esc_attr( (string) $s2_rate ); ?>">
						<?php printf( esc_html__( 'Scheme 2 - Serviced Shell (%s%s / sq.m)', 'vpdl-management' ), esc_html( $currency ), esc_html( number_format( $s2_rate, 2 ) ) ); ?>
					</option>
					<option value="scheme_3" data-rate="<?php echo esc_attr( (string) $s3_rate ); ?>">
						<?php printf( esc_html__( 'Scheme 3 - Turnkey Luxury Finish (%s%s / sq.m)', 'vpdl-management' ), esc_html( $currency ), esc_html( number_format( $s3_rate, 2 ) ) ); ?>
					</option>
				</select>
			</div>

			<!-- Optional Engineering Services Bundling -->
			<div class="vpdl-schemes-services-box">
				<div class="vpdl-schemes-services-title">
					<?php esc_html_e( 'Bundle Optional Engineering Services (PDM / SDM / PMC / BSM)', 'vpdl-management' ); ?>
				</div>

				<div class="vpdl-schemes-services-list">
					<?php if ( ! empty( $services ) ) : ?>
						<?php foreach ( $services as $idx => $srv ) : ?>
							<label class="vpdl-schemes-service-item">
								<input type="checkbox" class="vpdl-scheme-service-chk" data-fee="<?php echo esc_attr( (string) $srv->fee ); ?>" data-code="<?php echo esc_attr( (string) $srv->code ); ?>" data-desc="<?php echo esc_attr( (string) $srv->description ); ?>" data-idx="<?php echo esc_attr( (string) $idx ); ?>">
								<span class="vpdl-schemes-srv-code"><?php echo esc_html( (string) $srv->code ); ?></span>
								<span class="vpdl-schemes-srv-desc"><?php echo esc_html( (string) $srv->description ); ?></span>
								<strong class="vpdl-schemes-srv-fee"><?php echo esc_html( $currency . number_format( (float) $srv->fee, 2 ) ); ?></strong>
							</label>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>

			<div id="vpdlSchemeHiddenItems"></div>

			<!-- Live Totals Summary -->
			<div class="vpdl-schemes-summary-box">
				<div class="vpdl-schemes-summary-row">
					<span><?php esc_html_e( 'Subtotal (Ex. VAT):', 'vpdl-management' ); ?></span>
					<strong id="schemeDisplaySubtotal"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<div class="vpdl-schemes-summary-row">
					<span><?php printf( esc_html__( 'VAT (%s%%):', 'vpdl-management' ), esc_html( (string) $vat_rate ) ); ?></span>
					<strong id="schemeDisplayVat"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<div class="vpdl-schemes-summary-grand">
					<span><?php esc_html_e( 'Grand Total (Inc. VAT):', 'vpdl-management' ); ?></span>
					<strong id="schemeDisplayGrand"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<input type="hidden" name="subtotal" id="schemeInputSubtotal" value="0.00">
			</div>

			<button type="submit" class="vpdl-schemes-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Generate & Save Quotation', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Construction Schemes Reference Cards -->
	<div class="vpdl-schemes-tiers-column">
		<div class="vpdl-schemes-card vpdl-schemes-tier-card">
			<div class="vpdl-schemes-tier-top">
				<span class="vpdl-schemes-pill vpdl-pill-tier-1"><?php esc_html_e( 'Scheme 01', 'vpdl-management' ); ?></span>
				<strong class="vpdl-schemes-tier-rate"><?php echo esc_html( $currency . number_format( $s1_rate, 2 ) ); ?> / sq.m</strong>
			</div>
			<h4 class="vpdl-schemes-tier-name"><?php esc_html_e( 'Basic Construction Shell', 'vpdl-management' ); ?></h4>
			<p class="vpdl-schemes-tier-desc"><?php echo esc_html( $s1_desc ); ?></p>
		</div>

		<div class="vpdl-schemes-card vpdl-schemes-tier-card">
			<div class="vpdl-schemes-tier-top">
				<span class="vpdl-schemes-pill vpdl-pill-tier-2"><?php esc_html_e( 'Scheme 02', 'vpdl-management' ); ?></span>
				<strong class="vpdl-schemes-tier-rate"><?php echo esc_html( $currency . number_format( $s2_rate, 2 ) ); ?> / sq.m</strong>
			</div>
			<h4 class="vpdl-schemes-tier-name"><?php esc_html_e( 'Serviced & Plastered Shell', 'vpdl-management' ); ?></h4>
			<p class="vpdl-schemes-tier-desc"><?php echo esc_html( $s2_desc ); ?></p>
		</div>

		<div class="vpdl-schemes-card vpdl-schemes-tier-card">
			<div class="vpdl-schemes-tier-top">
				<span class="vpdl-schemes-pill vpdl-pill-tier-3"><?php esc_html_e( 'Scheme 03', 'vpdl-management' ); ?></span>
				<strong class="vpdl-schemes-tier-rate"><?php echo esc_html( $currency . number_format( $s3_rate, 2 ) ); ?> / sq.m</strong>
			</div>
			<h4 class="vpdl-schemes-tier-name"><?php esc_html_e( 'Turnkey Full-Finish Build', 'vpdl-management' ); ?></h4>
			<p class="vpdl-schemes-tier-desc"><?php echo esc_html( $s3_desc ); ?></p>
		</div>
	</div>

</div>