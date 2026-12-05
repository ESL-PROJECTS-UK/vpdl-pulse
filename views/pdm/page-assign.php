<?php
/**
 * PDM Page 2: Assign Planning Service & Direct Booking
 * File: views/pdm/page-assign.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$pdm_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'PDM' ORDER BY code ASC" );
$customers    = $wpdb->get_results( "SELECT id, name, phone, site_address, postcode, council_name FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable
?>

<div class="vpdl-pdm-grid-catalog">
	
	<!-- Left Side: Form -->
	<div class="vpdl-pdm-card vpdl-pdm-card-pad">
		<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'customers', '', 18 ); ?>
			<span><?php esc_html_e( 'Assign Planning Service', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="book_pdm_service">

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdlPdmClientSelect"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
					<select name="customer_id" id="vpdlPdmClientSelect" required class="vpdl-pdm-select">
						<option value=""><?php esc_html_e( '-- Choose Existing Customer --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>" data-council="<?php echo esc_attr( (string) $c->council_name ); ?>">
								<?php echo esc_html( $c->name . ' (' . $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="vpdlPdmCodeSelector"><?php esc_html_e( 'Service Requirement', 'vpdl-management' ); ?> *</label>
					<select name="service_code" id="vpdlPdmCodeSelector" required class="vpdl-pdm-select">
						<option value=""><?php esc_html_e( '-- Select Planning Service --', 'vpdl-management' ); ?></option>
						<?php foreach ( $pdm_services as $s ) : ?>
							<option value="<?php echo esc_attr( $s->code ); ?>" data-fee="<?php echo esc_attr( (string) $s->fee ); ?>">
								<?php echo esc_html( $s->code . ' - ' . $s->description . ' (' . $currency . number_format( (float) $s->fee, 2 ) . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
				<div>
					<label for="vpdl_pdm_app_type"><?php esc_html_e( 'Application Route', 'vpdl-management' ); ?> *</label>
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
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispPdmNet">0.00</span></strong>
				</div>
				<div class="vpdl-pdm-pricing-row">
					<span><?php printf( esc_html__( 'VAT (%d%%):', 'vpdl-management' ), absint( $vat_rate ) ); ?></span>
					<strong style="font-family: monospace; color: #f59e0b;"><?php echo esc_html( $currency ); ?><span id="dispPdmVat">0.00</span></strong>
				</div>
				<div class="vpdl-pdm-pricing-grand">
					<span><?php esc_html_e( 'Gross Amount:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispPdmTotal">0.00</span></strong>
				</div>
			</div>

			<button type="submit" class="vpdl-pdm-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Confirm PDM Assignment', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Rate Chart & Services List -->
	<div class="vpdl-pdm-card vpdl-pdm-card-pad">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
			<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Official Rate Card (PDM)', 'vpdl-management' ); ?>
			</h3>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" style="font-size: 11.5px; font-weight: 700; color: var(--vpdl-accent); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
				<span><?php esc_html_e( 'Edit Tariff', 'vpdl-management' ); ?></span>
				<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
			</a>
		</div>

		<div class="vpdl-pdm-table-wrap">
			<table class="vpdl-pdm-table">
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
							<tr class="vpdl-pdm-row">
								<td style="font-family: monospace; font-weight: 800; color: var(--vpdl-accent);">
									<?php echo esc_html( $s->code ); ?>
								</td>
								<td style="color: var(--vpdl-text-main); font-weight: 600; line-height: 1.4;">
									<?php echo esc_html( $s->description ); ?>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981; white-space: nowrap;">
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

		<div style="margin-top: 18px; padding: 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.04); font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.5;">
			<strong><?php esc_html_e( 'Scope & Deliverables:', 'vpdl-management' ); ?></strong> <?php esc_html_e( 'Includes measured site survey, existing & proposed CAD drawings, design & access statements, and LPA planning portal submission handling.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>