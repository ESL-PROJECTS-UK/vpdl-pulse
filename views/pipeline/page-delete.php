<?php
/**
 * Pipeline Page 5: Dedicated Delete Confirmation Page
 * File: views/pipeline/page-delete.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_admin = current_user_can( 'manage_options' );
if ( ! $is_admin ) {
	wp_die( esc_html__( 'Forbidden: Administrator privileges required to delete records.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pipeline' );

// Handle permanent deletion submission directly if not already handled by central router.
if ( isset( $_POST['vpdl_action'] ) && 'delete_pipeline_inquiry' === sanitize_key( wp_unslash( $_POST['vpdl_action'] ) ) ) {
	check_admin_referer( 'vpdl_secure_action', 'vpdl_action_nonce' );

	$del_inq_id = absint( $_POST['inquiry_id'] ?? 0 );
	if ( $del_inq_id > 0 ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->delete( $t_inq, array( 'id' => $del_inq_id ), array( '%d' ) );
	}

	wp_safe_redirect( add_query_arg( array( 'sub' => 'register', 'msg' => 'pipeline_deleted' ), $base_url ) );
	exit;
}

$inquiry_id = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inq_item = $inquiry_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name, c.postcode
		 FROM {$t_inq} i
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
		 WHERE i.id = %d",
		$inquiry_id
	)
) : null;
// phpcs:enable

if ( ! $inq_item ) :
	?>
	<div class="vpdl-pipe-panel" style="padding: 36px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Pipeline inquiry record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; display: inline-flex;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Register', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$delete_action_url = add_query_arg(
	array(
		'sub'        => 'delete',
		'inquiry_id' => absint( $inq_item->id ),
	),
	$base_url
);
?>

<div class="vpdl-pipe-panel" id="vpdlPipelineDeleteCard" style="padding: 26px; max-width: 640px; margin: 0 auto; border: 2px solid #D71920;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(215, 25, 32, 0.10); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'IRREVERSIBLE RECORD REMOVAL', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php esc_html_e( 'Confirm Pipeline Inquiry Deletion', 'vpdl-management' ); ?> (#INQ-<?php echo esc_html( (string) $inq_item->id ); ?>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action is permanent and will remove the inquiry entry from the pipeline.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.04); border: 1px solid rgba(215, 25, 32, 0.22); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Client:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) ( $inq_item->customer_name ?: __( 'Unknown Client', 'vpdl-management' ) ) ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Discipline:', 'vpdl-management' ); ?></strong>
			<span style="color: #5C4D8C; font-weight: 700;"><?php echo esc_html( (string) $inq_item->service_category ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Status:', 'vpdl-management' ); ?></strong>
			<span style="color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $inq_item->status ); ?></span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( $delete_action_url ); ?>" id="vpdlPipelineDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_pipeline_inquiry">
		<input type="hidden" name="inquiry_id" value="<?php echo esc_attr( (string) $inq_item->id ); ?>">

		<button type="submit" class="vpdl-btn-action" style="background: #D71920; color: #ffffff; border-color: #D71920; padding: 10px 22px; font-weight: 700; cursor: pointer;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; padding: 10px 20px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>