<?php
/**
 * Schemes Page 5: Dedicated Delete Confirmation Page
 * File: views/schemes/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete quotations.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_quotes = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=schemes' );
$reg_url  = add_query_arg( 'sub', 'registry', $base_url );

$quote_id = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quote_row = $quote_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT q.*, c.name AS customer_name
		 FROM {$t_quotes} q
		 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
		 WHERE q.id = %d",
		$quote_id
	)
) : null;
// phpcs:enable

if ( ! $quote_row ) :
	?>
	<div class="vpdl-schemes-card vpdl-schemes-table-wrap" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested quotation record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; display: inline-flex; padding: 8px 16px; background: #D71920; border-color: #D71920; color: #ffffff;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Registry', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$client_label = ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
?>

<style>
	.vpdl-schemes-delete-root {
		border: 2px solid #D71920 !important;
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-schemes-delete-root .vpdl-schemes-btn-delete {
		width: auto;
		padding: 0 24px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-schemes-delete-root .vpdl-schemes-btn-delete:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-schemes-card vpdl-schemes-form-card vpdl-schemes-delete-root" id="vpdlSchemesDeleteCard" style="max-width: 640px;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(215, 25, 32, 0.12); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'PERMANENT PROPOSAL REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php
				printf(
					/* translators: %s: quotation reference number */
					esc_html__( 'Confirm Quotation Deletion (%s)', 'vpdl-management' ),
					esc_html( (string) $quote_row->quote_number )
				);
				?>
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove this quotation from the registry. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.05); border: 1px solid rgba(215, 25, 32, 0.24); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75; color: #0B0B0D;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $client_label ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Area (sq.m):', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 700;"><?php echo esc_html( number_format( (float) ( $quote_row->total_sqm ?? 0 ), 2 ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Gross Total:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $quote_row->grand_total ?? 0 ), 2 ) ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSchemesDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_quotation">
		<input type="hidden" name="return_view" value="schemes">
		<input type="hidden" name="quote_id" value="<?php echo esc_attr( (string) $quote_row->id ); ?>">

		<button type="submit" class="vpdl-schemes-btn-primary vpdl-schemes-btn-delete">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Quotation', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $reg_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none; padding: 10px 20px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>