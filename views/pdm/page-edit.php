<?php
/**
 * PDM Page 4: Edit Planning Design Case
 * File: views/pdm/page-edit.php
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

$t_inq            = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust           = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url         = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pdm' );
$current_yr_short = isset( $current_yr_short ) ? (string) $current_yr_short : current_time( 'y' );
$back_url         = add_query_arg( 'sub', 'history', $base_url );

$target_id = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$single_case = $target_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name
		 FROM {$t_inq} i
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
		 WHERE i.id = %d",
		$target_id
	)
) : null;
// phpcs:enable

if ( ! $single_case ) :
	?>
	<div class="vpdl-pdm-card vpdl-pdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Planning Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-pdm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) ( $single_case->notes ?? '' );

preg_match( '/\[LPA Ref:\s*(.*?)\]/', $case_notes, $ref_matches );
$edit_lpa_ref = $ref_matches[1] ?? '';

preg_match( '/\[Portal:\s*(.*?)\]/', $case_notes, $portal_matches );
$edit_portal = $portal_matches[1] ?? '';

$curr_status = (string) ( $single_case->status ?? 'In Progress' );
$status_list = array(
	'In Progress'         => __( 'In Progress (Drawings)', 'vpdl-management' ),
	'Validation Pending'  => __( 'Submitted - Validation Pending', 'vpdl-management' ),
	'Consultation Period' => __( 'Under Public Consultation', 'vpdl-management' ),
	'Approved'            => __( 'Planning Granted (Approved)', 'vpdl-management' ),
	'Refused'             => __( 'Application Refused', 'vpdl-management' ),
	'Appeal Lodged'       => __( 'Planning Appeal Lodged', 'vpdl-management' ),
	'Won'                 => __( 'Won / Closed', 'vpdl-management' ),
);
if ( '' !== $curr_status && ! isset( $status_list[ $curr_status ] ) ) {
	$status_list[ $curr_status ] = $curr_status;
}

$raw_followup  = (string) ( $single_case->next_followup_date ?? '' );
$followup_date = '' !== $raw_followup ? substr( $raw_followup, 0, 10 ) : '';
?>

<style>
	.vpdl-pdm-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-pdm-edit-root .vpdl-pdm-save-btn {
		height: 42px;
		padding: 0 24px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-pdm-edit-root .vpdl-pdm-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-pdm-card vpdl-pdm-card-max vpdl-pdm-edit-root" id="vpdlPdmEditCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'PLANNING APPLICATION LIFECYCLE UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 16 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Edit Planning Design Case', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #D71920;">#PDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>)
				</span>
			</h3>
			<?php if ( ! empty( $single_case->customer_name ) ) : ?>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 4px;">
					<?php esc_html_e( 'Client:', 'vpdl-management' ); ?> <strong style="color: #5482B9;"><?php echo esc_html( (string) $single_case->customer_name ); ?></strong>
				</div>
			<?php endif; ?>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlPdmEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_pdm_case">
		<input type="hidden" name="return_view" value="pdm">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
			<div>
				<label for="vpdl_edit_status"><?php esc_html_e( 'Planning Lifecycle Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_status" class="vpdl-pdm-select">
					<?php foreach ( $status_list as $st_key => $st_label ) : ?>
						<option value="<?php echo esc_attr( $st_key ); ?>" <?php selected( $curr_status, $st_key ); ?>><?php echo esc_html( $st_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_edit_council_ref"><?php esc_html_e( 'Council LPA Reference No.', 'vpdl-management' ); ?></label>
				<input type="text" name="council_ref" id="vpdl_edit_council_ref" value="<?php echo esc_attr( $edit_lpa_ref ); ?>" placeholder="<?php echo esc_attr( 'e.g. ' . $current_yr_short . '/01482/HSE' ); ?>" class="vpdl-pdm-input" style="font-family: monospace; color: #5C4D8C; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
			<div>
				<label for="vpdl_edit_followup"><?php esc_html_e( 'Statutory Decision / Target Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_edit_followup" value="<?php echo esc_attr( $followup_date ); ?>" class="vpdl-pdm-input">
			</div>
			<div>
				<label for="vpdl_edit_portal_link"><?php esc_html_e( 'Planning Portal Direct URL', 'vpdl-management' ); ?></label>
				<input type="url" name="portal_link" id="vpdl_edit_portal_link" value="<?php echo esc_attr( $edit_portal ); ?>" placeholder="https://www.planningportal.co.uk/..." class="vpdl-pdm-input">
			</div>
		</div>

		<div class="vpdl-pdm-form-group">
			<label for="vpdl_edit_notes"><?php esc_html_e( 'Scope Notes & Conditions', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_edit_notes" rows="4" class="vpdl-pdm-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px; flex-wrap: wrap;">
			<button type="submit" class="vpdl-pdm-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Update Planning Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $back_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>