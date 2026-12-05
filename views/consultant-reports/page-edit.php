<?php
/**
 * Consultant Reports Page 4: Edit Assigned Inquiry or Payout Record
 * File: views/consultant-reports/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required.', 'vpdl-management' ), 403 );
}

$rec_type  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'inquiry';
$record_id = isset( $_GET['record_id'] ) ? absint( $_GET['record_id'] ) : 0;
$back_url  = add_query_arg( 'sub', 'assignments', $base_url );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'payout' === $rec_type ) {
	$row = $record_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $record_id ) ) : null;
	if ( ! $row ) {
		echo '<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align:center;"><p>' . esc_html__( 'Payout entry not found.', 'vpdl-management' ) . '</p></div>';
		return;
	}
	?>
	<div class="vpdl-cr-card vpdl-cr-form-card" style="max-width: 680px;">
		<h3 class="vpdl-cr-form-title"><?php printf( esc_html__( 'Edit Consultant Payout (#TX-%d)', 'vpdl-management' ), absint( $row->id ) ); ?></h3>
		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="update_consultant_payout">
			<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $row->id ); ?>">

			<div class="vpdl-cr-grid-2 vpdl-cr-form-group">
				<div>
					<label><?php printf( esc_html__( 'Payout Amount (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
					<input type="number" step="0.01" min="0.01" name="amount" value="<?php echo esc_attr( (string) $row->amount ); ?>" required class="vpdl-cr-input" style="font-family: monospace; font-weight: 800;">
				</div>
				<div>
					<label><?php esc_html_e( 'Paid Date *', 'vpdl-management' ); ?></label>
					<input type="date" name="entry_date" value="<?php echo esc_attr( (string) $row->entry_date ); ?>" required class="vpdl-cr-input">
				</div>
			</div>

			<div class="vpdl-cr-form-group">
				<label><?php esc_html_e( 'Payment Reference', 'vpdl-management' ); ?></label>
				<input type="text" name="reference_id" value="<?php echo esc_attr( (string) $row->reference_id ); ?>" class="vpdl-cr-input" style="font-family: monospace;">
			</div>

			<div style="display: flex; gap: 10px; justify-content: flex-end;">
				<a href="<?php echo esc_url( add_query_arg( 'sub', 'payouts', $base_url ) ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
				<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 22px;"><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></button>
			</div>
		</form>
	</div>
	<?php
	return;
}

$inq_row = $record_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_inq} WHERE id = %d", $record_id ) ) : null;
// phpcs:enable

if ( ! $inq_row ) :
	?>
	<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Assigned inquiry record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;"><?php esc_html_e( 'Back to Assignments', 'vpdl-management' ); ?></a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-cr-card vpdl-cr-form-card" style="max-width: 680px;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px;">
		<h3 class="vpdl-cr-form-title" style="margin: 0;"><?php printf( esc_html__( 'Edit Assigned Inquiry (#INQ-%d)', 'vpdl-management' ), absint( $inq_row->id ) ); ?></h3>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 8px 14px;"><?php esc_html_e( 'Back', 'vpdl-management' ); ?></a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_assigned_inquiry">
		<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $inq_row->id ); ?>">

		<div class="vpdl-cr-grid-2 vpdl-cr-form-group">
			<div>
				<label><?php esc_html_e( 'Assigned Consultant', 'vpdl-management' ); ?></label>
				<select name="assigned_consultant" class="vpdl-cr-select">
					<option value="0"><?php esc_html_e( '-- Unassigned --', 'vpdl-management' ); ?></option>
					<?php foreach ( $consultants as $u ) : ?>
						<option value="<?php echo esc_attr( (string) $u->ID ); ?>" <?php selected( (int) $inq_row->assigned_consultant, (int) $u->ID ); ?>>
							<?php echo esc_html( (string) $u->display_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label><?php printf( esc_html__( 'Consultant Fee Share (%s)', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0" name="consultant_fee" value="<?php echo esc_attr( (string) $inq_row->consultant_fee ); ?>" class="vpdl-cr-input" style="font-family: monospace; font-weight: 800;">
			</div>
		</div>

		<div class="vpdl-cr-form-group">
			<label><?php esc_html_e( 'Case Status', 'vpdl-management' ); ?></label>
			<input type="text" name="status" value="<?php echo esc_attr( (string) $inq_row->status ); ?>" class="vpdl-cr-input">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
			<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 22px;"><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></button>
		</div>
	</form>
</div>