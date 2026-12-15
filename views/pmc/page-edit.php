<?php
/**
 * PMC Page 4: PMC Case Update Form
 * File: views/pmc/page-edit.php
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

$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pmc' );
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$back_url = add_query_arg( 'sub', 'history', $base_url );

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
	<div class="vpdl-pmc-card vpdl-pmc-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Project Management Consultancy case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-pmc-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) ( $single_case->notes ?? '' );

preg_match( '/\[Contractor\/Builder:\s*(.*?)\]/', $case_notes, $builder_matches );
$edit_builder = $builder_matches[1] ?? '';

preg_match( '/\[Contract Type:\s*(.*?)\]/', $case_notes, $contract_matches );
$edit_contract = ! empty( $contract_matches[1] ) ? $contract_matches[1] : 'JCT Minor Works Building Contract';

preg_match( '/\[Est Budget:\s*(.*?)\]/', $case_notes, $budget_matches );
$edit_budget = isset( $budget_matches[1] ) ? preg_replace( '/[^0-9.]/', '', (string) $budget_matches[1] ) : '';

$curr_status = (string) ( $single_case->status ?? 'In Progress' );
$status_list = array(
	'In Progress'                   => __( 'In Progress (Site Active)', 'vpdl-management' ),
	'Pre-Tender Contractor Selection' => __( 'Pre-Tender & Contractor Vetting', 'vpdl-management' ),
	'Foundation Sign-Off'           => __( 'Foundation & Substructure Sign-off', 'vpdl-management' ),
	'Superstructure & Steelwork'    => __( 'Superstructure & Steel Erection', 'vpdl-management' ),
	'First Fix Electrics/Plumbing'  => __( '1st Fix MEP Inspections', 'vpdl-management' ),
	'Practical Completion'          => __( 'Practical Completion & Snagging', 'vpdl-management' ),
	'Won'                           => __( 'Won / Fully Handed Over', 'vpdl-management' ),
);
if ( '' !== $curr_status && ! isset( $status_list[ $curr_status ] ) ) {
	$status_list[ $curr_status ] = $curr_status;
}

$contract_list = array(
	'JCT Minor Works Building Contract' => __( 'JCT Minor Works', 'vpdl-management' ),
	'JCT Intermediate Building Contract' => __( 'JCT Intermediate', 'vpdl-management' ),
	'JCT Design and Build'               => __( 'JCT Design & Build', 'vpdl-management' ),
	'NEC4 Engineering & Construction'    => __( 'NEC4 Short Contract', 'vpdl-management' ),
	'Client Direct Management'           => __( 'Direct Trades', 'vpdl-management' ),
);
if ( '' !== $edit_contract && ! isset( $contract_list[ $edit_contract ] ) ) {
	$contract_list[ $edit_contract ] = $edit_contract;
}

$raw_followup  = (string) ( $single_case->next_followup_date ?? '' );
$followup_date = '' !== $raw_followup ? substr( $raw_followup, 0, 10 ) : '';
?>

<style>
	.vpdl-pmc-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-pmc-edit-root .vpdl-pmc-save-btn {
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
	.vpdl-pmc-edit-root .vpdl-pmc-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-pmc-card vpdl-pmc-card-max vpdl-pmc-edit-root" id="vpdlPmcEditCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'CONSULTANCY MILESTONE & CONTRACT UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 16 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Edit Project Management Case', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #D71920;">#PMC-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>)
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

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlPmcEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_pmc_case">
		<input type="hidden" name="return_view" value="pmc">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-pmc-grid-2 vpdl-pmc-form-group">
			<div>
				<label for="vpdl_pmc_edit_status"><?php esc_html_e( 'Project Milestone Stage', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_pmc_edit_status" class="vpdl-pmc-select">
					<?php foreach ( $status_list as $st_key => $st_label ) : ?>
						<option value="<?php echo esc_attr( $st_key ); ?>" <?php selected( $curr_status, $st_key ); ?>><?php echo esc_html( $st_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_pmc_edit_contractor"><?php esc_html_e( 'Appointed Contractor / Builder', 'vpdl-management' ); ?></label>
				<input type="text" name="contractor_name" id="vpdl_pmc_edit_contractor" value="<?php echo esc_attr( $edit_builder ); ?>" placeholder="<?php esc_attr_e( 'e.g. Apex Construction Ltd', 'vpdl-management' ); ?>" class="vpdl-pmc-input" style="color: #0B0B0D; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-pmc-grid-3 vpdl-pmc-form-group">
			<div>
				<label for="vpdl_pmc_edit_contract_type"><?php esc_html_e( 'Contract Administration', 'vpdl-management' ); ?></label>
				<select name="contract_type" id="vpdl_pmc_edit_contract_type" class="vpdl-pmc-select">
					<?php foreach ( $contract_list as $ct_key => $ct_label ) : ?>
						<option value="<?php echo esc_attr( $ct_key ); ?>" <?php selected( $edit_contract, $ct_key ); ?>><?php echo esc_html( $ct_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_pmc_edit_budget">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Est. Construction Budget (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
				</label>
				<input type="number" step="1000" min="0" name="project_budget" id="vpdl_pmc_edit_budget" value="<?php echo esc_attr( $edit_budget ); ?>" placeholder="e.g. 85000" class="vpdl-pmc-input" style="font-family: monospace; color: #5482B9; font-weight: 800;">
			</div>
			<div>
				<label for="vpdl_pmc_edit_followup"><?php esc_html_e( 'Next Milestone Audit', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_pmc_edit_followup" value="<?php echo esc_attr( $followup_date ); ?>" class="vpdl-pmc-input">
			</div>
		</div>

		<div class="vpdl-pmc-form-group">
			<label for="vpdl_pmc_edit_notes"><?php esc_html_e( 'Supervision Tasks & Inspection Scope', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_pmc_edit_notes" rows="4" class="vpdl-pmc-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px; flex-wrap: wrap;">
			<button type="submit" class="vpdl-pmc-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Update PMC Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $back_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>