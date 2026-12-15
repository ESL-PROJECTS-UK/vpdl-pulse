<?php
/**
 * Consultant Reports Page 5: Dedicated Delete Confirmation Page
 * File: views/consultant-reports/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_accounts = isset( $t_accounts ) ? $t_accounts : $wpdb->prefix . 'vpdl_accounts';
$t_inq      = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=consultant-reports' );

$rec_type  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'inquiry';
$record_id = isset( $_GET['record_id'] ) ? absint( $_GET['record_id'] ) : 0;
$back_url  = ( 'payout' === $rec_type ) ? add_query_arg( 'sub', 'payouts', $base_url ) : add_query_arg( 'sub', 'assignments', $base_url );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'payout' === $rec_type ) {
	$row = $record_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $record_id ) ) : null;
	if ( ! $row ) {
		echo '<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
		echo '<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;">' . esc_html__( 'Payout record not found.', 'vpdl-management' ) . '</p>';
		echo '<a href="' . esc_url( $back_url ) . '" class="vpdl-cr-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">' . esc_html__( 'Back to Payouts', 'vpdl-management' ) . '</a>';
		echo '</div>';
		return;
	}
	?>
	<div class="vpdl-cr-card vpdl-cr-form-card" id="vpdlCrDeletePayoutCard" style="max-width: 640px; margin: 0 auto; border: 2px solid #D71920;">
		<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
			<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
			</div>
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'IRREVERSIBLE PAYOUT REMOVAL', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
					<?php
					printf(
						/* translators: %d: transaction ID */
						esc_html__( 'Confirm Payout Deletion (#TX-%d)', 'vpdl-management' ),
						absint( $row->id )
					);
					?>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php esc_html_e( 'This action is permanent and will remove this settlement from the ledger. This cannot be undone.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
			<div style="font-size: 13.5px;">
				<strong><?php esc_html_e( 'Payout Description:', 'vpdl-management' ); ?></strong>
				<span><?php echo esc_html( (string) $row->title ); ?></span>
			</div>
			<?php if ( ! empty( $row->entry_date ) ) : ?>
				<div style="font-size: 13.5px;">
					<strong><?php esc_html_e( 'Entry Date:', 'vpdl-management' ); ?></strong>
					<span style="font-family: monospace; color: #5C4D8C; font-weight: 700;"><?php echo esc_html( substr( (string) $row->entry_date, 0, 10 ) ); ?></span>
				</div>
			<?php endif; ?>
			<div style="font-size: 13.5px;">
				<strong><?php esc_html_e( 'Settlement Amount:', 'vpdl-management' ); ?></strong>
				<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $row->amount, 2 ) ); ?></span>
			</div>
		</div>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCrDeletePayoutForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="delete_consultant_payout">
			<input type="hidden" name="return_view" value="consultant-reports">
			<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $row->id ); ?>">

			<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 24px; background: #D71920; border-color: #D71920; color: #ffffff; cursor: pointer;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Yes, Permanently Delete Payout', 'vpdl-management' ); ?></span>
			</button>

			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 10px 20px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
			</a>
		</form>
	</div>
	<?php
	return;
}

$inq_row = $record_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name
		 FROM {$t_inq} i
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
		 WHERE i.id = %d",
		$record_id
	)
) : null;
// phpcs:enable

if ( ! $inq_row ) :
	?>
	<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Inquiry record not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Assignments', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;
?>

<div class="vpdl-cr-card vpdl-cr-form-card" id="vpdlCrDeleteInquiryCard" style="max-width: 640px; margin: 0 auto; border: 2px solid #D71920;">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE CASE REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %d: inquiry ID */
					esc_html__( 'Confirm Inquiry Deletion (#INQ-%d)', 'vpdl-management' ),
					absint( $inq_row->id )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this assigned case from the system. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( ! empty( $inq_row->customer_name ) ? (string) $inq_row->customer_name : __( 'Unknown Client', 'vpdl-management' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Service Category & Status:', 'vpdl-management' ); ?></strong>
			<span style="font-weight: 700; color: #5C4D8C;"><?php echo esc_html( (string) $inq_row->service_category ); ?></span> &bull; <span><?php echo esc_html( (string) $inq_row->status ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Consultant Fee:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $inq_row->consultant_fee, 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCrDeleteInquiryForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_assigned_inquiry">
		<input type="hidden" name="return_view" value="consultant-reports">
		<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $inq_row->id ); ?>">

		<button type="submit" class="vpdl-cr-btn-primary" style="width: auto; padding: 0 24px; background: #D71920; border-color: #D71920; color: #ffffff; cursor: pointer;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Inquiry', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>