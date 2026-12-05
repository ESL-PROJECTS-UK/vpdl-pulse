<?php
/**
 * Consultant Reports Page 5: Dedicated Delete Confirmation Page
 * File: views/consultant-reports/page-delete.php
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
$back_url  = ( 'payout' === $rec_type ) ? add_query_arg( 'sub', 'payouts', $base_url ) : add_query_arg( 'sub', 'assignments', $base_url );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'payout' === $rec_type ) {
	$row = $record_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $record_id ) ) : null;
	if ( ! $row ) {
		echo '<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align:center;"><p>' . esc_html__( 'Payout record not found.', 'vpdl-management' ) . '</p></div>';
		return;
	}
	?>
	<div class="vpdl-cr-card vpdl-cr-form-card" style="max-width: 620px; border: 2px solid #ef4444;">
		<h3 style="margin: 0 0 12px 0; color: #ef4444; font-weight: 800;"><?php printf( esc_html__( 'Confirm Payout Deletion (#TX-%d)', 'vpdl-management' ), absint( $row->id ) ); ?></h3>
		<p style="font-size: 13px; margin-bottom: 18px;"><?php echo esc_html( (string) $row->title ); ?> • <strong><?php echo esc_html( $currency . number_format( (float) $row->amount, 2 ) ); ?></strong></p>
		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" style="display: flex; gap: 10px;">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="delete_consultant_payout">
			<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $row->id ); ?>">
			<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 22px; background: #ef4444;"><?php esc_html_e( 'Yes, Delete Payout', 'vpdl-management' ); ?></button>
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 10px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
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
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Inquiry record not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;"><?php esc_html_e( 'Back', 'vpdl-management' ); ?></a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-cr-card vpdl-cr-form-card" style="max-width: 620px; border: 2px solid #ef4444;">
	<h3 style="margin: 0 0 12px 0; color: #ef4444; font-weight: 800;"><?php printf( esc_html__( 'Confirm Inquiry Deletion (#INQ-%d)', 'vpdl-management' ), absint( $inq_row->id ) ); ?></h3>
	<p style="font-size: 13px; margin-bottom: 18px;"><?php echo esc_html( (string) $inq_row->service_category ); ?> • <?php echo esc_html( (string) $inq_row->status ); ?></p>
	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" style="display: flex; gap: 10px;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_assigned_inquiry">
		<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $inq_row->id ); ?>">
		<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 22px; background: #ef4444;"><?php esc_html_e( 'Yes, Delete Inquiry', 'vpdl-management' ); ?></button>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 10px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
	</form>
</div>