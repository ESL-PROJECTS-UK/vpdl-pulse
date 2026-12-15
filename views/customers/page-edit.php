<?php
/**
 * Customers Page 4: Edit Client Profile Form
 * File: views/customers/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_customers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Insufficient privileges.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=customers' );

$target_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$edit_customer = $target_id > 0 ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_cust} WHERE id = %d", $target_id ) ) : null;

if ( ! $edit_customer ) :
	?>
	<div class="vpdl-cust-card vpdl-cust-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested client profile was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-action-btn" style="background: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$staff_users = get_users(
	array(
		'role__in' => array( 'administrator', 'vpdl_manager', 'vpdl_salesman' ),
		'orderby'  => 'display_name',
		'fields'   => array( 'ID', 'display_name' ),
	)
);

$client_types = array( 'Homeowner', 'Property Developer', 'Commercial Contractor', 'Landlord / Investor' );
$curr_ctype   = (string) $edit_customer->client_type;
if ( '' !== $curr_ctype && ! in_array( $curr_ctype, $client_types, true ) ) {
	$client_types[] = $curr_ctype;
}

$lead_sources = array( 'Direct', 'Website', 'Referral', 'Planning Portal' );
$curr_lsource = (string) $edit_customer->lead_source;
if ( '' !== $curr_lsource && ! in_array( $curr_lsource, $lead_sources, true ) ) {
	$lead_sources[] = $curr_lsource;
}
?>

<style>
	.vpdl-cust-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-cust-edit-root .vpdl-cust-req {
		color: #D71920 !important;
	}
	.vpdl-cust-edit-root .vpdl-cust-btn-primary {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-cust-edit-root .vpdl-cust-btn-primary:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-cust-card vpdl-cust-form-card vpdl-cust-edit-root" id="vpdlCustomerEditCard">
	<div class="vpdl-cust-form-header">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'CLIENT REGISTRY MODIFICATION', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-cust-form-title">
				<?php echo vpdl_get_svg( 'edit', '', 18 ); ?>
				<span><?php esc_html_e( 'Edit Client Profile', 'vpdl-management' ); ?> (<span style="color: #D71920;">#VPDL-CUST-<?php echo esc_html( (string) $edit_customer->id ); ?></span>)</span>
			</h3>
			<p class="vpdl-cust-form-subtitle">
				<?php esc_html_e( 'Update client contact details, site postcode, council authority, and account assignment.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel Edit', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlCustomerEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="save_customer">
		<input type="hidden" name="customer_id" value="<?php echo esc_attr( (string) $edit_customer->id ); ?>">

		<div class="vpdl-cust-grid-3 vpdl-cust-form-group">
			<div>
				<label for="vpdl_edit_cust_name"><?php esc_html_e( 'Full Name / Company', 'vpdl-management' ); ?> <span class="vpdl-cust-req">*</span></label>
				<input type="text" id="vpdl_edit_cust_name" name="name" value="<?php echo esc_attr( (string) $edit_customer->name ); ?>" required class="vpdl-cust-input">
			</div>
			<div>
				<label for="vpdl_edit_cust_phone"><?php esc_html_e( 'Phone / Mobile', 'vpdl-management' ); ?> <span class="vpdl-cust-req">*</span></label>
				<input type="text" id="vpdl_edit_cust_phone" name="phone" value="<?php echo esc_attr( (string) $edit_customer->phone ); ?>" required class="vpdl-cust-input">
			</div>
			<div>
				<label for="vpdl_edit_cust_email"><?php esc_html_e( 'Email Address', 'vpdl-management' ); ?></label>
				<input type="email" id="vpdl_edit_cust_email" name="email" value="<?php echo esc_attr( (string) $edit_customer->email ); ?>" class="vpdl-cust-input">
			</div>
		</div>

		<div class="vpdl-cust-grid-4 vpdl-cust-form-group">
			<div>
				<label for="vpdl_edit_cust_postcode"><?php esc_html_e( 'Site Postcode', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_edit_cust_postcode" name="postcode" value="<?php echo esc_attr( (string) $edit_customer->postcode ); ?>" class="vpdl-cust-input">
			</div>
			<div>
				<label for="vpdl_edit_cust_council"><?php esc_html_e( 'Local Council (LPA)', 'vpdl-management' ); ?></label>
				<input type="text" id="vpdl_edit_cust_council" name="council_name" value="<?php echo esc_attr( (string) $edit_customer->council_name ); ?>" class="vpdl-cust-input">
			</div>
			<div>
				<label for="vpdl_edit_cust_type"><?php esc_html_e( 'Client Classification', 'vpdl-management' ); ?></label>
				<select id="vpdl_edit_cust_type" name="client_type" class="vpdl-cust-select">
					<?php foreach ( $client_types as $ctype ) : ?>
						<option value="<?php echo esc_attr( $ctype ); ?>" <?php selected( $curr_ctype, $ctype ); ?>><?php echo esc_html( $ctype ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="vpdl_edit_cust_source"><?php esc_html_e( 'Lead Source', 'vpdl-management' ); ?></label>
				<select id="vpdl_edit_cust_source" name="lead_source" class="vpdl-cust-select">
					<?php foreach ( $lead_sources as $lsrc ) : ?>
						<option value="<?php echo esc_attr( $lsrc ); ?>" <?php selected( $curr_lsource, $lsrc ); ?>><?php echo esc_html( $lsrc ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="vpdl-cust-grid-2 vpdl-cust-form-group">
			<div>
				<label for="vpdl_edit_cust_address"><?php esc_html_e( 'Property / Site Address', 'vpdl-management' ); ?></label>
				<textarea id="vpdl_edit_cust_address" name="site_address" rows="2" class="vpdl-cust-textarea"><?php echo esc_textarea( (string) $edit_customer->site_address ); ?></textarea>
			</div>
			<div>
				<label for="vpdl_edit_cust_assigned"><?php esc_html_e( 'Account Owner / Assigned Staff', 'vpdl-management' ); ?></label>
				<select id="vpdl_edit_cust_assigned" name="assigned_to" class="vpdl-cust-select">
					<?php foreach ( $staff_users as $staff ) : ?>
						<option value="<?php echo esc_attr( (string) $staff->ID ); ?>" <?php selected( (int) $edit_customer->assigned_to, (int) $staff->ID ); ?>>
							<?php echo esc_html( $staff->display_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div style="display: flex; gap: 12px; align-items: center;">
			<button type="submit" class="vpdl-cust-btn-primary">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Update Client Profile', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-btn-discard" style="text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>