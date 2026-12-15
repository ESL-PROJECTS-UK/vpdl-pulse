<?php
/**
 * PDM Page 2: Assign Planning Service & Direct Booking
 * File: views/pdm/page-assign.php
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
$base_url           = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pdm' );
$current_yr_short   = isset( $current_yr_short ) ? (string) $current_yr_short : current_time( 'y' );
$preset_customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$pdm_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'PDM' ORDER BY code ASC" );
$customers    = $wpdb->get_results( "SELECT id, name, phone, site_address, postcode, council_name FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable

$pdm_services = is_array( $pdm_services ) ? $pdm_services : array();
$customers    = is_array( $customers ) ? $customers : array();
?>

<style>
	.vpdl-pdm-assign-root .vpdl-pdm-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-rate-card {
		border-top: 4px solid #5C4D8C !important;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-pricing-summary {
		border-top: 3px solid #5C4D8C !important;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-pricing-grand {
		color: #D71920 !important;
		border-top: 2px solid #D71920 !important;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-pdm-assign-root .vpdl-pdm-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-pdm-grid-catalog vpdl-pdm-assign-root" id="vpdlPdmAssignGrid">

	<!-- Left Side: Form -->
	<div class="vpdl-pdm-card vpdl-pdm-card-pad vpdl-pdm-form-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'ARCHITECTURAL & PLANNING BOOKING', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'customers', '', 18 ) : ''; ?>
			<span><?php esc_html_e( 'Assign Planning Service', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlPdmAssignForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="book_pdm_service">
			<input type="hidden" name="return_view" value="pdm">

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdlPdmClientSelect"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="customer_id" id="vpdlPdmClientSelect" required class="vpdl-pdm-select">
						<option value=""><?php esc_html_e( '-- Choose Existing Customer --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>" data-council="<?php echo esc_attr( (string) ( $c->council_name ?? '' ) ); ?>" <?php selected( $preset_customer_id, (int) $c->id ); ?>>
								<?php echo esc_html( (string) $c->name . ' (' . (string) $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . (string) $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if ( empty( $customers ) ) : ?>
						<div style="font-size: 11.5px; margin-top: 6px; color: #D71920;">
							<?php esc_html_e( 'No clients found.', 'vpdl-management' ); ?>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=customers&sub=add' ) ); ?>" style="color: #5482B9; font-weight: 700;"><?php esc_html_e( 'Register a client first', 'vpdl-management' ); ?></a>
						</div>
					<?php endif; ?>
				</div>
				<div>
					<label for="vpdlPdmCodeSelector"><?php esc_html_e( 'Service Requirement', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="service_code" id="vpdlPdmCodeSelector" required class="vpdl-pdm-select">
						<option value=""><?php esc_html_e( '-- Select Planning Service --', 'vpdl-management' ); ?></option>
						<?php foreach ( $pdm_services as $s ) : ?>
							<option value="<?php echo esc_attr( (string) $s->code ); ?>" data-fee="<?php echo esc_attr( (string) $s->fee ); ?>">
								<?php echo esc_html( (string) $s->code . ' - ' . (string) $s->description . ' (' . $currency . number_format( (float) $s->fee, 2 ) . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdl_pdm_app_type"><?php esc_html_e( 'Application Route', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<select name="app_type" id="vpdl_pdm_app_type" class="vpdl-pdm-select">
						<option value="Householder Planning Permission"><?php esc_html_e( 'Householder Planning Permission', 'vpdl-management' ); ?></option>
						<option value="Lawful Development Certificate (LDC)"><?php esc_html_e( 'Permitted Development (LDC)', 'vpdl-management' ); ?></option>
						<option value="Full Planning Permission"><?php esc_html_e( 'Full Planning Permission', 'vpdl-management' ); ?></option>
						<option value="Prior Approval (Larger Extension)"><?php esc_html_e( 'Prior Approval (Larger Extension)', 'vpdl-management' ); ?></option>
						<option value="Listed Building Consent"><?php esc_html_e( 'Listed Building Consent', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_pdm_conservation"><?php esc_html_e( 'Conservation Area?', 'vpdl-management' ); ?></label>
					<select name="is_conservation" id="vpdl_pdm_conservation" class="vpdl-pdm-select">
						<option value="No"><?php esc_html_e( 'No (Standard Rights)', 'vpdl-management' ); ?></option>
						<option value="Yes (Article 4/Conservation)"><?php esc_html_e( 'Yes (Restricted PD Rights)', 'vpdl-management' ); ?></option>
					</select>
				</div>
			</div>

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdlPdmCouncilField"><?php esc_html_e( 'Local Council (LPA)', 'vpdl-management' ); ?></label>
					<input type="text" name="council_name" id="vpdlPdmCouncilField" placeholder="<?php esc_attr_e( 'e.g. London Borough of Newham', 'vpdl-management' ); ?>" class="vpdl-pdm-input">
				</div>
				<div>
					<label for="vpdl_pdm_council_ref"><?php esc_html_e( 'Council LPA Ref (If Exists)', 'vpdl-management' ); ?></label>
					<input type="text" name="council_ref" id="vpdl_pdm_council_ref" placeholder="<?php echo esc_attr( 'e.g. ' . $current_yr_short . '/01482/HSE' ); ?>" class="vpdl-pdm-input" style="font-family: monospace;">
				</div>
			</div>

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdl_pdm_survey_date"><?php esc_html_e( 'Site Survey Date', 'vpdl-management' ); ?></label>
					<input type="date" name="next_followup_date" id="vpdl_pdm_survey_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" class="vpdl-pdm-input">
				</div>
				<div>
					<label for="vpdl_pdm_portal_link"><?php esc_html_e( 'Portal Submission URL', 'vpdl-management' ); ?></label>
					<input type="url" name="portal_link" id="vpdl_pdm_portal_link" placeholder="https://www.planningportal.co.uk/..." class="vpdl-pdm-input">
				</div>
			</div>

			<div class="vpdl-pdm-form-group">
				<label for="vpdl_pdm_notes"><?php esc_html_e( 'Site Notes / Scope Details', 'vpdl-management' ); ?></label>
				<textarea name="notes" id="vpdl_pdm_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. 3m rear single-storey extension, L-shaped dormer loft conversion...', 'vpdl-management' ); ?>" class="vpdl-pdm-textarea"></textarea>
			</div>

			<!-- Live Pricing Summary -->
			<div class="vpdl-pdm-pricing-summary">
				<div class="vpdl-pdm-pricing-row">
					<span><?php esc_html_e( 'Net Fee:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace; color: #0B0B0D;"><?php echo esc_html( $currency ); ?><span id="dispPdmNet">0.00</span></strong>
				</div>
				<div class="vpdl-pdm-pricing-row">
					<span>
						<?php
						printf(
							/* translators: %d: VAT rate percentage */
							esc_html__( 'VAT (%d%%):', 'vpdl-management' ),
							absint( $vat_rate )
						);
						?>
					</span>
					<strong style="font-family: monospace; color: #5C4D8C;"><?php echo esc_html( $currency ); ?><span id="dispPdmVat">0.00</span></strong>
				</div>
				<div class="vpdl-pdm-pricing-grand">
					<span><?php esc_html_e( 'Gross Amount:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispPdmTotal">0.00</span></strong>
				</div>
			</div>

			<button type="submit" class="vpdl-pdm-btn-primary">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Confirm PDM Assignment', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Rate Chart & Services List -->
	<div class="vpdl-pdm-card vpdl-pdm-card-pad vpdl-pdm-rate-card">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'STANDARD FEE SCHEDULE', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php esc_html_e( 'Official Rate Card (PDM)', 'vpdl-management' ); ?>
				</h3>
			</div>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" style="font-size: 11.5px; font-weight: 700; color: #5482B9; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
				<span><?php esc_html_e( 'Edit Tariff', 'vpdl-management' ); ?></span>
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 12 ) : ''; ?>
			</a>
		</div>

		<div class="vpdl-pdm-table-wrap">
			<table class="vpdl-pdm-table" id="vpdlPdmRateTable">
				<thead>
					<tr>
						<th style="width: 75px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 110px;"><?php esc_html_e( 'Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $pdm_services ) ) : ?>
						<?php foreach ( $pdm_services as $s ) : ?>
							<tr class="vpdl-pdm-row" style="break-inside: avoid;">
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
								<?php esc_html_e( 'No PDM service codes configured.', 'vpdl-management' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div style="margin-top: 18px; padding: 14px; border-radius: 8px; background: rgba(92, 77, 140, 0.05); border: 1px solid rgba(92, 77, 140, 0.20); border-left: 3px solid #5C4D8C; font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.55;">
			<strong style="color: #5C4D8C;"><?php esc_html_e( 'Scope & Deliverables:', 'vpdl-management' ); ?></strong> <?php esc_html_e( 'Includes measured site survey, existing & proposed CAD drawings, design & access statements, and LPA planning portal submission handling.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>

<script>
(function() {
	var clientSelect = document.getElementById('vpdlPdmClientSelect');
	var councilField = document.getElementById('vpdlPdmCouncilField');
	var codeSelector = document.getElementById('vpdlPdmCodeSelector');
	var dispNet = document.getElementById('dispPdmNet');
	var dispVat = document.getElementById('dispPdmVat');
	var dispTotal = document.getElementById('dispPdmTotal');
	var vatRate = <?php echo json_encode( (float) $vat_rate ); ?>;

	if (clientSelect && councilField) {
		clientSelect.addEventListener('change', function() {
			var opt = this.options[this.selectedIndex];
			var council = opt ? (opt.getAttribute('data-council') || '') : '';
			if (council && !councilField.value) {
				councilField.value = council;
			}
		});
	}

	if (codeSelector && dispNet && dispVat && dispTotal) {
		codeSelector.addEventListener('change', function() {
			var opt = this.options[this.selectedIndex];
			var fee = opt ? parseFloat(opt.getAttribute('data-fee') || '0') : 0;
			if (isNaN(fee) || fee < 0) fee = 0;
			var vat = fee * (vatRate / 100);
			var total = fee + vat;
			dispNet.textContent = fee.toFixed(2);
			dispVat.textContent = vat.toFixed(2);
			dispTotal.textContent = total.toFixed(2);
		});
	}
})();
</script>