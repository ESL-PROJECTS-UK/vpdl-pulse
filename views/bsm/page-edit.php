<?php
/**
 * BSM Page 4: BSM Case Update Form
 * File: views/bsm/page-edit.php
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
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=bsm' );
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
	<div class="vpdl-bsm-card vpdl-bsm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Building Survey or Party Wall case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-bsm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) ( $single_case->notes ?? '' );

preg_match( '/\[Adjoining Owner:\s*(.*?)\]/', $case_notes, $adj_matches );
$edit_adjoining = $adj_matches[1] ?? '';

preg_match( '/\[Adjoining Property:\s*(.*?)\]/', $case_notes, $addr_matches );
$edit_adj_addr = $addr_matches[1] ?? '';

preg_match( '/\[SoC Reference:\s*(.*?)\]/', $case_notes, $soc_matches );
$edit_soc = $soc_matches[1] ?? '';

$curr_status = (string) ( $single_case->status ?? 'Notices Prepared' );
$status_list = array(
	'Notices Prepared'              => __( 'Notices Prepared / Ready to Serve', 'vpdl-management' ),
	'Served - 14 Day Clock'         => __( 'Served - 14 Day Response Clock', 'vpdl-management' ),
	'Consent Granted'               => __( 'Written Consent Granted', 'vpdl-management' ),
	'Surveyor Appointed'            => __( 'Dissent - Surveyor(s) Appointed', 'vpdl-management' ),
	'Schedule of Condition Complete' => __( 'Schedule of Condition Completed', 'vpdl-management' ),
	'Award Served'                  => __( 'Party Wall Award Served', 'vpdl-management' ),
	'Won'                           => __( 'Won / Completed', 'vpdl-management' ),
);
if ( '' !== $curr_status && ! isset( $status_list[ $curr_status ] ) ) {
	$status_list[ $curr_status ] = $curr_status;
}

$raw_followup  = (string) ( $single_case->next_followup_date ?? '' );
$followup_date = '' !== $raw_followup ? substr( $raw_followup, 0, 10 ) : '';
?>

<style>
	.vpdl-bsm-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-bsm-edit-root .vpdl-bsm-save-btn {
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
	.vpdl-bsm-edit-root .vpdl-bsm-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-bsm-card vpdl-bsm-card-max vpdl-bsm-edit-root" id="vpdlBsmEditCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'PARTY WALL & SURVEY CASE UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
				<span>
					<?php esc_html_e( 'Edit Building Survey / Party Wall Case', 'vpdl-management' ); ?>
					(<span style="color: #D71920; font-family: monospace;">#BSM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>)
				</span>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 4px;">
				<?php esc_html_e( 'Building Owner:', 'vpdl-management' ); ?>
				<strong style="color: #5482B9;"><?php echo esc_html( ! empty( $single_case->customer_name ) ? (string) $single_case->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?></strong>
			</div>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlBsmEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_bsm_case">
		<input type="hidden" name="return_view" value="bsm">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<div class="vpdl-bsm-grid-2 vpdl-bsm-form-group">
			<div>
				<label for="vpdl_bsm_edit_status"><?php esc_html_e( 'Survey / Party Wall Status', 'vpdl-management' ); ?></label>
				<select name="status" id="vpdl_bsm_edit_status" class="vpdl-bsm-select">
					<?php foreach ( $status_list as $st_key => $st_label ) : ?>
						<option value="<?php echo esc_attr( $st_key ); ?>" <?php selected( $curr_status, $st_key ); ?>><?php echo esc_html( $st_label ); ?></option>
					<?php endforeach; ?>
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
				<input type="date" name="next_followup_date" id="vpdl_bsm_edit_followup" value="<?php echo esc_attr( $followup_date ); ?>" class="vpdl-bsm-input">
			</div>
		</div>

		<div class="vpdl-bsm-form-group">
			<label for="vpdl_bsm_edit_notes"><?php esc_html_e( 'Survey Notes & Party Wall Records', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="vpdl_bsm_edit_notes" rows="4" class="vpdl-bsm-textarea"><?php echo esc_textarea( $case_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 12px; align-items: center; margin-top: 20px; flex-wrap: wrap;">
			<button type="submit" class="vpdl-bsm-save-btn">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update BSM Case', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $back_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>