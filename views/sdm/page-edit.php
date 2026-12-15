<?php
/**
 * SDM Page 4: Edit Structural Design Case Form
 * File: views/sdm/page-edit.php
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
$base_url         = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=sdm' );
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
	<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Structural Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-sdm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) ( $single_case->notes ?? '' );

preg_match( '/\[BC Ref:\s*(.*?)\]/', $case_notes, $bc_matches );
$edit_bc_ref = $bc_matches[1] ?? '';

preg_match( '/\[Beam Span:\s*(.*?)\]/', $case_notes, $span_matches );
$edit_span = $span_matches[1] ?? '';

$curr_status = (string) ( $single_case->status ?? 'New' );
$status_list = array(
	'New'                        => __( 'New', 'vpdl-management' ),
	'In Progress'                => __( 'In Progress (Modeling)', 'vpdl-management' ),
	'Calculations Ready'         => __( 'Calculations Ready (Pack Issued)', 'vpdl-management' ),
	'Building Control Approved'  => __( 'Building Control Approved', 'vpdl-management' ),
	'Revision Requested'         => __( 'BC Query / Revision Requested', 'vpdl-management' ),
	'Won'                        => __( 'Won / Closed', 'vpdl-management' ),
);
if ( '' !== $curr_status && ! isset( $status_list[ $curr_status ] ) ) {
	$status_list[ $curr_status ] = $curr_status;
}

$raw_followup  = (string) ( $single_case->next_followup_date ?? '' );
$followup_date = '' !== $raw_followup ? substr( $raw_followup, 0, 10 ) : '';
?>

<style>
	.vpdl-sdm-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-sdm-edit-root .vpdl-sdm-save-btn {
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
	.vpdl-sdm-edit-root .vpdl-sdm-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-sdm-card vpdl-sdm-card-max vpdl-sdm-edit-root" id="vpdlSdmEditCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'STRUCTURAL CALCULATION CASE UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 16 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Edit Structural Design Case', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #D71920;">#SDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>)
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

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSdmEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_sdm_case">
		<input type="hidden" name="return_view" value="sdm">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
			<div>
				<label for="vpdl_sdm_edit_status"><?php esc_html_e( 'Case Pipeline Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_sdm_edit_status" class="vpdl-sdm-select">
					<?php foreach ( $status_list as $st_key => $st_label ) : ?>
						<option value="<?php echo esc_attr( $st_key ); ?>" <?php selected( $curr_status, $st_key ); ?>><?php echo esc_html( $st_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_sdm_edit_bc_ref"><?php esc_html_e( 'Building Control Ref No.', 'vpdl-management' ); ?></label>
				<input type="text" name="bc_ref" id="vpdl_sdm_edit_bc_ref" value="<?php echo esc_attr( $edit_bc_ref ); ?>" placeholder="<?php echo esc_attr( 'e.g. BC/' . $current_yr_short . '/00892' ); ?>" class="vpdl-sdm-input" style="font-family: monospace; color: #5C4D8C; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
			<div>
				<label for="vpdl_sdm_edit_followup"><?php esc_html_e( 'Target Delivery / Inspection Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="vpdl_sdm_edit_followup" value="<?php echo esc_attr( $followup_date ); ?>" class="vpdl-sdm-input">
			</div>
			<div>
				<label for="vpdl_sdm_edit_beam_span"><?php esc_html_e( 'Primary Opening Span (m)', 'vpdl-management' ); ?></label>
				<input type="text" name="beam_span" id="vpdl_sdm_edit_beam_span" value="<?php echo esc_attr( $edit_span ); ?>" placeholder="<?php esc_attr_e( 'e.g. 4.2m Clear Opening', 'vpdl-management' ); ?>" class="vpdl-sdm-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-sdm-form-group">
			<label for="vpdl_sdm_edit_notes"><?php esc_html_e( 'Engineering Specifications / Notes', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_sdm_edit_notes" rows="4" class="vpdl-sdm-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px; flex-wrap: wrap;">
			<button type="submit" class="vpdl-sdm-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Update Structural Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $back_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>