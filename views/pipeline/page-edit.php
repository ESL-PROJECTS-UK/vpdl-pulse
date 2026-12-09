<?php
/**
 * Pipeline Page 3: Edit Lifecycle Stage, Status & Case Notes
 * File: views/pipeline/page-edit.php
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

$customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
$inquiry_id  = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inq_row = null;
if ( $inquiry_id > 0 ) {
	$inq_row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_inq} WHERE id = %d", $inquiry_id ) );
} elseif ( $customer_id > 0 ) {
	$inq_row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_inq} WHERE customer_id = %d ORDER BY id DESC LIMIT 1", $customer_id ) );
}

$cust_row = $customer_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT id, name, phone, postcode FROM {$t_cust} WHERE id = %d", $customer_id ) ) : null;
// phpcs:enable

if ( ! $cust_row && ! $inq_row ) :
	?>
	<div class="vpdl-pipe-panel" style="padding: 36px; text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Pipeline record not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; display: inline-flex;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Register', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$resolved_cust_id = $cust_row ? (int) $cust_row->id : (int) $inq_row->customer_id;
$resolved_inq_id  = $inq_row ? (int) $inq_row->id : 0;
$curr_cat         = $inq_row ? (string) $inq_row->service_category : 'PDM';
$curr_status      = $inq_row ? (string) $inq_row->status : 'New';
$curr_followup    = $inq_row && ! empty( $inq_row->next_followup_date ) ? (string) $inq_row->next_followup_date : current_time( 'Y-m-d' );
$curr_notes       = $inq_row ? (string) $inq_row->notes : '';
?>

<div class="vpdl-pipe-panel" style="padding: 26px; max-width: 780px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Edit Pipeline Stage & Case Details', 'vpdl-management' ); ?>
				<?php if ( $cust_row ) : ?>
					— <span style="color: var(--vpdl-accent);"><?php echo esc_html( (string) $cust_row->name ); ?></span>
				<?php endif; ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Update lifecycle progression, discipline, milestone date, and notes.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Register', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_pipeline_inquiry">
		<input type="hidden" name="customer_id" value="<?php echo esc_attr( (string) $resolved_cust_id ); ?>">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $resolved_inq_id ); ?>">

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 16px;">
			<div>
				<label for="pipe_edit_category" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Discipline / Service Head', 'vpdl-management' ); ?> *</label>
				<input type="text" name="service_category" id="pipe_edit_category" value="<?php echo esc_attr( $curr_cat ); ?>" required style="width: 100%; padding: 9px 12px;">
			</div>

			<div>
				<label for="pipe_edit_status" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Lifecycle Status', 'vpdl-management' ); ?></label>
				<select name="status" id="pipe_edit_status" style="width: 100%; padding: 9px 12px;">
					<?php
					$statuses = array( 'New', 'In Progress', 'Validation Pending', 'Approved', 'Won' );
					foreach ( $statuses as $st_opt ) {
						echo '<option value="' . esc_attr( $st_opt ) . '" ' . selected( $curr_status, $st_opt, false ) . '>' . esc_html( $st_opt ) . '</option>';
					}
					if ( ! in_array( $curr_status, $statuses, true ) ) {
						echo '<option value="' . esc_attr( $curr_status ) . '" selected>' . esc_html( $curr_status ) . '</option>';
					}
					?>
				</select>
			</div>

			<div>
				<label for="pipe_edit_followup" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Milestone / Follow-up Date', 'vpdl-management' ); ?></label>
				<input type="date" name="next_followup_date" id="pipe_edit_followup" value="<?php echo esc_attr( $curr_followup ); ?>" style="width: 100%; padding: 9px 12px;">
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<label for="pipe_edit_notes" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Case Notes & Progression Log', 'vpdl-management' ); ?></label>
			<textarea name="notes" id="pipe_edit_notes" rows="5" style="width: 100%; padding: 10px 12px;"><?php echo esc_textarea( $curr_notes ); ?></textarea>
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-btn-action" style="background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent); padding: 9px 22px; font-weight: 700;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Update Pipeline Record', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>