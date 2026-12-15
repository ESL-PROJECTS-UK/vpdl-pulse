<?php
/**
 * Services Page 4: Dedicated Delete Confirmation Page
 * File: views/services/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_manage_settings' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage service rates.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_services       = isset( $t_services ) ? $t_services : $wpdb->prefix . 'vpdl_services';
$currency         = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url         = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=services' );
$valid_categories = isset( $valid_categories ) && is_array( $valid_categories ) ? $valid_categories : array( 'PDM', 'SDM', 'PMC', 'BSM' );
$active_cat       = isset( $active_cat ) && in_array( $active_cat, $valid_categories, true ) ? (string) $active_cat : 'PDM';

$service_id = isset( $_GET['service_id'] ) ? absint( $_GET['service_id'] ) : 0;

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$srv_row  = $service_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_services} WHERE id = %d", $service_id ) ) : null;
$list_url = add_query_arg( array( 'sub' => 'list', 'cat' => $active_cat ), $base_url );

if ( ! $srv_row ) :
	?>
	<div class="vpdl-srv-card vpdl-srv-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested service tariff item was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px; background: #D71920; border-color: #D71920; color: #ffffff;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Rates', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$raw_cat  = strtoupper( (string) ( $srv_row->category ?? '' ) );
$item_cat = in_array( $raw_cat, $valid_categories, true ) ? $raw_cat : $active_cat;
?>

<style>
	.vpdl-srv-delete-root {
		border: 2px solid #D71920 !important;
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-srv-delete-root .vpdl-srv-btn-delete {
		width: auto;
		padding: 0 24px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-srv-delete-root .vpdl-srv-btn-delete:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-srv-card vpdl-srv-form-card vpdl-srv-delete-root" id="vpdlServicesDeleteCard" style="max-width: 640px;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(215, 25, 32, 0.12); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'PERMANENT CATALOG ITEM REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: service code */
					esc_html__( 'Confirm Tariff Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $srv_row->code )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this fee item from the service catalog. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.05); border: 1px solid rgba(215, 25, 32, 0.24); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75; color: #0B0B0D;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Category & Code:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $item_cat ); ?></span>
			&bull;
			<span style="font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( (string) $srv_row->code ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Description:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) ( $srv_row->description ?? '' ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Base Fee (Ex. VAT):', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $srv_row->fee ?? 0 ), 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlServicesDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_service_tariff">
		<input type="hidden" name="return_view" value="services">
		<input type="hidden" name="return_cat" value="<?php echo esc_attr( $item_cat ); ?>">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $srv_row->id ); ?>">
		<input type="hidden" name="active_tab" value="<?php echo esc_attr( strtolower( $item_cat ) ); ?>">

		<button type="submit" class="vpdl-srv-btn-primary vpdl-srv-btn-delete">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Item', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>