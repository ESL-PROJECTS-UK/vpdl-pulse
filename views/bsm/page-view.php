<?php
/**
 * BSM Page 3: Detailed BSM Case Dossier View
 * File: views/bsm/page-view.php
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

$case_notes = (string) $single_case->notes;

preg_match( '/\[Adjoining Owner:\s*(.*?)\]/', $case_notes, $adj_matches );
$extracted_adjoining = ! empty( $adj_matches[1] ) ? $adj_matches[1] : __( 'Adjoining Owner', 'vpdl-management' );

preg_match( '/\[Adjoining Property:\s*(.*?)\]/', $case_notes, $addr_matches );
$extracted_adj_addr = ! empty( $addr_matches[1] ) ? $addr_matches[1] : __( 'Adjacent Parcel', 'vpdl-management' );

preg_match( '/\[SoC Reference:\s*(.*?)\]/', $case_notes, $soc_matches );
$extracted_soc = ! empty( $soc_matches[1] ) ? $soc_matches[1] : __( 'Pending Schedule', 'vpdl-management' );
?>

<div class="vpdl-bsm-card vpdl-bsm-card-pad">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
		<div style="display: flex; align-items: center; gap: 12px;">
			<div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(2, 132, 199, 0.1); color: var(--vpdl-accent); display: flex; align-items: center; justify-content: center;">
				<?php echo vpdl_get_svg( 'survey', '', 20 ); ?>
			</div>
			<div>
				<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( (string) $single_case->customer_name ); ?>
					<span style="font-family: monospace; color: var(--vpdl-accent);">#BSM-CASE-<?php echo esc_html( (string) $single_case->id ); ?></span>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php echo esc_html( $single_case->service_category ); ?> • <?php esc_html_e( 'SoC:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $extracted_soc ); ?></strong>
				</div>
			</div>
		</div>
		<div style="display: flex; gap: 10px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $single_case->id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-edit" style="padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Case', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=schemes&customer_id=' . absint( $single_case->customer_id ) . '&service_category=BSM' ) ); ?>" class="vpdl-bsm-action-btn" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border-color: rgba(16, 185, 129, 0.2); padding: 8px 14px;">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'Create Proposal', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'history', $base_url ) ); ?>" class="vpdl-bsm-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-bsm-metrics-grid">
		<div class="vpdl-bsm-card vpdl-bsm-metric-box">
			<div class="vpdl-bsm-metric-lbl"><?php esc_html_e( 'Building Owner Contact', 'vpdl-management' ); ?></div>
			<div class="vpdl-bsm-metric-val" style="font-family: monospace;"><?php echo esc_html( (string) $single_case->customer_phone ); ?></div>
			<div class="vpdl-bsm-metric-sub"><?php echo esc_html( ! empty( $single_case->customer_email ) ? $single_case->customer_email : __( 'No email on file', 'vpdl-management' ) ); ?></div>
		</div>

		<div class="vpdl-bsm-card vpdl-bsm-metric-box">
			<div class="vpdl-bsm-metric-lbl"><?php esc_html_e( 'Adjoining Owner', 'vpdl-management' ); ?></div>
			<div class="vpdl-bsm-metric-val" style="color: var(--vpdl-accent);">
				<?php echo esc_html( $extracted_adjoining ); ?>
			</div>
			<div class="vpdl-bsm-metric-sub">
				<?php esc_html_e( 'Adjoining Site:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $extracted_adj_addr ); ?></strong>
			</div>
		</div>

		<div class="vpdl-bsm-card vpdl-bsm-metric-box">
			<div class="vpdl-bsm-metric-lbl"><?php esc_html_e( 'Notice Clock / Target Date', 'vpdl-management' ); ?></div>
			<div class="vpdl-bsm-metric-val" style="color: #10b981; font-family: monospace;">
				<?php echo esc_html( ! empty( $single_case->next_followup_date ) ? $single_case->next_followup_date : __( 'None Set', 'vpdl-management' ) ); ?>
			</div>
			<div class="vpdl-bsm-metric-sub">
				<?php esc_html_e( 'Status:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $single_case->status ); ?></strong>
			</div>
		</div>

		<div class="vpdl-bsm-card vpdl-bsm-metric-box">
			<div class="vpdl-bsm-metric-lbl"><?php esc_html_e( 'Building Owner Site', 'vpdl-management' ); ?></div>
			<div class="vpdl-bsm-metric-val" style="font-size: 13px; line-height: 1.4;">
				<?php echo esc_html( ! empty( $single_case->site_address ) ? $single_case->site_address : __( 'Standard Survey Site', 'vpdl-management' ) ); ?>
				<?php if ( ! empty( $single_case->postcode ) ) : ?>
					<div style="font-family: monospace; color: var(--vpdl-accent); margin-top: 2px;"><?php echo esc_html( $single_case->postcode ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="vpdl-bsm-card" style="padding: 20px;">
		<h4 style="margin: 0 0 10px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);"><?php esc_html_e( 'Survey Notes & Party Wall Records', 'vpdl-management' ); ?></h4>
		<div class="vpdl-bsm-notes-preview"><?php echo esc_html( ! empty( $case_notes ) ? $case_notes : __( 'No notes recorded.', 'vpdl-management' ) ); ?></div>
	</div>
</div>