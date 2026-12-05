<?php
/**
 * PMC Page 4: PMC Case Update Form
 * File: views/pmc/page-edit.php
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
	<div class="vpdl-pmc-card vpdl-pmc-card-pad" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Project Management Consultancy case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-pmc-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) $single_case->notes;

preg_match( '/\[Contractor\/Builder:\s*(.*?)\]/', $case_notes, $builder_matches );
$edit_builder = $builder_matches[1] ?? '';

preg_match( '/\[Contract Type:\s*(.*?)\]/', $case_notes, $contract_matches );
$edit_contract = $contract_matches[1] ?? 'JCT Minor Works Building Contract';

preg_match( '/\[Est Budget:\s*(.*?)\]/', $case_notes, $budget_matches );
$edit_budget = isset( $budget_matches[1] ) ? preg_replace( '/[^0-9.]/', '', $budget_matches[1] ) : '';
?>

<div class="vpdl-pmc-card vpdl-pmc-card-max">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
			<span><?php esc_html_e( 'Edit Project Management Case', 'vpdl-management' ); ?> (#PMC-CASE-<?php echo esc_html( (string) $single_case->id ); ?>)</span>
		</h3>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_pmc_case">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-pmc-grid-2 vpdl-pmc-form-group">
			<div>
				<label for="vpdl_pmc_edit_status"><?php esc_html_e( 'Project Milestone Stage', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_pmc_edit_status" class="vpdl-pmc-select">
					<option value="In Progress" <?php selected( $single_case->status, 'In Progress' ); ?>><?php esc_html_e( 'In Progress (Site Active)', 'vpdl-management' ); ?></option>
					<option value="Pre-Tender Contractor Selection" <?php selected( $single_case->status, 'Pre-Tender Contractor Selection' ); ?>><?php esc_html_e( 'Pre-Tender & Contractor Vetting', 'vpdl-management' ); ?></option>
					<option value="Foundation Sign-Off" <?php selected( $single_case->status, 'Foundation Sign-Off' ); ?>><?php esc_html_e( 'Foundation & Substructure Sign-off', 'vpdl-management' ); ?></option>
					<option value="Superstructure & Steelwork" <?php selected( $single_case->status, 'Superstructure & Steelwork' ); ?>><?php esc_html_e( 'Superstructure & Steel Erection', 'vpdl-management' ); ?></option>
					<option value="First Fix Electrics/Plumbing" <?php selected( $single_case->status, 'First Fix Electrics/Plumbing' ); ?>><?php esc_html_e( '1st Fix MEP Inspections', 'vpdl-management' ); ?></option>
					<option value="Practical Completion" <?php selected( $single_case->status, 'Practical Completion' ); ?>><?php esc_html_e( 'Practical Completion & Snagging', 'vpdl-management' ); ?></option>
					<option value="Won" <?php selected( $single_case->status, 'Won' ); ?>><?php esc_html_e( 'Won / Fully Handed Over', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_pmc_edit_contractor"><?php esc_html_e( 'Appointed Contractor / Builder', 'vpdl-management' ); ?></label>
				<input type="text" name="contractor_name" id="vpdl_pmc_edit_contractor" value="<?php echo esc_attr( $edit_builder ); ?>" placeholder="<?php esc_attr_e( 'e.g. Apex Construction Ltd', 'vpdl-management' ); ?>" class="vpdl-pmc-input">
			</div>
		</div>

		<div class="vpdl-pmc-grid-3 vpdl-pmc-form-group">
			<div>
				<label for="vpdl_pmc_edit_contract_type"><?php esc_html_e( 'Contract Administration', 'vpdl-management' ); ?></label>
				<select name="contract_type" id="vpdl_pmc_edit_contract_type" class="vpdl-pmc-select">
					<option value="JCT Minor Works Building Contract" <?php selected( $edit_contract, 'JCT Minor Works Building Contract' ); ?>><?php esc_html_e( 'JCT Minor Works', 'vpdl-management' ); ?></option>
					<option value="JCT Intermediate Building Contract" <?php selected( $edit_contract, 'JCT Intermediate Building Contract' ); ?>><?php esc_html_e( 'JCT Intermediate', 'vpdl-management' ); ?></option>
					<option value="JCT Design and Build" <?php selected( $edit_contract, 'JCT Design and Build' ); ?>><?php esc_html_e( 'JCT Design & Build', 'vpdl-management' ); ?></option>
					<option value="NEC4 Engineering & Construction" <?php selected( $edit_contract, 'NEC4 Engineering & Construction' ); ?>><?php esc_html_e( 'NEC4 Short Contract', 'vpdl-management' ); ?></option>
					<option value="Client Direct Management" <?php selected( $edit_contract, 'Client Direct Management' ); ?>><?php esc_html_e( 'Direct Trades', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label for="vpdl_pmc_edit_budget"><?php esc_html_e( 'Est. Construction Budget', 'vpdl-management' ); ?></label>
				<input type="number" step="1000" min="0" name="project_budget" id="vpdl_pmc_edit_budget" value="<?php echo esc_attr( $edit_budget ); ?>" placeholder="e.g. 85000" class="vpdl-pmc-input" style="font-family: monospace;">
			</div>
			<div>
				<label for="vpdl_pmc_edit_followup"><?php esc_html_e( 'Next Milestone Audit', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_pmc_edit_followup" value="<?php echo esc_attr( (string) $single_case->next_followup_date ); ?>" class="vpdl-pmc-input">
			</div>
		</div>

		<div class="vpdl-pmc-form-group">
			<label for="vpdl_pmc_edit_notes"><?php esc_html_e( 'Supervision Tasks & Inspection Scope', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_pmc_edit_notes" rows="4" class="vpdl-pmc-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px;">
			<button type="submit" class="button button-primary" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update PMC Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>