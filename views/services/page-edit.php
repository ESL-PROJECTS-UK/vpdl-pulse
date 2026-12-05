<?php
/**
 * Services Page 3: Edit Service Tariff Item Form
 * File: views/services/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$service_id = isset( $_GET['service_id'] ) ? absint( $_GET['service_id'] ) : 0;

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$srv_row  = $service_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_services} WHERE id = %d", $service_id ) ) : null;
$list_url = add_query_arg( array( 'sub' => 'list', 'cat' => $active_cat ), $base_url );

if ( ! $srv_row ) :
	?>
	<div class="vpdl-srv-card vpdl-srv-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested service tariff item was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Rates', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$curr_cat = in_array( strtoupper( (string) $srv_row->category ), $valid_categories, true ) ? strtoupper( (string) $srv_row->category ) : $active_cat;
?>

<div class="vpdl-srv-card vpdl-srv-form-card">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h3 class="vpdl-srv-form-title" style="margin-bottom: 4px;">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php printf( esc_html__( 'Edit Service Tariff (%s)', 'vpdl-management' ), esc_html( (string) $srv_row->code ) ); ?></span>
			</h3>
			<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Update department category, description, or standardized base fee (Ex. VAT).', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Rates', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_service_tariff">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $srv_row->id ); ?>">

		<div class="vpdl-srv-grid-2 vpdl-srv-form-group">
			<div>
				<label for="vpdl_srv_edit_cat"><?php esc_html_e( 'Department / Category', 'vpdl-management' ); ?> *</label>
				<select name="category" id="vpdl_srv_edit_cat" required class="vpdl-srv-select">
					<?php foreach ( $valid_categories as $cat_opt ) : ?>
						<option value="<?php echo esc_attr( $cat_opt ); ?>" <?php selected( $curr_cat, $cat_opt ); ?>><?php echo esc_html( $cat_opt ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<label for="vpdl_srv_edit_fee"><?php printf( esc_html__( 'Base Fee Ex. VAT (%s) *', 'vpdl-management' ), esc_html( $currency ) ); ?></label>
				<input type="number" step="0.01" min="0" name="fee" id="vpdl_srv_edit_fee" value="<?php echo esc_attr( (string) $srv_row->fee ); ?>" required class="vpdl-srv-input" style="font-family: monospace; font-weight: 800;">
			</div>
		</div>

		<div class="vpdl-srv-form-group">
			<label for="vpdl_srv_edit_desc"><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?> *</label>
			<input type="text" name="description" id="vpdl_srv_edit_desc" value="<?php echo esc_attr( (string) $srv_row->description ); ?>" required class="vpdl-srv-input">
		</div>

		<div style="display: flex; gap: 10px; justify-content: flex-end;">
			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; padding: 9px 18px;">
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-srv-btn-primary" style="width: auto; padding: 0 24px;">
				<?php echo vpdl_get_svg( 'check', '', 15 ); ?>
				<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>