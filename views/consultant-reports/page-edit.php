<?php
/**
 * Consultant Reports Page 4: Edit Assigned Inquiry or Payout Record
 * File: views/consultant-reports/page-edit.php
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
$back_url  = add_query_arg( 'sub', 'assignments', $base_url );

if ( ! isset( $consultants ) || ! is_array( $consultants ) ) {
	$consultants = get_users(
		array(
			'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
			'orderby'  => 'display_name',
		)
	);
	$consultants = is_array( $consultants ) ? $consultants : array();
}
?>

<style>
	.vpdl-cr-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-cr-edit-root .vpdl-cr-save-btn {
		width: auto;
		padding: 0 22px;
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-cr-edit-root .vpdl-cr-save-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<?php
// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'payout' === $rec_type ) {
	$payout_back_url = add_query_arg( 'sub', 'payouts', $base_url );
	$row             = $record_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_accounts} WHERE id = %d", $record_id ) ) : null;
	if ( ! $row ) {
		echo '<div class="vpdl-cr-card vpdl-cr-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">';
		echo '<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;">' . esc_html__( 'Payout entry not found.', 'vpdl-management' ) . '</p>';
		echo '<a href="' . esc_url( $payout_back_url ) . '" class="vpdl-cr-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">' . esc_html__( 'Back to Payouts', 'vpdl-management' ) . '</a>';
		echo '</div>';
		return;
	}

	$raw_date   = (string) ( $row->entry_date ?? '' );
	$entry_date = '' !== $raw_date ? substr( $raw_date, 0, 10 ) : '';
	?>
	<div class="vpdl-cr-card vpdl-cr-form-card vpdl-cr-edit-root" id="vpdlCrEditPayoutCard" style="max-width: 680px; margin: 0 auto;">
		<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
					<?php esc_html_e( 'CONSULTANT SETTLEMENT MODIFICATION', 'vpdl-management' ); ?>
				</div>
				<h3 class="vpdl-cr-form-title" style="margin: 0;">
					<?php
					printf(
						/* translators: %d: transaction ID */
						esc_html__( 'Edit Consultant Payout (%s)', 'vpdl-management' ),
						'<span style="color: #D71920; font-family: monospace;">#TX-' . absint( $row->id ) . '</span>'
					);
					?>
				</h3>
				<?php if ( ! empty( $row->title ) ) : ?>
					<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);"><?php echo esc_html( (string) $row->title ); ?></p>
				<?php endif; ?>
			</div>
			<a href="<?php echo esc_url( $payout_back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 8px 14px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span>
			</a>
		</div>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCrEditPayoutForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="update_consultant_payout">
			<input type="hidden" name="return_view" value="consultant-reports">
			<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $row->id ); ?>">

			<div class="vpdl-cr-grid-2 vpdl-cr-form-group">
				<div>
					<label for="vpdl_cr_edit_amount">
						<?php
						printf(
							/* translators: %s: currency symbol */
							esc_html__( 'Payout Amount (%s)', 'vpdl-management' ),
							esc_html( $currency )
						);
						?>
						<span style="color: #D71920;">*</span>
					</label>
					<input type="number" step="0.01" min="0.01" name="amount" id="vpdl_cr_edit_amount" value="<?php echo esc_attr( (string) $row->amount ); ?>" required class="vpdl-cr-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
				</div>
				<div>
					<label for="vpdl_cr_edit_date"><?php esc_html_e( 'Paid Date', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
					<input type="date" name="entry_date" id="vpdl_cr_edit_date" value="<?php echo esc_attr( $entry_date ); ?>" required class="vpdl-cr-input">
				</div>
			</div>

			<div class="vpdl-cr-form-group">
				<label for="vpdl_cr_edit_ref"><?php esc_html_e( 'Payment Reference', 'vpdl-management' ); ?></label>
				<input type="text" name="reference_id" id="vpdl_cr_edit_ref" value="<?php echo esc_attr( (string) $row->reference_id ); ?>" class="vpdl-cr-input" style="font-family: monospace;">
			</div>

			<div style="display: flex; gap: 10px; justify-content: flex-end;">
				<a href="<?php echo esc_url( $payout_back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
				<button type="submit" class="vpdl-cr-btn-primary vpdl-cr-save-btn">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
					<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
				</button>
			</div>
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
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Assigned inquiry record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Assignments', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$assigned_uid    = (int) ( $inq_row->assigned_consultant ?? 0 );
$known_user_ids  = array_map( static function ( $u ) { return (int) $u->ID; }, $consultants );
$extra_user_name = '';
if ( $assigned_uid > 0 && ! in_array( $assigned_uid, $known_user_ids, true ) ) {
	$extra_user      = get_userdata( $assigned_uid );
	$extra_user_name = $extra_user ? (string) $extra_user->display_name : sprintf( __( 'User #%d', 'vpdl-management' ), $assigned_uid );
}
?>

<div class="vpdl-cr-card vpdl-cr-form-card vpdl-cr-edit-root" id="vpdlCrEditInquiryCard" style="max-width: 680px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'CONSULTANT FEE & ALLOCATION UPDATE', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-cr-form-title" style="margin: 0;">
				<?php
				printf(
					/* translators: %d: inquiry ID */
					esc_html__( 'Edit Assigned Inquiry (%s)', 'vpdl-management' ),
					'<span style="color: #D71920; font-family: monospace;">#INQ-' . absint( $inq_row->id ) . '</span>'
				);
				?>
			</h3>
			<?php if ( ! empty( $inq_row->customer_name ) ) : ?>
				<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
					<?php esc_html_e( 'Client:', 'vpdl-management' ); ?> <strong style="color: #5482B9;"><?php echo esc_html( (string) $inq_row->customer_name ); ?></strong>
				</p>
			<?php endif; ?>
		</div>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCrEditInquiryForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_assigned_inquiry">
		<input type="hidden" name="return_view" value="consultant-reports">
		<input type="hidden" name="record_id" value="<?php echo esc_attr( (string) $inq_row->id ); ?>">

		<div class="vpdl-cr-grid-2 vpdl-cr-form-group">
			<div>
				<label for="vpdl_cr_edit_consultant"><?php esc_html_e( 'Assigned Consultant', 'vpdl-management' ); ?></label>
				<select name="assigned_consultant" id="vpdl_cr_edit_consultant" class="vpdl-cr-select">
					<option value="0"><?php esc_html_e( '-- Unassigned --', 'vpdl-management' ); ?></option>
					<?php if ( '' !== $extra_user_name ) : ?>
						<option value="<?php echo esc_attr( (string) $assigned_uid ); ?>" selected><?php echo esc_html( $extra_user_name ); ?></option>
					<?php endif; ?>
					<?php foreach ( $consultants as $u ) : ?>
						<option value="<?php echo esc_attr( (string) $u->ID ); ?>" <?php selected( $assigned_uid, (int) $u->ID ); ?>>
							<?php echo esc_html( (string) $u->display_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_cr_edit_fee">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Consultant Fee Share (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
				</label>
				<input type="number" step="0.01" min="0" name="consultant_fee" id="vpdl_cr_edit_fee" value="<?php echo esc_attr( (string) $inq_row->consultant_fee ); ?>" class="vpdl-cr-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
			</div>
		</div>

		<div class="vpdl-cr-form-group">
			<label for="vpdl_cr_edit_status"><?php esc_html_e( 'Case Status', 'vpdl-management' ); ?></label>
			<input type="text" name="status" id="vpdl_cr_edit_status" value="<?php echo esc_attr( (string) $inq_row->status ); ?>" class="vpdl-cr-input">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-cr-btn-view" style="text-decoration: none; padding: 9px 18px;"><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></a>
			<button type="submit" class="vpdl-cr-btn-primary vpdl-cr-save-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>