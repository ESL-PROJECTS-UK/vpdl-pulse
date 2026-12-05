<?php
/**
 * SDM Page 6: SDM Tariff Manager (With Dedicated Inline Edit Page, No Modal)
 * File: views/sdm/page-tariff.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
?>

<div style="display: flex; flex-direction: column; gap: 24px;">

	<?php if ( $is_admin && $edit_tariff_item ) : ?>
		<!-- Dedicated Edit Tariff Card (Replaces Modal) -->
		<div class="vpdl-sdm-card vpdl-sdm-card-pad" style="border: 2px solid var(--vpdl-accent);">
			<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px;">
				<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
					<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
					<span><?php esc_html_e( 'Edit SDM Tariff Service', 'vpdl-management' ); ?> (<span style="font-family: monospace; color: var(--vpdl-accent);"><?php echo esc_html( $edit_tariff_item->code ); ?></span>)</span>
				</h3>
				<a href="<?php echo esc_url( $tariff_page_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
					<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
					<span><?php esc_html_e( 'Cancel Edit', 'vpdl-management' ); ?></span>
				</a>
			</div>

			<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
				<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
				<input type="hidden" name="vpdl_action" value="update_sdm_tariff">
				<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) $edit_tariff_item->id ); ?>">

				<div class="vpdl-sdm-grid-2 vpdl-sdm-form-group">
					<div>
						<label for="edit_sdm_tariff_desc"><?php esc_html_e( 'Item / Scope Description', 'vpdl-management' ); ?> *</label>
						<input type="text" name="description" id="edit_sdm_tariff_desc" value="<?php echo esc_attr( $edit_tariff_item->description ); ?>" required class="vpdl-sdm-input">
					</div>
					<div>
						<label for="edit_sdm_tariff_fee"><?php esc_html_e( 'Standard Fee (Excl. VAT)', 'vpdl-management' ); ?> *</label>
						<input type="number" step="0.01" min="0" name="fee" id="edit_sdm_tariff_fee" value="<?php echo esc_attr( (string) $edit_tariff_item->fee ); ?>" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800;">
					</div>
				</div>

				<div style="display: flex; gap: 10px; align-items: center;">
					<button type="submit" class="button button-primary" style="height: 40px; padding: 0 22px; font-weight: 700; background: var(--vpdl-accent); border: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;">
						<?php echo vpdl_get_svg( 'check', '', 14 ); ?>
						<span><?php esc_html_e( 'Save Changes', 'vpdl-management' ); ?></span>
					</button>
					<a href="<?php echo esc_url( $tariff_page_url ); ?>" class="vpdl-sdm-action-btn" style="background: var(--vpdl-card-bg); border-color: var(--vpdl-border-color); color: var(--vpdl-text-main); padding: 8px 16px;">
						<span><?php esc_html_e( 'Discard', 'vpdl-management' ); ?></span>
					</a>
				</div>
			</form>
		</div>

	<?php elseif ( $is_admin ) : ?>
		<!-- Add New Tariff Item Form -->
		<div class="vpdl-sdm-card vpdl-sdm-card-pad">
			<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'plus', '', 16 ); ?>
				<span><?php esc_html_e( 'Add New Structural Design Tariff Item', 'vpdl-management' ); ?></span>
			</h3>

			<form method="POST" action="<?php echo esc_url( $base_url ); ?>">
				<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
				<input type="hidden" name="vpdl_action" value="add_sdm_tariff">

				<div class="vpdl-tariff-grid-add">
					<div>
						<label for="vpdl_sdm_tariff_code" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Service Code', 'vpdl-management' ); ?> *</label>
						<input type="text" id="vpdl_sdm_tariff_code" name="code" placeholder="<?php esc_attr_e( 'e.g. SDM 05', 'vpdl-management' ); ?>" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800; text-transform: uppercase;">
					</div>
					<div>
						<label for="vpdl_sdm_tariff_desc" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Item / Scope Description', 'vpdl-management' ); ?> *</label>
						<input type="text" id="vpdl_sdm_tariff_desc" name="description" placeholder="<?php esc_attr_e( 'e.g. Retaining Wall & Foundation Underpinning Design', 'vpdl-management' ); ?>" required class="vpdl-sdm-input">
					</div>
					<div>
						<label for="vpdl_sdm_tariff_fee" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Base Fee (Excl. VAT)', 'vpdl-management' ); ?> *</label>
						<input type="number" step="0.01" min="0" id="vpdl_sdm_tariff_fee" name="fee" placeholder="0.00" required class="vpdl-sdm-input" style="font-family: monospace; font-weight: 800;">
					</div>
					<div>
						<button type="submit" class="button button-primary" style="height: 42px; padding: 0 22px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px;">
							<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
							<span><?php esc_html_e( 'Add to Catalog', 'vpdl-management' ); ?></span>
						</button>
					</div>
				</div>
			</form>
		</div>
	<?php endif; ?>

	<!-- Active SDM Tariff Table -->
	<div class="vpdl-sdm-card vpdl-sdm-card-pad">
		<h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'structural', '', 16 ); ?>
			<span><?php esc_html_e( 'Active Structural Design (SDM) Tariff Catalog', 'vpdl-management' ); ?></span>
		</h3>

		<div class="vpdl-sdm-table-wrap">
			<table class="vpdl-sdm-table">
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
							<tr class="vpdl-sdm-row">
								<td style="font-family: monospace; font-weight: 800; color: var(--vpdl-accent);">
									<?php echo esc_html( $srv->code ); ?>
								</td>
								<td style="font-weight: 600; color: var(--vpdl-text-main);">
									<?php echo esc_html( $srv->description ); ?>
								</td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981; font-size: 14px;">
									<?php echo esc_html( $currency . ' ' . number_format( (float) $srv->fee, 2 ) ); ?>
								</td>
								<td style="text-align: right; white-space: nowrap;">
									<?php if ( $is_admin ) : ?>
										<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'tariff', 'edit_service' => $srv->id ), $base_url ) ); ?>" class="vpdl-sdm-action-btn vpdl-btn-edit">
											<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
											<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
										</a>
										<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'tariff', 'service_id' => $srv->id ), $base_url ) ); ?>" class="vpdl-sdm-action-btn vpdl-btn-delete">
											<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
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