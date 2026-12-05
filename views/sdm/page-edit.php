<?php
/**
 * SDM Page 4: Edit Structural Design Case Form
 * File: views/sdm/page-edit.php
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
	<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Structural Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) $single_case->notes;

preg_match( '/\[BC Ref:\s*(.*?)\]/', $case_notes, $bc_matches );
$edit_bc_ref = $bc_matches[1] ?? '';

preg_match( '/\[Beam Span:\s*(.*?)\]/', $case_notes, $span_matches );
$edit_span = $span_matches[1] ?? '';
?>

<div class="vpdl-sdm-card vpdl-sdm-card-max">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
			<span><?php esc_html_e( 'Edit Structural Design Case', 'vpdl-management' ); ?> (#SDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?>)</span>
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_sdm_case">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
			<div>
				<label for="vpdl_sdm_edit_status"><?php esc_html_e( 'Case Pipeline Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_sdm_edit_status" class="vpdl-sdm-select">
					<option value="New" <?php selected( $single_case->status, 'New' ); ?>><?php esc_html_e( 'New', 'vpdl-management' ); ?></option>
					<option value="In Progress" <?php selected( $single_case->status, 'In Progress' ); ?>><?php esc_html_e( 'In Progress (Modeling)', 'vpdl-management' ); ?></option>
					<option value="Calculations Ready" <?php selected( $single_case->status, 'Calculations Ready' ); ?>><?php esc_html_e( 'Calculations Ready (Pack Issued)', 'vpdl-management' ); ?></option>
					<option value="Building Control Approved" <?php selected( $single_case->status, 'Building Control Approved' ); ?>><?php esc_html_e( 'Building Control Approved', 'vpdl-management' ); ?></option>
					<option value="Revision Requested" <?php selected( $single_case->status, 'Revision Requested' ); ?>><?php esc_html_e( 'BC Query / Revision Requested', 'vpdl-management' ); ?></option>
					<option value="Won" <?php selected( $single_case->status, 'Won' ); ?>><?php esc_html_e( 'Won / Closed', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_sdm_edit_bc_ref"><?php esc_html_e( 'Building Control Ref No.', 'vpdl-management' ); ?></label>
				<input type="text" name="bc_ref" id="vpdl_sdm_edit_bc_ref" value="<?php echo esc_attr( $edit_bc_ref ); ?>" placeholder="<?php echo esc_attr( 'e.g. BC/' . $current_yr_short . '/00892' ); ?>" class="vpdl-sdm-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
			<div>
				<label for="vpdl_sdm_edit_followup"><?php esc_html_e( 'Target Delivery / Inspection Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_sdm_edit_followup" value="<?php echo esc_attr( (string) $single_case->next_followup_date ); ?>" class="vpdl-sdm-input">
			</div>
			<div>
				<label for="vpdl_sdm_edit_beam_span"><?php esc_html_e( 'Primary Opening Span (m)', 'vpdl-management' ); ?></label>
				<input type="text" name="beam_span" id="vpdl_sdm_edit_beam_span" value="<?php echo esc_attr( $edit_span ); ?>" placeholder="<?php esc_attr_e( 'e.g. 4.2m Clear Opening', 'vpdl-management' ); ?>" class="vpdl-sdm-input">
			</div>
		</div>

		<div class="vpdl-sdm-form-group">
			<label for="vpdl_sdm_edit_notes"><?php esc_html_e( 'Engineering Specifications / Notes', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_sdm_edit_notes" rows="4" class="vpdl-sdm-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px;">
			<button type="submit" class="button button-primary" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update Structural Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>