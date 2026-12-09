<?php
/**
 * Pipeline Page 2: Log New Project Enquiry into Pipeline
 * File: views/pipeline/page-add.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_customers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Insufficient privileges.', 'vpdl-management' ), 403 );
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable
$consultants = get_users( array( 'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ), 'orderby' => 'display_name' ) );
?>

<div class="vpdl-pipe-panel" style="padding: 26px; max-width: 780px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Log New Project Enquiry into Pipeline', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Start Stage 01 (Enquiry) for an existing client across PDM, SDM, PMC, or BSM.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Register', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="add_pipeline_inquiry">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="pipe_add_customer" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> *</label>
				<select name="customer_id" id="pipe_add_customer" required style="width: 100%; padding: 9px 12px;">
					<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
					<?php foreach ( $customers as $c ) : ?>
						<option value="<?php echo esc_attr( (string) $c->id ); ?>">
							<?php echo esc_html( $c->name . ' (' . $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . $c->postcode : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php if ( empty( $customers ) ) : ?>
					<div style="font-size: 11.5px; margin-top: 6px; color: #ef4444;">
						<?php esc_html_e( 'No clients found.', 'vpdl-management' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=customers' ) ); ?>" style="color: var(--vpdl-accent); font-weight: 700;"><?php esc_html_e( 'Register a client first', 'vpdl-management' ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<label for="pipe_add_category" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Discipline / Service Head', 'vpdl-management' ); ?> *</label>
				<select name="service_category" id="pipe_add_category" required style="width: 100%; padding: 9px 12px;">
					<option value="PDM"><?php esc_html_e( 'PDM - Planning Design', 'vpdl-management' ); ?></option>
					<option value="SDM"><?php esc_html_e( 'SDM - Structural Design', 'vpdl-management' ); ?></option>
					<option value="PMC"><?php esc_html_e( 'PMC - Project Management', 'vpdl-management' ); ?></option>
					<option value="BSM"><?php esc_html_e( 'BSM - Building Survey / Party Wall', 'vpdl-management' ); ?></option>
				</select>
			</div>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="pipe_add_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Initial Stage Status', 'vpdl-management' ); ?></label>
				<select name="status" id="pipe_add_status" style="width: 100%; padding: 9px 12px;">
					<option value="New"><?php esc_html_e( 'New (Stage 01: Enquiry)', 'vpdl-management' ); ?></option>
					<option value="In Progress"><?php esc_html_e( 'In Progress (Stage 03: Executing)', 'vpdl-management' ); ?></option>
				</select>
			</div>

			<div>
				<label for="pipe_add_consultant" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Assigned Consultant', 'vpdl-management' ); ?></label>
				<select name="assigned_consultant" id="pipe_add_consultant" style="width: 100%; padding: 9px 12px;">
					<option value="0"><?php esc_html_e( '-- Unassigned --', 'vpdl-management' ); ?></option>
					<?php foreach ( $consultants as $u ) : ?>
						<option value="<?php echo esc_attr( (string) $u->ID ); ?>"><?php echo esc_html( $u->display_name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="pipe_add_followup" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Follow-up / Target Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="pipe_add_followup" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" style="width: 100%; padding: 9px 12px;">
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<label for="pipe_add_notes" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Project Scope & Notes', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="pipe_add_notes" rows="4" style="width: 100%; padding: 10px 12px;" placeholder="<?php esc_attr_e( 'Enter client requirements, site notes, or milestones...', 'vpdl-management' ); ?>"></textarea>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-btn-action" style="background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent); padding: 9px 22px; font-weight: 700;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save to Pipeline', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>