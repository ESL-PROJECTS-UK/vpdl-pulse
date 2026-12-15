<?php
/**
 * Services Page 3: Edit Service Tariff Item Form
 * File: views/services/page-edit.php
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
$curr_cat = in_array( $raw_cat, $valid_categories, true ) ? $raw_cat : $active_cat;
?>

<style>
	.vpdl-srv-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-srv-edit-root .vpdl-srv-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-srv-edit-root .vpdl-srv-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-srv-card vpdl-srv-form-card vpdl-srv-edit-root" id="vpdlServicesEditCard">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'CATALOG TARIFF MODIFICATION', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-srv-form-title" style="margin-bottom: 4px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 18 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Edit Service Tariff', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #5C4D8C;"><?php echo esc_html( (string) $srv_row->code ); ?></span>)
				</span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Update department category, description, or standardized base fee (Ex. VAT).', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Rates', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlServicesEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_service_tariff">
		<input type="hidden" name="return_view" value="services">
		<input type="hidden" name="return_cat" value="<?php echo esc_attr( $curr_cat ); ?>">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $srv_row->id ); ?>">

		<div class="vpdl-srv-grid-2 vpdl-srv-form-group">
			<div>
				<label for="vpdl_srv_edit_cat"><?php esc_html_e( 'Department / Category', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="category" id="vpdl_srv_edit_cat" required class="vpdl-srv-select" style="font-weight: 700; color: #0B0B0D;">
					<?php foreach ( $valid_categories as $cat_opt ) : ?>
						<option value="<?php echo esc_attr( $cat_opt ); ?>" <?php selected( $curr_cat, $cat_opt ); ?>><?php echo esc_html( $cat_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_srv_edit_fee">
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Base Fee Ex. VAT (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
					<span style="color: #D71920;">*</span>
				</label>
				<input type="number" step="0.01" min="0" name="fee" id="vpdl_srv_edit_fee" value="<?php echo esc_attr( (string) ( $srv_row->fee ?? 0 ) ); ?>" required class="vpdl-srv-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
			</div>
		</div>

		<div class="vpdl-srv-form-group">
			<label for="vpdl_srv_edit_desc"><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
			<input type="text" name="description" id="vpdl_srv_edit_desc" value="<?php echo esc_attr( (string) ( $srv_row->description ?? '' ) ); ?>" required class="vpdl-srv-input" style="color: #0B0B0D;">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-srv-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>