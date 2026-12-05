<?php
/**
 * PDM Page 4: Edit Planning Design Case
 * File: views/pdm/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
	<div class="vpdl-pdm-card vpdl-pdm-card-pad" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Planning Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-pdm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) $single_case->notes;

preg_match( '/\[LPA Ref:\s*(.*?)\]/', $case_notes, $ref_matches );
$edit_lpa_ref = $ref_matches[1] ?? '';

preg_match( '/\[Portal:\s*(.*?)\]/', $case_notes, $portal_matches );
$edit_portal = $portal_matches[1] ?? '';
?>

<div class="vpdl-pdm-card vpdl-pdm-card-max">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
			<span><?php esc_html_e( 'Edit Planning Design Case', 'vpdl-management' ); ?> (#PDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?>)</span>
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_pdm_case">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
			<div>
				<label for="vpdl_edit_status"><?php esc_html_e( 'Planning Lifecycle Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_edit_status" class="vpdl-pdm-select">
					<option value="In Progress" <?php selected( $single_case->status, 'In Progress' ); ?>><?php esc_html_e( 'In Progress (Drawings)', 'vpdl-management' ); ?></option>
					<option value="Validation Pending" <?php selected( $single_case->status, 'Validation Pending' ); ?>><?php esc_html_e( 'Submitted - Validation Pending', 'vpdl-management' ); ?></option>
					<option value="Consultation Period" <?php selected( $single_case->status, 'Consultation Period' ); ?>><?php esc_html_e( 'Under Public Consultation', 'vpdl-management' ); ?></option>
					<option value="Approved" <?php selected( $single_case->status, 'Approved' ); ?>><?php esc_html_e( 'Planning Granted (Approved)', 'vpdl-management' ); ?></option>
					<option value="Refused" <?php selected( $single_case->status, 'Refused' ); ?>><?php esc_html_e( 'Application Refused', 'vpdl-management' ); ?></option>
					<option value="Appeal Lodged" <?php selected( $single_case->status, 'Appeal Lodged' ); ?>><?php esc_html_e( 'Planning Appeal Lodged', 'vpdl-management' ); ?></option>
					<option value="Won" <?php selected( $single_case->status, 'Won' ); ?>><?php esc_html_e( 'Won / Closed', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_edit_council_ref"><?php esc_html_e( 'Council LPA Reference No.', 'vpdl-management' ); ?></label>
				<input type="text" name="council_ref" id="vpdl_edit_council_ref" value="<?php echo esc_attr( $edit_lpa_ref ); ?>" placeholder="<?php echo esc_attr( 'e.g. ' . $current_yr_short . '/01482/HSE' ); ?>" class="vpdl-pdm-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-pdm-grid-2 vpdl-pdm-form-group">
			<div>
				<label for="vpdl_edit_followup"><?php esc_html_e( 'Statutory Decision / Target Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_edit_followup" value="<?php echo esc_attr( (string) $single_case->next_followup_date ); ?>" class="vpdl-pdm-input">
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

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px;">
			<button type="submit" class="button button-primary" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update Planning Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>