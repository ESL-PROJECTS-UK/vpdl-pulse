<?php
/**
 * BSM Page 5: Dedicated Delete Confirmation Page (Cases & Tariffs)
 * File: views/bsm/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete records.', 'vpdl-management' ), 403 );
}

$inquiry_id = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;
$service_id = isset( $_GET['service_id'] ) ? absint( $_GET['service_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'tariff' === $delete_type && $service_id > 0 ) {
	$tariff_item = $wpdb->get_row(
		$wpdb->prepare( "SELECT * FROM {$t_services} WHERE id = %d AND category = 'BSM'", $service_id )
	);

	if ( ! $tariff_item ) :
		?>
		<div class="vpdl-bsm-card vpdl-bsm-card-pad" style="text-align: center;">
			<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested BSM tariff item was not found.', 'vpdl-management' ); ?></p>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Tariff Manager', 'vpdl-management' ); ?></span>
			</a>
		</div>
		<?php
		return;
	endif;
	?>

	<div class="vpdl-bsm-card vpdl-bsm-card-max" style="border: 2px solid #ef4444;">
		<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
			<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
				<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
			</div>
			<div>
				<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
					<?php esc_html_e( 'Confirm BSM Tariff Item Deletion', 'vpdl-management' ); ?>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php esc_html_e( 'This action is permanent and will remove the service code from the BSM rate card.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px;">
			<div style="font-size: 13px; margin-bottom: 6px;">
				<strong><?php esc_html_e( 'Service Code:', 'vpdl-management' ); ?></strong>
				<span style="font-family: monospace; font-weight: 800; color: var(--vpdl-accent);"><?php echo esc_html( $tariff_item->code ); ?></span>
			</div>
			<div style="font-size: 13px; margin-bottom: 6px;">
				<strong><?php esc_html_e( 'Description:', 'vpdl-management' ); ?></strong>
				<span><?php echo esc_html( $tariff_item->description ); ?></span>
			</div>
			<div style="font-size: 13px;">
				<strong><?php esc_html_e( 'Standard Fee (Ex. VAT):', 'vpdl-management' ); ?></strong>
				<span style="font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . ' ' . number_format( (float) $tariff_item->fee, 2 ) ); ?></span>
			</div>
		</div>

		<form method="POST" action="<?php echo esc_url( $base_url ); ?>" style="display: flex; gap: 12px; align-items: center;">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="delete_bsm_tariff">
			<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $tariff_item->id ); ?>">

			<button type="submit" class="button" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: #ef4444; color: #ffffff; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
				<span><?php esc_html_e( 'Yes, Permanently Delete Tariff', 'vpdl-management' ); ?></span>
			</button>

			<a href="<?php echo esc_url( add_query_arg( 'sub', 'tariff', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 10px 20px;">
				<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
				<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
			</a>
		</form>
	</div>

	<?php
	return;
endif;

// Default: Delete BSM Case Confirmation.
$single_case = $inquiry_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.postcode 
		 FROM {$t_inq} i 
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id 
		 WHERE i.id = %d",
		$inquiry_id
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
?>

<div class="vpdl-bsm-card vpdl-bsm-card-max" style="border: 2px solid #ef4444;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
				<?php esc_html_e( 'Confirm Building Survey / Party Wall Case Deletion', 'vpdl-management' ); ?> (#BSM-CASE-<?php echo esc_html( (string) $single_case->id ); ?>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'Are you sure you want to permanently remove this case from the register? This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.7;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Building Owner:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $single_case->customer_name ); ?></span>
			<?php if ( ! empty( $single_case->postcode ) ) : ?>
				(<span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( $single_case->postcode ); ?></span>)
			<?php endif; ?>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Survey / Party Wall Scope:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $single_case->service_category ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Current Status:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $single_case->status ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( $base_url ); ?>" style="display: flex; gap: 12px; align-items: center;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_bsm_case">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<button type="submit" class="button" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: #ef4444; color: #ffffff; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Case', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 10px 20px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>