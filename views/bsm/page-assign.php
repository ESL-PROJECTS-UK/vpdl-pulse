<?php
/**
 * BSM Page 2: Service Booking & Assignment Form
 * File: views/bsm/page-assign.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$bsm_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'BSM' ORDER BY code ASC, fee ASC" );
$customers    = $wpdb->get_results( "SELECT id, name, phone, site_address, postcode FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable
?>

<div class="vpdl-bsm-grid-catalog">
	
	<!-- Left Side: Booking Form -->
	<div class="vpdl-bsm-card vpdl-bsm-card-pad">
		<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'customers', '', 18 ); ?>
			<span><?php esc_html_e( 'Assign Building Survey / Party Wall Service', 'vpdl-management' ); ?></span>
		</h3>

		<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="book_bsm_service">
			<input type="hidden" name="service_sub_desc" id="vpdlBsmSubDesc" value="">

			<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
				<div>
					<label for="vpdl_bsm_customer_select"><?php esc_html_e( 'Select Client (Building Owner)', 'vpdl-management' ); ?> *</label>
					<select name="customer_id" id="vpdl_bsm_customer_select" required class="vpdl-bsm-select">
						<option value=""><?php esc_html_e( '-- Choose Existing Customer --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $c ) : ?>
							<option value="<?php echo esc_attr( (string) $c->id ); ?>">
								<?php echo esc_html( $c->name . ' (' . $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . $c->postcode : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="vpdlBsmCodeSelector"><?php esc_html_e( 'Survey / Party Wall Package', 'vpdl-management' ); ?> *</label>
					<select name="service_code" id="vpdlBsmCodeSelector" required class="vpdl-bsm-select">
						<option value=""><?php esc_html_e( '-- Select BSM Service --', 'vpdl-management' ); ?></option>
						<?php foreach ( $bsm_services as $s ) : ?>
							<option value="<?php echo esc_attr( $s->code ); ?>" data-fee="<?php echo esc_attr( (string) $s->fee ); ?>" data-desc="<?php echo esc_attr( $s->description ); ?>">
								<?php echo esc_html( $s->code . ' - ' . $s->description . ' (' . $currency . number_format( (float) $s->fee, 2 ) . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<!-- Party Wall Act Statutory Notice Type & Surveyor Role -->
			<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
				<div>
					<label for="vpdl_bsm_notice_type"><?php esc_html_e( 'Party Wall Notice / Survey Type', 'vpdl-management' ); ?></label>
					<select name="notice_type" id="vpdl_bsm_notice_type" class="vpdl-bsm-select">
						<option value="Section 1 (Line of Junction) & Section 6 (Excavation)"><?php esc_html_e( 'Sec 1 & Sec 6 (Line of Junction / Excavation)', 'vpdl-management' ); ?></option>
						<option value="Section 2 (Party Structure Works)"><?php esc_html_e( 'Sec 2 (Party Structure Beam / Wall Works)', 'vpdl-management' ); ?></option>
						<option value="Full Party Wall Award & Schedule of Condition"><?php esc_html_e( 'Full Party Wall Award & Schedule of Condition', 'vpdl-management' ); ?></option>
						<option value="Building Survey / Defect Inspection"><?php esc_html_e( 'Building Defect Survey & Condition Report', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_bsm_surveyor_role"><?php esc_html_e( 'Surveyor Appointment Role', 'vpdl-management' ); ?></label>
					<select name="surveyor_role" id="vpdl_bsm_surveyor_role" class="vpdl-bsm-select">
						<option value="Building Owner Surveyor"><?php esc_html_e( 'Building Owner Surveyor', 'vpdl-management' ); ?></option>
						<option value="Adjoining Owner Surveyor"><?php esc_html_e( 'Adjoining Owner Surveyor', 'vpdl-management' ); ?></option>
						<option value="Agreed Surveyor (Impartial)" selected><?php esc_html_e( 'Agreed Surveyor (Jointly Appointed)', 'vpdl-management' ); ?></option>
					</select>
				</div>
			</div>

			<!-- Adjoining Owner & Property -->
			<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
				<div>
					<label for="vpdl_bsm_adjoining_name"><?php esc_html_e( 'Adjoining Owner Name(s)', 'vpdl-management' ); ?></label>
					<input type="text" name="adjoining_name" id="vpdl_bsm_adjoining_name" placeholder="<?php esc_attr_e( 'e.g. Mr & Mrs Davies', 'vpdl-management' ); ?>" class="vpdl-bsm-input">
				</div>
				<div>
					<label for="vpdl_bsm_adjoining_address"><?php esc_html_e( 'Adjoining Property Address', 'vpdl-management' ); ?></label>
					<input type="text" name="adjoining_address" id="vpdl_bsm_adjoining_address" placeholder="<?php esc_attr_e( 'e.g. 12 Oak Avenue', 'vpdl-management' ); ?>" class="vpdl-bsm-input">
				</div>
			</div>

			<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
				<div>
					<label for="vpdl_bsm_soc_ref"><?php esc_html_e( 'Schedule of Condition (SoC) Ref', 'vpdl-management' ); ?></label>
					<input type="text" name="soc_ref" id="vpdl_bsm_soc_ref" placeholder="<?php esc_attr_e( 'e.g. SOC-2026-041', 'vpdl-management' ); ?>" class="vpdl-bsm-input" style="font-family: monospace;">
				</div>
				<div>
					<label for="vpdl_bsm_next_followup_date"><?php esc_html_e( 'Notice Expiry / Inspection Date', 'vpdl-management' ); ?></label>
					<input type="date" name="next_followup_date" id="vpdl_bsm_next_followup_date" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+14 days' ) ) ); ?>" class="vpdl-bsm-input">
				</div>
			</div>

			<div class="vpdl-bsm-form-group">
				<label for="vpdl_bsm_notes"><?php esc_html_e( 'Boundary Notes & Survey Scope', 'vpdl-management' ); ?></label>
				<textarea name="notes" id="vpdl_bsm_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. Party wall structure inspection, 3m deep foundation excavation adjoining neighbour, photographic schedule...', 'vpdl-management' ); ?>" class="vpdl-bsm-textarea"></textarea>
			</div>

			<!-- Live Pricing Summary -->
			<div class="vpdl-bsm-pricing-summary">
				<div class="vpdl-bsm-pricing-row">
					<span><?php esc_html_e( 'Net Fee:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispBsmNet">0.00</span></strong>
				</div>
				<div class="vpdl-bsm-pricing-row">
					<span><?php printf( esc_html__( 'VAT (%d%%):', 'vpdl-management' ), absint( $vat_rate ) ); ?></span>
					<strong style="font-family: monospace; color: #f59e0b;"><?php echo esc_html( $currency ); ?><span id="dispBsmVat">0.00</span></strong>
				</div>
				<div class="vpdl-bsm-pricing-grand">
					<span><?php esc_html_e( 'Gross Amount:', 'vpdl-management' ); ?></span>
					<strong style="font-family: monospace;"><?php echo esc_html( $currency ); ?><span id="dispBsmTotal">0.00</span></strong>
				</div>
			</div>

			<button type="submit" class="vpdl-bsm-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Confirm BSM Assignment', 'vpdl-management' ); ?></span>
			</button>
		</form>
	</div>

	<!-- Right Side: Rate Chart & Services List -->
	<div class="vpdl-bsm-card vpdl-bsm-card-pad">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
			<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Official Rate Card (BSM)', 'vpdl-management' ); ?>
			</h3>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" style="font-size: 11.5px; font-weight: 700; color: var(--vpdl-accent); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
				<span><?php esc_html_e( 'Edit Tariff', 'vpdl-management' ); ?></span>
				<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
			</a>
		</div>

		<div class="vpdl-bsm-table-wrap">
			<table class="vpdl-bsm-table">
				<thead>
					<tr>
						<th style="width: 75px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 110px;"><?php esc_html_e( 'Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $bsm_services ) ) : ?>
						<?php foreach ( $bsm_services as $s ) : ?>
							<tr class="vpdl-bsm-row">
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
								<?php esc_html_e( 'No BSM service codes configured.', 'vpdl-management' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div style="margin-top: 18px; padding: 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.04); font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.5;">
			<strong><?php esc_html_e( 'Party Wall & Survey Scope:', 'vpdl-management' ); ?></strong> <?php esc_html_e( 'Statutory Notices under Party Wall etc. Act 1996, neighbour consent tracking, photographic schedules of condition, and party wall award coordination.', 'vpdl-management' ); ?>
		</div>
	</div>

</div>