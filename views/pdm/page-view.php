<?php
/**
 * PDM Page 3: Single Case Dossier View
 * File: views/pdm/page-view.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pdm' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
$back_url = add_query_arg( 'sub', 'history', $base_url );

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
	<div class="vpdl-pdm-card vpdl-pdm-card-pad" style="text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested Planning Design case was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-pdm-action-btn" style="background: #D71920; border-color: #D71920; color: #ffffff; padding: 8px 16px; text-decoration: none;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$case_id    = absint( $single_case->id ?? 0 );
$case_notes = (string) ( $single_case->notes ?? '' );

preg_match( '/\[LPA Ref:\s*(.*?)\]/', $case_notes, $ref_matches );
$extracted_lpa_ref = ! empty( $ref_matches[1] ) ? $ref_matches[1] : __( 'Pending Submission', 'vpdl-management' );

preg_match( '/\[App Type:\s*(.*?)\]/', $case_notes, $app_matches );
$extracted_app_type = ! empty( $app_matches[1] ) ? $app_matches[1] : __( 'Planning Application', 'vpdl-management' );

preg_match( '/\[Portal:\s*(.*?)\]/', $case_notes, $portal_matches );
$raw_portal_link       = isset( $portal_matches[1] ) ? trim( (string) $portal_matches[1] ) : '';
$extracted_portal_link = '' !== $raw_portal_link ? esc_url_raw( $raw_portal_link, array( 'http', 'https' ) ) : '';

$owner_name    = ! empty( $single_case->customer_name ) ? (string) $single_case->customer_name : __( 'Unknown Client', 'vpdl-management' );
$followup_raw  = (string) ( $single_case->next_followup_date ?? '' );
$followup_date = '' !== $followup_raw ? substr( $followup_raw, 0, 10 ) : '';
?>

<style>
	.vpdl-pdm-view-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-pdm-view-root .vpdl-pdm-metric-box:nth-child(1) { border-top: 3px solid #0B0B0D; }
	.vpdl-pdm-view-root .vpdl-pdm-metric-box:nth-child(2) { border-top: 3px solid #5482B9; }
	.vpdl-pdm-view-root .vpdl-pdm-metric-box:nth-child(3) { border-top: 3px solid #5C4D8C; }
	.vpdl-pdm-view-root .vpdl-pdm-metric-box:nth-child(4) { border-top: 3px solid #D71920; }
	.vpdl-pdm-view-root .vpdl-pdm-btn-back {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		padding: 8px 16px;
		text-decoration: none;
	}
	.vpdl-pdm-view-root .vpdl-pdm-btn-back:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-pdm-view-root .vpdl-pdm-btn-proposal {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border-color: rgba(84, 130, 185, 0.30) !important;
		padding: 8px 14px;
		text-decoration: none;
	}
	.vpdl-pdm-view-root .vpdl-pdm-btn-proposal:hover {
		background: #5482B9 !important;
		color: #ffffff !important;
	}
	.vpdl-pdm-view-root .vpdl-pdm-btn-portal {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border-color: rgba(92, 77, 140, 0.28) !important;
		padding: 8px 14px;
		text-decoration: none;
	}
	.vpdl-pdm-view-root .vpdl-pdm-btn-portal:hover {
		background: #5C4D8C !important;
		color: #ffffff !important;
	}
	.vpdl-pdm-view-root .vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
		padding: 8px 14px;
		text-decoration: none;
	}
	.vpdl-pdm-view-root .vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-pdm-card vpdl-pdm-card-pad vpdl-pdm-view-root" id="vpdlPdmCaseDossierCard">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
		<div style="display: flex; align-items: center; gap: 12px;">
			<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(92, 77, 140, 0.12); color: #5C4D8C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'planning', '', 20 ) : ''; ?>
			</div>
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
					<?php esc_html_e( 'PLANNING DESIGN CASE DOSSIER', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( $owner_name ); ?>
					<span style="font-family: monospace; color: #D71920;">#PDM-CASE-<?php echo esc_html( (string) $case_id ); ?></span>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php echo esc_html( $extracted_app_type ); ?> &bull; <strong style="color: #5C4D8C;"><?php echo esc_html( (string) $single_case->service_category ); ?></strong>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 10px; flex-wrap: wrap;" class="vpdl-no-print">
			<button type="button" onclick="window.print()" class="vpdl-pdm-action-btn" style="background: #0B0B0D; border-color: #0B0B0D; color: #ffffff; padding: 8px 14px; cursor: pointer;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'printer', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Print Dossier', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-pdm-action-btn vpdl-btn-edit" style="padding: 8px 14px; text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Edit Case', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=schemes&customer_id=' . absint( $single_case->customer_id ) ) ); ?>" class="vpdl-pdm-action-btn vpdl-pdm-btn-proposal">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Create Proposal', 'vpdl-management' ); ?></span>
			</a>
			<?php if ( ! empty( $extracted_portal_link ) ) : ?>
				<a href="<?php echo esc_url( $extracted_portal_link ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-pdm-action-btn vpdl-pdm-btn-portal">
					<span><?php esc_html_e( 'Planning Portal', 'vpdl-management' ); ?></span>
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 12 ) : ''; ?>
				</a>
			<?php endif; ?>
			<?php if ( $is_admin ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'case', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-pdm-action-btn vpdl-btn-delete">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 14 ) : ''; ?>
					<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $back_url ); ?>" class="vpdl-pdm-action-btn vpdl-pdm-btn-back">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'Back to History', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-pdm-metrics-grid">
		<div class="vpdl-pdm-card vpdl-pdm-metric-box">
			<div class="vpdl-pdm-metric-lbl"><?php esc_html_e( 'Client Contact', 'vpdl-management' ); ?></div>
			<div class="vpdl-pdm-metric-val" style="font-family: monospace; color: #0B0B0D;"><?php echo esc_html( ! empty( $single_case->customer_phone ) ? (string) $single_case->customer_phone : '—' ); ?></div>
			<div class="vpdl-pdm-metric-sub"><?php echo esc_html( ! empty( $single_case->customer_email ) ? (string) $single_case->customer_email : __( 'No email on file', 'vpdl-management' ) ); ?></div>
		</div>

		<div class="vpdl-pdm-card vpdl-pdm-metric-box">
			<div class="vpdl-pdm-metric-lbl"><?php esc_html_e( 'Planning Lifecycle Status', 'vpdl-management' ); ?></div>
			<div class="vpdl-pdm-metric-val" style="color: #5482B9;">
				<?php echo esc_html( (string) $single_case->status ); ?>
			</div>
			<div class="vpdl-pdm-metric-sub">
				<?php esc_html_e( 'Lead Agent:', 'vpdl-management' ); ?> <strong><?php echo esc_html( (string) ( $single_case->created_by ?? '—' ) ); ?></strong>
			</div>
		</div>

		<div class="vpdl-pdm-card vpdl-pdm-metric-box">
			<div class="vpdl-pdm-metric-lbl"><?php esc_html_e( 'Council LPA Ref / Milestone', 'vpdl-management' ); ?></div>
			<div class="vpdl-pdm-metric-val" style="color: #5C4D8C; font-family: monospace;">
				<?php echo esc_html( $extracted_lpa_ref ); ?>
			</div>
			<div class="vpdl-pdm-metric-sub">
				<?php esc_html_e( 'Target Date:', 'vpdl-management' ); ?> <?php echo esc_html( '' !== $followup_date ? $followup_date : __( 'None Set', 'vpdl-management' ) ); ?>
			</div>
		</div>

		<div class="vpdl-pdm-card vpdl-pdm-metric-box">
			<div class="vpdl-pdm-metric-lbl"><?php esc_html_e( 'Site Property Location', 'vpdl-management' ); ?></div>
			<div class="vpdl-pdm-metric-val" style="font-size: 13px; line-height: 1.4;">
				<?php echo esc_html( ! empty( $single_case->site_address ) ? (string) $single_case->site_address : __( 'Standard Consultation Site', 'vpdl-management' ) ); ?>
				<?php if ( ! empty( $single_case->postcode ) ) : ?>
					<div style="font-family: monospace; color: #D71920; font-weight: 800; margin-top: 2px;"><?php echo esc_html( (string) $single_case->postcode ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="vpdl-pdm-card" style="padding: 20px; border-left: 4px solid #5C4D8C;">
		<h4 style="margin: 0 0 10px 0; font-size: 14px; font-weight: 800; color: #5C4D8C; text-transform: uppercase; letter-spacing: 0.4px;"><?php esc_html_e( 'Scope Notes & Planning Details', 'vpdl-management' ); ?></h4>
		<div class="vpdl-pdm-notes-preview"><?php echo '' !== trim( $case_notes ) ? nl2br( esc_html( $case_notes ) ) : esc_html__( 'No notes recorded.', 'vpdl-management' ); ?></div>
	</div>
</div>