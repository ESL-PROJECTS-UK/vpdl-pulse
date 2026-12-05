<?php
/**
 * Customers Page 2: Register New Client & Log Initial Inquiry
 * File: views/customers/page-add.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$staff_users = get_users( array( 'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ), 'orderby' => 'display_name' ) );
$curr_user   = get_current_user_id();
?>

<div class="vpdl-cust-card vpdl-cust-form-card">
	<div class="vpdl-cust-form-header">
		<div>
			<h3 class="vpdl-cust-form-title">
				<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
				<span><?php esc_html_e( 'Register New Client & Log Initial Inquiry', 'vpdl-management' ); ?></span>
			</h3>
			<p class="vpdl-cust-form-subtitle">
				<?php esc_html_e( 'Capture client contact info, project site address, postcode, and optional initial service requirement.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-btn-discard">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_customer">

		<!-- Row 1: Name, Phone, Email -->
		<div class="vpdl-cust-grid-3 vpdl-cust-form-group">
			<div>
				<label for="vpdl_cust_name"><?php esc_html_e( 'Full Name / Company', 'vpdl-management' ); ?> <span class="vpdl-cust-req">*</span></label>
				<input type="text" id="vpdl_cust_name" name="name" required class="vpdl-cust-input" placeholder="<?php esc_attr_e( 'e.g. Sarah Jenkins', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_cust_phone"><?php esc_html_e( 'Phone / Mobile', 'vpdl-management' ); ?> <span class="vpdl-cust-req">*</span></label>
				<input type="text" id="vpdl_cust_phone" name="phone" required class="vpdl-cust-input" placeholder="<?php esc_attr_e( 'e.g. +44 7700 900077', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_cust_email"><?php esc_html_e( 'Email Address', 'vpdl-management' ); ?></label>
				<input type="email" id="vpdl_cust_email" name="email" class="vpdl-cust-input" placeholder="<?php esc_attr_e( 'e.g. sarah@example.co.uk', 'vpdl-management' ); ?>">
			</div>
		</div>

		<!-- Row 2: Postcode, Council, Client Type, Lead Source -->
		<div class="vpdl-cust-grid-4 vpdl-cust-form-group">
			<div>
				<label for="vpdl_cust_postcode"><?php esc_html_e( 'Site Postcode', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_cust_postcode" name="postcode" class="vpdl-cust-input" placeholder="<?php esc_attr_e( 'e.g. E6 2JA', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_cust_council"><?php esc_html_e( 'Local Council (LPA)', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_cust_council" name="council_name" class="vpdl-cust-input" placeholder="<?php esc_attr_e( 'e.g. London Borough of Newham', 'vpdl-management' ); ?>">
			</div>
			<div>
				<label for="vpdl_cust_type"><?php esc_html_e( 'Client Classification', 'vpdl-management' ); ?></label>
				<select id="vpdl_cust_type" name="client_type" class="vpdl-cust-select">
					<option value="Homeowner"><?php esc_html_e( 'Homeowner', 'vpdl-management' ); ?></option>
					<option value="Property Developer"><?php esc_html_e( 'Property Developer', 'vpdl-management' ); ?></option>
					<option value="Commercial Contractor"><?php esc_html_e( 'Commercial Contractor', 'vpdl-management' ); ?></option>
					<option value="Landlord / Investor"><?php esc_html_e( 'Landlord / Investor', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_cust_source"><?php esc_html_e( 'Lead Source', 'vpdl-management' ); ?></label>
				<select id="vpdl_cust_source" name="lead_source" class="vpdl-cust-select">
					<option value="Direct"><?php esc_html_e( 'Direct Call / Walk-in', 'vpdl-management' ); ?></option>
					<option value="Website"><?php esc_html_e( 'Website Enquiry', 'vpdl-management' ); ?></option>
					<option value="Referral"><?php esc_html_e( 'Client Referral', 'vpdl-management' ); ?></option>
					<option value="Planning Portal"><?php esc_html_e( 'Planning Portal / Architect', 'vpdl-management' ); ?></option>
				</select>
			</div>
		</div>

		<!-- Row 3: Site Address & Assigned Staff -->
		<div class="vpdl-cust-grid-2 vpdl-cust-form-group">
			<div>
				<label for="vpdl_cust_site_address"><?php esc_html_e( 'Property / Site Address', 'vpdl-management' ); ?></label>
				<textarea id="vpdl_cust_site_address" name="site_address" rows="2" class="vpdl-cust-textarea" placeholder="<?php esc_attr_e( 'Full site address where construction or survey works are planned', 'vpdl-management' ); ?>"></textarea>
			</div>
			<div>
				<label for="vpdl_cust_assigned_to"><?php esc_html_e( 'Account Owner / Assigned Staff', 'vpdl-management' ); ?></label>
				<select id="vpdl_cust_assigned_to" name="assigned_to" class="vpdl-cust-select">
					<?php foreach ( $staff_users as $staff ) : ?>
						<option value="<?php echo esc_attr( (string) $staff->ID ); ?>" <?php selected( $curr_user, $staff->ID ); ?>>
							<?php echo esc_html( $staff->display_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<!-- Row 4: Optional Initial Service Inquiry -->
		<div class="vpdl-cust-inquiry-box">
			<h4 class="vpdl-cust-inquiry-title">
				<?php esc_html_e( 'Optional Initial Project Inquiry (Logs Directly into Work Pipeline)', 'vpdl-management' ); ?>
			</h4>

			<div class="vpdl-cust-grid-3 vpdl-cust-form-group">
				<div>
					<label for="vpdl_cust_service_cat"><?php esc_html_e( 'Service Category', 'vpdl-management' ); ?></label>
					<select id="vpdl_cust_service_cat" name="service_category" class="vpdl-cust-select">
						<option value=""><?php esc_html_e( '-- No Initial Inquiry --', 'vpdl-management' ); ?></option>
						<option value="PDM"><?php esc_html_e( 'PDM - Planning Design', 'vpdl-management' ); ?></option>
						<option value="SDM"><?php esc_html_e( 'SDM - Structural Design', 'vpdl-management' ); ?></option>
						<option value="PMC"><?php esc_html_e( 'PMC - Project Management', 'vpdl-management' ); ?></option>
						<option value="BSM"><?php esc_html_e( 'BSM - Building Survey / Party Wall', 'vpdl-management' ); ?></option>
					</select>
				</div>
				<div>
					<label for="vpdl_cust_consultant"><?php esc_html_e( 'Assign Specialist / Consultant', 'vpdl-management' ); ?></label>
					<select id="vpdl_cust_consultant" name="assigned_consultant" class="vpdl-cust-select">
						<option value="0"><?php esc_html_e( '-- Assign Later --', 'vpdl-management' ); ?></option>
						<?php foreach ( $staff_users as $staff ) : ?>
							<option value="<?php echo esc_attr( (string) $staff->ID ); ?>">
								<?php echo esc_html( $staff->display_name ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="vpdl_cust_consult_fee"><?php printf( esc_html__( 'Est. Fee / Share (%s)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
					<input type="number" step="0.01" min="0" id="vpdl_cust_consult_fee" name="consultant_fee" value="0.00" class="vpdl-cust-input" style="font-family: monospace;">
				</div>
			</div>

			<div>
				<label for="vpdl_cust_initial_notes"><?php esc_html_e( 'Project Brief / Notes', 'vpdl-management' ); ?></label>
				<textarea id="vpdl_cust_initial_notes" name="initial_notes" rows="2" class="vpdl-cust-textarea" placeholder="<?php esc_attr_e( 'Extension size, loft conversion notes, steel beam requirements, or deadline...', 'vpdl-management' ); ?>"></textarea>
			</div>
		</div>

		<div style="display: flex; gap: 12px; align-items: center;">
			<button type="submit" class="vpdl-cust-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save & Register Client', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-btn-discard">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>