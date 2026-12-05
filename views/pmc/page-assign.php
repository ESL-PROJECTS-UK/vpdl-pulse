<?php
/**
 * PMC Page 2: Service Booking & Assignment Form
 * File: views/pmc/page-assign.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$pmc_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'PMC' ORDER BY code ASC, fee ASC" );
$customers    = $wpdb->get_results( "SELECT id, name, phone, site_address, postcode FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable
?>

<div class="vpdl-pmc-grid-catalog">
	
	<!-- Left Side: Form -->
	<div class="vpdl-pmc-card vpdl-pmc-card-pad">
		<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'customers', '', 18 ); ?>
			<span><?php esc_html_e( 'Assign Consultancy Service', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="book_pmc_service">
			<input type="hidden" name="service_sub_desc" id="vpdlPmcSubDesc" value="">

			<div class="vpdl-pmc-grid-2 vpdl-pmc-form-group">
				<div>
					<label for="vpdl_pmc_customer_select"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
					<select name="customer_id" id="vpdl_pmc_customer_select" required class="vpdl-pmc-select">
						<option value=""><?php esc_html_e( '-- Choose Existing Customer --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>">
								<?php echo esc_html( $c->name . ' (' . $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="vpdlPmcCodeSelector"><?php esc_html_e( 'Project Scope / Package', 'vpdl-management' ); ?> *</label>
					<select name="service_code" id="vpdlPmcCodeSelector" required class="vpdl-pmc-select">
						<option value=""><?php esc_html_e( '-- Select PMC Service --', 'vpdl-management' ); ?></option>
						<?php foreach ( $pmc_services as $s ) : ?>
							<option value="<?php echo esc_attr( $s->code ); ?>" data-fee="<?php echo esc_attr( (string) $s->fee ); ?>" data-desc="<?php echo esc_attr( $s->description ); ?>">
								<?php echo esc_html( $s->code . ' - ' . $s->description . ' (' . $currency . number_format( (float) $s->fee, 2 ) . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<!-- Contract Framework & Appointed Builder -->
			<div class="vpdl-pmc-grid-2 vpdl-pmc-form-group">
				<div>
					<label for="vpdl_pmc_contract_type"><?php esc_html_e( 'Contract Administration Framework', 'vpdl-management' ); ?></label>
					<select name="contract_type" id="vpdl_pmc_contract_type" class="vpdl-pmc-select">
						<option value="JCT Minor Works Building Contract"><?php esc_html_e( 'JCT Minor Works Building Contract', 'vpdl-management' ); ?></option>
						<option value="JCT Intermediate Building Contract"><?php esc_html_e( 'JCT Intermediate Contract', 'vpdl-management' ); ?></option>
						<option value="JCT Design and Build"><?php esc_html_e( 'JCT Design & Build Framework', 'vpdl-management' ); ?></option>
						<option value="NEC4 Engineering & Construction"><?php esc_html_e( 'NEC4 Short Contract', 'vpdl-management' ); ?></option>
						<option value="Client Direct Management"><?php esc_html_e( 'Client Direct Trade Contractor', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_pmc_contractor_name"><?php esc_html_e( 'Appointed Contractor / Builder Name', 'vpdl-management' ); ?></label>
					<input type="text" name="contractor_name" id="vpdl_pmc_contractor_name" placeholder="<?php esc_attr_e( 'e.g. Apex Construction Ltd', 'vpdl-management' ); ?>" class="vpdl-pmc-input">
				</div>
			</div>

			<!-- Site Cadence & Construction Budget -->
			<div class="vpdl-pmc-grid-2 vpdl-pmc-form-group">
				<div>
					<label for="vpdl_pmc_site_cadence"><?php esc_html_e( 'Site Supervision Frequency', 'vpdl-management' ); ?></label>
					<select name="site_cadence" id="vpdl_pmc_site_cadence" class="vpdl-pmc-select">
						<option value="Weekly Inspection & Progress Log"><?php esc_html_e( 'Weekly Inspection & Audit', 'vpdl-management' ); ?></option>
						<option value="Bi-Weekly Milestone Review" selected><?php esc_html_e( 'Bi-Weekly Milestone Check', 'vpdl-management' ); ?></option>
						<option value="Monthly Valuations Only"><?php esc_html_e( 'Monthly Valuation & Stage Review', 'vpdl-management' ); ?></option>
						<option value="Critical Sign-off Stages Only"><?php esc_html_e( 'Critical Sign-off Stages (Concrete/Steel/Roof)', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_pmc_project_budget"><?php esc_html_e( 'Estimated Construction Budget', 'vpdl-management' ); ?></label>
					<input type="number" step="1000" min="0" name="project_budget" id="vpdl_pmc_project_budget" placeholder="e.g. 85000" class="vpdl-pmc-input" style="font-family: monospace;">
				</div>
			</div>

			<div class="vpdl-pmc-form-group">
				<label for="vpdl_pmc_next_followup_date"><?php esc_html_e( 'First Inspection / Milestone Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_pmc_next_followup_date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" class="vpdl-pmc-input">
			</div>

			<div class="vpdl-pmc-form-group">
				<label for="vpdl_pmc_notes"><?php esc_html_e( 'Consultancy Tasks & Scope Notes', 'vpdl-management' ); ?></label>
				<textarea name="notes" id="vpdl_pmc_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. Pre-construction contractor vetting, foundation sign-off audit, interim valuations, snagging inspection...', 'vpdl-management' ); ?>" class="vpdl-pmc-textarea"></textarea>
			</div>

			<!-- Live Pricing Summary -->
			<div class="vpdl-pmc-pricing-summary">
				<div class="vpdl-pmc-pricing-row">
					<span><?php esc_html_e( 'Net Fee:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispPmcNet">0.00</span></strong>
				</div>
				<div class="vpdl-pmc-pricing-row">
					<span><?php printf( esc_html__( 'VAT (%d%%):', 'vpdl-management' ), absint( $vat_rate ) ); ?></span>
					<strong style="font-family: monospace; color: #f59e0b;"><?php echo esc_html( $currency ); ?><span id="dispPmcVat">0.00</span></strong>
				</div>
				<div class="vpdl-pmc-pricing-grand">
					<span><?php esc_html_e( 'Gross Amount:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispPmcTotal">0.00</span></strong>
				</div>
			</div>

			<button type="submit" class="vpdl-pmc-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Confirm PMC Assignment', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Rate Chart & Services List -->
	<div class="vpdl-pmc-card vpdl-pmc-card-pad">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
			<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Official Rate Card (PMC)', 'vpdl-management' ); ?>
			</h3>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" style="font-size: 11.5px; font-weight: 700; color: var(--vpdl-accent); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
				<span><?php esc_html_e( 'Edit Tariff', 'vpdl-management' ); ?></span>
				<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
			</a>
		</div>

		<div class="vpdl-pmc-table-wrap">
			<table class="vpdl-pmc-table">
				<thead>
					<tr>
						<th style="width: 75px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 110px;"><?php esc_html_e( 'Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $pmc_services ) ) : ?>
						<?php foreach ( $pmc_services as $s ) : ?>
							<tr class="vpdl-pmc-row">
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
								<?php esc_html_e( 'No PMC service codes configured.', 'vpdl-management' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div style="margin-top: 18px; padding: 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.04); font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.5;">
			<strong><?php esc_html_e( 'Consultancy Details:', 'vpdl-management' ); ?></strong> <?php esc_html_e( 'Covers contract administration, site compliance reviews, progress reporting, contractor valuation certificates, and snagging inspections across residential and commercial conversions.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>