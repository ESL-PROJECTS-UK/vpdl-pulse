<?php
/**
 * SDM Page 2: Assign Structural Service & Booking Form
 * File: views/sdm/page-assign.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust             = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_services         = isset( $t_services ) ? $t_services : $wpdb->prefix . 'vpdl_services';
$currency           = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$vat_rate           = isset( $vat_rate ) ? (float) $vat_rate : (float) get_option( 'vpdl_vat_rate', 20.00 );
$base_url           = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=sdm' );
$current_yr_short   = isset( $current_yr_short ) ? (string) $current_yr_short : current_time( 'y' );
$preset_customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$sdm_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'SDM' ORDER BY code ASC, fee ASC" );
$customers    = $wpdb->get_results( "SELECT id, name, phone, site_address, postcode FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable

$sdm_services = is_array( $sdm_services ) ? $sdm_services : array();
$customers    = is_array( $customers ) ? $customers : array();
?>

<style>
	.vpdl-sdm-assign-root .vpdl-sdm-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-rate-card {
		border-top: 4px solid #5C4D8C !important;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-pricing-summary {
		border-top: 3px solid #5C4D8C !important;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-pricing-grand {
		color: #D71920 !important;
		border-top: 2px solid #D71920 !important;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-sdm-assign-root .vpdl-sdm-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-sdm-grid-catalog vpdl-sdm-assign-root" id="vpdlSdmAssignGrid">

	<!-- Left Side: Booking & Inquiry Form -->
	<div class="vpdl-sdm-card vpdl-sdm-card-pad vpdl-sdm-form-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'STRUCTURAL ENGINEERING BOOKING', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'customers', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Assign Structural Service', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSdmAssignForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="book_sdm_service">
			<input type="hidden" name="return_view" value="sdm">
			<input type="hidden" name="service_sub_desc" id="vpdlSdmSubDesc" value="">

			<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
				<div>
					<label for="vpdl_sdm_customer_select"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="customer_id" id="vpdl_sdm_customer_select" required class="vpdl-sdm-select">
						<option value=""><?php esc_html_e( '-- Choose Existing Customer --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
								<?php echo esc_html( (string) $c->name . ' (' . (string) $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . (string) $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="vpdlSdmCodeSelector"><?php esc_html_e( 'Structural Package Option', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="service_code" id="vpdlSdmCodeSelector" required class="vpdl-sdm-select">
						<option value=""><?php esc_html_e( '-- Select Structural Service --', 'vpdl-management' ); ?></option>
						<?php foreach ( $sdm_services as $s ) : ?>
							<option value="<?php echo esc_attr( (string) $s->code ); ?>" data-fee="<?php echo esc_attr( (string) $s->fee ); ?>" data-desc="<?php echo esc_attr( (string) $s->description ); ?>">
								<?php echo esc_html( (string) $s->code . ' - ' . (string) $s->description . ' (' . $currency . number_format( (float) $s->fee, 2 ) . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
				<div>
					<label for="vpdl_sdm_calc_cat"><?php esc_html_e( 'Primary Engineering Focus', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="calc_category" id="vpdl_sdm_calc_cat" class="vpdl-sdm-select">
						<option value="Steel RSJ Beams & Load Bearing Wall Removal" selected><?php esc_html_e( 'Steel RSJ Beams & Load Bearing Knockout', 'vpdl-management' ); ?></option>
						<option value="Loft Ridge & Purlin Steel Framing"><?php esc_html_e( 'Loft Ridge & Purlin Steel Framing', 'vpdl-management' ); ?></option>
						<option value="Chimney Breast Gallows Brackets / Steel Support"><?php esc_html_e( 'Chimney Breast Removal & Steel Support', 'vpdl-management' ); ?></option>
						<option value="Foundation Underpinning & Raft Calcs"><?php esc_html_e( 'Foundation Underpinning & Concrete Raft', 'vpdl-management' ); ?></option>
						<option value="Timber Floor Joists & Trimmer Calculations"><?php esc_html_e( 'Timber Joists & Trimmer Sizing', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_sdm_beam_span"><?php esc_html_e( 'Clear Opening / Beam Span (m)', 'vpdl-management' ); ?></label>
					<input type="text" name="beam_span" id="vpdl_sdm_beam_span" placeholder="<?php esc_attr_e( 'e.g. 3.8m or 4.5m opening', 'vpdl-management' ); ?>" class="vpdl-sdm-input" style="font-family: monospace;">
				</div>
			</div>

			<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
				<div>
					<label for="vpdl_sdm_bc_route"><?php esc_html_e( 'Building Control Authority', 'vpdl-management' ); ?></label>
					<select name="bc_route" id="vpdl_sdm_bc_route" class="vpdl-sdm-select">
						<option value="Local Authority (LABC)"><?php esc_html_e( 'Local Authority Building Control (LABC)', 'vpdl-management' ); ?></option>
						<option value="Approved Inspector (Private BC)"><?php esc_html_e( 'Approved Inspector (Private BC Body)', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_sdm_bc_ref"><?php esc_html_e( 'Building Control Ref (If known)', 'vpdl-management' ); ?></label>
					<input type="text" name="bc_ref" id="vpdl_sdm_bc_ref" placeholder="<?php echo esc_attr( 'e.g. BC/' . $current_yr_short . '/00892' ); ?>" class="vpdl-sdm-input" style="font-family: monospace;">
				</div>
			</div>

			<div class="vpdl-sdm-form-group">
				<label for="vpdl_sdm_next_date"><?php esc_html_e( 'Site Inspection / Delivery Target Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_sdm_next_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" class="vpdl-sdm-input">
			</div>

			<div class="vpdl-sdm-form-group">
				<label for="vpdl_sdm_notes"><?php esc_html_e( 'Engineering Specifications / Scope Notes', 'vpdl-management' ); ?></label>
				<textarea name="notes" id="vpdl_sdm_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. Steel RSJ requirements for rear wall knockout, concrete padstone sizing, Building Regs Part A compliance package...', 'vpdl-management' ); ?>" class="vpdl-sdm-textarea"></textarea>
			</div>

			<!-- Live Pricing Summary -->
			<div class="vpdl-sdm-pricing-summary">
				<div class="vpdl-sdm-pricing-row">
					<span><?php esc_html_e( 'Net Fee:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace; color: #0B0B0D;"><?php echo esc_html( $currency ); ?><span id="dispSdmNet">0.00</span></strong>
				</div>
				<div class="vpdl-sdm-pricing-row">
					<span>
						<?php
						printf(
							/* translators: %d: VAT rate percentage */
							esc_html__( 'VAT (%d%%):', 'vpdl-management' ),
							absint( $vat_rate )
						);
						?>
					</span>
					<strong style="font-family: monospace; color: #5C4D8C;"><?php echo esc_html( $currency ); ?><span id="dispSdmVat">0.00</span></strong>
				</div>
				<div class="vpdl-sdm-pricing-grand">
					<span><?php esc_html_e( 'Gross Amount:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispSdmTotal">0.00</span></strong>
				</div>
			</div>

			<button type="submit" class="vpdl-sdm-btn-primary">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Confirm SDM Assignment', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Rate Chart & Services List -->
	<div class="vpdl-sdm-card vpdl-sdm-card-pad vpdl-sdm-rate-card">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'STRUCTURAL FEE SCHEDULE', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php esc_html_e( 'Official Rate Card (SDM)', 'vpdl-management' ); ?>
				</h3>
			</div>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" style="font-size: 11.5px; font-weight: 700; color: #5482B9; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
				<span><?php esc_html_e( 'Edit Tariff', 'vpdl-management' ); ?></span>
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 12 ) : ''; ?>
			</a>
		</div>

		<div class="vpdl-sdm-table-wrap">
			<table class="vpdl-sdm-table" id="vpdlSdmRateTable">
				<thead>
					<tr>
						<th style="width: 75px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 110px;"><?php esc_html_e( 'Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $sdm_services ) ) : ?>
						<?php foreach ( $sdm_services as $s ) : ?>
							<tr class="vpdl-sdm-row" style="break-inside: avoid;">
								<td style="font-family: monospace; font-weight: 800; color: #5C4D8C;">
									<?php echo esc_html( (string) $s->code ); ?>
								</td>
								<td style="color: var(--vpdl-text-main); font-weight: 600; line-height: 1.4;">
									<?php echo esc_html( (string) $s->description ); ?>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5482B9; white-space: nowrap;">
									<?php echo esc_html( $currency . ' ' . number_format( (float) $s->fee, 2 ) ); ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="3" style="text-align: center; color: var(--vpdl-text-muted); padding: 30px;">
								<?php esc_html_e( 'No SDM service codes configured.', 'vpdl-management' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div style="margin-top: 18px; padding: 14px; border-radius: 8px; background: rgba(92, 77, 140, 0.05); border: 1px solid rgba(92, 77, 140, 0.20); border-left: 3px solid #5C4D8C; font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.55;">
			<strong style="color: #5C4D8C;"><?php esc_html_e( 'Structural Deliverables:', 'vpdl-management' ); ?></strong> <?php esc_html_e( 'Deliverables include full structural calculation packages for Building Control approval, steel beam sizing schedules, connection details, padstone specifications, and foundation layout coordination.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>

<script>
(function() {
	var codeSelector = document.getElementById('vpdlSdmCodeSelector');
	var subDescInput = document.getElementById('vpdlSdmSubDesc');
	var dispNet = document.getElementById('dispSdmNet');
	var dispVat = document.getElementById('dispSdmVat');
	var dispTotal = document.getElementById('dispSdmTotal');
	var vatRate = <?php echo json_encode( (float) $vat_rate ); ?>;

	if (codeSelector && dispNet && dispVat && dispTotal) {
		codeSelector.addEventListener('change', function() {
			var opt = this.options[this.selectedIndex];
			var fee = opt ? parseFloat(opt.getAttribute('data-fee') || '0') : 0;
			var desc = opt ? (opt.getAttribute('data-desc') || '') : '';
			if (isNaN(fee) || fee < 0) fee = 0;
			var vat = fee * (vatRate / 100);
			var total = fee + vat;
			dispNet.textContent = fee.toFixed(2);
			dispVat.textContent = vat.toFixed(2);
			dispTotal.textContent = total.toFixed(2);
			if (subDescInput) {
				subDescInput.value = desc;
			}
		});
	}
})();
</script>