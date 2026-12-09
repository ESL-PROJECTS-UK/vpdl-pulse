<?php
/**
 * View: VPDL Dashboard — Operational Control Matrix
 * File: views/dashboard.php
 *
 * @package VPDLManagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$counts      = function_exists( 'vpdl_get_dashboard_counts' ) ? vpdl_get_dashboard_counts() : array();
$base_url    = admin_url( 'admin.php?page=vpdl' );
$is_admin    = current_user_can( 'manage_options' );
$can_finance = $is_admin || current_user_can( 'vpdl_view_finances' );

$tiles = array(
	array( 'key' => 'contacts',        'label' => __( 'CONTACTS', 'vpdl-management' ),        'view' => 'customers',          'allowed' => true ),
	array( 'key' => 'quote',           'label' => __( 'QUOTE', 'vpdl-management' ),           'view' => 'quotes',             'allowed' => true ),
	array( 'key' => 'inventory',       'label' => __( 'INVENTORY', 'vpdl-management' ),       'view' => 'purchase-orders',    'allowed' => true ),
	array( 'key' => 'scheduling',      'label' => __( 'SCHEDULING', 'vpdl-management' ),      'view' => 'pipeline',           'allowed' => true ),
	array( 'key' => 'customer',        'label' => __( 'CUSTOMER', 'vpdl-management' ),        'view' => 'customers',          'allowed' => true ),
	array( 'key' => 'sales_order',     'label' => __( 'SALES ORDER', 'vpdl-management' ),     'view' => 'quotes',             'allowed' => true ),
	array( 'key' => 'works_order',     'label' => __( 'PART HISTORY', 'vpdl-management' ),    'view' => 'pipeline',           'allowed' => true ),
	array( 'key' => 'personnel',       'label' => __( 'PERSONNEL', 'vpdl-management' ),       'view' => 'team',               'allowed' => $is_admin ),
	array( 'key' => 'supplier',        'label' => __( 'SUPPLIER', 'vpdl-management' ),        'view' => 'suppliers',          'allowed' => true ),
	array( 'key' => 'works_order',     'label' => __( 'WORKS ORDER', 'vpdl-management' ),     'view' => 'pipeline',           'allowed' => true ),
	array( 'key' => 'purchase_order',  'label' => __( 'PURCHASE ORDER', 'vpdl-management' ),  'view' => 'purchase-orders',    'allowed' => true ),
	array( 'key' => 'consultant_jobs', 'label' => __( 'REPORTING', 'vpdl-management' ),       'view' => 'consultant-reports', 'allowed' => true ),
	array( 'key' => 'diary',           'label' => __( 'DIARY', 'vpdl-management' ),           'view' => 'pipeline',           'allowed' => true ),
	array( 'key' => 'delivery',        'label' => __( 'DELIVERY', 'vpdl-management' ),        'view' => 'purchase-orders',    'allowed' => true ),
	array( 'key' => 'quality',         'label' => __( 'QUALITY', 'vpdl-management' ),         'view' => 'reports',            'allowed' => $can_finance ),
	array( 'key' => 'receipts',        'label' => __( 'RECEIPTS', 'vpdl-management' ),        'view' => 'receipts',           'allowed' => true ),
	array( 'key' => 'invoice',         'label' => __( 'INVOICE', 'vpdl-management' ),         'view' => 'invoices',           'allowed' => true ),
);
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
		.vpdl-matrix-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 18px;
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
			border: 1.5px solid var(--vpdl-input-border);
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

	<div class="vpdl-matrix-grid">
		<?php foreach ( $tiles as $tile ) : ?>
			<?php
			if ( empty( $tile['allowed'] ) ) {
				continue;
			}
			$metric   = $counts[ $tile['key'] ] ?? array( 'total' => 0, 'alert' => 0 );
			$total_v  = (int) ( $metric['total'] ?? 0 );
			$alert_v  = (int) ( $metric['alert'] ?? 0 );
			$tile_url = add_query_arg( 'view', sanitize_key( $tile['view'] ), $base_url );
			?>
			<a href="<?php echo esc_url( $tile_url ); ?>" class="vpdl-matrix-tile">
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
</div>