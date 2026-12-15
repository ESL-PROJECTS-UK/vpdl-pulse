<?php
/**
 * View: VPDL Dashboard — Operational Control Matrix
 * File: views/dashboard.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$counts      = function_exists( 'vpdl_get_dashboard_counts' ) ? vpdl_get_dashboard_counts() : array();
$base_url    = admin_url( 'admin.php?page=vpdl' );
$is_admin    = current_user_can( 'manage_options' );
$can_finance = $is_admin || current_user_can( 'vpdl_view_finances' );
$logo_url    = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : '';
$b_name      = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );

$tiles = array(
	array( 'key' => 'contacts',        'label' => __( 'CONTACTS', 'vpdl-management' ),        'view' => 'customers',          'accent' => 'blue',   'allowed' => $is_admin || current_user_can( 'vpdl_manage_customers' ) ),
	array( 'key' => 'quote',           'label' => __( 'QUOTE', 'vpdl-management' ),           'view' => 'quotes',             'accent' => 'red',    'allowed' => $is_admin || current_user_can( 'vpdl_create_quotes' ) ),
	array( 'key' => 'inventory',       'label' => __( 'INVENTORY', 'vpdl-management' ),       'view' => 'purchase-orders',    'accent' => 'purple', 'allowed' => $is_admin || current_user_can( 'vpdl_manage_po' ) ),
	array( 'key' => 'scheduling',      'label' => __( 'SCHEDULING', 'vpdl-management' ),      'view' => 'pipeline',           'accent' => 'blue',   'allowed' => true ),
	array( 'key' => 'customer',        'label' => __( 'CUSTOMER', 'vpdl-management' ),        'view' => 'customers',          'accent' => 'blue',   'allowed' => $is_admin || current_user_can( 'vpdl_manage_customers' ) ),
	array( 'key' => 'sales_order',     'label' => __( 'SALES ORDER', 'vpdl-management' ),     'view' => 'quotes',             'accent' => 'red',    'allowed' => $is_admin || current_user_can( 'vpdl_create_quotes' ) ),
	array( 'key' => 'works_order',     'label' => __( 'PART HISTORY', 'vpdl-management' ),    'view' => 'pipeline',           'accent' => 'purple', 'allowed' => true ),
	array( 'key' => 'personnel',       'label' => __( 'PERSONNEL', 'vpdl-management' ),       'view' => 'team',               'accent' => 'purple', 'allowed' => $is_admin ),
	array( 'key' => 'supplier',        'label' => __( 'SUPPLIER', 'vpdl-management' ),        'view' => 'suppliers',          'accent' => 'blue',   'allowed' => $is_admin || current_user_can( 'vpdl_manage_suppliers' ) ),
	array( 'key' => 'works_order',     'label' => __( 'WORKS ORDER', 'vpdl-management' ),     'view' => 'pipeline',           'accent' => 'red',    'allowed' => true ),
	array( 'key' => 'purchase_order',  'label' => __( 'PURCHASE ORDER', 'vpdl-management' ),  'view' => 'purchase-orders',    'accent' => 'purple', 'allowed' => $is_admin || current_user_can( 'vpdl_manage_po' ) ),
	array( 'key' => 'consultant_jobs', 'label' => __( 'REPORTING', 'vpdl-management' ),       'view' => 'consultant-reports', 'accent' => 'blue',   'allowed' => true ),
	array( 'key' => 'diary',           'label' => __( 'DIARY', 'vpdl-management' ),           'view' => 'pipeline',           'accent' => 'purple', 'allowed' => true ),
	array( 'key' => 'delivery',        'label' => __( 'DELIVERY', 'vpdl-management' ),        'view' => 'purchase-orders',    'accent' => 'blue',   'allowed' => $is_admin || current_user_can( 'vpdl_manage_po' ) ),
	array( 'key' => 'quality',         'label' => __( 'QUALITY', 'vpdl-management' ),         'view' => 'reports',            'accent' => 'purple', 'allowed' => $can_finance ),
	array( 'key' => 'receipts',        'label' => __( 'RECEIPTS', 'vpdl-management' ),        'view' => 'receipts',           'accent' => 'blue',   'allowed' => true ),
	array( 'key' => 'invoice',         'label' => __( 'INVOICE', 'vpdl-management' ),         'view' => 'invoices',           'accent' => 'red',    'allowed' => $is_admin || current_user_can( 'vpdl_manage_invoices' ) ),
);
?>

<div class="vpdl-dashboard-content" id="vpdlDashboardApp">
	<style>
		.vpdl-hero-banner {
			background: #0B0B0D;
			border-radius: 16px;
			padding: 24px 28px;
			color: #ffffff;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 18px;
			margin-bottom: 24px;
			border-left: 5px solid #D71920;
			border-bottom: 3px solid #5C4D8C;
		}
		.vpdl-hero-left {
			display: flex;
			align-items: center;
			gap: 18px;
			flex-wrap: wrap;
		}
		.vpdl-hero-logo-card {
			background: #ffffff;
			border-radius: 10px;
			padding: 8px 14px;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.vpdl-hero-logo-card img {
			max-height: 44px;
			width: auto;
			display: block;
			object-fit: contain;
		}
		.vpdl-hero-kicker {
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.9px;
			text-transform: uppercase;
			color: #5482B9;
			margin-bottom: 5px;
		}
		.vpdl-hero-title {
			margin: 0;
			font-size: 23px;
			font-weight: 800;
			color: #ffffff;
		}
		.vpdl-sync-badge {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			background: #18181B;
			border: 1px solid #27272A;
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
			background: #D71920;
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
			border-top-width: 3px;
			border-radius: 12px;
			padding: 20px 22px;
			text-decoration: none;
			color: var(--vpdl-text-main);
			box-shadow: var(--vpdl-shadow-sm);
			transition: transform 0.14s ease, border-color 0.14s ease;
		}
		.vpdl-matrix-tile.vpdl-accent-red { border-top-color: #D71920; }
		.vpdl-matrix-tile.vpdl-accent-purple { border-top-color: #5C4D8C; }
		.vpdl-matrix-tile.vpdl-accent-blue { border-top-color: #5482B9; }
		.vpdl-matrix-tile:hover {
			transform: translateY(-2px);
			border-color: #D71920;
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
			border: 1.5px solid #5482B9;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 12px;
			font-weight: 800;
			color: #5482B9;
			background: rgba(84, 130, 185, 0.08);
		}
		.vpdl-badge-alert {
			min-width: 30px;
			height: 30px;
			padding: 0 9px;
			border-radius: 999px;
			border: 1.5px solid #D71920;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 12px;
			font-weight: 800;
			color: #D71920;
			background: rgba(215, 25, 32, 0.08);
		}
	</style>

	<div class="vpdl-hero-banner" id="vpdlDashboardHero">
		<div class="vpdl-hero-left">
			<?php if ( '' !== $logo_url ) : ?>
				<div class="vpdl-hero-logo-card">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $b_name ); ?>">
				</div>
			<?php endif; ?>
			<div>
				<div class="vpdl-hero-kicker"><?php esc_html_e( 'COMMAND CENTER · LIVE TELEMETRY', 'vpdl-management' ); ?></div>
				<h2 class="vpdl-hero-title"><?php esc_html_e( 'Operational Control Matrix', 'vpdl-management' ); ?></h2>
			</div>
		</div>
		<div class="vpdl-sync-badge">
			<span class="vpdl-sync-dot"></span>
			<span><?php esc_html_e( 'All Modules Synchronized', 'vpdl-management' ); ?></span>
		</div>
	</div>

	<div class="vpdl-matrix-grid" id="vpdlDashboardMatrixGrid">
		<?php foreach ( $tiles as $tile ) : ?>
			<?php
			if ( empty( $tile['allowed'] ) ) {
				continue;
			}
			$metric     = $counts[ $tile['key'] ] ?? array( 'total' => 0, 'alert' => 0 );
			$total_v    = (int) ( $metric['total'] ?? 0 );
			$alert_v    = (int) ( $metric['alert'] ?? 0 );
			$tile_url   = add_query_arg( 'view', sanitize_key( $tile['view'] ), $base_url );
			$accent_cls = 'vpdl-accent-' . sanitize_key( $tile['accent'] ?? 'blue' );
			?>
			<a href="<?php echo esc_url( $tile_url ); ?>" class="vpdl-matrix-tile <?php echo esc_attr( $accent_cls ); ?>">
				<span class="vpdl-matrix-label"><?php echo esc_html( $tile['label'] ); ?></span>
				<span class="vpdl-matrix-badges">
					<span class="vpdl-badge-total" title="<?php esc_attr_e( 'Total Records', 'vpdl-management' ); ?>"><?php echo esc_html( (string) $total_v ); ?></span>
					<?php if ( $alert_v > 0 ) : ?>
						<span class="vpdl-badge-alert" title="<?php esc_attr_e( 'Pending / Action Required', 'vpdl-management' ); ?>"><?php echo esc_html( (string) $alert_v ); ?></span>
					<?php endif; ?>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</div>