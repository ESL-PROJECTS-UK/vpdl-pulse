<?php
/**
 * SDM Page 3: Detailed SDM Case Dossier View
 * File: views/sdm/page-view.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id = isset( $_GET['inquiry_id'] ) ? absint( $_GET['inquiry_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$single_case = $target_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.site_address, c.postcode, c.email AS customer_email 
		 FROM {$t_inq} i 
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id 
		 WHERE i.id = %d",
		$target_id
	)
) : null;
// phpcs:enable

if ( ! $single_case ) :
	?>
	<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Structural Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_notes = (string) $single_case->notes;

preg_match( '/\[BC Ref:\s*(.*?)\]/', $case_notes, $bc_matches );
$extracted_bc_ref = ! empty( $bc_matches[1] ) ? $bc_matches[1] : __( 'Pending Building Control', 'vpdl-management' );

preg_match( '/\[Beam Span:\s*(.*?)\]/', $case_notes, $span_matches );
$extracted_span = ! empty( $span_matches[1] ) ? $span_matches[1] : __( 'Standard Span', 'vpdl-management' );

preg_match( '/\[Building Control:\s*(.*?)\]/', $case_notes, $route_matches );
$extracted_route = ! empty( $route_matches[1] ) ? $route_matches[1] : 'LABC';
?>

<div class="vpdl-sdm-card vpdl-sdm-card-pad">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
		<div style="display: flex; align-items: center; gap: 12px;">
			<div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); display: flex; align-items: center; justify-content: center;">
				<?php echo vpdl_get_svg( 'structural', '', 20 ); ?>
			</div>
			<div>
				<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( (string) $single_case->customer_name ); ?>
					<span style="font-family: monospace; color: var(--vpdl-accent);">#SDM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php echo esc_html( $single_case->service_category ); ?> • <?php esc_html_e( 'Route:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $extracted_route ); ?></strong>
				</div>
			</div>
		</div>
		<div style="display: flex; gap: 10px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $single_case->id ), $base_url ) ); ?>" class="vpdl-sdm-action-btn vpdl-btn-edit" style="padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Case', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=schemes&customer_id=' . absint( $single_case->customer_id ) ) ); ?>" class="vpdl-sdm-action-btn" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border-color: rgba(16, 185, 129, 0.2); padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'Create Proposal', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-sdm-metrics-grid">
		<div class="vpdl-sdm-card vpdl-sdm-metric-box">
			<div class="vpdl-sdm-metric-lbl"><?php esc_html_e( 'Client Contact', 'vpdl-management' ); ?></div>
			<div class="vpdl-sdm-metric-val" style="font-family: monospace;"><?php echo esc_html( (string) $single_case->customer_phone ); ?></div>
			<div class="vpdl-sdm-metric-sub"><?php echo esc_html( ! empty( $single_case->customer_email ) ? $single_case->customer_email : __( 'No email on file', 'vpdl-management' ) ); ?></div>
		</div>

		<div class="vpdl-sdm-card vpdl-sdm-metric-box">
			<div class="vpdl-sdm-metric-lbl"><?php esc_html_e( 'Calculations Status', 'vpdl-management' ); ?></div>
			<div class="vpdl-sdm-metric-val" style="color: #10b981;">
				<?php echo esc_html( $single_case->status ); ?>
			</div>
			<div class="vpdl-sdm-metric-sub">
				<?php esc_html_e( 'Structural Engineer:', 'vpdl-management' ); ?> <?php echo esc_html( (string) $single_case->created_by ); ?>
			</div>
		</div>

		<div class="vpdl-sdm-card vpdl-sdm-metric-box">
			<div class="vpdl-sdm-metric-lbl"><?php esc_html_e( 'Building Control Ref / Span', 'vpdl-management' ); ?></div>
			<div class="vpdl-sdm-metric-val" style="color: var(--vpdl-accent); font-family: monospace;">
				<?php echo esc_html( $extracted_bc_ref ); ?>
			</div>
			<div class="vpdl-sdm-metric-sub">
				<?php esc_html_e( 'Span:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $extracted_span ); ?></strong>
			</div>
		</div>

		<div class="vpdl-sdm-card vpdl-sdm-metric-box">
			<div class="vpdl-sdm-metric-lbl"><?php esc_html_e( 'Site Property Location', 'vpdl-management' ); ?></div>
			<div class="vpdl-sdm-metric-val" style="font-size: 13px; line-height: 1.4;">
				<?php echo esc_html( ! empty( $single_case->site_address ) ? $single_case->site_address : __( 'Standard Engineering Site', 'vpdl-management' ) ); ?>
				<?php if ( ! empty( $single_case->postcode ) ) : ?>
					<div style="font-family: monospace; color: var(--vpdl-accent); margin-top: 2px;"><?php echo esc_html( $single_case->postcode ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="vpdl-sdm-card" style="padding: 20px;">
		<h4 style="margin: 0 0 10px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);"><?php esc_html_e( 'Engineering Specifications & Notes', 'vpdl-management' ); ?></h4>
		<div class="vpdl-sdm-notes-preview"><?php echo esc_html( ! empty( $case_notes ) ? $case_notes : __( 'No notes recorded.', 'vpdl-management' ) ); ?></div>
	</div>
</div>