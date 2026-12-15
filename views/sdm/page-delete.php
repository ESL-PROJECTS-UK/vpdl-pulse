<?php
/**
 * SDM Page 5: Dedicated Delete Confirmation Page (Cases & Tariffs)
 * File: views/sdm/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete records.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq       = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust      = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_services  = isset( $t_services ) ? $t_services : $wpdb->prefix . 'vpdl_services';
$currency    = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url    = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=sdm' );
$delete_type = isset( $delete_type ) ? sanitize_key( (string) $delete_type ) : ( isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'case' );

$inquiry_id = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;
$service_id = isset( $_GET['service_id'] ) ? absint( $_GET['service_id'] ) : 0;
$history_url = add_query_arg( 'sub', 'history', $base_url );
$tariff_url  = add_query_arg( 'sub', 'tariff', $base_url );
$form_action = admin_url( 'admin.php?page=vpdl' );
?>

<style>
	.vpdl-sdm-del-root {
		border: 2px solid #D71920 !important;
	}
	.vpdl-sdm-del-root .vpdl-sdm-del-btn {
		height: 42px;
		padding: 0 24px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		color: #ffffff !important;
		border: 1px solid #D71920 !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-sdm-del-root .vpdl-sdm-del-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<?php
// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( 'tariff' === $delete_type && $service_id > 0 ) {
	$tariff_item = $wpdb->get_row(
		$wpdb->prepare( "SELECT * FROM {$t_services} WHERE id = %d AND category = 'SDM'", $service_id )
	);

	if ( ! $tariff_item ) :
		?>
		<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
			<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested SDM tariff item was not found.', 'vpdl-management' ); ?></p>
			<a href="<?php echo esc_url( $tariff_url ); ?>" class="vpdl-sdm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back to Tariff Manager', 'vpdl-management' ); ?></span>
			</a>
		</div>
		<?php
		return;
	endif;
	?>

	<div class="vpdl-sdm-card vpdl-sdm-card-max vpdl-sdm-del-root" id="vpdlSdmDeleteTariffCard">
		<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
			<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
			</div>
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'PERMANENT TARIFF REMOVAL', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
					<?php esc_html_e( 'Confirm SDM Tariff Item Deletion', 'vpdl-management' ); ?>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php esc_html_e( 'This action is permanent and will remove the service code from the SDM rate card.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
			<div style="font-size: 13.5px; margin-bottom: 4px;">
				<strong><?php esc_html_e( 'Service Code:', 'vpdl-management' ); ?></strong>
				<span style="font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( (string) $tariff_item->code ); ?></span>
			</div>
			<div style="font-size: 13.5px; margin-bottom: 4px;">
				<strong><?php esc_html_e( 'Description:', 'vpdl-management' ); ?></strong>
				<span style="color: #0B0B0D; font-weight: 600;"><?php echo esc_html( (string) $tariff_item->description ); ?></span>
			</div>
			<div style="font-size: 13.5px;">
				<strong><?php esc_html_e( 'Standard Fee (Ex. VAT):', 'vpdl-management' ); ?></strong>
				<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) $tariff_item->fee, 2 ) ); ?></span>
			</div>
		</div>

		<form method="POST" action="<?php echo esc_url( $form_action ); ?>" id="vpdlSdmDeleteTariffForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="delete_sdm_tariff">
			<input type="hidden" name="return_view" value="sdm">
			<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $tariff_item->id ); ?>">

			<button type="submit" class="vpdl-sdm-del-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Yes, Permanently Delete Tariff', 'vpdl-management' ); ?></span>
			</button>

			<a href="<?php echo esc_url( $tariff_url ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 10px 20px; text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
			</a>
		</form>
	</div>

	<?php
	return;
}

// Default: Delete SDM Case Confirmation.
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
	<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Structural Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $history_url ); ?>" class="vpdl-sdm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$owner_name = ! empty( $single_case->customer_name ) ? (string) $single_case->customer_name : __( 'Unknown Client', 'vpdl-management' );
?>

<div class="vpdl-sdm-card vpdl-sdm-card-max vpdl-sdm-del-root" id="vpdlSdmDeleteCaseCard">
	<div style="display: flex; align-items: center; gap: 14px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE CALCULATION RECORD REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php esc_html_e( 'Confirm Structural Design Case Deletion', 'vpdl-management' ); ?>
				(<span style="font-family: monospace;">#SDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'Are you sure you want to permanently remove this record from the register? This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client Name:', 'vpdl-management' ); ?></strong>
			<span style="color: #0B0B0D; font-weight: 700;"><?php echo esc_html( $owner_name ); ?></span>
			<?php if ( ! empty( $single_case->postcode ) ) : ?>
				(<span style="font-family: monospace; color: #5482B9; font-weight: 800;"><?php echo esc_html( (string) $single_case->postcode ); ?></span>)
			<?php endif; ?>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Service Category:', 'vpdl-management' ); ?></strong>
			<span style="color: #5C4D8C; font-weight: 700;"><?php echo esc_html( (string) $single_case->service_category ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Current Status:', 'vpdl-management' ); ?></strong>
			<span style="color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $single_case->status ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( $form_action ); ?>" id="vpdlSdmDeleteCaseForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_sdm_case">
		<input type="hidden" name="return_view" value="sdm">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $single_case->id ); ?>">

		<button type="submit" class="vpdl-sdm-del-btn">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Case', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $history_url ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 10px 20px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>