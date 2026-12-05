<?php
/**
 * BSM Page 4: BSM Case Update Form
 * File: views/bsm/page-edit.php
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
	<div class="vpdl-bsm-card vpdl-bsm-card-pad" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Building Survey or Party Wall case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) $single_case->notes;

preg_match( '/\[Adjoining Owner:\s*(.*?)\]/', $case_notes, $adj_matches );
$edit_adjoining = $adj_matches[1] ?? '';

preg_match( '/\[Adjoining Property:\s*(.*?)\]/', $case_notes, $addr_matches );
$edit_adj_addr = $addr_matches[1] ?? '';

preg_match( '/\[SoC Reference:\s*(.*?)\]/', $case_notes, $soc_matches );
$edit_soc = $soc_matches[1] ?? '';
?>

<div class="vpdl-bsm-card vpdl-bsm-card-max">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
			<span><?php esc_html_e( 'Edit Building Survey / Party Wall Case', 'vpdl-management' ); ?> (#BSM-CASE-<?php echo esc_html( (string) $single_case->id ); ?>)</span>
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_bsm_case">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
			<div>
				<label for="vpdl_bsm_edit_status"><?php esc_html_e( 'Survey / Party Wall Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_bsm_edit_status" class="vpdl-bsm-select">
					<option value="Notices Prepared" <?php selected( $single_case->status, 'Notices Prepared' ); ?>><?php esc_html_e( 'Notices Prepared / Ready to Serve', 'vpdl-management' ); ?></option>
					<option value="Served - 14 Day Clock" <?php selected( $single_case->status, 'Served - 14 Day Clock' ); ?>><?php esc_html_e( 'Served - 14 Day Response Clock', 'vpdl-management' ); ?></option>
					<option value="Consent Granted" <?php selected( $single_case->status, 'Consent Granted' ); ?>><?php esc_html_e( 'Written Consent Granted', 'vpdl-management' ); ?></option>
					<option value="Surveyor Appointed" <?php selected( $single_case->status, 'Surveyor Appointed' ); ?>><?php esc_html_e( 'Dissent - Surveyor(s) Appointed', 'vpdl-management' ); ?></option>
					<option value="Schedule of Condition Complete" <?php selected( $single_case->status, 'Schedule of Condition Complete' ); ?>><?php esc_html_e( 'Schedule of Condition Completed', 'vpdl-management' ); ?></option>
					<option value="Award Served" <?php selected( $single_case->status, 'Award Served' ); ?>><?php esc_html_e( 'Party Wall Award Served', 'vpdl-management' ); ?></option>
					<option value="Won" <?php selected( $single_case->status, 'Won' ); ?>><?php esc_html_e( 'Won / Completed', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_bsm_edit_adjoining_name"><?php esc_html_e( 'Adjoining Owner Name(s)', 'vpdl-management' ); ?></label>
				<input type="text" name="adjoining_name" id="vpdl_bsm_edit_adjoining_name" value="<?php echo esc_attr( $edit_adjoining ); ?>" placeholder="<?php esc_attr_e( 'e.g. Mr & Mrs Davies', 'vpdl-management' ); ?>" class="vpdl-bsm-input">
			</div>
		</div>

		<div class="vpdl-bsm-grid-3 vpdl-bsm-form-group">
			<div>
				<label for="vpdl_bsm_edit_adjoining_addr"><?php esc_html_e( 'Adjoining Property', 'vpdl-management' ); ?></label>
				<input type="text" name="adjoining_address" id="vpdl_bsm_edit_adjoining_addr" value="<?php echo esc_attr( $edit_adj_addr ); ?>" placeholder="<?php esc_attr_e( 'e.g. 12 Oak Avenue', 'vpdl-management' ); ?>" class="vpdl-bsm-input">
			</div>
			<div>
				<label for="vpdl_bsm_edit_soc"><?php esc_html_e( 'Schedule of Condition Ref', 'vpdl-management' ); ?></label>
				<input type="text" name="soc_ref" id="vpdl_bsm_edit_soc" value="<?php echo esc_attr( $edit_soc ); ?>" placeholder="<?php esc_attr_e( 'e.g. SOC-2026-041', 'vpdl-management' ); ?>" class="vpdl-bsm-input" style="font-family: monospace;">
			</div>
			<div>
				<label for="vpdl_bsm_edit_followup"><?php esc_html_e( '14-Day Expiry / Audit Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_bsm_edit_followup" value="<?php echo esc_attr( (string) $single_case->next_followup_date ); ?>" class="vpdl-bsm-input">
			</div>
		</div>

		<div class="vpdl-bsm-form-group">
			<label for="vpdl_bsm_edit_notes"><?php esc_html_e( 'Survey Notes & Party Wall Records', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_bsm_edit_notes" rows="4" class="vpdl-bsm-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px;">
			<button type="submit" class="button button-primary" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update BSM Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>