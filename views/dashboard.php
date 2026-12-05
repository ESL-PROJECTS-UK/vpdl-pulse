<?php
/**
 * View: VPDL Dashboard — Theme API Items Renderer (/planning/v1/theme-data)
 * File: views/dashboard.php
 *
 * @package VPDLManagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$force_refresh = isset( $_GET['pull_theme_data'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['pull_theme_data'] ) );
$theme_payload = function_exists( 'vpdl_fetch_data_from_theme' )
	? vpdl_fetch_data_from_theme( '', $force_refresh )
	: new WP_Error( 'missing_helper', __( 'vpdl_fetch_data_from_theme() is not defined in plugin.', 'vpdl-management' ) );

$refresh_url = add_query_arg(
	array(
		'page'            => 'vpdl',
		'view'            => 'dashboard',
		'pull_theme_data' => '1',
	),
	admin_url( 'admin.php' )
);
?>

<div class="vpdl-dashboard-content" id="vpdlDashboardApp">
	<div class="vpdl-panel" style="padding: 24px;" id="vpdlThemeItemsPanel">
		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
			<div>
				<h2 style="margin:0; font-size:18px; font-weight:700;">
					<?php esc_html_e( 'Theme Content from planning.vpdl.com', 'vpdl-management' ); ?>
				</h2>
				<p style="margin:4px 0 0 0; font-size:13px; color:var(--vpdl-text-muted);">
					<?php esc_html_e( 'Items returned from /wp-json/planning/v1/theme-data via custom REST bridge.', 'vpdl-management' ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $refresh_url ); ?>" class="button">
				<?php echo vpdl_get_svg( 'download', '', 15 ); ?>
				<span><?php esc_html_e( 'Pull Fresh Data', 'vpdl-management' ); ?></span>
			</a>
		</div>

		<?php if ( is_wp_error( $theme_payload ) ) : ?>
			<div style="padding:14px 16px; border-radius:8px; background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; font-size:13.5px; font-weight:600;">
				<?php echo esc_html( $theme_payload->get_error_message() ); ?>
			</div>
		<?php else : ?>
			<?php
			$items        = ( isset( $theme_payload['items'] ) && is_array( $theme_payload['items'] ) ) ? $theme_payload['items'] : array();
			$source_site  = (string) ( $theme_payload['source_site'] ?? 'https://planning.vpdl.com' );
			$active_theme = (string) ( $theme_payload['active_theme'] ?? '—' );
			$fetched_at   = (string) ( $theme_payload['fetched_at'] ?? '—' );
			?>

			<div style="display:flex; flex-wrap:wrap; gap:16px; font-size:12.5px; color:var(--vpdl-text-muted); margin-bottom:18px; padding-bottom:12px; border-bottom:1px solid var(--vpdl-border-color);">
				<div><strong><?php esc_html_e( 'Source:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $source_site ); ?></div>
				<div><strong><?php esc_html_e( 'Theme:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $active_theme ); ?></div>
				<div><strong><?php esc_html_e( 'Total Items:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) count( $items ) ); ?></div>
				<div><strong><?php esc_html_e( 'Fetched:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $fetched_at ); ?></div>
			</div>

			<?php if ( empty( $items ) ) : ?>
				<p style="margin:0; font-size:13.5px; color:var(--vpdl-text-muted);">
					<?php esc_html_e( 'No published items returned from planning.vpdl.com.', 'vpdl-management' ); ?>
				</p>
			<?php else : ?>
				<div style="overflow-x:auto;">
					<table class="widefat striped" style="border-radius:8px; overflow:hidden;">
						<thead>
							<tr>
								<th style="width:70px;"><?php esc_html_e( 'ID', 'vpdl-management' ); ?></th>
								<th><?php esc_html_e( 'Title & Excerpt', 'vpdl-management' ); ?></th>
								<th style="width:130px;"><?php esc_html_e( 'Type', 'vpdl-management' ); ?></th>
								<th style="width:165px;"><?php esc_html_e( 'Published Date', 'vpdl-management' ); ?></th>
								<th style="width:110px;"><?php esc_html_e( 'Meta Keys', 'vpdl-management' ); ?></th>
								<th style="width:100px;"><?php esc_html_e( 'Action', 'vpdl-management' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $items as $item ) : ?>
								<?php
								$item_id   = absint( $item['id'] ?? 0 );
								$title     = (string) ( $item['title'] ?? __( '(Untitled)', 'vpdl-management' ) );
								$excerpt   = (string) ( $item['excerpt'] ?? '' );
								$type      = (string) ( $item['type'] ?? 'post' );
								$date      = (string) ( $item['date'] ?? '' );
								$permalink = (string) ( $item['permalink'] ?? '' );
								$meta_arr  = ( isset( $item['meta'] ) && is_array( $item['meta'] ) ) ? $item['meta'] : array();
								?>
								<tr>
									<td style="font-family:monospace;"><?php echo esc_html( (string) $item_id ); ?></td>
									<td>
										<div style="font-weight:700; font-size:13.5px;"><?php echo esc_html( $title ); ?></div>
										<?php if ( '' !== $excerpt ) : ?>
											<div style="font-size:12px; color:var(--vpdl-text-muted); margin-top:3px;">
												<?php echo esc_html( wp_trim_words( $excerpt, 22, '...' ) ); ?>
											</div>
										<?php endif; ?>
									</td>
									<td><code><?php echo esc_html( $type ); ?></code></td>
									<td style="font-size:12.5px; color:var(--vpdl-text-muted);"><?php echo esc_html( $date ); ?></td>
									<td style="font-family:monospace; font-size:12.5px;"><?php echo esc_html( (string) count( $meta_arr ) ); ?></td>
									<td>
										<?php if ( '' !== $permalink ) : ?>
											<a href="<?php echo esc_url( $permalink ); ?>" target="_blank" rel="noopener noreferrer" class="button button-small">
												<?php esc_html_e( 'View', 'vpdl-management' ); ?>
											</a>
										<?php else : ?>
											<span>—</span>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</div>