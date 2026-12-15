<?php
/**
 * Services Page 1: Tariff Catalog Table for Selected Category
 * File: views/services/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_manage_settings' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage service rates.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_services       = isset( $t_services ) ? $t_services : $wpdb->prefix . 'vpdl_services';
$currency         = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url         = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=services' );
$valid_categories = array( 'PDM', 'SDM', 'PMC', 'BSM' );
$active_cat       = isset( $active_cat ) && in_array( $active_cat, $valid_categories, true ) ? (string) $active_cat : 'PDM';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$cat_services = $wpdb->get_results(
	$wpdb->prepare( "SELECT * FROM {$t_services} WHERE category = %s ORDER BY code ASC, fee ASC", $active_cat )
);
// phpcs:enable

$cat_services = is_array( $cat_services ) ? $cat_services : array();
?>

<style>
	.vpdl-srv-list-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-srv-list-root .vpdl-srv-btn-add {
		text-decoration: none;
		background: #D71920 !important;
		color: #ffffff !important;
		border-color: #D71920 !important;
		padding: 8px 14px;
	}
	.vpdl-srv-list-root .vpdl-srv-btn-add:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-srv-list-root .vpdl-srv-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-srv-list-root .vpdl-srv-code-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5C4D8C !important;
		white-space: nowrap;
	}
	.vpdl-srv-list-root .vpdl-srv-fee-cell {
		text-align: right;
		font-family: monospace;
		font-weight: 800;
		color: #5482B9 !important;
		white-space: nowrap;
	}
	.vpdl-srv-list-root .vpdl-btn-del-srv {
		text-decoration: none;
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-srv-list-root .vpdl-btn-del-srv:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-srv-card vpdl-srv-table-wrap vpdl-srv-list-root" id="vpdlServicesListCard">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'PORTFOLIO RATE CARD SCHEDULE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php
				printf(
					/* translators: 1: category code, 2: item count */
					esc_html__( '%1$s Standardized Service Rates (%2$s)', 'vpdl-management' ),
					esc_html( $active_cat ),
					'<span id="vpdlSrvCatCount">' . esc_html( (string) count( $cat_services ) ) . '</span>'
				);
				?>
			</h3>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;" class="vpdl-no-print">
			<input
				type="text"
				id="vpdlSrvListSearch"
				placeholder="<?php esc_attr_e( 'Filter code, scope, or fee...', 'vpdl-management' ); ?>"
				class="vpdl-srv-input"
				style="min-width: 200px; height: 36px; font-size: 12.5px;"
			>
			<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'add', 'cat' => $active_cat ), $base_url ) ); ?>" class="vpdl-srv-btn-view vpdl-srv-btn-add">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
				<span>
					<?php
					printf(
						/* translators: %s: category code */
						esc_html__( 'Add %s Item', 'vpdl-management' ),
						esc_html( $active_cat )
					);
					?>
				</span>
			</a>
		</div>
	</div>

	<div class="vpdl-srv-responsive-table">
		<table class="vpdl-srv-table" id="vpdlServicesListTable">
			<thead>
				<tr>
					<th style="width: 110px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?></th>
					<th style="text-align: right; width: 150px;"><?php esc_html_e( 'Base Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print" style="width: 170px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $cat_services ) ) : ?>
					<tr>
						<td colspan="4" class="vpdl-srv-empty-state">
							<?php
							printf(
								/* translators: %s: category code */
								esc_html__( 'No service tariff items found under %s.', 'vpdl-management' ),
								esc_html( $active_cat )
							);
							?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $cat_services as $srv ) :
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'cat' => $active_cat, 'service_id' => absint( $srv->id ) ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'cat' => $active_cat, 'service_id' => absint( $srv->id ) ), $base_url );
						?>
						<tr class="vpdl-srv-row" style="break-inside: avoid;">
							<td class="vpdl-srv-code-cell"><?php echo esc_html( (string) $srv->code ); ?></td>
							<td class="vpdl-srv-desc-cell" style="font-weight: 700; color: #0B0B0D;"><?php echo esc_html( (string) $srv->description ); ?></td>
							<td class="vpdl-srv-fee-cell"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $srv->fee ?? 0 ), 2 ) ); ?></td>
							<td class="vpdl-srv-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-srv-btn-view vpdl-btn-del-srv">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<script>
(function() {
	var searchInput = document.getElementById('vpdlSrvListSearch');
	var table = document.getElementById('vpdlServicesListTable');
	var countEl = document.getElementById('vpdlSrvCatCount');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-srv-row');
		var visible = 0;
		rows.forEach(function(row) {
			var text = (row.textContent || '').toLowerCase();
			var match = query === '' || text.indexOf(query) !== -1;
			row.style.display = match ? '' : 'none';
			if (match) visible++;
		});
		if (countEl) countEl.textContent = String(visible);
	});
})();
</script>