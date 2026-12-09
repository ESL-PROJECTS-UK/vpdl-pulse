<?php
/**
 * View: VPDL Dashboard — Operational Control Matrix & Theme API Items (/planning/v1/theme-data)
 * File: views/dashboard.php
 *
 * @package VPDLManagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$counts   = function_exists( 'vpdl_get_dashboard_counts' ) ? vpdl_get_dashboard_counts() : array();
$base_url = admin_url( 'admin.php?page=vpdl' );

$tiles = array(
	array( 'key' => 'contacts',        'label' => __( 'CONTACTS', 'vpdl-management' ),        'view' => 'customers' ),
	array( 'key' => 'quote',           'label' => __( 'QUOTE', 'vpdl-management' ),           'view' => 'quotes' ),
	array( 'key' => 'inventory',       'label' => __( 'INVENTORY', 'vpdl-management' ),       'view' => 'purchase-orders' ),
	array( 'key' => 'scheduling',      'label' => __( 'SCHEDULING', 'vpdl-management' ),      'view' => 'pipeline' ),
	array( 'key' => 'customer',        'label' => __( 'CUSTOMER', 'vpdl-management' ),        'view' => 'customers' ),
	array( 'key' => 'sales_order',     'label' => __( 'SALES ORDER', 'vpdl-management' ),     'view' => 'quotes' ),
	array( 'key' => 'diary',           'label' => __( 'PART HISTORY', 'vpdl-management' ),    'view' => 'pipeline' ),
	array( 'key' => 'personnel',       'label' => __( 'PERSONNEL', 'vpdl-management' ),       'view' => 'team' ),
	array( 'key' => 'supplier',        'label' => __( 'SUPPLIER', 'vpdl-management' ),        'view' => 'suppliers' ),
	array( 'key' => 'works_order',     'label' => __( 'WORKS ORDER', 'vpdl-management' ),     'view' => 'pipeline' ),
	array( 'key' => 'purchase_order',  'label' => __( 'PURCHASE ORDER', 'vpdl-management' ),  'view' => 'purchase-orders' ),
	array( 'key' => 'consultant_jobs', 'label' => __( 'REPORTING', 'vpdl-management' ),       'view' => 'consultant-reports' ),
	array( 'key' => 'diary',           'label' => __( 'DIARY', 'vpdl-management' ),           'view' => 'pipeline' ),
	array( 'key' => 'delivery',        'label' => __( 'DELIVERY', 'vpdl-management' ),        'view' => 'purchase-orders' ),
	array( 'key' => 'quality',         'label' => __( 'QUALITY', 'vpdl-management' ),         'view' => 'reports' ),
	array( 'key' => 'receipts',        'label' => __( 'RECEIPTS', 'vpdl-management' ),        'view' => 'receipts' ),
	array( 'key' => 'invoice',         'label' => __( 'INVOICE', 'vpdl-management' ),         'view' => 'invoices' ),
);

$force_refresh = isset( $_GET['pull_theme_data'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['pull_theme_data'] ) );
$theme_payload = function_exists( 'vpdl_fetch_data_from_theme' )
	? vpdl_fetch_data_from_theme( '', $force_refresh, 100 )
	: new WP_Error( 'missing_helper', __( 'vpdl_fetch_data_from_theme() is not defined in plugin.', 'vpdl-management' ) );

$refresh_url = add_query_arg(
	array(
		'page'            => 'vpdl',
		'view'            => 'dashboard',
		'pull_theme_data' => '1',
	),
	admin_url( 'admin.php' )
);

// Extract only pages from theme response for quick connection check.
$theme_pages = array();
if ( ! is_wp_error( $theme_payload ) && isset( $theme_payload['items'] ) && is_array( $theme_payload['items'] ) ) {
	foreach ( $theme_payload['items'] as $row ) {
		if ( isset( $row['type'] ) && 'page' === $row['type'] ) {
			$theme_pages[] = $row;
		}
	}
}
?>

<div class="vpdl-dashboard-content" id="vpdlDashboardApp">
	<style>
		.vpdl-hero-banner {
			background: linear-gradient(120deg, #0284c7 0%, #0369a1 65%, #075985 100%);
			border-radius: 16px;
			padding: 26px 30px;
			color: #ffffff;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 16px;
			margin-bottom: 24px;
			box-shadow: 0 10px 24px -10px rgba(2, 132, 199, 0.45);
		}
		.vpdl-hero-kicker {
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.9px;
			text-transform: uppercase;
			opacity: 0.85;
			margin-bottom: 6px;
		}
		.vpdl-hero-title {
			margin: 0;
			font-size: 24px;
			font-weight: 800;
			color: #ffffff;
		}
		.vpdl-sync-badge {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			background: rgba(255, 255, 255, 0.14);
			border: 1px solid rgba(255, 255, 255, 0.24);
			color: #ffffff;
			padding: 9px 16px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
		}
		.vpdl-sync-dot {
			width: 8px;
			height: 8px;
			border-radius: 50%;
			background: #34d399;
		}
		.vpdl-page-test-box {
			background: var(--vpdl-card-bg);
			border: 1px solid var(--vpdl-border-color);
			border-left: 4px solid #0284c7;
			border-radius: 12px;
			padding: 18px 22px;
			margin-bottom: 24px;
			box-shadow: var(--vpdl-shadow-sm);
		}
		.vpdl-page-pills {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			margin-top: 12px;
		}
		.vpdl-page-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 600;
			background: rgba(2, 132, 199, 0.08);
			border: 1px solid rgba(2, 132, 199, 0.25);
			color: var(--vpdl-text-main);
			text-decoration: none;
		}
		.vpdl-page-pill:hover {
			background: rgba(2, 132, 199, 0.16);
		}
		.vpdl-matrix-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 18px;
			margin-bottom: 26px;
		}
		@media (max-width: 1200px) {
			.vpdl-matrix-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		}
		@media (max-width: 640px) {
			.vpdl-matrix-grid { grid-template-columns: 1fr; }
		}
		.vpdl-matrix-tile {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			background: var(--vpdl-card-bg);
			border: 1px solid var(--vpdl-border-color);
			border-radius: 12px;
			padding: 20px 22px;
			text-decoration: none;
			color: var(--vpdl-text-main);
			box-shadow: var(--vpdl-shadow-sm);
			transition: transform 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease;
		}
		.vpdl-matrix-tile:hover {
			transform: translateY(-2px);
			border-color: var(--vpdl-accent);
		}
		.vpdl-matrix-label {
			font-size: 12.5px;
			font-weight: 800;
			letter-spacing: 0.5px;
			text-transform: uppercase;
			color: var(--vpdl-text-main);
		}
		.vpdl-matrix-badges {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			flex-shrink: 0;
		}
		.vpdl-badge-total {
			min-width: 30px;
			height: 30px;
			padding: 0 9px;
			border-radius: 999px;
			border: 1.5px solid #cbd5e1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 12px;
			font-weight: 800;
			color: var(--vpdl-text-main);
			background: var(--vpdl-card-bg);
		}
		.vpdl-badge-alert {
			min-width: 30px;
			height: 30px;
			padding: 0 9px;
			border-radius: 999px;
			border: 1.5px solid #f87171;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 12px;
			font-weight: 800;
			color: #ef4444;
			background: rgba(239, 68, 68, 0.06);
		}
	</style>

	<div class="vpdl-hero-banner">
		<div>
			<div class="vpdl-hero-kicker"><?php esc_html_e( 'COMMAND CENTER · LIVE TELEMETRY', 'vpdl-management' ); ?></div>
			<h2 class="vpdl-hero-title"><?php esc_html_e( 'Operational Control Matrix', 'vpdl-management' ); ?></h2>
		</div>
		<div class="vpdl-sync-badge">
			<span class="vpdl-sync-dot"></span>
			<span><?php esc_html_e( 'All Modules Synchronized', 'vpdl-management' ); ?></span>
		</div>
	</div>

	<!-- Quick Connection Test: All Theme Pages -->
	<div class="vpdl-page-test-box" id="vpdlThemePagesTest">
		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
			<div>
				<strong style="font-size:14px;">
					<?php esc_html_e( 'Theme Pages Connection Check (planning.vpdl.co.uk)', 'vpdl-management' ); ?>
				</strong>
				<span style="font-size:12px; color:var(--vpdl-text-muted); margin-left:8px;">
					<?php
					if ( is_wp_error( $theme_payload ) ) {
						esc_html_e( 'Status: Disconnected', 'vpdl-management' );
					} else {
						printf(
							/* translators: %d: number of pages returned from theme */
							esc_html__( 'Status: Connected · %d Page(s) Found', 'vpdl-management' ),
							count( $theme_pages )
						);
					}
					?>
				</span>
			</div>
			<a href="<?php echo esc_url( $refresh_url ); ?>" class="button button-small">
				<?php esc_html_e( 'Refresh Pages', 'vpdl-management' ); ?>
			</a>
		</div>

		<?php if ( is_wp_error( $theme_payload ) ) : ?>
			<p style="margin:10px 0 0 0; font-size:12.5px; color:#b91c1c; font-weight:600;">
				<?php echo esc_html( $theme_payload->get_error_message() ); ?>
			</p>
		<?php elseif ( empty( $theme_pages ) ) : ?>
			<p style="margin:10px 0 0 0; font-size:12.5px; color:var(--vpdl-text-muted);">
				<?php esc_html_e( 'Connected, but no published pages were found on the theme site.', 'vpdl-management' ); ?>
			</p>
		<?php else : ?>
			<div class="vpdl-page-pills">
				<?php foreach ( $theme_pages as $pg ) : ?>
					<?php
					$pg_title = (string) ( $pg['title'] ?? __( '(Untitled Page)', 'vpdl-management' ) );
					$pg_id    = absint( $pg['id'] ?? 0 );
					$pg_link  = (string) ( $pg['permalink'] ?? '' );
					?>
					<?php if ( '' !== $pg_link ) : ?>
						<a href="<?php echo esc_url( $pg_link ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-page-pill">
							<span><?php echo esc_html( $pg_title ); ?></span>
							<small style="opacity:0.65;">#<?php echo esc_html( (string) $pg_id ); ?></small>
						</a>
					<?php else : ?>
						<span class="vpdl-page-pill">
							<span><?php echo esc_html( $pg_title ); ?></span>
							<small style="opacity:0.65;">#<?php echo esc_html( (string) $pg_id ); ?></small>
						</span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="vpdl-matrix-grid">
		<?php foreach ( $tiles as $tile ) : ?>
			<?php
			$metric   = $counts[ $tile['key'] ] ?? array( 'total' => 0, 'alert' => 0 );
			$total_v  = (int) ( $metric['total'] ?? 0 );
			$alert_v  = (int) ( $metric['alert'] ?? 0 );
			$tile_url = add_query_arg( 'view', sanitize_key( $tile['view'] ), $base_url );
			?>
			<a href="<?php echo esc_url( $tile_url ); ?>" class="vpdl-matrix-tile" role="button" tabindex="0">
				<span class="vpdl-matrix-label"><?php echo esc_html( $tile['label'] ); ?></span>
				<span class="vpdl-matrix-badges">
					<?php if ( $total_v > 0 ) : ?>
						<span class="vpdl-badge-total"><?php echo esc_html( (string) $total_v ); ?></span>
					<?php endif; ?>
					<?php if ( $alert_v > 0 ) : ?>
						<span class="vpdl-badge-alert"><?php echo esc_html( (string) $alert_v ); ?></span>
					<?php endif; ?>
				</span>
			</a>
		<?php endforeach; ?>
	</div>

	<div class="vpdl-panel" style="padding: 24px;" id="vpdlThemeItemsPanel">
		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
			<div>
				<h3 style="margin:0; font-size:17px; font-weight:700;">
					<?php esc_html_e( 'Theme Content from planning.vpdl.co.uk', 'vpdl-management' ); ?>
				</h3>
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
			$source_site  = (string) ( $theme_payload['source_site'] ?? 'https://planning.vpdl.co.uk' );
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
					<?php esc_html_e( 'No published items returned from planning.vpdl.co.uk.', 'vpdl-management' ); ?>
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