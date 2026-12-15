<?php
/**
 * SDM Page 6: SDM Tariff Manager (With Dedicated Inline Edit Page, No Modal)
 * File: views/sdm/page-tariff.php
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

$t_services = isset( $t_services ) ? $t_services : $wpdb->prefix . 'vpdl_services';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=sdm' );
$is_admin   = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );

$tariff_page_url = add_query_arg( 'sub', 'tariff', $base_url );
$edit_service_id = isset( $_GET['edit_service'] ) ? absint( $_GET['edit_service'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$sdm_services = $wpdb->get_results( "SELECT * FROM {$t_services} WHERE category = 'SDM' ORDER BY code ASC, fee ASC" );

$edit_tariff_item = null;
if ( $is_admin && $edit_service_id > 0 ) {
	$edit_tariff_item = $wpdb->get_row(
		$wpdb->prepare( "SELECT * FROM {$t_services} WHERE id = %d AND category = 'SDM'", $edit_service_id )
	);
}
// phpcs:enable

$sdm_services = is_array( $sdm_services ) ? $sdm_services : array();
?>

<style>
	.vpdl-sdm-tariff-root .vpdl-sdm-tariff-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-sdm-tariff-root .vpdl-sdm-tariff-list-card {
		border-top: 3px solid #5482B9 !important;
	}
	.vpdl-sdm-tariff-root .vpdl-sdm-submit-btn {
		height: 40px;
		padding: 0 22px;
		font-weight: 700;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		border-radius: 8px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-sdm-tariff-root .vpdl-sdm-submit-btn:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-sdm-tariff-root .vpdl-sdm-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-sdm-tariff-root .vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-sdm-tariff-root .vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-sdm-tariff-root" id="vpdlSdmTariffWrap" style="display: flex; flex-direction: column; gap: 24px;">

	<?php if ( $is_admin && $edit_tariff_item ) : ?>
		<!-- Dedicated Edit Tariff Card (Replaces Modal) -->
		<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="border: 2px solid #D71920;">
			<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
				<div>
					<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
						<?php esc_html_e( 'SDM RATE CARD MODIFICATION', 'vpdl-management' ); ?>
					</div>
					<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
						<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 16 ) : ''; ?>
						<span>
							<?php esc_html_e( 'Edit SDM Tariff Service', 'vpdl-management' ); ?>
							(<span style="font-family: monospace; color: #D71920;"><?php echo esc_html( (string) $edit_tariff_item->code ); ?></span>)
						</span>
					</h3>
				</div>
				<a href="<?php echo esc_url( $tariff_page_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
					<span><?php esc_html_e( 'Cancel Edit', 'vpdl-management' ); ?></span>
				</a>
			</div>

			<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSdmEditTariffForm">
				<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
				<input type="hidden" name="vpdl_action" value="update_sdm_tariff">
				<input type="hidden" name="return_view" value="sdm">
				<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $edit_tariff_item->id ); ?>">

				<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
					<div>
						<label for="edit_sdm_tariff_desc"><?php esc_html_e( 'Item / Scope Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
						<input type="text" name="description" id="edit_sdm_tariff_desc" value="<?php echo esc_attr( (string) $edit_tariff_item->description ); ?>" required class="vpdl-sdm-input">
					</div>
					<div>
						<label for="edit_sdm_tariff_fee"><?php esc_html_e( 'Standard Fee (Excl. VAT)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
						<input type="number" step="0.01" min="0" name="fee" id="edit_sdm_tariff_fee" value="<?php echo esc_attr( (string) $edit_tariff_item->fee ); ?>" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
					</div>
				</div>

				<div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
					<button type="submit" class="vpdl-sdm-submit-btn">
						<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 14 ) : ''; ?>
						<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
					</button>
					<a href="<?php echo esc_url( $tariff_page_url ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 8px 16px; text-decoration: none;">
						<span><?php esc_html_e( 'Discard', 'vpdl-management' ); ?></span>
					</a>
				</div>
			</form>
		</div>

	<?php elseif ( $is_admin ) : ?>
		<!-- Add New Tariff Item Form -->
		<div class="vpdl-sdm-card vpdl-sdm-card-pad vpdl-sdm-tariff-form-card">
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'NEW STRUCTURAL SERVICE RATE ENTRY', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Add New Structural Design Tariff Item', 'vpdl-management' ); ?></span>
			</h3>

			<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSdmAddTariffForm">
				<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
				<input type="hidden" name="vpdl_action" value="add_sdm_tariff">
				<input type="hidden" name="return_view" value="sdm">

				<div class="vpdl-tariff-grid-add">
					<div>
						<label for="vpdl_sdm_tariff_code" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Service Code', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
						<input type="text" id="vpdl_sdm_tariff_code" name="code" placeholder="<?php esc_attr_e( 'e.g. SDM 05', 'vpdl-management' ); ?>" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800; text-transform: uppercase;">
					</div>
					<div>
						<label for="vpdl_sdm_tariff_desc" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Item / Scope Description', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
						<input type="text" id="vpdl_sdm_tariff_desc" name="description" placeholder="<?php esc_attr_e( 'e.g. Retaining Wall & Foundation Underpinning Design', 'vpdl-management' ); ?>" required class="vpdl-sdm-input">
					</div>
					<div>
						<label for="vpdl_sdm_tariff_fee" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Base Fee (Excl. VAT)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
						<input type="number" step="0.01" min="0" id="vpdl_sdm_tariff_fee" name="fee" placeholder="0.00" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800; color: #5482B9;">
					</div>
					<div>
						<button type="submit" class="vpdl-sdm-submit-btn" style="height: 42px; white-space: nowrap;">
							<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
							<span><?php esc_html_e( 'Add to Catalog', 'vpdl-management' ); ?></span>
						</button>
					</div>
				</div>
			</form>
		</div>
	<?php endif; ?>

	<!-- Active SDM Tariff Table -->
	<div class="vpdl-sdm-card vpdl-sdm-card-pad vpdl-sdm-tariff-list-card">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'PUBLISHED ENGINEERING FEE SCHEDULE', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0 0 16px 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'structural', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Active Structural Design (SDM) Tariff Catalog', 'vpdl-management' ); ?></span>
		</h3>

		<div class="vpdl-sdm-table-wrap">
			<table class="vpdl-sdm-table" id="vpdlSdmTariffTable">
				<thead>
					<tr>
						<th style="width: 100px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
						<th><?php esc_html_e( 'Description / Service Scope', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 160px;"><?php esc_html_e( 'Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
						<th style="text-align: right; width: 150px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $sdm_services ) ) : ?>
						<?php foreach ( $sdm_services as $srv ) : ?>
							<?php $srv_id = absint( $srv->id ?? 0 ); ?>
							<tr class="vpdl-sdm-row" style="break-inside: avoid;">
								<td style="font-family: monospace; font-weight: 800; color: #5C4D8C;">
									<?php echo esc_html( (string) $srv->code ); ?>
								</td>
								<td style="font-weight: 700; color: var(--vpdl-text-main);">
									<?php echo esc_html( (string) $srv->description ); ?>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #5482B9; font-size: 14px; white-space: nowrap;">
									<?php echo esc_html( $currency . ' ' . number_format( (float) $srv->fee, 2 ) ); ?>
								</td>
								<td style="text-align: right; white-space: nowrap;">
									<?php if ( $is_admin ) : ?>
										<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'tariff', 'edit_service' => $srv_id ), $base_url ) ); ?>" class="vpdl-sdm-action-btn vpdl-btn-edit" style="text-decoration: none;">
											<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
											<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
										</a>
										<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'tariff', 'service_id' => $srv_id ), $base_url ) ); ?>" class="vpdl-sdm-action-btn vpdl-btn-delete" style="text-decoration: none;">
											<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
											<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
										</a>
									<?php else : ?>
										<span style="font-size: 11px; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Protected', 'vpdl-management' ); ?></span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="4" style="text-align: center; color: var(--vpdl-text-muted); padding: 40px 0;">
								<?php esc_html_e( 'No SDM service codes registered in catalog.', 'vpdl-management' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

</div>