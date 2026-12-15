<?php
/**
 * Pipeline Page 2: Log New Project Enquiry into Pipeline
 * File: views/pipeline/page-add.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_customers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Insufficient privileges.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pipeline' );

// Handle form submission directly if not already handled by central router.
if ( isset( $_POST['vpdl_action'] ) && 'add_pipeline_inquiry' === sanitize_key( wp_unslash( $_POST['vpdl_action'] ) ) ) {
	check_admin_referer( 'vpdl_secure_action', 'vpdl_action_nonce' );

	$customer_id   = absint( $_POST['customer_id'] ?? 0 );
	$raw_cat       = strtoupper( sanitize_text_field( wp_unslash( $_POST['service_category'] ?? 'PDM' ) ) );
	$allowed_cats  = array( 'PDM', 'SDM', 'PMC', 'BSM' );
	$category      = in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : 'PDM';
	$raw_status    = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'New' ) );
	$status        = in_array( $raw_status, array( 'New', 'In Progress' ), true ) ? $raw_status : 'New';
	$consultant_id = absint( $_POST['assigned_consultant'] ?? 0 );
	$today         = current_time( 'Y-m-d' );
	$followup      = function_exists( 'vpdl_validate_date_ymd' )
		? vpdl_validate_date_ymd( wp_unslash( $_POST['next_followup_date'] ?? '' ), $today )
		: sanitize_text_field( wp_unslash( $_POST['next_followup_date'] ?? $today ) );
	$notes         = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

	if ( $customer_id <= 0 ) {
		wp_safe_redirect( add_query_arg( array( 'sub' => 'add', 'msg' => 'err_missing_data' ), $base_url ) );
		exit;
	}

	$inq_data = array(
		'customer_id'        => $customer_id,
		'service_category'   => $category,
		'notes'              => $notes,
		'status'             => $status,
		'next_followup_date' => $followup,
		'created_by'         => wp_get_current_user()->display_name,
	);
	$inq_fmt  = array( '%d', '%s', '%s', '%s', '%s', '%s' );

	if ( $consultant_id > 0 ) {
		$inq_data['assigned_consultant'] = $consultant_id;
		$inq_fmt[]                       = '%d';
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
	$wpdb->insert( $t_inq, $inq_data, $inq_fmt );

	wp_safe_redirect( add_query_arg( array( 'sub' => 'register', 'msg' => 'pipeline_added' ), $base_url ) );
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results( "SELECT id, name, phone, postcode FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable

$consultants = get_users(
	array(
		'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
		'orderby'  => 'display_name',
		'fields'   => array( 'ID', 'display_name' ),
	)
);
?>

<div class="vpdl-pipe-panel" id="vpdlPipelineAddCard" style="padding: 26px; max-width: 780px; margin: 0 auto; border-top: 4px solid #D71920;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'STAGE 01 · INBOUND INTAKE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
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

	<form method="POST" action="<?php echo esc_url( add_query_arg( 'sub', 'add', $base_url ) ); ?>" id="vpdlPipelineAddForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="add_pipeline_inquiry">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_pipe_add_customer" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="customer_id" id="vpdl_pipe_add_customer" required style="width: 100%; padding: 9px 12px;">
					<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
					<?php foreach ( $customers as $c ) : ?>
						<option value="<?php echo esc_attr( (string) $c->id ); ?>">
							<?php echo esc_html( $c->name . ' (' . $c->phone . ')' . ( ! empty( $c->postcode ) ? ' - ' . $c->postcode : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php if ( empty( $customers ) ) : ?>
					<div style="font-size: 11.5px; margin-top: 6px; color: #D71920;">
						<?php esc_html_e( 'No clients found.', 'vpdl-management' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=customers' ) ); ?>" style="color: #5482B9; font-weight: 700;"><?php esc_html_e( 'Register a client first', 'vpdl-management' ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<label for="vpdl_pipe_add_category" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Discipline / Service Head', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="service_category" id="vpdl_pipe_add_category" required style="width: 100%; padding: 9px 12px;">
					<option value="PDM"><?php esc_html_e( 'PDM - Planning Design', 'vpdl-management' ); ?></option>
					<option value="SDM"><?php esc_html_e( 'SDM - Structural Design', 'vpdl-management' ); ?></option>
					<option value="PMC"><?php esc_html_e( 'PMC - Project Management', 'vpdl-management' ); ?></option>
					<option value="BSM"><?php esc_html_e( 'BSM - Building Survey / Party Wall', 'vpdl-management' ); ?></option>
				</select>
			</div>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="vpdl_pipe_add_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Initial Stage Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_pipe_add_status" style="width: 100%; padding: 9px 12px;">
					<option value="New"><?php esc_html_e( 'New (Stage 01: Enquiry)', 'vpdl-management' ); ?></option>
					<option value="In Progress"><?php esc_html_e( 'In Progress (Stage 03: Executing)', 'vpdl-management' ); ?></option>
				</select>
			</div>

			<div>
				<label for="vpdl_pipe_add_consultant" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Assigned Consultant', 'vpdl-management' ); ?></label>
				<select name="assigned_consultant" id="vpdl_pipe_add_consultant" style="width: 100%; padding: 9px 12px;">
					<option value="0"><?php esc_html_e( '-- Unassigned --', 'vpdl-management' ); ?></option>
					<?php foreach ( $consultants as $u ) : ?>
						<option value="<?php echo esc_attr( (string) $u->ID ); ?>"><?php echo esc_html( $u->display_name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_pipe_add_followup" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Follow-up / Target Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_pipe_add_followup" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" style="width: 100%; padding: 9px 12px;">
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<label for="vpdl_pipe_add_notes" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Project Scope & Notes', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_pipe_add_notes" rows="4" style="width: 100%; padding: 10px 12px;" placeholder="<?php esc_attr_e( 'Enter client requirements, site notes, or milestones...', 'vpdl-management' ); ?>"></textarea>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-btn-action" style="background: #D71920; color: #ffffff; border-color: #D71920; padding: 9px 22px; font-weight: 700; cursor: pointer;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save to Pipeline', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>